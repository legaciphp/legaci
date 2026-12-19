<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApplicationTest extends TestCase
{
    public function test_the_root_endpoint_answers_json(): void
    {
        $this->get('/')->assertOk()->assertJsonPath('name', config('app.name'));
    }
}
