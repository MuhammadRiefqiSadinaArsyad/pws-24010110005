<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districtsByCity = [
            '16.71' => [
                ['code' => '16.71.01', 'name' => 'Ilir Barat II'],
                ['code' => '16.71.02', 'name' => 'Seberang Ulu I'],
            ],
            '16.72' => [
                ['code' => '16.72.01', 'name' => 'Prabumulih Barat'],
                ['code' => '16.72.02', 'name' => 'Prabumulih Timur'],
            ],
            '16.73' => [
                ['code' => '16.73.01', 'name' => 'Pagar Alam Utara'],
                ['code' => '16.73.02', 'name' => 'Pagar Alam Selatan'],
            ],
            '16.74' => [
                ['code' => '16.74.01', 'name' => 'Lubuklinggau Timur I'],
                ['code' => '16.74.02', 'name' => 'Lubuklinggau Barat I'],
            ],
        ];

        foreach ($districtsByCity as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $district) {
                District::create([
                    'city_id' => $city->id,
                    'code' => $district['code'],
                    'name' => $district['name'],
                ]);
            }
        }
    }
}