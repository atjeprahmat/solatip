<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_landing_page_is_available_for_guest(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SOLATIP');
    }

    public function test_login_page_is_available(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
    }
}
