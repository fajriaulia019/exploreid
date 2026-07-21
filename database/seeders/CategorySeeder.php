<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Pantai',
                'description' => 'Destinasi wisata keindahan pesisir pantai dan laut Indonesia.'
            ],
            [
                'name' => 'Gunung',
                'description' => 'Destinasi wisata pendakian dan panorama pegunungan.'
            ],
            [
                'name' => 'Air Terjun',
                'description' => 'Destinasi wisata air terjun alami dengan suasana sejuk.'
            ],
            [
                'name' => 'Sejarah',
                'description' => 'Destinasi peninggalan sejarah, cagar budaya, museum, dan candi.'
            ],
            [
                'name' => 'Kuliner',
                'description' => 'Destinasi wisata mencicipi ragam cita rasa kuliner khas nusantara.'
            ],
            [
                'name' => 'Alam',
                'description' => 'Destinasi wisata alam seperti hutan, danau, taman nasional, dan gua.'
            ],
            [
                'name' => 'Religi',
                'description' => 'Destinasi tempat ibadah bersejarah dan ziarah keagamaan.'
            ]
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
            ]);
        }
    }
}
