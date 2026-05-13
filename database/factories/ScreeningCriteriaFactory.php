<?php

namespace Database\Factories;

use App\Models\ScreeningCriteria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScreeningCriteria>
 */
class ScreeningCriteriaFactory extends Factory
{
    protected $model = ScreeningCriteria::class;

    public function definition(): array
    {
        return [
            'user_id' => null,
            'name' => $this->faker->sentence(3),
            'criteria_data' => [
                [
                    'field' => $this->faker->randomElement(['price', 'pe_ratio', 'volume', 'market_cap']),
                    'operator' => 'lt',
                    'value' => $this->faker->randomNumber(3),
                ],
            ],
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }

    public function lowPE(): static
    {
        return $this->state(fn () => [
            'criteria_data' => [['field' => 'pe_ratio', 'operator' => 'lt', 'value' => 20]],
        ]);
    }

    public function withCriteria(array $criteria): static
    {
        return $this->state(fn () => ['criteria_data' => $criteria]);
    }
}