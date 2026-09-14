<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * /up is what Fly's health check hits and what the deploy pipeline verifies
 * after every release, so it must keep working. It genuinely probes the
 * database and a Redis round-trip rather than blindly returning 200, which is
 * the only reason it is worth asserting on.
 */
class HealthEndpointTest extends TestCase
{
    use DatabaseTransactions;

    public function test_health_endpoint_reports_ok(): void
    {
        $response = $this->get('/up');

        $response->assertOk();
        $response->assertJson([
            'status' => 'ok',
            'checks' => [
                'database' => 'ok',
                'redis' => 'ok',
            ],
        ]);
    }
}
