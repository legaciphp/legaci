<?php

namespace Accounts\Tests;

use Legaci\Http\Kernel;
use Legaci\Http\Request;
use PHPUnit\Framework\TestCase;

class MeTest extends TestCase
{
    public function test_me_needs_a_bearer_token(): void
    {
        $app = require __DIR__.'/../../../bootstrap/app.php';

        $response = $app->make(Kernel::class)->handle(Request::create('/me'));

        $this->assertSame(401, $response->getStatusCode());
    }
}
