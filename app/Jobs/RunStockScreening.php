<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\ScreeningCriteria;
use App\Models\ScreeningResult;
use App\Services\StockScreenerService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class RunStockScreening implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(
        private readonly ?int $userId = null,
        private readonly ?string $name = null
    ) {}

    public function handle(StockScreenerService $screener): void
    {
        $criteria = ScreeningCriteria::active()
            ->when($this->userId, fn ($q) => $q->forUser($this->userId))
            ->get()
            ->toArray();

        if (empty($criteria)) {
            Log::info('No active criteria found for screening');
            return;
        }

        $result = $screener->screen($criteria, $this->userId);

        Log::info("Stock screening completed: {$result->id} - {$result->total_found} matches");
    }

    public function failed(\Throwable $e): void
    {
        Log::error('RunStockScreening job failed: ' . $e->getMessage());
    }
}
