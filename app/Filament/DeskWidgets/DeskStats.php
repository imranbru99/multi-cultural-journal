<?php

namespace App\Filament\DeskWidgets;

use App\Models\CultureEntry;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Ethic', (string) CultureEntry::query()->count())
                ->description('Multi-Cultural Journal records')
                ->color('primary'),
        ];
    }
}
