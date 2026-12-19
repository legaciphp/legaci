<?php

namespace Accounts\Tests;

use Tests\TestCase;

class MeTest extends TestCase
{
    public function test_me_needs_a_bearer_token(): void
    {
        $this->get($this->url('users.me'))->assertUnauthorized();
    }

    public function test_me_answers_with_the_signed_in_user(): void
    {
        $this->command('accounts:demo-user');
        $this->assertStringContainsString('Demo user 1 is demo@example.com', $this->command('accounts:demo-user'));

        $this->actingAs(1)->get($this->url('users.me'))->assertOk()->assertJsonPath('email', 'demo@example.com');
    }
}
