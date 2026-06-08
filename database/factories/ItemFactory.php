<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Nama makanan beku Indonesia yang realistis
        $frozenFoods = [
            'Ayam Nugget Crispy',
            'Ayam Goreng Saus Bawang',
            'Chicken Karage Bumbu Kari',
            'Ayam Katsu',
            'Ceker Ayam Pedas',
            'Sosis Sapi Jumbo',
            'Bakso Sapi Premium',
            'Daging Burger Sapi',
            'Kornet Sapi Kaleng',
            'Beef Steak Bumbu Lada Hitam',
            'Udang Kupas Beku',
            'Cumi-Cumi Goreng Tepung',
            'Ikan Dori Fillet',
            'Ikan Kakap Fillet',
            'Udang Tempura',
            'Kepiting Soka',
            'Kerang Hijau',
            'Lobster Mini',
            'Bayam Beku',
            'Brokoli Beku',
            'Edamame Rebus',
            'Jagung Manis Beku',
            'Kentang Goreng Beku',
            'Wortel Potong Beku',
            'Siomay Babi',
            'Bakpao Daging',
            'Dimsum Udang',
            'Gyoza Ayam',
            'Risoles Sayuran',
            'Lumpia Sayuran',
            'Martabak Mini Daging',
            'Pizza Frozen Keju',
        ];

        return [
            'category_id' => Category::inRandomOrder()->first()?->id ?? 1,
            'name'        => $this->faker->unique()->randomElement($frozenFoods),
            'description' => $this->faker->optional(0.7)->sentence(10),
            'stock'       => $this->faker->numberBetween(20, 200),
            'unit'        => $this->faker->randomElement(['pcs', 'kg', 'pack', 'box']),
            'price'       => $this->faker->numberBetween(10000, 150000),
            'image'       => null,
        ];
    }

    /** State: out of stock (stok = 0). */
    public function outOfStock(): static
    {
        return $this->state(fn() => ['stock' => 0]);
    }

    /** State: low stock (stok 1–19). */
    public function lowStock(): static
    {
        return $this->state(fn() => ['stock' => $this->faker->numberBetween(1, 19)]);
    }
}
