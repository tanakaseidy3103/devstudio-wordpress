/**
 * Copy the self-hosted web fonts from npm packages into assets/fonts.
 *
 *   node scripts/fonts.js   (npm run fonts)
 *
 * Only the Latin variable subsets are shipped (Sora ~34 KB, Inter ~48 KB).
 * Japanese glyphs fall back to the operating system's Japanese fonts
 * (see $font-japanese in abstracts/_tokens.scss): a full Japanese web
 * font would add several megabytes per page.
 */
const fs = require('node:fs');
const path = require('node:path');

const ROOT = path.resolve(__dirname, '..');
const FONTS = [
	{ pkg: '@fontsource-variable/sora', file: 'sora-latin-wght-normal.woff2', out: 'sora-latin-variable.woff2', license: 'OFL-Sora.txt' },
	{ pkg: '@fontsource-variable/inter', file: 'inter-latin-wght-normal.woff2', out: 'inter-latin-variable.woff2', license: 'OFL-Inter.txt' },
];

const target = path.join(ROOT, 'assets', 'fonts');
fs.mkdirSync(target, { recursive: true });

for (const font of FONTS) {
	const dir = path.join(ROOT, 'node_modules', ...font.pkg.split('/'));
	fs.copyFileSync(path.join(dir, 'files', font.file), path.join(target, font.out));
	fs.copyFileSync(path.join(dir, 'LICENSE'), path.join(target, font.license));
	console.log(`${font.out} (${fs.statSync(path.join(target, font.out)).size} bytes)`);
}
