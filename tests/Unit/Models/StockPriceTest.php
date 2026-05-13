<?php

use App\Models\Stock;
use App\Models\StockPrice;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('StockPrice Model', function () {
    it('can be created with factory', function () {
        $price = StockPrice::factory()->create();

        expect($price->id)->toBeTruthy();
        expect($price->price)->toBeTruthy();
    });

    it('belongs to stock', function () {
        $stock = Stock::factory()->create();
        $price = StockPrice::factory()->forStock($stock)->create();

        expect($price->stock->id)->toBe($stock->id);
    });

    it('casts numeric fields correctly', function () {
        $stock = Stock::factory()->create();
        $price = StockPrice::factory()->forStock($stock)->create([
            'price' => 150.25,
            'volume' => 10000000,
        ]);

        expect((float) $price->price)->toBe(150.25);
        expect($price->volume)->toBe(10000000);
    });

    it('casts timestamp as datetime', function () {
        $stock = Stock::factory()->create();
        $timestamp = now()->subDays(5);
        $price = StockPrice::factory()->forStock($stock)->create(['timestamp' => $timestamp]);

        expect($price->timestamp)->toBeInstanceOf(\Carbon\Carbon::class);
    });

    it('has forDate scope', function () {
        $stock = Stock::factory()->create();

        StockPrice::factory()->forStock($stock)->create(['timestamp' => now()->subDays(5)]);
        StockPrice::factory()->forStock($stock)->create(['timestamp' => now()]);

        $todayPrices = StockPrice::forDate(now()->format('Y-m-d'))->get();

        expect($todayPrices)->toHaveCount(1);
    });

    it('can create price with specific values', function () {
        $stock = Stock::factory()->create();
        $price = StockPrice::factory()->forStock($stock)->withPrice(299.99)->create();

        expect((float) $price->price)->toBe(299.99);
        expect((float) $price->day_high)->toBeGreaterThan($price->price);
        expect((float) $price->day_low)->toBeLessThan($price->price);
    });
});