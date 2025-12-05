<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\BelongsToTenant;

class CashMovement extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'cash_register_id',
        'type',
        'amount',
        'concept',
        'payment_method_code',
        'movementable_type',
        'movementable_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function cashRegister()
    {
        return $this->belongsTo(CashRegister::class);
    }

    public function movementable()
    {
        return $this->morphTo();
    }
}
