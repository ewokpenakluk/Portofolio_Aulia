<?php

/**
 * Vercel serverless entry point.
 *
 * Vercel only allows writes inside its temporary directory, so every path
 * Laravel would normally write to (compiled views, caches, logs, sessions)
 * is redirected there before the framework boots.
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$tmpBase = is_dir('/tmp') ? '/tmp' : sys_get_temp_dir();
$tmpBase = rtrim($tmpBase, '/\\');

foreach (['views', 'cache', 'sessions', 'logs'] as $directory) {
    $path = $tmpBase.'/'.$directory;

    if (! is_dir($path)) {
        @mkdir($path, 0777, true);
    }
}

// Defaults for the read-only filesystem and for the portfolio's own
// configuration. Values supplied from the Vercel dashboard win, so any of
// these can still be overridden per environment.
$defaults = [
    'APP_NAME' => 'Portofolio Aulia',
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'APP_LOCALE' => 'id',
    'APP_FALLBACK_LOCALE' => 'id',
    'VIEW_COMPILED_PATH' => $tmpBase.'/views',
    'APP_CONFIG_CACHE' => $tmpBase.'/cache/config.php',
    'APP_EVENTS_CACHE' => $tmpBase.'/cache/events.php',
    'APP_PACKAGES_CACHE' => $tmpBase.'/cache/packages.php',
    'APP_ROUTES_CACHE' => $tmpBase.'/cache/routes.php',
    'APP_SERVICES_CACHE' => $tmpBase.'/cache/services.php',
    'LOG_CHANNEL' => 'stderr',
    'LOG_LEVEL' => 'error',
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'cookie',
    'QUEUE_CONNECTION' => 'sync',
    'MAIL_MAILER' => 'smtp',
    'MAIL_HOST' => 'smtp.gmail.com',
    'MAIL_PORT' => '587',
    'MAIL_USERNAME' => 'auliaputriink11@gmail.com',
    'MAIL_FROM_ADDRESS' => 'auliaputriink11@gmail.com',
    'MAIL_CONTACT_ADDRESS' => 'auliaputriink11@gmail.com',
];

// Vercel injects environment variables into the process; mirror them into the
// superglobals Laravel's env repository reads from.
foreach (getenv() as $key => $value) {
    if (! isset($_ENV[$key])) {
        $_ENV[$key] = $value;
    }

    if (! isset($_SERVER[$key])) {
        $_SERVER[$key] = $value;
    }
}

foreach ($defaults as $key => $value) {
    if (! empty($_ENV[$key])) {
        continue;
    }

    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
    putenv($key.'='.$value);
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
