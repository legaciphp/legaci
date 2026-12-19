<?php

namespace Tests;

use Legaci\Console\Kernel as ConsoleKernel;
use Legaci\Core\Application;
use Legaci\Testing\MakesRequests;
use PHPUnit\Framework\TestCase as BaseTestCase;

/**
 * The base for the app's tests: each test gets the app on its own SQLite
 * database with every migration run, and sends requests with get(),
 * post(), actingAs(), and the rest of MakesRequests. Every response is
 * checked against the app's OpenAPI document.
 */
abstract class TestCase extends BaseTestCase
{
    use MakesRequests;

    private ?string $database = null;

    protected function createApplication(): Application
    {
        $this->database = tempnam(sys_get_temp_dir(), 'legaci-test-');
        $_ENV['DB_DATABASE'] = $_SERVER['DB_DATABASE'] = $this->database;
        putenv("DB_DATABASE={$this->database}");

        $app = require __DIR__.'/../bootstrap/app.php';
        $app->make(ConsoleKernel::class)->call('migrate');

        return $app;
    }

    /**
     * Run a legaci command, such as $this->command('accounts:demo-user'),
     * and return what it printed.
     */
    protected function command(string $name, array $arguments = []): string
    {
        $console = $this->app()->make(ConsoleKernel::class);
        $this->assertSame(0, $console->call($name, $arguments), "The command [$name] failed:\n".$console->output());

        return $console->output();
    }

    protected function tearDown(): void
    {
        if ($this->database !== null) {
            unset($_ENV['DB_DATABASE'], $_SERVER['DB_DATABASE']);
            putenv('DB_DATABASE');
            array_map('unlink', glob($this->database.'*'));
        }

        parent::tearDown();
    }
}
