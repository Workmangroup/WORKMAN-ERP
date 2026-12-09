<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Données FICTIVES (TEST_A, TEST_B) : aucune société réelle n'est créée ici (OPEN-01, OPEN-02).
class CompanyIsolationTest extends TestCase
{
    use RefreshDatabase;

    private Company $companyA;
    private Company $companyB;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->companyA = Company::create(['code' => 'TEST_A', 'name' => 'Société fictive A']);
        $this->companyB = Company::create(['code' => 'TEST_B', 'name' => 'Société fictive B']);
        Site::create(['company_id' => $this->companyA->id, 'code' => 'A-01', 'name' => 'Site A1']);
        Site::create(['company_id' => $this->companyB->id, 'code' => 'B-01', 'name' => 'Site B1']);

        $this->user = User::factory()->create(['password' => 'mot-de-passe-test-123']);
        $this->user->companies()->attach($this->companyA->id); // rattaché à A seulement
    }

    private function tokenFor(User $user): string
    {
        return $user->createToken('test')->plainTextToken;
    }

    public function test_lists_only_companies_the_user_belongs_to(): void
    {
        $this->withToken($this->tokenFor($this->user))
            ->getJson('/api/companies')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.code', 'TEST_A');
    }

    public function test_user_sees_sites_of_own_company(): void
    {
        $this->withToken($this->tokenFor($this->user))
            ->getJson("/api/companies/{$this->companyA->id}/sites")
            ->assertOk()
            ->assertJsonPath('data.0.code', 'A-01');
    }

    public function test_user_is_refused_sites_of_another_company(): void
    {
        $this->withToken($this->tokenFor($this->user))
            ->getJson("/api/companies/{$this->companyB->id}/sites")
            ->assertForbidden();
    }

    public function test_unauthenticated_requests_are_refused(): void
    {
        $this->getJson('/api/companies')->assertUnauthorized();
        $this->getJson("/api/companies/{$this->companyA->id}/sites")->assertUnauthorized();
    }

    public function test_sensitive_rights_default_to_refused(): void
    {
        $pivot = $this->user->companies()->first()->pivot;

        $this->assertFalse((bool) $pivot->can_see_prices);
        $this->assertFalse((bool) $pivot->can_see_margin);
        $this->assertFalse((bool) $pivot->can_see_payroll);
        $this->assertFalse((bool) $pivot->can_see_bank);
        $this->assertFalse((bool) $pivot->can_export);
        $this->assertFalse((bool) $pivot->can_approve);
    }

    public function test_site_codes_are_unique_per_company_only(): void
    {
        Site::create(['company_id' => $this->companyB->id, 'code' => 'A-01', 'name' => 'Même code, autre société']);

        $this->assertSame(2, Site::where('code', 'A-01')->count());
    }
}
