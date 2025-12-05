<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\SoftDeletes;

class DeviceModel extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'device_models';

    protected $fillable = [
        'name',
        'brand_id',
        'tenant_id',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
