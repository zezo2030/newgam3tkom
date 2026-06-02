<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'title', 'icon', 'points',
        'type', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'points' => 'integer',
        ];
    }

    /** A game is playable when published and has at least one question (FR-007 / data-model §3). */
    public static function typeOptions(): array
    {
        return [
            'quiz' => 'اختيار سريع',
            'timed' => 'تحدي وقت',
            'pvp' => 'لاعب ضد لاعب',
            'tournament' => 'بطولة',
        ];
    }

    public function getTypeLabelAttribute(): string
    {
        return self::typeOptions()[$this->type] ?? $this->type;
    }

    public function getIsPlayableAttribute(): bool
    {
        if (array_key_exists('questions_count', $this->attributes)) {
            return $this->is_published && (int) $this->attributes['questions_count'] > 0;
        }

        if ($this->relationLoaded('questions')) {
            return $this->is_published && $this->questions->isNotEmpty();
        }

        return $this->is_published && $this->questions()->exists();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('sort_order');
    }
}
