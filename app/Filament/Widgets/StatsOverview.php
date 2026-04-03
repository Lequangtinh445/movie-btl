<?php

namespace App\Filament\Widgets;

use App\Models\Movie;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('All registered accounts')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            Stat::make('Featured Movies', Movie::where('is_featured', true)->count())
                ->description('Active featured movies')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning'),
            Stat::make('Total Local Movies', Movie::count())
                ->description('Bookmarked from API')
                ->descriptionIcon('heroicon-m-film')
                ->color('primary'),
        ];
    }
}
