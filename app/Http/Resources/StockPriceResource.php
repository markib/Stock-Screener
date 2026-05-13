<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockPriceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'stock_id' => $this->stock_id,
            'price' => $this->price,
            'open' => $this->open,
            'day_high' => $this->day_high,
            'day_low' => $this->day_low,
            'previous_close' => $this->previous_close,
            'volume' => $this->volume,
            'price_change' => $this->price_change,
            'percent_change' => $this->percent_change,
            'timestamp' => $this->timestamp?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
