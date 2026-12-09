<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Sociétés fictives TEST_A / TEST_B uniquement.
class ActiveCompanyTest extends TestCase
{
    use RefreshDatabase;

    private Company $a;
    private Company $b;
    private User $user;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->a = Company::create(['code' => 'TEST_A', 'name' => 'Société fictive A']);
        $this->b = Company::create(['code' => 'TEST_B', 'name' => 'Société fictive B']);
        Site::create(['company_id' => $this->a->id, 'code' => 'A-01', 'name' => 'Site A1']);
        Site::create(['company_id' => $this->b->id, 'code' => 'B-01', 'name' => 'Site B1']);

        $this->user = User::factory()->create();
        $this->user->companies()->attach($this->a->id);
        $this->token = $this->user->createToken('test')->plainTextToken;
    }

    public function test_missing_company_header_is_refused(): void
    {
        $this->withToken($this->token)->getJson('/api/active-company/sites')->assertStatus(400);
    }

    public function test_non_numeric_company_header_is_refused(): void
    {
        $this->withToken($this->token)->withHeader('X-Company-Id', "{$this->a->id} OR 1=1")
            ->getJson('/api/active-company/sites')->assertStatus(400);
    }

    public function test_company_not_attached_is_refused(): void
    {
        $this->withToken($this->token)->withHeader('X-Company-Id', (string) $this->b->id)
            ->getJson('/api/active-company/sites')->assertForbidden();
    }

    public function test_attached_company_returns_its_sites_only(): void
    {
        $this->withToken($this->token)->withHeader('X-Company-Id', (string) $this->a->id)
            ->getJson('/api/active-company/sites')
            ->assertOk()
            ->assertJsonPath('company.code', 'TEST_A')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.code', 'A-01');
    }
}
