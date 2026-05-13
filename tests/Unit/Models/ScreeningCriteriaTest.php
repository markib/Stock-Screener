<?php

use App\Models\ScreeningCriteria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('ScreeningCriteria Model', function () {
    it('can be created with factory', function () {
        $criteria = ScreeningCriteria::factory()->create();

        expect($criteria->id)->toBeTruthy();
        expect($criteria->name)->toBeTruthy();
    });

    it('stores criteria data as array', function () {
        $criteriaData = [
            ['field' => 'price', 'operator' => 'lt', 'value' => 300],
            ['field' => 'pe_ratio', 'operator' => 'lt', 'value' => 20],
        ];

        $criteria = ScreeningCriteria::factory()->create([
            'criteria_data' => $criteriaData,
        ]);

        expect($criteria->criteria_data)->toBeArray();
        expect($criteria->criteria_data)->toHaveCount(2);
    });

    it('has active scope', function () {
        ScreeningCriteria::factory()->count(2)->create(['is_active' => true]);
        ScreeningCriteria::factory()->create(['is_active' => false]);

        $activeCriteria = ScreeningCriteria::active()->get();

        expect($activeCriteria)->toHaveCount(2);
    });

    it('has forUser scope', function () {
        $user = User::factory()->create();
        ScreeningCriteria::factory()->count(3)->create(['user_id' => $user->id]);
        ScreeningCriteria::factory()->count(2)->create(['user_id' => null]);

        $userCriteria = ScreeningCriteria::forUser($user->id)->get();

        expect($userCriteria)->toHaveCount(3);
    });

    it('can store complex criteria structure', function () {
        $complexCriteria = [
            [
                'field' => 'price',
                'operator' => 'between',
                'value' => 50,
                'value_to' => 200,
                'group_name' => 'price_group',
            ],
            [
                'field' => 'pe_ratio',
                'operator' => 'lt',
                'value' => 25,
                'group_name' => 'valuation_group',
            ],
        ];

        $criteria = ScreeningCriteria::factory()->create([
            'name' => 'Value Stocks Strategy',
            'criteria_data' => $complexCriteria,
        ]);

        expect($criteria->criteria_data[0]['group_name'])->toBe('price_group');
        expect($criteria->criteria_data[1]['field'])->toBe('pe_ratio');
    });
});