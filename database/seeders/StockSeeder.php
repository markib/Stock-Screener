<?php

namespace Database\Seeders;

use App\Models\Stock;
use App\Models\StockPrice;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        $stocks = [
            ['symbol' => 'AAPL', 'name' => 'Apple Inc.', 'sector' => 'Technology', 'industry' => 'Consumer Electronics', 'market_cap' => 3200000000000, 'pe_ratio' => 28.5, 'dividend_yield' => 0.52, 'week_52_high' => 199.62, 'week_52_low' => 124.17],
            ['symbol' => 'MSFT', 'name' => 'Microsoft Corporation', 'sector' => 'Technology', 'industry' => 'Software', 'market_cap' => 2900000000000, 'pe_ratio' => 35.2, 'dividend_yield' => 0.74, 'week_52_high' => 420.82, 'week_52_low' => 275.37],
            ['symbol' => 'GOOGL', 'name' => 'Alphabet Inc.', 'sector' => 'Technology', 'industry' => 'Internet Services', 'market_cap' => 2100000000000, 'pe_ratio' => 25.8, 'dividend_yield' => 0.0, 'week_52_high' => 191.75, 'week_52_low' => 115.83],
            ['symbol' => 'AMZN', 'name' => 'Amazon.com Inc.', 'sector' => 'Consumer Cyclical', 'industry' => 'E-Commerce', 'market_cap' => 1800000000000, 'pe_ratio' => 42.1, 'dividend_yield' => 0.0, 'week_52_high' => 201.20, 'week_52_low' => 118.35],
            ['symbol' => 'NVDA', 'name' => 'NVIDIA Corporation', 'sector' => 'Technology', 'industry' => 'Semiconductors', 'market_cap' => 2500000000000, 'pe_ratio' => 65.3, 'dividend_yield' => 0.03, 'week_52_high' => 152.89, 'week_52_low' => 47.32],
            ['symbol' => 'TSLA', 'name' => 'Tesla Inc.', 'sector' => 'Consumer Cyclical', 'industry' => 'Auto Manufacturers', 'market_cap' => 750000000000, 'pe_ratio' => 72.5, 'dividend_yield' => 0.0, 'week_52_high' => 299.29, 'week_52_low' => 138.80],
            ['symbol' => 'META', 'name' => 'Meta Platforms Inc.', 'sector' => 'Technology', 'industry' => 'Internet Services', 'market_cap' => 1300000000000, 'pe_ratio' => 32.4, 'dividend_yield' => 0.0, 'week_52_high' => 542.81, 'week_52_low' => 274.38],
            ['symbol' => 'JPM', 'name' => 'JPMorgan Chase & Co.', 'sector' => 'Financial', 'industry' => 'Banks', 'market_cap' => 620000000000, 'pe_ratio' => 12.1, 'dividend_yield' => 2.35, 'week_52_high' => 200.94, 'week_52_low' => 135.19],
            ['symbol' => 'V', 'name' => 'Visa Inc.', 'sector' => 'Financial', 'industry' => 'Credit Services', 'market_cap' => 580000000000, 'pe_ratio' => 30.5, 'dividend_yield' => 0.75, 'week_52_high' => 290.96, 'week_52_low' => 227.68],
            ['symbol' => 'JNJ', 'name' => 'Johnson & Johnson', 'sector' => 'Healthcare', 'industry' => 'Drug Manufacturers', 'market_cap' => 390000000000, 'pe_ratio' => 15.2, 'dividend_yield' => 3.02, 'week_52_high' => 175.97, 'week_52_low' => 143.13],
            ['symbol' => 'WMT', 'name' => 'Walmart Inc.', 'sector' => 'Consumer Defensive', 'industry' => 'Discount Stores', 'market_cap' => 540000000000, 'pe_ratio' => 28.9, 'dividend_yield' => 1.35, 'week_52_high' => 165.23, 'week_52_low' => 137.14],
            ['symbol' => 'PG', 'name' => 'Procter & Gamble Co.', 'sector' => 'Consumer Defensive', 'industry' => 'Consumer Goods', 'market_cap' => 390000000000, 'pe_ratio' => 26.7, 'dividend_yield' => 2.45, 'week_52_high' => 171.03, 'week_52_low' => 141.45],
            ['symbol' => 'XOM', 'name' => 'Exxon Mobil Corporation', 'sector' => 'Energy', 'industry' => 'Oil & Gas', 'market_cap' => 480000000000, 'pe_ratio' => 11.8, 'dividend_yield' => 3.52, 'week_52_high' => 123.75, 'week_52_low' => 95.77],
            ['symbol' => 'DIS', 'name' => 'The Walt Disney Company', 'sector' => 'Communication Services', 'industry' => 'Entertainment', 'market_cap' => 190000000000, 'pe_ratio' => 78.2, 'dividend_yield' => 0.0, 'week_52_high' => 123.74, 'week_52_low' => 78.73],
            ['symbol' => 'NFLX', 'name' => 'Netflix Inc.', 'sector' => 'Communication Services', 'industry' => 'Entertainment', 'market_cap' => 280000000000, 'pe_ratio' => 45.6, 'dividend_yield' => 0.0, 'week_52_high' => 639.00, 'week_52_low' => 344.73],
        ];

        foreach ($stocks as $data) {
            $stock = Stock::create(array_merge($data, ['is_active' => true]));

            StockPrice::create([
                'stock_id' => $stock->id,
                'date' => now()->toDateString(),
                'price' => rand(50, 500) + (rand(0, 99) / 100),
                'volume' => rand(1000000, 50000000),
                'open' => rand(50, 500) + (rand(0, 99) / 100),
                'high' => rand(50, 500) + (rand(0, 99) / 100),
                'low' => rand(50, 500) + (rand(0, 99) / 100),
                'close' => rand(50, 500) + (rand(0, 99) / 100),
            ]);
        }
    }
}