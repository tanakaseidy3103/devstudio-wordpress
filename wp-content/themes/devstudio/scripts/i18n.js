/**
 * Translation build for the DevStudio theme (no WP-CLI required).
 *
 *   node scripts/i18n.js          → languages/devstudio.pot, then compile every languages/*.po
 *   node scripts/i18n.js --check  → also fail when a translation is missing in any .po
 *
 * 1. Extracts gettext calls (__, _e, _x, _n, esc_html__, esc_html_e,
 *    esc_attr__, esc_attr_e, esc_html_x, esc_attr_x) from the theme's PHP
 *    files with the "devstudio" text domain into a POT template.
 * 2. Compiles each {locale}.po into {locale}.mo and {locale}.l10n.php,
 *    the PHP translation format loaded natively by WordPress 6.5+.
 *
 * Only single-quoted string literals are supported, which is the
 * WordPress coding standard for translatable strings in this theme.
 */
const fs = require('node:fs');
const path = require('node:path');
const { po, mo } = require('gettext-parser');

const ROOT = path.resolve(__dirname, '..');
const LANG_DIR = path.join(ROOT, 'languages');
const DOMAIN = 'devstudio';
const SKIP = new Set(['node_modules', 'tests', 'languages', 'scripts', '.git']);

/** PHP single-quoted string literal → JS string. */
const STR = String.raw`'((?:[^'\\]|\\.)*)'`;
const unquote = (s) => s.replace(/\\(['\\])/g, '$1');

const PATTERNS = [
	// [regex, kind]
	[new RegExp(String.raw`\b(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(\s*${STR}\s*,\s*'${DOMAIN}'\s*\)`, 'g'), 'simple'],
	[new RegExp(String.raw`\b(?:_x|esc_html_x|esc_attr_x)\(\s*${STR}\s*,\s*${STR}\s*,\s*'${DOMAIN}'\s*\)`, 'g'), 'context'],
	[new RegExp(String.raw`\b_n\(\s*${STR}\s*,\s*${STR}\s*,[^;]*?'${DOMAIN}'\s*\)`, 'g'), 'plural'],
];

function phpFiles(dir, out = []) {
	for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
		if (SKIP.has(entry.name) || entry.name.startsWith('.')) continue;
		const full = path.join(dir, entry.name);
		if (entry.isDirectory()) phpFiles(full, out);
		else if (entry.name.endsWith('.php')) out.push(full);
	}
	return out;
}

/** Translator comment directly above the call ("translators: …"). */
function translatorComment(source, index) {
	const before = source.slice(Math.max(0, index - 300), index);
	const match = before.match(/\/\*\s*(translators:[^*]*?)\s*\*\/\s*[^/]*$/);
	return match ? match[1].trim() : '';
}

function extract() {
	const entries = new Map();

	for (const file of phpFiles(ROOT)) {
		const source = fs.readFileSync(file, 'utf8');
		const rel = path.relative(ROOT, file).replace(/\\/g, '/');

		for (const [regex, kind] of PATTERNS) {
			for (const match of source.matchAll(regex)) {
				const line = source.slice(0, match.index).split('\n').length;
				const msgid = unquote(match[1]);
				const msgctxt = kind === 'context' ? unquote(match[2]) : '';
				const key = `${msgctxt}\u0004${msgid}`;
				const entry = entries.get(key) || { msgid, msgctxt, msgstr: [''], comments: { reference: [], extracted: '' } };

				if (kind === 'plural') {
					entry.msgid_plural = unquote(match[2]);
					entry.msgstr = ['', ''];
				}
				entry.comments.reference.push(`${rel}:${line}`);
				entry.comments.extracted = entry.comments.extracted || translatorComment(source, match.index);
				entries.set(key, entry);
			}
		}
	}

	return entries;
}

function writePot(entries) {
	const translations = { '': { '': { msgid: '', msgstr: [''] } } };
	for (const entry of entries.values()) {
		translations[entry.msgctxt] = translations[entry.msgctxt] || {};
		translations[entry.msgctxt][entry.msgid] = {
			...entry,
			comments: { reference: entry.comments.reference.join('\n'), extracted: entry.comments.extracted },
		};
	}

	const pot = po.compile({
		charset: 'utf-8',
		headers: {
			'Project-Id-Version': 'DevStudio',
			'Report-Msgid-Bugs-To': 'https://github.com/tanakaseidy3103/devstudio-wordpress/issues',
			'MIME-Version': '1.0',
			'Content-Type': 'text/plain; charset=UTF-8',
			'Content-Transfer-Encoding': '8bit',
			'X-Domain': DOMAIN,
		},
		translations,
	}, { foldLength: 0, sort: true });

	fs.mkdirSync(LANG_DIR, { recursive: true });
	fs.writeFileSync(path.join(LANG_DIR, `${DOMAIN}.pot`), pot);
	return entries.size;
}

/** Serialize a JS value as a PHP array literal. */
function phpValue(value, indent = '') {
	if (typeof value === 'string') {
		// Control separators (\0 plurals, \x04 context) as double-quoted escapes.
		const quote = (s) => `'${s.replace(/\\/g, '\\\\').replace(/'/g, "\\'")}'`;
		return value
			.split(/(\u0000|\u0004)/)
			.map((part) => (part === '\u0000' ? '"\\0"' : part === '\u0004' ? '"\\4"' : quote(part)))
			.join('.');
	}
	const inner = Object.entries(value).map(([k, v]) => `${indent}\t${phpValue(k)}=>${phpValue(v, `${indent}\t`)}`);
	return `[\n${inner.join(',\n')}\n${indent}]`;
}

/**
 * WordPress 6.5+ .l10n.php format: keys are msgid (with "ctxt\x04" prefix),
 * plural translations are joined with "\0".
 */
function writeL10nPhp(parsed, target) {
	const messages = {};
	for (const [ctxt, group] of Object.entries(parsed.translations)) {
		for (const [msgid, entry] of Object.entries(group)) {
			if (!msgid || !entry.msgstr.some(Boolean)) continue;
			const key = ctxt ? `${ctxt}\u0004${msgid}` : msgid;
			messages[key] = entry.msgid_plural ? entry.msgstr.join('\0') : entry.msgstr[0];
		}
	}

	const headers = parsed.headers;
	const data = {
		'domain': DOMAIN,
		'plural-forms': headers['Plural-Forms'] || 'nplurals=1; plural=0;',
		'language': headers.Language || '',
		'messages': messages,
	};

	fs.writeFileSync(target, `<?php\nreturn ${phpValue(data)};\n`);
}

function compileAll(entries, check) {
	const missing = [];

	for (const file of fs.readdirSync(LANG_DIR).filter((f) => f.endsWith('.po'))) {
		const locale = path.basename(file, '.po');
		const parsed = po.parse(fs.readFileSync(path.join(LANG_DIR, file)));

		for (const entry of entries.values()) {
			const found = parsed.translations[entry.msgctxt]?.[entry.msgid];
			if (!found || !found.msgstr.some(Boolean)) missing.push(`${locale}: ${entry.msgid}`);
		}

		fs.writeFileSync(path.join(LANG_DIR, `${locale}.mo`), mo.compile(parsed));
		writeL10nPhp(parsed, path.join(LANG_DIR, `${locale}.l10n.php`));
		console.log(`compiled ${locale}.mo and ${locale}.l10n.php`);
	}

	if (missing.length) {
		console[check ? 'error' : 'warn'](`${missing.length} untranslated string(s):\n  ${missing.join('\n  ')}`);
		if (check) process.exit(1);
	}
}

const entries = extract();
console.log(`devstudio.pot: ${writePot(entries)} strings`);
compileAll(entries, process.argv.includes('--check'));
