<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use App\Filament\Widgets\RecentActivity;
use App\Filament\Widgets\AktivitasTerbaru;
use App\Filament\Widgets\DataAkademik;
use App\Filament\Widgets\DataAnalytic;
class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Beranda';

    protected static ?string $pluralModelLabel = 'Beranda';
    
    protected function getHeaderWidgets(): array
    {
        return [
            AccountWidget::class,
            FilamentInfoWidget::class,
            RecentActivity::class,
        ];
    }
    
    public function getHeaderWidgetsColumns(): int | array
    {
        return [
            'sm' => 1,
            'md' => 1,
            'lg' => 2,
            'xl' => 2,
            '2xl' => 2,
        ];
    }
    
    public function getWidgets(): array
    {
        return [
            AktivitasTerbaru::class,
            DataAnalytic::class,
        ];
    }

    protected function getWidgetsColumns(): int | array
{
    return 1;
}

    
    public function getFooterWidgets(): array
    {
        return [];
    }
}
