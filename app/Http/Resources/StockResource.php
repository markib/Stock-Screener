<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'symbol' => $this->symbol,
            'name' => $this->name,
            'sector' => $this->sector,
            'industry' => $this->industry,
            'market_cap' => $this->market_cap,
            'pe_ratio' => $this->pe_ratio,
            'dividend_yield' => $this->dividend_yield,
            'week_52_high' => $this->week_52_high,
            'week_52_low' => $this->week_52_low,
            'is_active' => $this->is_active,
            'latest_price' => $this->whenLoaded('latestPrice', fn () => new StockPriceResource($this->latestPrice)),
            'prices' => StockPriceResource::collection($this->whenLoaded('prices')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
