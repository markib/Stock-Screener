<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class ScreeningCriteria extends Model
{
    use HasFactory;

    protected $table = 'screening_criteria';

    protected $fillable = [
        'user_id',
        'name',
        'is_active',
        'criteria_data',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'criteria_data' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
