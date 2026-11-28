<?php

/**
 * Vercel serverless entry point.
 *
 * Vercel keeps the deployment read-only at runtime and only allows writes
 * inside /tmp, so storage and bootstrap caches are redirected there before
 * Laravel boots. Everything else mirrors public/index.php.
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$storagePath = '/tmp/storage';

foreach ([
    'app/public',
    'framework/cache/data',
    'framework/sessions',
    'framework/views',
    'logs',
] as $directory) {
    $path = $storagePath.'/'.$directory;

    if (! is_dir($path)) {
        @mkdir($path, 0777, true);
    }
}

$bootstrapPath = '/tmp/bootstrap';

if (! is_dir($bootstrapPath.'/cache')) {
    @mkdir($bootstrapPath.'/cache', 0777, true);
}

// Vercel injects environment variables into the process environment. Mirror
// them into the superglobals Laravel's env repository reads from.
foreach (getenv() as $key => $value) {
    if (! isset($_ENV[$key])) {
        $_ENV[$key] = $value;
    }

    if (! isset($_SERVER[$key])) {
        $_SERVER[$key] = $value;
    }
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->useStoragePath($storagePath);
$app->useBootstrapPath($bootstrapPath);

$app->handleRequest(Request::capture());
