<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'Ayam',
                'description' => 'Produk olahan berbahan dasar ayam seperti nugget, sosis, dan fillet ayam beku.',
            ],
            [
                'name'        => 'Seafood',
                'description' => 'Produk hasil laut beku seperti udang, cumi, ikan, dan kerang.',
            ],
            [
                'name'        => 'Sayuran',
                'description' => 'Sayuran segar yang dibekukan untuk menjaga kesegaran dan nutrisi.',
            ],
            [
                'name'        => 'Olahan Daging',
                'description' => 'Produk olahan berbahan dasar daging sapi dan babi seperti bakso, sosis, dan burger.',
            ],
            [
                'name'        => 'Siap Saji',
                'description' => 'Makanan beku siap saji yang tinggal dipanaskan atau digoreng, seperti dimsum dan gyoza.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
