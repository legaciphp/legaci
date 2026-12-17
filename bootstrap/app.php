<?php

use Legaci\Core\Application;
use Legaci\Http\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        controllers: __DIR__.'/../app',
        health: '/up',
        openapi: '/openapi.json',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->create();
