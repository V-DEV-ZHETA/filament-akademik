<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Siswa;
use App\Models\Kelas;

echo "=== USER DIAGNOSIS ===\n\n";

$user = User::where('email', 'like', '%siswa%')->first();
if ($user) {
    echo 'User found: ' . $user->name . ' (ID: ' . $user->id . ')' . PHP_EOL;
    echo 'siswa_id: ' . ($user->siswa_id ?? 'null') . PHP_EOL;
    echo 'guru_id: ' . ($user->guru_id ?? 'null') . PHP_EOL;

    if ($user->siswa_id) {
        $siswa = Siswa::find($user->siswa_id);
        if ($siswa) {
            echo 'Siswa found: ' . $siswa->nama . PHP_EOL;
            echo 'kelas_id: ' . ($siswa->kelas_id ?? 'null') . PHP_EOL;
            if ($siswa->kelas_id) {
                $kelas = $siswa->kelas;
                echo 'Kelas: ' . ($kelas ? $kelas->nama_kelas : 'not found') . PHP_EOL;
            }
        } else {
            echo 'Siswa not found!' . PHP_EOL;
        }
    }
} else {
    echo 'No student user found. Creating test data...' . PHP_EOL;
    // Create test data
    $kelas = Kelas::first();
    if ($kelas) {
        $siswa = Siswa::create([
            'nis' => '12345',
            'nama' => 'Test Siswa',
            'email' => 'siswa@test.com',
            'kelas_id' => $kelas->id
        ]);
        $user = User::create([
            'name' => 'Test Siswa',
            'email' => 'siswa@test.com',
            'password' => bcrypt('password'),
            'siswa_id' => $siswa->id
        ]);
        echo 'Test data created!' . PHP_EOL;
        echo 'Login credentials: siswa@test.com / password' . PHP_EOL;
    } else {
        echo 'No kelas found, cannot create test data' . PHP_EOL;
    }
}

echo "\n=== SCHEDULE CHECK ===\n";
$jadwals = \App\Models\Jadwal::all();
echo 'Total schedules: ' . $jadwals->count() . PHP_EOL;

if ($jadwals->count() > 0) {
    echo 'Sample schedules:' . PHP_EOL;
    foreach ($jadwals->take(3) as $jadwal) {
        echo '- ' . $jadwal->mapel->nama_mapel . ' (' . $jadwal->kelas->nama_kelas . ')' . PHP_EOL;
    }
} else {
    echo 'No schedules found!' . PHP_EOL;
}
