<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use App\Models\Project;
use App\Models\Visitor;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteStatsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $today = now()->startOfDay();

        $visitsToday = Visitor::where('created_at', '>=', $today)->count();
        $visitsTotal = Visitor::count();
        $uniqueToday = Visitor::where('created_at', '>=', $today)
            ->distinct('session_id')->count('session_id');
        $unread = Contact::where('status', 'unread')->count();
        $messages = Contact::count();

        return [
            Stat::make('Visites aujourd\'hui', $visitsToday)
                ->description($visitsTotal . ' au total')
                ->descriptionIcon('heroicon-m-eye')
                ->color('info'),
            Stat::make('Visiteurs uniques (jour)', $uniqueToday)
                ->description('Sessions distinctes')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            Stat::make('Messages', $messages)
                ->description($unread . ' non lu' . ($unread > 1 ? 's' : ''))
                ->descriptionIcon('heroicon-m-envelope')
                ->color($unread > 0 ? 'warning' : 'gray'),
            Stat::make('Projets', Project::count())
                ->description('Publiés dans le portfolio')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('primary'),
        ];
    }
}
