<?php

namespace Database\Factories;

use App\Models\ScreeningResult;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScreeningResult>
 */
class ScreeningResultFactory extends Factory
{
    protected $model = ScreeningResult::class;

    public function definition(): array
    {
        return [
            'user_id' => null,
            'name' => 'Screening ' . $this->faker->dateTime()->format('Y-m-d H:i'),
            'criteria_snapshot' => [
                ['field' => 'pe_ratio', 'operator' => 'lt', 'value' => 20],
            ],
            'stocks_matched' => [],
            'total_found' => 0,
            'ai_analysis' => null,
        ];
    }

    public function withMatches(array $matches): static
    {
        return $this->state(fn (array $attributes) => [
            'stocks_matched' => $matches,
            'total_found' => count($matches),
        ]);
    }

    public function withCriteria(array $criteria): static
    {
        return $this->state(fn (array $attributes) => [
            'criteria_snapshot' => $criteria,
        ]);
    }
}