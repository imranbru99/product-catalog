<?php

namespace App\Filament\DeskWidgets;

use App\Models\CatalogProduct;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Catalog', (string) CatalogProduct::query()->count())
                ->description('Catalog records')
                ->color('primary'),
        ];
    }
}
