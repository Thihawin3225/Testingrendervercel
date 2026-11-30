
<?php

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

header('Content-Type: text/plain');

echo "PHP ENTRY STARTED\n";

try {
    echo "Checking autoload...\n";

    require __DIR__ . '/../vendor/autoload.php';

    echo "Autoload OK\n";

    echo "Loading Laravel...\n";

    $app = require_once __DIR__ . '/../bootstrap/app.php';

    echo "Laravel bootstrap OK\n";

    echo "Handling request...\n";

    $app->handleRequest(\Illuminate\Http\Request::capture());
} catch (\Throwable $e) {
    http_response_code(500);

    echo "\nERROR: " . $e->getMessage() . "\n";
    echo "FILE: " . $e->getFile() . "\n";
    echo "LINE: " . $e->getLine() . "\n";
}
