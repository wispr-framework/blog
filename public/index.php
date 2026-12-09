<?php

declare(strict_types=1);

use Wispr\Container;
use Wispr\Database\Connection;
use Wispr\Database\Migrator;
use Wispr\ErrorCatalogue;
use Wispr\HttpError;
use Wispr\Kernel;
use Wispr\Request;

/**
 * The blog front controller.
 *
 * No session and no CSRF: this app has no form yet. When it gains one, add
 * both here, as the reference app does — CSRF belongs before dispatch, not in
 * each handler.
 */
$path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$file = realpath(__DIR__ . $path);

if ($file !== false && str_starts_with($file, __DIR__ . '/') && is_file($file)) {
    return false;
}

require dirname(__DIR__) . '/autoload.php';

$root = dirname(__DIR__);
$request = Request::fromGlobals();

if (!is_dir($root . '/var')) {
    mkdir($root . '/var', 0o775, true);
}

$db = Connection::sqlite($root . '/var/app.sqlite');
$migrator = new Migrator($db, $root . '/migrations');

// In development the pending migrations run at boot, so a fresh clone serves
// a working page without a command. Anywhere else they are an explicit step.
if (getenv('APP_ENV') === 'dev') {
    $migrator->migrate();
}

$container = new Container();
$container->set($db);
$container->set($migrator);

try {
    if (getenv('APP_ENV') === 'dev') {
        $kernel = Kernel::discover((require $root . '/boot.php')['scan'], $container);
    } elseif (is_file($root . '/app.map.php')) {
        $kernel = Kernel::fromMap(require $root . '/app.map.php', $root, $container);
    } else {
        throw ErrorCatalogue::error('E_MAP_MISSING');
    }
} catch (HttpError $e) {
    Kernel::renderError($request, $e, getenv('APP_ENV') === 'dev')->send();

    return;
}

$kernel->handle($request)->send();
