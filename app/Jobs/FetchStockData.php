<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Stock;
use App\Services\YahooFinanceService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class FetchStockData implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(
        private readonly ?array $symbols = null
    ) {}

    public function handle(YahooFinanceService $yahooFinance): void
    {
        $symbols = $this->symbols ?? Stock::where('is_active', true)->pluck('symbol')->toArray();

        foreach ($symbols as $symbol) {
            try {
                $stock = $yahooFinance->syncStock($symbol);
                $yahooFinance->getHistoricalPrices($symbol, 30);

                Log::info("Stock data synced: {$symbol}");
            } catch (\Exception $e) {
                Log::error("Failed to sync {$symbol}: " . $e->getMessage());
            }
        }
    }

    public function failed(\Throwable $e): void
    {
        Log::error('FetchStockData job failed: ' . $e->getMessage());
    }
}
