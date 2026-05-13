<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class ScreeningResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'criteria_snapshot',
        'stocks_matched',
        'total_found',
        'ai_analysis',
    ];

    protected $casts = [
        'criteria_snapshot' => 'array',
        'stocks_matched' => 'array',
        'total_found' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
