<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditRecorder;
use App\Domain\Identity\Actions\RegisterTenantOwner;
use App\Domain\Identity\Enums\UserStatus;
use App\Domain\Identity\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\TenantResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

final class AuthController extends Controller
{
    public function register(RegisterRequest $request, RegisterTenantOwner $register, AuditRecorder $audit): JsonResponse
    {
        /** @var array{name: string, email: string, password: string, tenant_name: string} $data */
        $data = $request->validated();

        [$user, $tenant] = $register->handle(
            $data['name'],
            $data['email'],
            $data['password'],
            $data['tenant_name'],
        );

        $audit->log('auth.registered', ['email' => $user->email], 'user', $user->getKey(), $user);

        return response()->json([
            'data' => [
                'user' => new UserResource($user),
                'tenant' => new TenantResource($tenant),
                'token' => $user->createToken('api')->plainTextToken,
            ],
        ], Response::HTTP_CREATED);
    }

    public function login(LoginRequest $request, AuditRecorder $audit): JsonResponse
    {
        /** @var array{email: string, password: string} $data */
        $data = $request->validated();

        $user = User::query()->where('email', $data['email'])->first();

        if ($user === null || ! Hash::check($data['password'], $user->password)) {
            // Same message for unknown user and wrong password: no account enumeration.
            throw ValidationException::withMessages([
                'email' => ['These credentials do not match our records.'],
            ]);
        }

        if ($user->status !== UserStatus::Active) {
            throw ValidationException::withMessages([
                'email' => ['This account is not active.'],
            ]);
        }

        $user->forceFill(['last_login_at' => now()])->save();

        $audit->log('auth.login', ['email' => $user->email], 'user', $user->getKey(), $user);

        return response()->json([
            'data' => [
                'user' => new UserResource($user),
                'token' => $user->createToken('api')->plainTextToken,
            ],
        ]);
    }

    public function logout(Request $request, AuditRecorder $audit): Response
    {
        $user = $request->user();

        $token = $user?->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        if ($user !== null) {
            $audit->log('auth.logout', [], 'user', (string) $user->getKey(), $user);
        }

        return response()->noContent();
    }
}
