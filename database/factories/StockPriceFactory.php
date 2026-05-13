<?php

namespace Database\Factories;

use App\Models\Stock;
use App\Models\StockPrice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockPrice>
 */
class StockPriceFactory extends Factory
{
    protected $model = StockPrice::class;

    public function definition(): array
    {
        $price = $this->faker->randomFloat(2, 10, 500);

        return [
            'stock_id' => Stock::factory(),
            'price' => $price,
            'open' => $price * $this->faker->randomFloat(4, 0.98, 1.02),
            'day_high' => $price * $this->faker->randomFloat(4, 1.0, 1.05),
            'day_low' => $price * $this->faker->randomFloat(4, 0.95, 1.0),
            'previous_close' => $price * $this->faker->randomFloat(4, 0.97, 1.03),
            'volume' => $this->faker->numberBetween(1000000, 50000000),
            'price_change' => $this->faker->randomFloat(4, -10, 10),
            'percent_change' => $this->faker->randomFloat(2, -5, 5),
            'timestamp' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function forStock(Stock $stock): static
    {
        return $this->state(fn (array $attributes) => ['stock_id' => $stock->id]);
    }

    public function withPrice(float $price): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => $price,
            'open' => $price * 1.01,
            'day_high' => $price * 1.03,
            'day_low' => $price * 0.98,
            'previous_close' => $price * 0.99,
        ]);
    }

    public function forToday(): static
    {
        return $this->state(fn (array $attributes) => ['timestamp' => now()]);
    }
}