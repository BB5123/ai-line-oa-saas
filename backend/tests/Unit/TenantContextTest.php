<?php

namespace Tests\Unit;

use App\Domain\Tenant\Models\Tenant;
use App\Exceptions\MissingTenantContext;
use App\Support\TenantContext;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * TenantContext holds the server-resolved tenant for the current request (TI-01).
 */
final class TenantContextTest extends TestCase
{
    private function context(): TenantContext
    {
        return new TenantContext;
    }

    #[Test]
    public function it_starts_empty(): void
    {
        $context = $this->context();

        $this->assertFalse($context->has());
        $this->assertNull($context->id());
        $this->assertNull($context->tenant());
    }

    #[Test]
    public function require_throws_when_no_context_is_set(): void
    {
        $this->expectException(MissingTenantContext::class);

        $this->context()->require();
    }

    #[Test]
    public function it_holds_and_forgets_a_tenant(): void
    {
        $context = $this->context();
        $tenant = new Tenant;
        $tenant->forceFill(['id' => '018f0000-0000-7000-8000-000000000001']);

        $context->set($tenant);

        $this->assertTrue($context->has());
        $this->assertSame('018f0000-0000-7000-8000-000000000001', $context->id());
        $this->assertSame($tenant, $context->require());

        $context->forget();

        $this->assertFalse($context->has());
    }

    #[Test]
    public function run_restores_the_previous_context(): void
    {
        $context = $this->context();

        $outer = new Tenant;
        $outer->forceFill(['id' => '018f0000-0000-7000-8000-00000000000a']);
        $context->set($outer);

        $observed = $context->run('018f0000-0000-7000-8000-00000000000b', fn (): ?string => $context->id());

        $this->assertSame('018f0000-0000-7000-8000-00000000000b', $observed);
        $this->assertSame('018f0000-0000-7000-8000-00000000000a', $context->id());
    }

    #[Test]
    public function run_restores_the_previous_context_even_when_the_callback_throws(): void
    {
        $context = $this->context();

        $outer = new Tenant;
        $outer->forceFill(['id' => '018f0000-0000-7000-8000-00000000000c']);
        $context->set($outer);

        try {
            $context->run('018f0000-0000-7000-8000-00000000000d', function (): void {
                throw new \RuntimeException('boom');
            });
        } catch (\RuntimeException) {
            // expected
        }

        $this->assertSame('018f0000-0000-7000-8000-00000000000c', $context->id());
    }
}
