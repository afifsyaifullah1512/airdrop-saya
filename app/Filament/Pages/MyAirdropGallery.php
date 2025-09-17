<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Airdrop;

class MyAirdropGallery extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-gift';
    
    protected static ?string $navigationLabel = 'Airdrop Gallery';
    
    protected static ?int $navigationSort = 30;

    protected static string $view = 'filament.pages.my-airdrop-gallery';

    public function getAirdrops()
    {
        return Airdrop::orderBy('created_at', 'desc')->get();
    }
    
    public function getStatusColor($status)
    {
        return match($status) {
            'active' => 'green',
            'completed' => 'blue', 
            'upcoming' => 'yellow',
            'cancelled' => 'red',
            default => 'gray'
        };
    }
    
    public function getStatusIcon($status)
    {
        return match($status) {
            'active' => 'heroicon-o-play-circle',
            'completed' => 'heroicon-o-check-circle',
            'upcoming' => 'heroicon-o-clock',
            'cancelled' => 'heroicon-o-x-circle',
            default => 'heroicon-o-question-mark-circle'
        };
    }
}
