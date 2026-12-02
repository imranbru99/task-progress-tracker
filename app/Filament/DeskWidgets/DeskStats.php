<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProgressTask;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Progress', (string) ProgressTask::query()->count())
                ->description('Percentask records')
                ->color('primary'),
        ];
    }
}
