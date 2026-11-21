<?php

namespace App\Domain\Identity\Models;

use App\Domain\Authorization\Enums\PermissionArea;
use App\Domain\Authorization\Enums\PermissionScope;
use Database\Factories\PermissionFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    /** @use HasFactory<PermissionFactory> */
    use HasFactory, HasUuids;

    protected static function newFactory(): PermissionFactory
    {
        return PermissionFactory::new();
    }

    protected $fillable = [
        'key',
        'area',
        'scope',
        'description',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'area' => PermissionArea::class,
            'scope' => PermissionScope::class,
        ];
    }

    /**
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }
}
