<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_redirects_guests_to_login_and_login_renders_without_demo_credentials(): void
    {
        $this->get('/')->assertRedirect(route('login'));

        $response = $this->get('/login');
        $response->assertOk();
        $response->assertDontSee('WarlokPro123');
        $response->assertDontSee('Daftar Akun Login');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
