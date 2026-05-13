<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\AI\StockAnalysisAgent;
use App\Http\Controllers\Controller;
use App\Http\Resources\StockResource;
use App\Models\Stock;
use App\Services\YahooFinanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function __construct(
        private readonly YahooFinanceService $yahooFinance,
        private readonly StockAnalysisAgent $analyzer
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = Stock::query()->active();

        if ($sector = $request->query('sector')) {
            $query->where('sector', $sector);
        }

        if ($request->query('with_prices')) {
            $query->with('latestPrice');
        }

        $stocks = $query->orderBy('symbol')->paginate(50);

        return response()->json([
            'data' => StockResource::collection($stocks),
            'meta' => [
                'current_page' => $stocks->currentPage(),
                'last_page' => $stocks->lastPage(),
                'total' => $stocks->total(),
            ],
        ]);
    }

    public function show(string $symbol): JsonResponse
    {
        $stock = Stock::where('symbol', strtoupper($symbol))
            ->with('prices', fn ($q) => $q->latest()->limit(30))
            ->first();

        if (!$stock) {
            return response()->json(['error' => 'Stock not found'], 404);
        }

        return response()->json(['data' => new StockResource($stock)]);
    }

    public function sync(string $symbol): JsonResponse
    {
        $stock = $this->yahooFinance->syncStock($symbol);

        if (!$stock) {
            return response()->json(['error' => 'Failed to sync stock'], 500);
        }

        return response()->json([
            'message' => 'Stock synced successfully',
            'data' => new StockResource($stock),
        ]);
    }

    public function history(string $symbol, Request $request): JsonResponse
    {
        $days = (int) $request->query('days', 30);
        $prices = $this->yahooFinance->getHistoricalPrices($symbol, $days);

        if (!$prices) {
            return response()->json(['error' => 'Failed to fetch history'], 500);
        }

        return response()->json([
            'data' => $prices,
            'meta' => ['symbol' => strtoupper($symbol), 'days' => $days],
        ]);
    }

    public function analyze(string $symbol): JsonResponse
    {
        $stock = Stock::where('symbol', strtoupper($symbol))->with('latestPrice')->first();

        if (!$stock) {
            return response()->json(['error' => 'Stock not found'], 404);
        }

        $analysis = $this->analyzer->generateInsights($stock);

        return response()->json([
            'message' => 'Analysis completed',
            'data' => ['symbol' => $stock->symbol, 'analysis' => $analysis],
        ]);
    }
}
