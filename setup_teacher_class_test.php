<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Jadwal;
use App\Models\Absensi;
use App\Models\Mapel;

echo "=== SETTING UP TEACHER CLASS TEST ===\n\n";

try {
    // Find XII - PPLG class
    $kelasXIIPPLG = Kelas::where('nama_kelas', 'XII  - PPLG')->first();
    if (!$kelasXIIPPLG) {
        echo "ERROR: XII - PPLG class not found!\n";
        exit(1);
    }
    echo "Found class: {$kelasXIIPPLG->nama_kelas} (ID: {$kelasXIIPPLG->id})\n";

    // Find first teacher and assign to XII - PPLG class
    $guru = Guru::first();
    if (!$guru) {
        echo "ERROR: No teacher found!\n";
        exit(1);
    }
    echo "Using teacher: {$guru->nama} (ID: {$guru->id})\n";

    // Assign teacher to the class (update kelas record)
    $kelasXIIPPLG->update(['guru_id' => $guru->id]);
    echo "Assigned teacher to class XII - PPLG\n";

    // Create teacher user if doesn't exist
    $teacherUser = User::where('guru_id', $guru->id)->first();
    if (!$teacherUser) {
        $teacherUser = User::create([
            'name' => $guru->nama,
            'email' => 'guru_xii_pplg@test.com',
            'password' => bcrypt('password'),
            'guru_id' => $guru->id
        ]);
        echo "Created teacher user: guru_xii_pplg@test.com / password\n";
    }

    // Create some students in XII - PPLG class
    $students = [
        ['nis' => '12001', 'nama' => 'Ahmad XII PPLG', 'email' => 'ahmad_xii@test.com'],
        ['nis' => '12002', 'nama' => 'Budi XII PPLG', 'email' => 'budi_xii@test.com'],
        ['nis' => '12003', 'nama' => 'Citra XII PPLG', 'email' => 'citra_xii@test.com'],
    ];

    $createdStudents = [];
    foreach ($students as $studentData) {
        $siswa = Siswa::create([
            'nis' => $studentData['nis'],
            'nama' => $studentData['nama'],
            'email' => $studentData['email'],
            'kelas_id' => $kelasXIIPPLG->id
        ]);

        // Create user for student
        User::create([
            'name' => $studentData['nama'],
            'email' => $studentData['email'],
            'password' => bcrypt('password'),
            'siswa_id' => $siswa->id
        ]);

        $createdStudents[] = $siswa;
        echo "Created student: {$studentData['nama']}\n";
    }

    // Create a schedule for the class
    $mapel = Mapel::first();
    if ($mapel) {
        $jadwal = Jadwal::create([
            'mapel_id' => $mapel->id,
            'guru_id' => $guru->id,
            'kelas_id' => $kelasXIIPPLG->id,
            'hari' => 'Senin',
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '08:30:00',
            'ruangan' => 'Lab Komputer'
        ]);
        echo "Created schedule for XII - PPLG class\n";

        // Create attendance records for students
        foreach ($createdStudents as $siswa) {
            Absensi::create([
                'siswa_id' => $siswa->id,
                'jadwal_id' => $jadwal->id,
                'tanggal' => now()->format('Y-m-d'),
                'status' => 'hadir',
                'keterangan' => 'Hadir tepat waktu'
            ]);
            echo "Created attendance record for {$siswa->nama}\n";
        }
    }

    echo "\n✅ Setup completed successfully!\n";
    echo "Teacher login: guru_xii_pplg@test.com / password\n";
    echo "Student logins:\n";
    foreach ($students as $student) {
        echo "- {$student['email']} / password\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
