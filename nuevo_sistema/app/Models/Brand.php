<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $fillable = [
        'name',
        'equipment_type_id',
        'tenant_id',
    ];

    public function equipmentType()
    {
        return $this->belongsTo(EquipmentType::class);
    }

    public function deviceModels()
    {
        return $this->hasMany(DeviceModel::class);
    }
}
