<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $password = 'mot-de-passe-long-123'): User
    {
        return User::factory()->create(['email' => 'chef@example.test', 'password' => $password]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('login|chef@example.test|127.0.0.1');
    }

    public function test_login_returns_token_for_valid_credentials(): void
    {
        $this->makeUser();

        $this->postJson('/api/auth/login', ['email' => 'chef@example.test', 'password' => 'mot-de-passe-long-123'])
            ->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']]);
    }

    public function test_wrong_password_and_unknown_email_return_same_message(): void
    {
        $this->makeUser();

        $wrong = $this->postJson('/api/auth/login', ['email' => 'chef@example.test', 'password' => 'faux-mot-de-passe']);
        $unknown = $this->postJson('/api/auth/login', ['email' => 'inconnu@example.test', 'password' => 'x']);

        $wrong->assertStatus(422)->assertJsonValidationErrors('email');
        $unknown->assertStatus(422)->assertJsonValidationErrors('email');
        $this->assertSame($wrong->json('errors'), $unknown->json('errors'));
    }

    public function test_account_is_locked_after_five_failed_attempts(): void
    {
        $this->makeUser();

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/auth/login', ['email' => 'chef@example.test', 'password' => 'faux'])->assertStatus(422);
        }

        $this->postJson('/api/auth/login', ['email' => 'chef@example.test', 'password' => 'mot-de-passe-long-123'])
            ->assertStatus(429);
    }

    public function test_protected_routes_refuse_without_token_even_without_accept_header(): void
    {
        $this->get('/api/auth/me')->assertUnauthorized();

        $this->getJson('/api/auth/me')->assertUnauthorized();
        $this->postJson('/api/auth/logout')->assertUnauthorized();
    }

    public function test_me_and_logout_with_token(): void
    {
        $this->makeUser();
        $token = $this->postJson('/api/auth/login', ['email' => 'chef@example.test', 'password' => 'mot-de-passe-long-123'])
            ->json('token');

        $this->withToken($token)->getJson('/api/auth/me')->assertOk()->assertJson(['email' => 'chef@example.test']);
        $this->withToken($token)->postJson('/api/auth/logout')->assertOk();
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/auth/me')->assertUnauthorized();
    }
}
