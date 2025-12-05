<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\BelongsToTenant;
use App\Enums\ReceptionStatus;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reception extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'client_id',
        'equipment_type_id',
        'reason_id',
        'user_id',
        'reception_number',
        'description',
        'accessories',
        'estimated_cost',
        'brand_id',
        'device_model_id',
        'brand',
        'model',
        'serial_number',
        'imei',
        'password',
        'battery_status',
        'has_charger',
        'turns_on',
        'status',
        'status_changed_at',
    ];

    protected $casts = [
        'estimated_cost' => 'decimal:2',
        'has_charger' => 'boolean',
        'turns_on' => 'boolean',
        'status' => ReceptionStatus::class,
        'status_changed_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function equipmentType()
    {
        return $this->belongsTo(EquipmentType::class);
    }

    public function reason()
    {
        return $this->belongsTo(Reason::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function deviceModel()
    {
        return $this->belongsTo(DeviceModel::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }
}
