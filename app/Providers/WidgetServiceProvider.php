<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class WidgetServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Clear cache saat ada perubahan data
        if (Schema::hasTable('siswas')) {
            \App\Models\Siswa::created(function () {
                Cache::forget('total_siswa');
                Cache::forget('siswa_trend');
            });
        }

        if (Schema::hasTable('gurus')) {
            \App\Models\Guru::created(function () {
                Cache::forget('total_guru');
                Cache::forget('guru_trend');
            });
        }

        if (Schema::hasTable('kelas')) {
            \App\Models\Kelas::created(function () {
                Cache::forget('total_kelas');
                Cache::forget('kelas_trend');
                Cache::forget('recent_activity');
            });
        }

        // Clear recent activity cache for all models
        if (Schema::hasTable('users')) {
            \App\Models\User::created(function () {
                Cache::forget('recent_activity');
            });
        }

        if (Schema::hasTable('gurus')) {
            \App\Models\Guru::created(function () {
                Cache::forget('recent_activity');
            });
        }

        if (Schema::hasTable('siswas')) {
            \App\Models\Siswa::created(function () {
                Cache::forget('recent_activity');
            });
        }
    }
}
