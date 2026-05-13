<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'symbol',
        'name',
        'sector',
        'industry',
        'market_cap',
        'pe_ratio',
        'dividend_yield',
        'week_52_high',
        'week_52_low',
        'is_active',
    ];

    protected $casts = [
        'market_cap' => 'decimal:2',
        'pe_ratio' => 'decimal:2',
        'dividend_yield' => 'decimal:4',
        'week_52_high' => 'decimal:2',
        'week_52_low' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function prices(): HasMany
    {
        return $this->hasMany(StockPrice::class);
    }

    public function latestPrice()
    {
        return $this->hasOne(StockPrice::class)->latestOfMany();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBySector($query, string $sector)
    {
        return $query->where('sector', $sector);
    }
}
