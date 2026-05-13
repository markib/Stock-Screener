<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Stock;
use App\Models\StockPrice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class YahooFinanceService
{
    private const BASE_URL = 'https://query1.finance.yahoo.com/v8/finance';

    public function getQuote(string $symbol): ?array
    {
        try {
            $response = Http::timeout(10)->get(self::BASE_URL . "/chart/{$symbol}");

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::error("Yahoo Finance error for {$symbol}: " . $e->getMessage());
        }

        return null;
    }

    public function fetchStockInfo(string $symbol): ?array
    {
        try {
            $response = Http::timeout(10)
                ->get("https://query2.finance.yahoo.com/v1/finance/search", [
                    'q' => $symbol,
                    'quotesCount' => 1,
                ]);

            if ($response->successful()) {
                $results = $response->json('quotes');
                return $results[0] ?? null;
            }
        } catch (\Exception $e) {
            Log::error("Yahoo Finance search error for {$symbol}: " . $e->getMessage());
        }

        return null;
    }

    public function fetchQuote(string $symbol): ?array
    {
        try {
            $response = Http::timeout(10)->get(self::BASE_URL . "/quote/{$symbol}");

            if ($response->successful()) {
                $result = $response->json('quoteResponse.result');
                return $result[0] ?? null;
            }
        } catch (\Exception $e) {
            Log::error("Yahoo Finance quote error for {$symbol}: " . $e->getMessage());
        }

        return null;
    }

    public function syncStock(string $symbol): ?Stock
    {
        $symbol = strtoupper($symbol);
        $chartData = $this->getChartData($symbol);
        $quoteData = $this->getQuoteData($symbol);

        if (!$chartData || !isset($chartData['meta'])) {
            return null;
        }

        $meta = $chartData['meta'];
        $quote = $quoteData['quoteResponse']['result'][0] ?? [];

        $stock = Stock::updateOrCreate(
            ['symbol' => $symbol],
            [
                'name' => $meta['shortName'] ?? $meta['longName'] ?? $symbol,
                'sector' => $quote['sector'] ?? $meta['sector'] ?? null,
                'industry' => $quote['industry'] ?? $meta['industry'] ?? null,
                'market_cap' => $quote['marketCap'] ?? $meta['marketCap'] ?? null,
                'pe_ratio' => $quote['trailingPE'] ?? $meta['trailingPE'] ?? null,
                'dividend_yield' => isset($quote['dividendYield']) && $quote['dividendYield'] > 0 ? $quote['dividendYield'] * 100 : null,
                'week_52_high' => $quote['fiftyTwoWeekHigh'] ?? $meta['fiftyTwoWeekHigh'] ?? null,
                'week_52_low' => $quote['fiftyTwoWeekLow'] ?? $meta['fiftyTwoWeekLow'] ?? null,
                'is_active' => true,
            ]
        );

        // Update latest price
        if (isset($meta['regularMarketPrice']) && $meta['regularMarketPrice'] > 0) {
            StockPrice::updateOrCreate(
                [
                    'stock_id' => $stock->id,
                    'timestamp' => now(),
                ],
                [
                    'price' => $meta['regularMarketPrice'],
                    'open' => $meta['regularMarketOpen'] ?? null,
                    'day_high' => $meta['regularMarketDayHigh'] ?? null,
                    'day_low' => $meta['regularMarketDayLow'] ?? null,
                    'previous_close' => $meta['chartPreviousClose'] ?? $meta['previousClose'] ?? null,
                    'volume' => $meta['regularMarketVolume'] ?? 0,
                ]
            );
        }

        // Save historical prices
        if (isset($chartData['timestamp']) && isset($chartData['indicators']['quote'][0])) {
            $timestamps = $chartData['timestamp'];
            $quotes = $chartData['indicators']['quote'][0];

            foreach ($timestamps as $index => $timestamp) {
                $closePrice = $quotes['close'][$index] ?? null;
                StockPrice::updateOrCreate(
                    [
                        'stock_id' => $stock->id,
                        'timestamp' => \Carbon\Carbon::createFromTimestamp($timestamp),
                    ],
                    [
                        'price' => $closePrice,
                        'open' => $quotes['open'][$index] ?? null,
                        'day_high' => $quotes['high'][$index] ?? null,
                        'day_low' => $quotes['low'][$index] ?? null,
                        'close' => $closePrice,
                        'volume' => $quotes['volume'][$index] ?? 0,
                    ]
                );
            }
        }

        return $stock;
    }

    private function getChartData(string $symbol): ?array
    {
        try {
            $response = Http::timeout(10)->get(self::BASE_URL . "/chart/{$symbol}", [
                'interval' => '1d',
                'range' => '1mo',
            ]);

            if ($response->successful()) {
                return $response->json('chart.result.0');
            }
        } catch (\Exception $e) {
            Log::error("Yahoo Finance chart error for {$symbol}: " . $e->getMessage());
        }

        return null;
    }

    private function getQuoteData(string $symbol): ?array
    {
        try {
            $response = Http::timeout(10)->get(self::BASE_URL . "/quote/{$symbol}");

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::error("Yahoo Finance quote error for {$symbol}: " . $e->getMessage());
        }

        return null;
    }

    public function getHistoricalPrices(string $symbol, int $days = 30): ?array
    {
        $stock = Stock::where('symbol', strtoupper($symbol))->first();

        if (!$stock) {
            return null;
        }

        $end = now();
        $start = $end->copy()->subDays($days);

        try {
            $response = Http::timeout(10)->get(self::BASE_URL . "/chart/{$symbol}", [
                'period1' => $start->timestamp,
                'period2' => $end->timestamp,
                'interval' => '1d',
            ]);

            if ($response->successful()) {
                $data = $response->json('chart.result.0');
                return $this->parseHistoricalData($stock, $data);
            }
        } catch (\Exception $e) {
            Log::error("Historical prices error for {$symbol}: " . $e->getMessage());
        }

        return null;
    }

    private function parseHistoricalData(Stock $stock, array $data): array
    {
        $timestamps = $data['timestamp'] ?? [];
        $quotes = $data['indicators']['quote'][0] ?? [];

        $prices = [];

        foreach ($timestamps as $index => $timestamp) {
            $prices[] = StockPrice::updateOrCreate(
                [
                    'stock_id' => $stock->id,
                    'timestamp' => \Carbon\Carbon::createFromTimestamp($timestamp),
                ],
                [
                    'open' => $quotes['open'][$index] ?? null,
                    'day_high' => $quotes['high'][$index] ?? null,
                    'day_low' => $quotes['low'][$index] ?? null,
                    'close' => $quotes['close'][$index] ?? null,
                    'volume' => $quotes['volume'][$index] ?? 0,
                ]
            );
        }

        return $prices;
    }
}
