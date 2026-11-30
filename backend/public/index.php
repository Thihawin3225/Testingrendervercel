
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

error_log('CB DEBUG 1: index started');

try {
    if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
        require $maintenance;
    }

    require __DIR__ . '/../vendor/autoload.php';

    error_log('CB DEBUG 2: autoload completed');

    /** @var Application $app */
    $app = require_once __DIR__ . '/../bootstrap/app.php';

    error_log('CB DEBUG 3: Laravel bootstrap completed');

    $app->handleRequest(Request::capture());

    error_log('CB DEBUG 4: request handled');
} catch (\Throwable $e) {
    error_log('CB DEBUG ERROR: ' . $e);
    http_response_code(500);
    echo 'Server error';
}
