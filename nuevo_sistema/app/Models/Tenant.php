<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    protected $fillable = [
        'id',
        'name',
        'slug',
        'business_name',
        'tax_id',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'phone',
        'email',
        'logo_path',
        'primary_color',
        'secondary_color',
        'plan_id',
        'subscription_status',
        'trial_ends_at',
        'subscription_starts_at',
        'subscription_ends_at',
        'max_users',
        'max_storage_mb',
        'features_override',
        'is_active',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
        'features_override' => 'array',
        'trial_ends_at' => 'datetime',
        'subscription_starts_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'name',
            'slug',
            'business_name',
            'tax_id',
            'address',
            'city',
            'state',
            'country',
            'postal_code',
            'phone',
            'email',
            'logo_path',
            'primary_color',
            'secondary_color',
            'plan_id',
            'subscription_status',
            'trial_ends_at',
            'subscription_starts_at',
            'subscription_ends_at',
            'max_users',
            'max_storage_mb',
            'features_override',
            'is_active',
        ];
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
