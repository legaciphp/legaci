<?php

use Legaci\Http\Request;
use Legaci\Http\Worker;

define('LEGACI_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

$boot = fn () => require __DIR__.'/../bootstrap/app.php';

// Under FrankenPHP's worker mode, boot once and serve many requests.
// Set LEGACI_FRESH_APP=1 to boot a new app after every request instead.
if (Worker::detected()) {
    (new Worker(
        $boot,
        maxRequests: (int) ($_SERVER['MAX_REQUESTS'] ?? 0),
        freshApp: filter_var($_SERVER['LEGACI_FRESH_APP'] ?? false, FILTER_VALIDATE_BOOL),
    ))->run();
} else {
    $boot()->handleRequest(Request::capture());
}
