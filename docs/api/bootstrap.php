<?php
/**
 * Autoloader for the OpenAPI documentation classes (docs/api/src).
 *
 * swagger-php reads attributes through reflection, so the classes must be
 * loadable. Using an autoloader (instead of requiring every file) lets the
 * scanner load each class exactly once.
 *
 * Usage (from the project root): composer docs:api
 * See docs/api/README.md for details.
 */

declare(strict_types=1);

spl_autoload_register(
    static function (string $class): void {
        $prefix = 'DevStudio\\ApiDocs\\';

        if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
            return;
        }

        $file = __DIR__ . '/src/' . substr($class, strlen($prefix)) . '.php';

        if (is_file($file)) {
            require $file;
        }
    }
);
