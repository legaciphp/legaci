<?php

use Legaci\Core\Application;
use Legaci\Http\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withModules()
    ->withRouting(
        controllers: __DIR__.'/../app',
        health: '/up',
        ready: '/ready',
        openapi: '/openapi.json',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->create();
