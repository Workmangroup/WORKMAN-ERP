<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

// Société fictive TEST_A uniquement.
class CompanyRightsTest extends TestCase
{
    use RefreshDatabase;

    private Company $a;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->a = Company::create(['code' => 'TEST_A', 'name' => 'Société fictive A']);
        $this->user = User::factory()->create();
        $this->user->companies()->attach($this->a->id);

        Route::middleware(['api', 'auth:sanctum', 'active.company', 'company.right:can_see_prices'])
            ->get('/api/test-prices', fn () => response()->json(['ok' => true]));
    }

    public function test_right_is_refused_by_default(): void
    {
        $this->assertFalse($this->user->hasCompanyRight($this->a, 'can_see_prices'));
    }

    public function test_right_granted_on_pivot_is_recognised(): void
    {
        $this->user->companies()->updateExistingPivot($this->a->id, ['can_see_prices' => true]);

        $this->assertTrue($this->user->fresh()->hasCompanyRight($this->a, 'can_see_prices'));
        $this->assertFalse($this->user->fresh()->hasCompanyRight($this->a, 'can_see_margin'));
    }

    public function test_unknown_right_name_is_refused(): void
    {
        $this->user->companies()->updateExistingPivot($this->a->id, ['can_see_prices' => true]);

        $this->assertFalse($this->user->fresh()->hasCompanyRight($this->a, 'can_drop_everything'));
    }

    public function test_route_refuses_without_right_and_allows_with_right(): void
    {
        $token = $this->user->createToken('test')->plainTextToken;

        $this->withToken($token)->withHeader('X-Company-Id', (string) $this->a->id)
            ->getJson('/api/test-prices')->assertForbidden();

        $this->user->companies()->updateExistingPivot($this->a->id, ['can_see_prices' => true]);

        $this->app['auth']->forgetGuards();
        $this->withToken($token)->withHeader('X-Company-Id', (string) $this->a->id)
            ->getJson('/api/test-prices')->assertOk();
    }
}
