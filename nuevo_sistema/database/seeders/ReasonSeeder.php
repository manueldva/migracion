<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reason;
use App\Models\Tenant;

class ReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenant = Tenant::first();

        if (!$tenant) {
            return;
        }

        $reasons = [
            'Mantenimiento',
            'Reparación',
            'Instalación',
            'Diagnóstico',
            'Garantía',
        ];

        foreach ($reasons as $reason) {
            Reason::firstOrCreate([
                'tenant_id' => $tenant->id,
                'name' => $reason,
            ], [
                'description' => $reason,
                'is_active' => true,
            ]);
        }
    }
}
