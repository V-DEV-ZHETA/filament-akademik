<?php

namespace App\Observers;

use App\Models\Siswa;
use App\Models\Aktivitas;

class SiswaObserver
{
    /**
     * Handle the Siswa "created" event.
     */
    public function created(Siswa $siswa): void
    {
        Aktivitas::create([
            'judul' => $siswa->nama,
            'tanggal' => now(),
            'deskripsi' => 'Siswa Baru',
        ]);
    }

    /**
     * Handle the Siswa "updated" event.
     */
    public function updated(Siswa $siswa): void
    {
        // You can add logic here if you want to track updates as well
    }

    /**
     * Handle the Siswa "deleted" event.
     */
    public function deleted(Siswa $siswa): void
    {
        // You can add logic here if you want to track deletions
    }
}
