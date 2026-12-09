<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_api_health_responds_ok(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJson(['status' => 'ok', 'app' => 'stid-order-flow-api']);
    }

    public function test_no_web_route_is_registered(): void
    {
        $this->get('/')->assertNotFound();
    }
}
