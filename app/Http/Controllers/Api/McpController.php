<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Models\ScreeningCriteria;
use App\Models\Stock;
use App\Services\StockScreenerService;
use App\Services\YahooFinanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class McpController
{
    public function __construct(
        private readonly StockScreenerService $screener,
        private readonly YahooFinanceService $yahooFinance
    ) {}

    public function tools(): JsonResponse
    {
        return response()->json([
            'tools' => [
                [
                    'name' => 'stock_screener',
                    'description' => 'Screen stocks based on financial criteria',
                    'input_schema' => [
                        'type' => 'object',
                        'properties' => [
                            'criteria' => [
                                'type' => 'array',
                                'description' => 'Array of screening criteria',
                                'items' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'field' => ['type' => 'string', 'enum' => ['market_cap', 'pe_ratio', 'dividend_yield', 'price', 'volume']],
                                        'operator' => ['type' => 'string', 'enum' => ['gt', 'gte', 'lt', 'lte', 'eq', 'neq', 'between']],
                                        'value' => ['type' => 'number'],
                                        'value_to' => ['type' => 'number'],
                                    ],
                                ],
                            ],
                        ],
                        'required' => ['criteria'],
                    ],
                ],
                [
                    'name' => 'get_stock_info',
                    'description' => 'Get detailed information about a stock',
                    'input_schema' => [
                        'type' => 'object',
                        'properties' => [
                            'symbol' => ['type' => 'string', 'description' => 'Stock ticker symbol'],
                        ],
                        'required' => ['symbol'],
                    ],
                ],
                [
                    'name' => 'list_stocks',
                    'description' => 'List all tracked stocks with optional filters',
                    'input_schema' => [
                        'type' => 'object',
                        'properties' => [
                            'sector' => ['type' => 'string'],
                            'limit' => ['type' => 'integer', 'default' => 50],
                        ],
                    ],
                ],
                [
                    'name' => 'sync_stock',
                    'description' => 'Sync stock data from Yahoo Finance',
                    'input_schema' => [
                        'type' => 'object',
                        'properties' => [
                            'symbol' => ['type' => 'string', 'description' => 'Stock ticker symbol'],
                        ],
                        'required' => ['symbol'],
                    ],
                ],
            ],
        ]);
    }

    public function execute(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'arguments' => 'required|array',
        ]);

        $name = $validated['name'];
        $args = $validated['arguments'];

        $result = match ($name) {
            'stock_screener' => $this->runScreening($args),
            'get_stock_info' => $this->getStockInfo($args),
            'list_stocks' => $this->listStocks($args),
            'sync_stock' => $this->syncStock($args),
            default => null,
        };

        if ($result === null) {
            return response()->json(['error' => 'Unknown tool: ' . $name], 400);
        }

        return response()->json(['result' => $result]);
    }

    private function runScreening(array $args): array
    {
        $result = $this->screener->screen($args['criteria'] ?? []);
        return [
            'id' => $result->id,
            'total_found' => $result->total_found,
            'stocks' => $result->stocks_matched,
        ];
    }

    private function getStockInfo(array $args): array
    {
        $stock = Stock::where('symbol', strtoupper($args['symbol']))->with('latestPrice')->first();

        if (!$stock) {
            return ['error' => 'Stock not found'];
        }

        return [
            'symbol' => $stock->symbol,
            'name' => $stock->name,
            'sector' => $stock->sector,
            'industry' => $stock->industry,
            'market_cap' => $stock->market_cap,
            'pe_ratio' => $stock->pe_ratio,
            'dividend_yield' => $stock->dividend_yield,
            'price' => $stock->latestPrice?->price,
            'volume' => $stock->latestPrice?->volume,
        ];
    }

    private function listStocks(array $args): array
    {
        $query = Stock::query()->active();

        if (!empty($args['sector'])) {
            $query->where('sector', $args['sector']);
        }

        $stocks = $query->with('latestPrice')
            ->limit($args['limit'] ?? 50)
            ->get();

        return $stocks->map(fn ($s) => [
            'symbol' => $s->symbol,
            'name' => $s->name,
            'sector' => $s->sector,
            'market_cap' => $s->market_cap,
        ])->toArray();
    }

    private function syncStock(array $args): array
    {
        $stock = $this->yahooFinance->syncStock($args['symbol']);

        if (!$stock) {
            return ['error' => 'Failed to sync stock'];
        }

        return [
            'symbol' => $stock->symbol,
            'name' => $stock->name,
            'sector' => $stock->sector,
            'synced' => true,
        ];
    }
}
