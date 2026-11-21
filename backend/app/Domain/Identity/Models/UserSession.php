<?php

namespace App\Domain\Identity\Models;

use App\Domain\Tenant\Models\Tenant;
use Database\Factories\UserSessionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * D01 session registry and, at the same time, the framework's database session store.
 *
 * It intentionally does NOT use BelongsToTenant: the session driver writes rows with no
 * tenant context available. tenant_id is nullable and isolation is enforced by user_id.
 */
class UserSession extends Model
{
    /** @use HasFactory<UserSessionFactory> */
    use HasFactory;

    protected static function newFactory(): UserSessionFactory
    {
        return UserSessionFactory::new();
    }

    protected $table = 'user_sessions';

    /**
     * The session table has no created_at/updated_at columns: the driver only tracks
     * last_activity, so Eloquent must not try to write timestamps.
     */
    public $timestamps = false;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'tenant_id',
        'ip_address',
        'user_agent',
        'payload',
        'last_activity',
        'expires_at',
        'revoked_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_activity' => 'integer',
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
