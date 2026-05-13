<?php

use App\Models\Stock;
use App\Models\StockPrice;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('Stock Model', function () {
    it('can be created with factory', function () {
        $stock = Stock::factory()->create();

        expect($stock->id)->toBeTruthy();
        expect($stock->symbol)->toBeTruthy();
        expect($stock->name)->toBeTruthy();
    });

    it('has correct fillable attributes', function () {
        $stock = Stock::factory()->create([
            'symbol' => 'TEST',
            'name' => 'Test Company',
            'sector' => 'Technology',
            'pe_ratio' => 25.5,
            'dividend_yield' => 2.5,
        ]);

        expect($stock->symbol)->toBe('TEST');
        expect($stock->name)->toBe('Test Company');
        expect($stock->sector)->toBe('Technology');
        expect((float) $stock->pe_ratio)->toBe(25.5);
        expect((float) $stock->dividend_yield)->toBe(2.5);
    });

    it('has active scope', function () {
        Stock::factory()->count(3)->create(['is_active' => true]);
        Stock::factory()->count(2)->inactive()->create();

        $activeStocks = Stock::active()->get();

        expect($activeStocks)->toHaveCount(3);
    });

    it('has bySector scope', function () {
        Stock::factory()->create(['sector' => 'Technology']);
        Stock::factory()->create(['sector' => 'Technology']);
        Stock::factory()->create(['sector' => 'Healthcare']);

        $techStocks = Stock::bySector('Technology')->get();

        expect($techStocks)->toHaveCount(2);
    });

    it('has prices relationship', function () {
        $stock = Stock::factory()->create();
        StockPrice::factory()->count(3)->forStock($stock)->create();

        expect($stock->prices)->toHaveCount(3);
    });

    it('has latestPrice relationship', function () {
        $stock = Stock::factory()->create();

        StockPrice::factory()->forStock($stock)->create(['price' => 100, 'timestamp' => now()->subDay()]);
        StockPrice::factory()->forStock($stock)->create(['price' => 150, 'timestamp' => now()]);

        expect((float) $stock->latestPrice->price)->toBe(150.0);
    });

    it('can mark stock as inactive', function () {
        $stock = Stock::factory()->create(['is_active' => true]);

        $stock->update(['is_active' => false]);

        expect(Stock::active()->get())->toHaveCount(0);
    });
});