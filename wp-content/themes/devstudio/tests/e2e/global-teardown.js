/**
 * Remove every tagged fixture and the temporary admin user.
 */
const { execFileSync } = require('node:child_process');
const fs = require('node:fs');
const path = require('node:path');

module.exports = async () => {
	execFileSync(process.env.PHP_BIN || 'php', [path.join(__dirname, 'fixtures.php'), 'delete'], { stdio: 'ignore' });
	fs.rmSync(path.join(__dirname, '.auth'), { recursive: true, force: true });
};
