<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductType;
use App\Models\Tenant;

class ProductTypeSeeder extends Seeder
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
            'Servicio',
            'Repuesto',
            'Accesorio',
            'Insumo',
        ];

        foreach ($types as $type) {
            ProductType::firstOrCreate([
                'tenant_id' => $tenant->id,
                'name' => $type,
            ], [
                'description' => $type,
                'is_active' => true,
            ]);
        }
    }
}
