<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\MeController;
use App\Http\Controllers\Api\V1\TenantController;
use App\Http\Controllers\Api\V1\TenantInvitationController;
use App\Http\Controllers\Api\V1\TenantMemberController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Stage 0 API surface (v1)
|--------------------------------------------------------------------------
|
| Every tenant-scoped route runs `tenant` AFTER `auth:sanctum`, so the tenant is
| resolved from the authenticated membership and never from the request body
| (TI-01). Each endpoint has an allow test and a deny test.
|
*/

Route::prefix('v1')->group(function (): void {
    Route::post('auth/register', [AuthController::class, 'register'])->name('api.auth.register');
    Route::post('auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('api.auth.login');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
        Route::get('me', MeController::class)->middleware('tenant')->name('api.me');
        Route::get('tenants', [TenantController::class, 'index'])->name('api.tenants.index');
    });

    Route::middleware(['auth:sanctum', 'tenant'])->group(function (): void {
        Route::get('tenants/{tenant}', [TenantController::class, 'show'])->name('api.tenants.show');
        Route::patch('tenants/{tenant}', [TenantController::class, 'update'])->name('api.tenants.update');

        Route::get('tenants/{tenant}/members', [TenantMemberController::class, 'index'])
            ->name('api.tenants.members.index');
        Route::patch('tenants/{tenant}/members/{membership}', [TenantMemberController::class, 'update'])
            ->name('api.tenants.members.update');
        Route::delete('tenants/{tenant}/members/{membership}', [TenantMemberController::class, 'destroy'])
            ->name('api.tenants.members.destroy');

        Route::post('tenants/{tenant}/invitations', [TenantInvitationController::class, 'store'])
            ->name('api.tenants.invitations.store');
    });
});
