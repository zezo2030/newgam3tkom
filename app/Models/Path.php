<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Path extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug', 'label', 'emoji',
        'brand_color_a', 'brand_color_b', 'brand_color_c',
        'title', 'intro', 'popular', 'steps', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'popular' => 'array',
            'steps' => 'array',
        ];
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class)->orderBy('sort_order');
    }
}
