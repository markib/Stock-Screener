<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScreeningResultResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'criteria_snapshot' => $this->criteria_snapshot,
            'stocks_matched' => $this->stocks_matched,
            'total_found' => $this->total_found,
            'ai_analysis' => $this->when($this->ai_analysis, $this->ai_analysis),
            'created_at' => $this->created_at?->toIso8601String(),
            'user' => $this->whenLoaded('user'),
        ];
    }
}
