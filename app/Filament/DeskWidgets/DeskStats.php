<?php

namespace App\Filament\DeskWidgets;

use App\Models\HealthNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Health', (string) HealthNote::query()->count())
                ->description('Bodyline records')
                ->color('primary'),
        ];
    }
}
