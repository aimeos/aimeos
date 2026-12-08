<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_login_screen_stores_same_host_referer_as_intended_url(): void
    {
        $this->get('/login', ['Referer' => 'http://localhost/shop?f_name=test']);

        $this->assertEquals('http://localhost/shop?f_name=test', session('url.intended'));
    }

    public function test_login_screen_ignores_foreign_referer(): void
    {
        $this->get('/login', ['Referer' => 'https://evil.example/']);

        $this->assertNull(session('url.intended'));
    }

    public function test_login_screen_keeps_existing_intended_url(): void
    {
        $this->withSession(['url.intended' => 'http://localhost/admin'])
            ->get('/login', ['Referer' => 'http://localhost/shop']);

        $this->assertEquals('http://localhost/admin', session('url.intended'));
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }
}
