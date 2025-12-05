<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $fillable = [
        'name',
        'business_name',
        'tax_id',
        'address',
        'city',
        'phone',
        'mobile_phone',
        'email',
        'come_id',
        'notes',
        'tenant_id',
    ];

    public function come()
    {
        return $this->belongsTo(Come::class);
    }

    public function receptions()
    {
        return $this->hasMany(Reception::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
