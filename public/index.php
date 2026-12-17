<?php

use Legaci\Http\Request;
use Legaci\Http\Worker;

define('LEGACI_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

// Under FrankenPHP's worker mode, boot once and serve many requests.
if (Worker::detected()) {
    (new Worker($app, maxRequests: (int) ($_SERVER['MAX_REQUESTS'] ?? 0)))->run();
} else {
    $app->handleRequest(Request::capture());
}
