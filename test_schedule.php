<?php

echo '=== TESTING STUDENT SCHEDULE FILTER ===' . PHP_EOL;

$user = App\Models\User::where('email', 'siswa@test.com')->first();

if ($user && $user->siswa_id) {
    $siswa = App\Models\Siswa::find($user->siswa_id);
    echo 'Student: ' . $siswa->nama . PHP_EOL;
    echo 'Class: ' . $siswa->kelas->nama_kelas . PHP_EOL;
    echo PHP_EOL;
    // Simulate the filtering logic from JadwalResource
    $query = App\Models\Jadwal::query();
    if ($user->siswa_id) {
        $siswa2 = App\Models\Siswa::find($user->siswa_id);
        if ($siswa2 && $siswa2->kelas_id) {
            $query->where('kelas_id', $siswa2->kelas_id);
        }
    }
    $filteredSchedules = $query->get();
    echo 'Filtered schedules for student: ' . $filteredSchedules->count() . PHP_EOL;
    foreach ($filteredSchedules as $jadwal) {
        echo '- ' . $jadwal->mapel->nama_mapel . ' (' . $jadwal->hari . ' ' . $jadwal->jam_mulai . '-' . $jadwal->jam_selesai . ')' . PHP_EOL;
    }
} else {
    echo 'Student user not found!' . PHP_EOL;
}
