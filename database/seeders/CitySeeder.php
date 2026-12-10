<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'SUMSEL')->firstOrFail();

        $cities = [
            ['code' => '16.71', 'name' => 'Kota Palembang'],
            ['code' => '16.72', 'name' => 'Kota Prabumulih'],
            ['code' => '16.73', 'name' => 'Kota Pagar Alam'],
            ['code' => '16.74', 'name' => 'Kota Lubuklinggau'],
        ];

        foreach ($cities as $city) {
            City::create([
                'province_id' => $province->id,
                'code' => $city['code'],
                'name' => $city['name'],
            ]);
        }
    }
}