<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition()
    {
        $name = $this->faker->words(3, true);
        return [
            'name' => $name,
            'description' => $this->faker->sentence(12),
            'price' => $this->faker->randomFloat(2, 1, 500),
            'sku' => strtoupper(Str::random(8)),
            'category' => $this->faker->randomElement(['electronics','books','clothing','home']),
            'stock' => $this->faker->numberBetween(0, 200),
        ];
    }
}
