<?php

namespace App\Filament\DeskWidgets;

use App\Models\Supplier;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Suppliers', (string) Supplier::query()->count())
                ->description('Supplierdesk records')
                ->color('primary'),
        ];
    }
}
