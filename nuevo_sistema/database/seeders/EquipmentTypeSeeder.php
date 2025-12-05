<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EquipmentType;
use App\Models\Tenant;

class EquipmentTypeSeeder extends Seeder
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

        $types = [
            'PC',
            'Notebook',
            'Impresora',
            'Monitor',
            'Tablet',
            'Celular',
            'Otro',
        ];

        foreach ($types as $type) {
            EquipmentType::firstOrCreate([
                'tenant_id' => $tenant->id,
                'name' => $type,
            ], [
                'description' => 'Tipo de equipo ' . $type,
                'is_active' => true,
            ]);
        }
    }
}
