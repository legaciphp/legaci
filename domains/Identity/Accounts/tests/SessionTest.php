<?php

namespace Accounts\Tests;

use Tests\TestCase;

class SessionTest extends TestCase
{
    public function test_the_demo_user_signs_in_and_out(): void
    {
        $this->command('accounts:demo-user');
        // A second run reuses the demo user and gives it a new password.
        $output = $this->command('accounts:demo-user');
        $this->assertStringContainsString('Demo user 1 is demo@example.com', $output);
        preg_match('/with password ([0-9a-f]{16})/', $output, $match);
        $password = $match[1] ?? $this->fail('accounts:demo-user should print the password.');

        $this->post($this->url('auth.login'), ['email' => 'demo@example.com', 'password' => 'wrong'])->assertUnauthorized();
        $this->post($this->url('auth.login'), ['email' => 'nobody@example.com', 'password' => $password])->assertUnauthorized();
        $this->post($this->url('auth.login'), ['email' => 'not an email', 'password' => ''])
            ->assertInvalid(['email' => 'Must be a valid email address.', 'password' => 'Enter your password.']);

        $session = $this->post($this->url('auth.login'), ['email' => ' demo@example.com ', 'password' => $password])
            ->assertOk()
            ->assertJsonPath('user.email', 'demo@example.com');
        $this->assertArrayNotHasKey('password', $session->json('user'));
        $token = $session->json('token');

        $this->withToken($token)->get($this->url('users.me'))->assertOk();
        $this->withToken($token)->post($this->url('auth.logout'))->assertNoContent();
        $this->withToken($token)->get($this->url('users.me'))->assertUnauthorized();
    }
}
