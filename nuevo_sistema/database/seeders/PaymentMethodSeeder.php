<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;
use App\Models\Tenant;

class PaymentMethodSeeder extends Seeder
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

        $methods = [
            ['name' => 'Efectivo', 'code' => 'CASH'],
            ['name' => 'Tarjeta de Crédito', 'code' => 'CC'],
            ['name' => 'Tarjeta de Débito', 'code' => 'DC'],
            ['name' => 'Transferencia', 'code' => 'TRANSFER'],
            ['name' => 'Cheque', 'code' => 'CHECK'],
        ];

        foreach ($methods as $method) {
            PaymentMethod::firstOrCreate([
                'tenant_id' => $tenant->id,
                'name' => $method['name'],
            ], [
                'code' => $method['code'],
                'is_active' => true,
            ]);
        }
    }
}
