<?php

use Illuminate\Http\Request;

defined('LARAVEL_START') || define('LARAVEL_START', microtime(true));

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
$app = require __DIR__ . '/../bootstrap/app.php';

$app->handleRequest(Request::capture());
