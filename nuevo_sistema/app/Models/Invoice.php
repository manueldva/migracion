<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\BelongsToTenant;
use App\Enums\InvoiceType;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'client_id',
        'invoiceable_type',
        'invoiceable_id',
        'invoice_type',
        'invoice_number',
        'invoice_date',
        'client_name',
        'client_tax_id',
        'client_address',
        'subtotal',
        'tax_amount',
        'total',
        'status',
        'notes',
    ];

    protected $casts = [
        'invoice_type' => InvoiceType::class,
        'invoice_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function invoiceable()
    {
        return $this->morphTo();
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
