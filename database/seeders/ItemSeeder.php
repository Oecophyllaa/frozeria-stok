<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Distribution:
     *  - 4  items: stock = 0       (out of stock)
     *  - 9  items: stock 1–19      (low stock)
     *  - 7  items: stock >= 20     (normal)
     * Total: 20 items
     */
    public function run(): void
    {
        $categories = Category::all();

        // 4 items — out of stock (stok = 0)
        Item::factory()
            ->count(4)
            ->outOfStock()
            ->sequence(fn($seq) => [
                'category_id' => $categories[$seq->index % $categories->count()]->id,
            ])
            ->create();

        // 9 items — low stock (stok 1–19)
        Item::factory()
            ->count(9)
            ->lowStock()
            ->sequence(fn($seq) => [
                'category_id' => $categories[$seq->index % $categories->count()]->id,
            ])
            ->create();

        // 7 items — normal stock (stok >= 20)
        Item::factory()
            ->count(7)
            ->sequence(fn($seq) => [
                'category_id' => $categories[$seq->index % $categories->count()]->id,
            ])
            ->create();
    }
}
