<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class WelcomeBannerWidget extends Widget
{
    protected static string $view = 'filament.widgets.welcome-banner';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = -10;

    public function getGreeting(): string
    {
        $hour = now()->hour;

        return match (true) {
            $hour < 12 => 'صباح الخير',
            $hour < 17 => 'مساء الخير',
            default => 'مساء الخير',
        };
    }

    public function getUserName(): string
    {
        return Auth::user()?->name ?? 'مدير';
    }
}
