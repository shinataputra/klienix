<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'code' => 'tunggu',
                'name' => 'Paket Tunggu',
                'description' => 'Scope dasar, prioritas normal.',
                'min_points' => 0,
                'max_points' => 4,
                'price' => 250000,
            ],
            [
                'code' => 'harian',
                'name' => 'Paket Harian',
                'description' => 'Scope menengah, pengerjaan prioritas harian.',
                'min_points' => 5,
                'max_points' => 8,
                'price' => 500000,
            ],
            [
                'code' => 'profesional',
                'name' => 'Paket Profesional',
                'description' => 'Scope kompleks, prioritas tinggi.',
                'min_points' => 9,
                'max_points' => null,
                'price' => 900000,
            ],
        ];

        foreach ($items as $item) {
            Package::updateOrCreate(['code' => $item['code']], $item);
        }
    }
}
