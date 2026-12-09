<?php

declare(strict_types=1);

if (PHP_VERSION_ID < 80600) {
    $message = 'Wispr requires PHP 8.6 or newer, this is ' . PHP_VERSION . '.';

    // STDERR is defined in the CLI SAPI only. A web server that meets this
    // guard must answer a 500, not die of an undefined constant.
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }

    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo $message;
    exit;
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
