<?php

namespace Accounts\Tests;

use Legaci\Console\Kernel as ConsoleKernel;
use Legaci\Core\Application;
use Legaci\Http\Kernel;
use Legaci\Http\Request;
use PHPUnit\Framework\TestCase;

class SessionTest extends TestCase
{
    private string $database;

    private Application $app;

    protected function setUp(): void
    {
        $this->database = tempnam(sys_get_temp_dir(), 'legaci-test-');
        $_ENV['DB_DATABASE'] = $_SERVER['DB_DATABASE'] = $this->database;
        putenv("DB_DATABASE={$this->database}");

        $this->app = require __DIR__.'/../../../../bootstrap/app.php';
    }

    protected function tearDown(): void
    {
        unset($_ENV['DB_DATABASE'], $_SERVER['DB_DATABASE']);
        putenv('DB_DATABASE');
        array_map('unlink', glob($this->database.'*'));
    }

    private function send(string $method, string $uri, array $body = [], ?string $token = null): array
    {
        $server = ['CONTENT_TYPE' => 'application/json'] + ($token === null ? [] : ['HTTP_AUTHORIZATION' => "Bearer $token"]);
        $response = $this->app->make(Kernel::class)->handle(Request::create($uri, $method, server: $server, content: json_encode($body)));

        return [$response->getStatusCode(), json_decode($response->getContent(), true)];
    }

    public function test_the_demo_user_signs_in_and_out(): void
    {
        $console = $this->app->make(ConsoleKernel::class);
        $console->call('migrate');
        $console->call('accounts:demo-user');
        $this->assertMatchesRegularExpression('/with password ([0-9a-f]{16})/', $console->output());
        preg_match('/with password ([0-9a-f]{16})/', $console->output(), $match);

        $this->assertSame(401, $this->send('POST', '/auth/login', ['email' => 'demo@example.com', 'password' => 'wrong'])[0]);
        $this->assertSame(401, $this->send('POST', '/auth/login', ['email' => 'nobody@example.com', 'password' => $match[1]])[0]);
        $this->assertSame([422, ['email' => ['Must be a valid email address.'], 'password' => ['Enter your password.']]], [
            $this->send('POST', '/auth/login', ['email' => 'not an email', 'password' => ''])[0],
            $this->send('POST', '/auth/login', ['email' => 'not an email', 'password' => ''])[1]['errors'],
        ]);

        [$status, $session] = $this->send('POST', '/auth/login', ['email' => ' demo@example.com ', 'password' => $match[1]]);
        $this->assertSame(200, $status);
        $this->assertSame('demo@example.com', $session['user']['email']);
        $this->assertArrayNotHasKey('password', $session['user']);

        $this->assertSame([200, 'demo@example.com'], [$this->send('GET', '/me', token: $session['token'])[0], $this->send('GET', '/me', token: $session['token'])[1]['email']]);
        $this->assertSame(204, $this->send('POST', '/auth/logout', token: $session['token'])[0]);
        $this->assertSame(401, $this->send('GET', '/me', token: $session['token'])[0], 'Logging out revokes the token.');
    }
}
