<?php

namespace App\Enums;

enum ReceptionStatus: string
{
    case WAITING = 'waiting';
    case IN_DIAGNOSIS = 'in_diagnosis';
    case PENDING_APPROVAL = 'pending_approval';
    case APPROVED = 'approved';
    case IN_REPAIR = 'in_repair';
    case REPAIRED = 'repaired';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::WAITING => 'En Espera',
            self::IN_DIAGNOSIS => 'En Diagnóstico',
            self::PENDING_APPROVAL => 'Pendiente Aprobación',
            self::APPROVED => 'Aprobado',
            self::IN_REPAIR => 'En Reparación',
            self::REPAIRED => 'Reparado',
            self::DELIVERED => 'Entregado',
            self::CANCELLED => 'Cancelado',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::WAITING => 'warning',
            self::IN_DIAGNOSIS => 'info',
            self::PENDING_APPROVAL => 'primary',
            self::APPROVED => 'success',
            self::IN_REPAIR => 'primary',
            self::REPAIRED => 'success',
            self::DELIVERED => 'secondary',
            self::CANCELLED => 'danger',
        };
    }
}
