<?php

use App\Models\Stock;
use App\Models\StockPrice;
use App\Services\StockScreenerService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('StockScreenerService', function () {
    beforeEach(function () {
        $this->screener = new StockScreenerService();

        $this->stock1 = Stock::factory()->create([
            'symbol' => 'AAPL',
            'name' => 'Apple Inc.',
            'sector' => 'Technology',
            'pe_ratio' => 28.5,
            'is_active' => true,
        ]);

        $this->stock2 = Stock::factory()->create([
            'symbol' => 'JPM',
            'name' => 'JPMorgan Chase',
            'sector' => 'Financial',
            'pe_ratio' => 10.8,
            'is_active' => true,
        ]);

        $this->stock3 = Stock::factory()->create([
            'symbol' => 'JNJ',
            'name' => 'Johnson & Johnson',
            'sector' => 'Healthcare',
            'pe_ratio' => 15.4,
            'is_active' => true,
        ]);

        StockPrice::factory()->forStock($this->stock1)->withPrice(300.50)->forToday()->create();
        StockPrice::factory()->forStock($this->stock2)->withPrice(220.55)->forToday()->create();
        StockPrice::factory()->forStock($this->stock3)->withPrice(229.45)->forToday()->create();
    });

    describe('applyCriteria', function () {
        it('filters stocks by pe_ratio less than', function () {
            $criteria = [['field' => 'pe_ratio', 'operator' => 'lt', 'value' => 20]];
            $results = $this->screener->applyCriteria($criteria);

            expect($results)->toHaveCount(2);
            expect($results->pluck('symbol')->toArray())->toContain('JPM', 'JNJ');
        });

        it('filters stocks by pe_ratio greater than', function () {
            $criteria = [['field' => 'pe_ratio', 'operator' => 'gt', 'value' => 25]];
            $results = $this->screener->applyCriteria($criteria);

            expect($results)->toHaveCount(1);
            expect($results->first()->symbol)->toBe('AAPL');
        });

        it('filters stocks by price less than', function () {
            $criteria = [['field' => 'price', 'operator' => 'lt', 'value' => 225]];
            $results = $this->screener->applyCriteria($criteria);

            expect($results)->toHaveCount(1);
            expect($results->first()->symbol)->toBe('JPM'); // JPM: $220.55
        });

        it('filters stocks by price greater than', function () {
            $criteria = [['field' => 'price', 'operator' => 'gt', 'value' => 250]];
            $results = $this->screener->applyCriteria($criteria);

            expect($results)->toHaveCount(1);
            expect($results->first()->symbol)->toBe('AAPL'); // AAPL: $300.50
        });

        it('applies multiple criteria with AND logic', function () {
            $criteria = [
                ['field' => 'pe_ratio', 'operator' => 'lt', 'value' => 20],
                ['field' => 'price', 'operator' => 'gt', 'value' => 220],
            ];
            $results = $this->screener->applyCriteria($criteria);

            expect($results)->toHaveCount(2);
        });

        it('returns all active stocks when no criteria provided', function () {
            $criteria = [];
            $results = $this->screener->applyCriteria($criteria);

            expect($results)->toHaveCount(3);
        });

        it('excludes inactive stocks', function () {
            $this->stock1->update(['is_active' => false]);

            $criteria = [];
            $results = $this->screener->applyCriteria($criteria);

            expect($results)->toHaveCount(2);
        });

        it('filters stocks by sector', function () {
            $criteria = [['field' => 'sector', 'operator' => 'eq', 'value' => 'Technology']];
            $results = $this->screener->applyCriteria($criteria);

            expect($results)->toHaveCount(1);
            expect($results->first()->symbol)->toBe('AAPL');
        });

        it('handles between operator for price range', function () {
            $criteria = [
                ['field' => 'price', 'operator' => 'between', 'value' => 220, 'value_to' => 230],
            ];
            $results = $this->screener->applyCriteria($criteria);

            expect($results)->toHaveCount(2);
            expect($results->pluck('symbol')->toArray())->toContain('JPM', 'JNJ');
        });
    });

    describe('screen', function () {
        it('creates screening result with matched stocks', function () {
            $criteria = [['field' => 'pe_ratio', 'operator' => 'lt', 'value' => 20]];

            $result = $this->screener->screen($criteria);

            expect($result)->toBeTruthy();
            expect($result->id)->toBeTruthy();
            expect($result->criteria_snapshot)->toBeArray();
            expect($result->total_found)->toBe(2);
            expect($result->stocks_matched)->toHaveCount(2);
        });

        it('creates screening result with user_id', function () {
            $user = \App\Models\User::factory()->create();
            $criteria = [['field' => 'pe_ratio', 'operator' => 'lt', 'value' => 20]];

            $result = $this->screener->screen($criteria, $user->id);

            expect($result->user_id)->toBe($user->id);
        });

        it('stores criteria snapshot in result', function () {
            $criteria = [
                ['field' => 'pe_ratio', 'operator' => 'lt', 'value' => 20],
                ['field' => 'price', 'operator' => 'gt', 'value' => 100],
            ];

            $result = $this->screener->screen($criteria);

            expect($result->criteria_snapshot)->toHaveCount(2);
            expect($result->criteria_snapshot[0]['field'])->toBe('pe_ratio');
        });

        it('stores stock details in stocks_matched', function () {
            $criteria = [['field' => 'pe_ratio', 'operator' => 'lt', 'value' => 20]];

            $result = $this->screener->screen($criteria);

            $matched = collect($result->stocks_matched);
            expect($matched->pluck('symbol')->toArray())->toContain('JPM', 'JNJ');
        });
    });
});