<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Path;

/**
 * Islamic green + gold palette for public-site chrome.
 */
final class IslamicPalette
{
    public const HERO_A = '#042D24';

    public const HERO_B = '#0B6B53';

    public const HERO_C = '#ffd13b';

    public const LIGHT = '#2d9f6f';

    public const DEEP = '#064a3a';

    /** @var array<int, array{0: string, 1: string}> */
    private const WORLD_PAIRS = [
        [self::HERO_A, self::HERO_B],
        [self::DEEP, self::LIGHT],
    ];

    public static function hero(): array
    {
        return ['a' => self::HERO_A, 'b' => self::HERO_B, 'c' => self::HERO_C];
    }

    /** @return array{0: string, 1: string} */
    public static function worldPair(int $index): array
    {
        $pair = self::WORLD_PAIRS[$index % count(self::WORLD_PAIRS)];

        return [$pair[0], $pair[1]];
    }

    /** @return array{0: string, 1: string} */
    public static function colorsForCategory(Path $path, Category $category): array
    {
        if (! self::usesIslamicColors($path)) {
            return [
                $category->color_from ?? self::LIGHT,
                $category->color_to ?? self::HERO_B,
            ];
        }

        if ($path->relationLoaded('categories')) {
            $index = $path->categories->values()->search(
                fn (Category $c) => $c->id === $category->id
            );
        } else {
            $index = Category::query()
                ->where('path_id', $path->id)
                ->orderBy('sort_order')
                ->pluck('id')
                ->search($category->id);
        }

        return self::worldPair($index !== false ? (int) $index : 0);
    }

    public static function usesIslamicColors(Path $path): bool
    {
        return in_array($path->slug, ['games', 'challenges'], true);
    }
}
