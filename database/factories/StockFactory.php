<?php

namespace Database\Factories;

use App\Models\Stock;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Stock>
 */
class StockFactory extends Factory
{
    protected $model = Stock::class;

    public function definition(): array
    {
        $sectors = ['Technology', 'Healthcare', 'Financial', 'Energy', 'Consumer'];
        $sector = $this->faker->randomElement($sectors);

        return [
            'symbol' => strtoupper($this->faker->unique()->lexify('???')),
            'name' => $this->faker->company(),
            'sector' => $sector,
            'industry' => $this->faker->word(),
            'market_cap' => $this->faker->randomFloat(2, 1e9, 3e12),
            'pe_ratio' => $this->faker->randomFloat(2, 5, 50),
            'dividend_yield' => $this->faker->randomFloat(2, 0, 8),
            'week_52_high' => $this->faker->randomFloat(2, 50, 500),
            'week_52_low' => $this->faker->randomFloat(2, 10, 200),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }

    public function withPrice(float $price): static
    {
        return $this->state(fn (array $attributes) => [
            'week_52_high' => $price * 1.2,
            'week_52_low' => $price * 0.8,
        ]);
    }

    public function lowPE(): static
    {
        return $this->state(fn (array $attributes) => ['pe_ratio' => $this->faker->randomFloat(2, 5, 15)]);
    }

    public function highPE(): static
    {
        return $this->state(fn (array $attributes) => ['pe_ratio' => $this->faker->randomFloat(2, 30, 80)]);
    }
}