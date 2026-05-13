<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class StockPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_id',
        'price',
        'open',
        'day_high',
        'day_low',
        'previous_close',
        'volume',
        'price_change',
        'percent_change',
        'timestamp',
    ];

    protected $casts = [
        'price' => 'decimal:4',
        'open' => 'decimal:4',
        'day_high' => 'decimal:4',
        'day_low' => 'decimal:4',
        'previous_close' => 'decimal:4',
        'volume' => 'integer',
        'price_change' => 'decimal:4',
        'percent_change' => 'decimal:4',
        'timestamp' => 'datetime',
    ];

    public function stock(): BelongsTo
    {
        return $this->belongsTo(Stock::class);
    }

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('timestamp', $date);
    }
}
