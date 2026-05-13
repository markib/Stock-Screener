<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ScreeningResult;
use App\Models\Stock;
use App\Models\StockPrice;
use Illuminate\Support\Collection;

class StockScreenerService
{
    public function screen(array $criteria, ?int $userId = null): ScreeningResult
    {
        $stocks = $this->applyCriteria($criteria);

        $snapshot = collect($criteria)->map(fn ($c) => [
            'field' => $c['field'] ?? null,
            'operator' => $c['operator'] ?? null,
            'value' => $c['value'] ?? null,
        ])->toArray();

        return ScreeningResult::create([
            'user_id' => $userId,
            'name' => 'Screening ' . now()->format('Y-m-d H:i'),
            'criteria_snapshot' => $snapshot,
            'stocks_matched' => $stocks->map(fn ($s) => [
                'id' => $s->id,
                'symbol' => $s->symbol,
                'name' => $s->name,
                'sector' => $s->sector,
                'market_cap' => $s->market_cap,
            ])->toArray(),
            'total_found' => $stocks->count(),
        ]);
    }

    public function applyCriteria(array $criteria): Collection
    {
        $query = Stock::query()->active()->with('latestPrice');

        $groups = collect($criteria)->groupBy('group_name', 'default');

        foreach ($groups as $groupCriteria) {
            $query->where(function ($q) use ($groupCriteria) {
                foreach ($groupCriteria as $index => $criterion) {
                    $field = $criterion['field'] ?? null;
                    $operator = $criterion['operator'] ?? 'gt';
                    $value = $criterion['value'] ?? 0;
                    $valueTo = $criterion['value_to'] ?? null;

                    if ($field === 'price') {
                        $stockIds = $this->getStockIdsFromPriceCriteria('price', $operator, $value, $valueTo);
                        $q->whereIn('id', $stockIds);
                    } elseif ($field === 'volume') {
                        $stockIds = $this->getStockIdsFromPriceCriteria('volume', $operator, $value, $valueTo);
                        $q->whereIn('id', $stockIds);
                    } elseif ($field !== null) {
                        $dbOperator = $this->mapOperator($operator);
                        $q->where($field, $dbOperator, $value);
                    }
                }
            });
        }

        return $query->get();
    }

    private function getStockIdsFromPriceCriteria(string $field, string $operator, float $value, ?float $valueTo = null): array
    {
        $priceField = $field === 'price' ? 'price' : 'volume';

        // Use latest price per stock via subquery
        $latestSubquery = StockPrice::query()
            ->select('stock_id')
            ->whereRaw('id = (SELECT MAX(id) FROM stock_prices sp2 WHERE sp2.stock_id = stock_prices.stock_id)')
            ->when($field === 'price', fn ($q) => $q->whereNotNull('price'))
            ->when($field === 'volume', fn ($q) => $q->whereNotNull('volume'));

        if ($operator === 'between' && $valueTo !== null) {
            $latestSubquery->whereBetween($priceField, [$value, $valueTo]);
        } else {
            $latestSubquery->where($priceField, $this->mapOperator($operator), $value);
        }

        return $latestSubquery->pluck('stock_id')->toArray();
    }

    private function mapOperator(string $operator): string
    {
        return match ($operator) {
            'gt' => '>',
            'gte' => '>=',
            'lt' => '<',
            'lte' => '<=',
            'eq' => '=',
            'neq' => '!=',
            default => '>',
        };
    }
}
