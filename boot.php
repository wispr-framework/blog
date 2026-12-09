<?php

declare(strict_types=1);

if (PHP_VERSION_ID < 80600) {
    fwrite(STDERR, "Wispr requires PHP 8.6 or newer, this is " . PHP_VERSION . ".\n");
    exit(1);
}

/**
 * A database-backed publishing app.
 *
 * `autoload` is what the code may reference, the framework and its database
 * package included. `scan` is only the application: editing the kernel or the
 * package must not invalidate this app's map.
 */
// The kernel and the package live in this repository until they are published.
// Copied as a standalone project, both are under vendor/ instead.
$kernel = dirname(__DIR__, 2) . '/src/';

if (!is_dir($kernel)) {
    $kernel = __DIR__ . '/vendor/wispr/core/src/';
}

$database = dirname(__DIR__, 2) . '/packages/database/src/';

if (!is_dir($database)) {
    $database = __DIR__ . '/vendor/wispr/database/src/';
}

return [
    'autoload' => [
        'App\\' => __DIR__ . '/app/',
        'Wispr\\Database\\' => $database,
        'Wispr\\' => $kernel,
    ],
    'scan' => [
        'App\\' => __DIR__ . '/app/',
    ],
];
