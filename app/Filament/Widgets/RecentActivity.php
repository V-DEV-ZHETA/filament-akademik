<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use EightyNine\FilamentAdvancedWidget\AdvancedStatsOverviewWidget as BaseWidget;
use EightyNine\FilamentAdvancedWidget\AdvancedStatsOverviewWidget\Stat;

class RecentActivity extends BaseWidget
{
    protected function getStats(): array
    {
        $totalUsers = User::count();
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalKelas = Kelas::count();

        // Calculate dynamic progress based on realistic targets
        $userProgress = min(100, ($totalUsers / 200) * 100); // Target: 100 users
        $siswaProgress = min(100, ($totalSiswa / 200) * 100); // Target: 200 siswa
        $guruProgress = min(100, ($totalGuru / 20) * 100); // Target: 50 guru
        $kelasProgress = min(100, ($totalKelas / 15) * 100); // Target: 20 kelas

        return [
            Stat::make('TOTAL USER', $totalUsers)
                ->icon('heroicon-o-user')
                ->progress($userProgress)
                ->backgroundColor('white')
                ->chartColor('success')
                ->iconPosition('end')
                ->descriptionIcon('heroicon-o-chevron-up', 'before')
                ->descriptionColor('success')
                ->iconColor('success')
                ->iconBackgroundColor('success'),
            Stat::make('TOTAL SISWA', $totalSiswa)
                ->icon('heroicon-o-academic-cap')
                ->progress($siswaProgress)
                ->descriptionIcon('heroicon-o-chevron-up', 'before')
                ->descriptionColor('warning')
                ->iconColor('warning')
                ->iconBackgroundColor('warning'),
            Stat::make('TOTAL GURU', $totalGuru)
                ->icon('heroicon-o-user-group')
                ->progress($guruProgress)
                ->descriptionIcon('heroicon-o-chevron-up', 'before')
                ->descriptionColor('danger')
                ->iconColor('danger')
                ->iconBackgroundColor('danger'),
            Stat::make('TOTAL KELAS', $totalKelas)
                ->icon('heroicon-o-building-office-2')
                ->progress($kelasProgress)
                ->descriptionIcon('heroicon-o-chevron-up', 'before')
                ->descriptionColor('info')
                ->iconColor('info')
                ->iconBackgroundColor('info'),
        ];
    }

    protected function getViewData(): array
    {
        return [
            'stats' => $this->getStats(),
        ];
    }
}
