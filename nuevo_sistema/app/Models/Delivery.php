<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\SoftDeletes;

class Delivery extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'reception_id',
        'user_id',
        'delivered_at',
        'work_performed',
        'observations',
        'service_cost',
        'parts_cost',
        'discount',
        'total',
        'is_repaired',
        'warranty_days',
    ];

    protected $casts = [
        'delivered_at' => 'datetime',
        'service_cost' => 'decimal:2',
        'parts_cost' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'is_repaired' => 'boolean',
    ];

    public function reception()
    {
        return $this->belongsTo(Reception::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function invoice()
    {
        return $this->morphOne(Invoice::class, 'invoiceable');
    }

    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }
}
