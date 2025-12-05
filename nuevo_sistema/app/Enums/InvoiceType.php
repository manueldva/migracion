<?php

namespace App\Enums;

enum InvoiceType: string
{
    case A = 'A';
    case B = 'B';
    case C = 'C';
    case INTERNAL = 'X'; // Comprobante interno

    public function label(): string
    {
        return match($this) {
            self::A => 'Factura A',
            self::B => 'Factura B',
            self::C => 'Factura C',
            self::INTERNAL => 'Comprobante Interno',
        };
    }
}
