<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\Path;
use Illuminate\Database\Seeder;

/**
 * Parses the `dynamicRoutes` constant from index.html and upserts
 * Path / Category / Game rows. Idempotent on `slug` (Path) and `name` (Category / Game title).
 * Questions are NOT seeded here — they must be authored via the admin dashboard.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $routes = $this->parseDynamicRoutes();

        $pathOrder = 0;
        foreach ($routes as $routeKey => $routeData) {
            $path = Path::updateOrCreate(
                ['slug' => $routeKey],
                [
                    'label' => $routeData['label'] ?? $routeKey,
                    'emoji' => $routeData['mark'] ?? null,
                    'brand_color_a' => $routeData['a'] ?? null,
                    'brand_color_b' => $routeData['b'] ?? null,
                    'brand_color_c' => $routeData['c'] ?? null,
                    'title' => $routeData['title'] ?? null,
                    'intro' => $routeData['intro'] ?? null,
                    'popular' => $routeData['popular'] ?? null,
                    'steps' => $routeData['steps'] ?? null,
                    'sort_order' => $pathOrder++,
                ]
            );

            $cats = $routeData['cats'] ?? [];
            $catOrder = 0;
            foreach ($cats as $catKey => $catData) {
                // catData layout: [icon, name, color_from, color_to, badge, players_label, games[]]
                $icon = $catData[0] ?? null;
                $name = $catData[1] ?? $catKey;
                $colorFrom = $catData[2] ?? null;
                $colorTo = $catData[3] ?? null;
                $badge = $catData[4] ?? null;
                $playersLabel = $catData[5] ?? null;
                $gamesData = $catData[6] ?? [];

                $category = Category::updateOrCreate(
                    ['path_id' => $path->id, 'name' => $name],
                    [
                        'icon' => $icon,
                        'color_from' => $colorFrom,
                        'color_to' => $colorTo,
                        'badge' => $badge,
                        'players_label' => $playersLabel,
                        'sort_order' => $catOrder++,
                    ]
                );

                $gameOrder = 0;
                foreach ($gamesData as $gameEntry) {
                    // gameEntry: [title, icon, "+points"]
                    $gameTitle = $gameEntry[0] ?? 'Game';
                    $gameIcon = $gameEntry[1] ?? null;
                    $pointsStr = $gameEntry[2] ?? '+0';
                    $points = (int) ltrim($pointsStr, '+');

                    Game::updateOrCreate(
                        ['category_id' => $category->id, 'title' => $gameTitle],
                        [
                            'icon' => $gameIcon,
                            'points' => $points,
                            'type' => 'quiz',
                            'is_published' => true,
                            'sort_order' => $gameOrder++,
                        ]
                    );
                }
            }
        }
    }

    /** Extract the dynamicRoutes JSON object from index.html. */
    private function parseDynamicRoutes(): array
    {
        $indexPath = base_path('index.html');

        if (! file_exists($indexPath)) {
            $this->command?->warn('index.html not found — skipping CatalogSeeder.');

            return [];
        }

        $html = file_get_contents($indexPath);

        if (! preg_match('/const\s+dynamicRoutes\s*=\s*(\{.+?\});/s', $html, $matches)) {
            $this->command?->warn('dynamicRoutes constant not found in index.html.');

            return [];
        }

        $data = json_decode($matches[1], true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->command?->error('Failed to parse dynamicRoutes JSON: '.json_last_error_msg());

            return [];
        }

        return $data;
    }
}
