<?php

namespace App\Filament\DeskWidgets;

use App\Models\QuickTask;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Snap', (string) QuickTask::query()->count())
                ->description('Snaplist records')
                ->color('primary'),
        ];
    }
}
