<?php

namespace App\Enums;

enum PaymentMethodType: string
{
    case CASH = 'cash';
    case DEBIT_CARD = 'debit_card';
    case CREDIT_CARD = 'credit_card';
    case TRANSFER = 'transfer';
    case MERCADOPAGO = 'mercadopago';
    case OTHER = 'other';

    public function label(): string
    {
        return match($this) {
            self::CASH => 'Efectivo',
            self::DEBIT_CARD => 'Tarjeta Débito',
            self::CREDIT_CARD => 'Tarjeta Crédito',
            self::TRANSFER => 'Transferencia',
            self::MERCADOPAGO => 'Mercado Pago',
            self::OTHER => 'Otro',
        };
    }
}
