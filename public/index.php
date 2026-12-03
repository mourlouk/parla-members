<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// The application: outside the web root (best), inside it (closed by .htaccess), or the folder above
$base = dirname(__DIR__);
foreach ([dirname(__DIR__).'/laravel_members_app', __DIR__.'/laravel_members_app'] as $folder) {
    if (is_dir($folder)) {
        $base = $folder;
        break;
    }
}

if (file_exists($maintenance = $base.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $base.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $base.'/bootstrap/app.php';
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
