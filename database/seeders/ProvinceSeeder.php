<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $provinces = [
            'Bali',
            'DKI Jakarta',
            'Jawa Barat',
            'Jawa Tengah',
            'Jawa Timur',
            'D.I. Yogyakarta',
            'Papua Barat',
            'Sumatera Utara',
            'Nusa Tenggara Timur'
        ];

        foreach ($provinces as $province) {
            Province::create([
                'name' => $province,
                'slug' => Str::slug($province),
            ]);
        }
    }
}
