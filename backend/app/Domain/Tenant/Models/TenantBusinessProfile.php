<?php

namespace App\Domain\Tenant\Models;

use App\Domain\Tenant\Concerns\BelongsToTenant;
use Database\Factories\TenantBusinessProfileFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantBusinessProfile extends Model
{
    /** @use HasFactory<TenantBusinessProfileFactory> */
    use BelongsToTenant, HasFactory, HasUuids;

    protected static function newFactory(): TenantBusinessProfileFactory
    {
        return TenantBusinessProfileFactory::new();
    }

    protected $fillable = [
        'tenant_id',
        'legal_name',
        'tax_id',
        'address_line1',
        'address_line2',
        'city',
        'province',
        'postal_code',
        'country_code',
        'contact_email',
        'contact_phone',
    ];

    /**
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
