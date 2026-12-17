<?php

namespace Tests\Feature;

use Legaci\Http\Kernel;
use Legaci\Http\Request;
use PHPUnit\Framework\TestCase;

class ApplicationTest extends TestCase
{
    public function test_the_root_endpoint_answers_json(): void
    {
        $app = require __DIR__.'/../../bootstrap/app.php';

        $response = $app->make(Kernel::class)->handle(Request::create('/'));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(config('app.name'), json_decode($response->getContent(), true)['name']);
    }
}
