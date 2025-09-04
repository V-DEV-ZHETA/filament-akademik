<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Aktivitas;
use App\Models\Siswa;
use App\Models\Guru;

class AktivitasSeeder extends Seeder
{
    public function run()
    {
        // Populate aktivitas table with siswa data
        $siswas = Siswa::all();
        foreach ($siswas as $siswa) {
            Aktivitas::create([
                'judul' => $siswa->nama,
                'tanggal' => now(),
                'deskripsi' => 'Siswa Baru',
            ]);
        }

        // Populate aktivitas table with guru data
        $gurus = Guru::all();
        foreach ($gurus as $guru) {
            Aktivitas::create([
                'judul' => $guru->nama,
                'tanggal' => now(),
                'deskripsi' => 'Guru Baru',
            ]);
        }
    }
}
