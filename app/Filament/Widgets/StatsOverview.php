<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Airdrop;
use App\Models\Wallet;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $userId = auth()->id();
        
        $totalAirdrops = Airdrop::where('user_id', $userId)->count();
        $activeAirdrops = Airdrop::where('user_id', $userId)->where('status', 'active')->count();
        $completedAirdrops = Airdrop::where('user_id', $userId)->where('status', 'completed')->count();
        $totalWallets = Wallet::where('user_id', $userId)->count();
        
        $expectedRewards = Airdrop::where('user_id', $userId)
            ->where('status', 'active')
            ->whereNotNull('expected_reward')
            ->sum('expected_reward');

        return [
            Stat::make('Total Airdrops', $totalAirdrops)
                ->description('All tracked airdrops')
                ->descriptionIcon('heroicon-o-gift')
                ->color('primary'),
                
            Stat::make('Active Airdrops', $activeAirdrops)
                ->description('Currently participating')
                ->descriptionIcon('heroicon-o-play')
                ->color('success'),
                
            Stat::make('Completed Airdrops', $completedAirdrops)
                ->description('Successfully completed')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('info'),
                
            Stat::make('Total Wallets', $totalWallets)
                ->description('Connected wallets')
                ->descriptionIcon('heroicon-o-wallet')
                ->color('warning'),
        ];
    }
}
