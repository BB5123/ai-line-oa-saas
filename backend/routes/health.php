<?php

use App\Http\Controllers\HealthController;
use App\Http\Controllers\MetricsController;
use Illuminate\Support\Facades\Route;

/*
| Stage 0 operational endpoints. Deliberately outside /api/v1: they are infrastructure
| surfaces, not customer API, and must stay reachable when the API is degraded.
*/

Route::get('/health/live', [HealthController::class, 'live'])->name('health.live');
Route::get('/health/ready', [HealthController::class, 'ready'])->name('health.ready');
Route::get('/metrics', MetricsController::class)->name('metrics');
