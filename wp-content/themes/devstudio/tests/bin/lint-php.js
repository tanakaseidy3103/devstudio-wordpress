/**
 * Run `php -l` on every theme PHP file (node_modules excluded).
 * Exits non-zero when any file has a syntax error.
 */
const { execFileSync } = require('node:child_process');
const fs = require('node:fs');
const path = require('node:path');

const root = path.resolve(__dirname, '../..');
const files = [];

(function walk(dir) {
	for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
		if (entry.name === 'node_modules' || entry.name.startsWith('.')) continue;
		const full = path.join(dir, entry.name);
		if (entry.isDirectory()) walk(full);
		else if (entry.name.endsWith('.php')) files.push(full);
	}
})(root);

let failed = 0;
for (const file of files) {
	try {
		execFileSync(process.env.PHP_BIN || 'php', ['-d', 'display_startup_errors=0', '-l', file], { stdio: 'pipe' });
	} catch (error) {
		failed++;
		process.stderr.write(String(error.stdout) + String(error.stderr));
	}
}

console.log(`PHP lint: ${files.length - failed}/${files.length} files OK`);
process.exit(failed ? 1 : 0);
