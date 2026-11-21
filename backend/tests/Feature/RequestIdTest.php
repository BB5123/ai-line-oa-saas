<?php

namespace Tests\Feature;

use App\Support\RequestContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Every response carries a correlation id, and an inbound id is only trusted when well formed.
 */
final class RequestIdTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function a_missing_request_id_is_generated_and_echoed(): void
    {
        $requestId = $this->getJson('/up')->headers->get('X-Request-ID');

        $this->assertIsString($requestId);
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9._-]{8,64}$/', $requestId);
    }

    #[Test]
    public function a_well_formed_inbound_request_id_is_honoured(): void
    {
        $this->getJson('/up', ['X-Request-ID' => 'trace-abc-123456'])
            ->assertHeader('X-Request-ID', 'trace-abc-123456');
    }

    #[Test]
    public function a_malformed_inbound_request_id_is_replaced(): void
    {
        $requestId = $this->getJson('/up', ['X-Request-ID' => 'evil value with spaces'])->headers->get('X-Request-ID');

        $this->assertIsString($requestId);
        $this->assertNotSame('evil value with spaces', $requestId);
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9._-]{8,64}$/', $requestId);
    }

    #[Test]
    public function the_echoed_id_matches_the_one_used_downstream(): void
    {
        $requestId = $this->getJson('/up')->headers->get('X-Request-ID');

        $this->assertSame($requestId, app(RequestContext::class)->id());
    }
}
