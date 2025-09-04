<?php

namespace App\Observers;

use App\Models\Guru;
use App\Models\Aktivitas;

class GuruObserver
{
    /**
     * Handle the Guru "created" event.
     */
    public function created(Guru $guru): void
    {
        Aktivitas::create([
            'judul' => $guru->nama,
            'tanggal' => now(),
            'deskripsi' => 'Guru Baru',
        ]);
    }

    /**
     * Handle the Guru "updated" event.
     */
    public function updated(Guru $guru): void
    {
        // You can add logic here if you want to track updates as well
    }

    /**
     * Handle the Guru "deleted" event.
     */
    public function deleted(Guru $guru): void
    {
        // You can add logic here if you want to track deletions
    }
}
