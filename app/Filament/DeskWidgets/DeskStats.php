<?php

namespace App\Filament\DeskWidgets;

use App\Models\BizBudget;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Budget', (string) BizBudget::query()->count())
                ->description('Bizbudget records')
                ->color('primary'),
        ];
    }
}
