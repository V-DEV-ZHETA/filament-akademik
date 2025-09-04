<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\Mapel;

echo "=== CREATING SCHEDULES FOR STUDENT CLASS ===\n\n";

try {
    // Find the student's class (X - PPLG)
    $kelas = Kelas::where('nama_kelas', 'X - PPLG')->first();
    if (!$kelas) {
        echo "ERROR: Class X - PPLG not found!\n";
        exit(1);
    }
    echo "Found class: {$kelas->nama_kelas} (ID: {$kelas->id})\n";

    // Find first available teacher and subject
    $guru = Guru::first();
    $mapel = Mapel::first();

    if (!$guru || !$mapel) {
        echo "ERROR: No teacher or subject found!\n";
        exit(1);
    }

    echo "Using teacher: {$guru->nama}\n";
    echo "Using subject: {$mapel->nama_mapel}\n\n";

    // Create schedules for the student's class
    $schedules = [
        [
            'hari' => 'Senin',
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '08:30:00',
            'ruangan' => 'R. 101'
        ],
        [
            'hari' => 'Selasa',
            'jam_mulai' => '08:30:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'R. 102'
        ],
        [
            'hari' => 'Rabu',
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '11:30:00',
            'ruangan' => 'Lab Komputer'
        ]
    ];

    $created = 0;
    foreach ($schedules as $schedule) {
        Jadwal::create([
            'mapel_id' => $mapel->id,
            'guru_id' => $guru->id,
            'kelas_id' => $kelas->id,
            'hari' => $schedule['hari'],
            'jam_mulai' => $schedule['jam_mulai'],
            'jam_selesai' => $schedule['jam_selesai'],
            'ruangan' => $schedule['ruangan']
        ]);
        $created++;
        echo "Created schedule: {$mapel->nama_mapel} - {$schedule['hari']} {$schedule['jam_mulai']}-{$schedule['jam_selesai']}\n";
    }

    echo "\n✅ Successfully created {$created} schedules for class {$kelas->nama_kelas}\n";

    // Verify the schedules were created
    $totalSchedules = Jadwal::where('kelas_id', $kelas->id)->count();
    echo "Total schedules for this class: {$totalSchedules}\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
