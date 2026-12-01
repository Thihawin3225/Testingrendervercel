
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

error_log('CAMPUS DEBUG 1: index.php started');

try {
    if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
        require $maintenance;
    }

    require __DIR__ . '/../vendor/autoload.php';

    error_log('CAMPUS DEBUG 2: Composer autoload loaded');

    /** @var Application $app */
    $app = require_once __DIR__ . '/../bootstrap/app.php';

    error_log('CAMPUS DEBUG 3: Laravel bootstrap loaded');

    $app->handleRequest(Request::capture());

    error_log('CAMPUS DEBUG 4: Laravel request handled');
} catch (\Throwable $e) {
    error_log('CAMPUS DEBUG ERROR: ' . $e->getMessage());
    error_log($e->getTraceAsString());

    http_response_code(500);
}
