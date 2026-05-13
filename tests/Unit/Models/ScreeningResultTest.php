<?php

use App\Models\ScreeningResult;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('ScreeningResult Model', function () {
    it('can be created with factory', function () {
        $result = ScreeningResult::factory()->create();

        expect($result->id)->toBeTruthy();
        expect($result->name)->toBeTruthy();
    });

    it('stores criteria snapshot as array', function () {
        $criteria = [
            ['field' => 'pe_ratio', 'operator' => 'lt', 'value' => 20],
        ];

        $result = ScreeningResult::factory()->create([
            'criteria_snapshot' => $criteria,
        ]);

        expect($result->criteria_snapshot)->toBeArray();
        expect($result->criteria_snapshot[0]['field'])->toBe('pe_ratio');
    });

    it('stores stocks matched as array', function () {
        $stocksMatched = [
            ['id' => 1, 'symbol' => 'JPM', 'name' => 'JPMorgan Chase'],
            ['id' => 2, 'symbol' => 'JNJ', 'name' => 'Johnson & Johnson'],
        ];

        $result = ScreeningResult::factory()->create([
            'stocks_matched' => $stocksMatched,
            'total_found' => 2,
        ]);

        expect($result->stocks_matched)->toHaveCount(2);
        expect($result->total_found)->toBe(2);
    });

    it('casts total_found as integer', function () {
        $result = ScreeningResult::factory()->create(['total_found' => 15]);

        expect($result->total_found)->toBe(15);
    });

    it('belongs to user', function () {
        $user = User::factory()->create();
        $result = ScreeningResult::factory()->create(['user_id' => $user->id]);

        expect($result->user->id)->toBe($user->id);
    });

    it('can be created without user', function () {
        $result = ScreeningResult::factory()->create(['user_id' => null]);

        expect($result->user)->toBeNull();
    });

    it('has forUser scope', function () {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        ScreeningResult::factory()->count(3)->create(['user_id' => $user1->id]);
        ScreeningResult::factory()->count(2)->create(['user_id' => $user2->id]);

        $user1Results = ScreeningResult::forUser($user1->id)->get();

        expect($user1Results)->toHaveCount(3);
    });
});