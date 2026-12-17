<?php

namespace Accounts\Tests;

use Legaci\Console\Kernel as ConsoleKernel;
use Legaci\Http\Kernel;
use Legaci\Http\Request;
use PHPUnit\Framework\TestCase;

class MeTest extends TestCase
{
    public function test_me_needs_a_bearer_token(): void
    {
        $app = require __DIR__.'/../../../../bootstrap/app.php';

        $response = $app->make(Kernel::class)->handle(Request::create('/me'));

        $this->assertSame(401, $response->getStatusCode());
    }

    public function test_the_demo_user_can_call_me_with_a_token(): void
    {
        $database = tempnam(sys_get_temp_dir(), 'legaci-test-');
        $_ENV['DB_DATABASE'] = $_SERVER['DB_DATABASE'] = $database;
        putenv("DB_DATABASE={$database}");

        try {
            $app = require __DIR__.'/../../../../bootstrap/app.php';
            $console = $app->make(ConsoleKernel::class);

            $this->assertSame(0, $console->call('migrate'));
            $this->assertSame(0, $console->call('accounts:demo-user'));
            $this->assertSame(0, $console->call('accounts:demo-user'));
            $this->assertStringContainsString('Demo user 1 is demo@example.com', $console->output());

            $console->call('token:create', ['user' => '1']);
            $request = Request::create('/me', server: ['HTTP_AUTHORIZATION' => 'Bearer '.trim($console->output())]);
            $response = $app->make(Kernel::class)->handle($request);

            $this->assertSame(200, $response->getStatusCode());
            $this->assertSame('demo@example.com', json_decode($response->getContent(), true)['email']);
        } finally {
            unset($_ENV['DB_DATABASE'], $_SERVER['DB_DATABASE']);
            putenv('DB_DATABASE');
            array_map('unlink', glob($database.'*'));
        }
    }
}
