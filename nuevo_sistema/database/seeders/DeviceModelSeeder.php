<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\DeviceModel;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class DeviceModelSeeder extends Seeder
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

        $models = [
            'Samsung' => ['Galaxy S20', 'Galaxy S21', 'Galaxy A52', 'Monitor 24"'],
            'Apple' => ['iPhone 11', 'iPhone 12', 'MacBook Pro', 'iPad Air'],
            'HP' => ['Pavilion 15', 'ProBook 450', 'LaserJet Pro'],
            'Dell' => ['Inspiron 15', 'Vostro 3500', 'Latitude 5420'],
            'Lenovo' => ['ThinkPad E14', 'IdeaPad 3'],
            'Motorola' => ['Moto G60', 'Moto E7'],
            'Xiaomi' => ['Redmi Note 10', 'Poco X3'],
        ];

        foreach ($models as $brandName => $modelNames) {
            $brand = Brand::where('name', $brandName)->where('tenant_id', $tenant->id)->first();
            
            if ($brand) {
                foreach ($modelNames as $modelName) {
                    DeviceModel::firstOrCreate([
                        'name' => $modelName,
                        'brand_id' => $brand->id,
                        'tenant_id' => $tenant->id,
                    ]);
                }
            }
        }
    }
}
