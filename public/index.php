<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Maintenance mode check
if (file_exists($maintenance = __DIR__.'/../rsat/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../rsat/vendor/autoload.php';

$app = require_once __DIR__.'/../rsat/bootstrap/app.php';

$app->handleRequest(Request::capture());
