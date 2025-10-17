<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true), // 3 kelimelik ürün adı
            'sku' => $this->faker->unique()->ean8(), // Benzersiz ürün kodu
            'stock' => $this->faker->numberBetween(50, 500), // 50 ile 500 arası stok
            'unit_price' => $this->faker->randomFloat(2, 10, 100), // 10-100 arası birim fiyat
            'selling_price' => $this->faker->randomFloat(2, 100, 500), // 100-500 arası satış fiyatı
        ];
    }
}
