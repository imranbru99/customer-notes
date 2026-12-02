<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Notes', (string) ClientNote::query()->count())
                ->description('Clientnote records')
                ->color('primary'),
        ];
    }
}
