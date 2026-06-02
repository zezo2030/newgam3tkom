<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CatalogSeeder::class,    // Phase 3 — parses index.html dynamicRoutes
            ZonePathsSeeder::class,  // games/challenges/science/tests → 2-zone layout
            IslamicStarterQuestionsSeeder::class,
            AdminUserSeeder::class,  // Phase 8 — creates the first admin account
        ]);
    }
}
