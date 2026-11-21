<?php

namespace App\Providers;

use App\Domain\Audit\AuditSink;
use App\Domain\Audit\LogAuditSink;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Tenant\Models\Tenant;
use App\Policies\TenantMembershipPolicy;
use App\Policies\TenantPolicy;
use App\Support\RequestContext;
use App\Support\TenantContext;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // One tenant context per request / per queue job (TI-01). `scoped` keeps a worker
        // from leaking the previous tenant into the next job.
        $this->app->scoped(TenantContext::class, fn (): TenantContext => new TenantContext);

        // One correlation id per request (TI-09), for the same reason.
        $this->app->scoped(RequestContext::class, fn (): RequestContext => new RequestContext);

        // Stage 0 audit persistence is a log sink; a durable store waits for D12.
        $this->app->bind(AuditSink::class, LogAuditSink::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Domain models live outside App\Models, so policy discovery cannot infer them.
        Gate::policy(Tenant::class, TenantPolicy::class);
        Gate::policy(TenantMembership::class, TenantMembershipPolicy::class);
    }
}
