<?php

namespace App\Http\Controllers;

use App\Domain\Authorization\AuthorizationService;
use App\Domain\Authorization\PermissionRegistry;
use App\Domain\Identity\Models\Permission;
use App\Domain\Identity\Models\Role;
use App\Domain\Tenant\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

/**
 * Minimal Prometheus-style metrics.
 *
 * Aggregates only: no tenant identifiers, no customer content (TI-09). Access is limited to a
 * local environment or a platform key, so operational counters are not a public surface.
 */
final class MetricsController extends Controller
{
    public function __invoke(Request $request, AuthorizationService $authorization): SymfonyResponse
    {
        $allowed = app()->environment('local', 'testing')
            || ($request->user() !== null
                && $authorization->canPlatform($request->user(), PermissionRegistry::PLATFORM_AUDIT_VIEW));

        abort_unless($allowed, Response::HTTP_FORBIDDEN, 'Metrics are not available.');

        $lines = [
            '# HELP ailineoa_up Always 1 while the API is serving.',
            '# TYPE ailineoa_up gauge',
            'ailineoa_up 1',
            '# HELP ailineoa_dependency_up Dependency readiness (1 = up).',
            '# TYPE ailineoa_dependency_up gauge',
            'ailineoa_dependency_up{dependency="database"} '.($this->databaseUp() ? 1 : 0),
            'ailineoa_dependency_up{dependency="redis"} '.($this->redisUp() ? 1 : 0),
            '# HELP ailineoa_tenants_total Number of tenants.',
            '# TYPE ailineoa_tenants_total gauge',
            'ailineoa_tenants_total '.Tenant::query()->count(),
            '# HELP ailineoa_roles_total Number of system roles (PB-1.0: 9).',
            '# TYPE ailineoa_roles_total gauge',
            'ailineoa_roles_total '.Role::query()->count(),
            '# HELP ailineoa_permissions_total Number of registered permissions (PB-1.0: 57).',
            '# TYPE ailineoa_permissions_total gauge',
            'ailineoa_permissions_total '.Permission::query()->count(),
        ];

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; version=0.0.4; charset=utf-8',
        ]);
    }

    private function databaseUp(): bool
    {
        try {
            DB::select('select 1');

            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    private function redisUp(): bool
    {
        try {
            Redis::connection()->ping();

            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
