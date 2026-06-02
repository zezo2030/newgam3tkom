<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'path_id', 'icon', 'name',
        'color_from', 'color_to', 'badge', 'players_label', 'sort_order',
    ];

    public function path(): BelongsTo
    {
        return $this->belongsTo(Path::class);
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class)->orderBy('sort_order');
    }
}
