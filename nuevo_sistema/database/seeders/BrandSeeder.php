<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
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

        $brands = [
            'Samsung',
            'Apple',
            'HP',
            'Dell',
            'Lenovo',
            'Motorola',
            'Xiaomi',
            'Asus',
            'Acer',
            'LG',
            'Sony',
        ];

        foreach ($brands as $brandName) {
            Brand::firstOrCreate([
                'name' => $brandName,
                'tenant_id' => $tenant->id,
            ]);
        }
    }
}
