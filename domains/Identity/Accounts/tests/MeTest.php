<?php

namespace Accounts\Tests;

use Accounts\Tests\Factories\UserFactory;
use Tests\TestCase;

class MeTest extends TestCase
{
    public function test_me_needs_a_bearer_token(): void
    {
        $this->get($this->url('users.me'))->assertUnauthorized();
    }

    public function test_me_answers_with_the_signed_in_user(): void
    {
        $user = $this->factory(UserFactory::class)->create(['name' => 'Ada']);

        $this->actingAs($user['id'])->get($this->url('users.me'))
            ->assertOk()
            ->assertJsonPath('name', 'Ada')
            ->assertJsonPath('email', $user['email']);
    }
}
