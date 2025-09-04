<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Absensi;
use App\Filament\Resources\AbsensiResource;

echo "=== TESTING TEACHER ATTENDANCE FILTER ===\n\n";

try {
    // Find the teacher user
    $teacherUser = User::where('email', 'guru_xii_pplg@test.com')->first();
    if (!$teacherUser) {
        echo "ERROR: Teacher user not found!\n";
        exit(1);
    }
    echo "Found teacher: {$teacherUser->name} (ID: {$teacherUser->id})\n";

    // Simulate authentication
    auth()->login($teacherUser);

    // Get filtered query using AbsensiResource
    $query = AbsensiResource::getEloquentQuery();
    $filteredRecords = $query->get();

    echo "\n=== TEACHER'S FILTERED ATTENDANCE RECORDS ===\n";
    echo "Total records visible to teacher: {$filteredRecords->count()}\n\n";

    foreach ($filteredRecords as $record) {
        echo "- Student: {$record->siswa->nama}\n";
        echo "  Class: {$record->siswa->kelas->nama_kelas}\n";
        echo "  Status: {$record->status}\n";
        echo "  Date: {$record->tanggal}\n\n";
    }

    // Test with a student from another class (if exists)
    echo "=== TESTING WITH STUDENT FROM ANOTHER CLASS ===\n";
    $otherStudent = \App\Models\Siswa::where('kelas_id', '!=', 24)->first(); // Not XII PPLG
    if ($otherStudent) {
        echo "Found student from another class: {$otherStudent->nama} (Class: {$otherStudent->kelas->nama_kelas})\n";

        // Create attendance record for this student
        $jadwal = \App\Models\Jadwal::first();
        if ($jadwal) {
            $otherAttendance = Absensi::create([
                'siswa_id' => $otherStudent->id,
                'jadwal_id' => $jadwal->id,
                'tanggal' => now()->format('Y-m-d'),
                'status' => 'hadir',
                'keterangan' => 'Test record'
            ]);

            echo "Created attendance record for student from another class\n";

            // Re-run the filter to see if teacher can see this record
            $query2 = AbsensiResource::getEloquentQuery();
            $filteredRecords2 = $query2->get();

            echo "Records visible to teacher after adding other class record: {$filteredRecords2->count()}\n";

            // Check if the other attendance record is visible
            $otherRecordVisible = $filteredRecords2->where('id', $otherAttendance->id)->first();
            if ($otherRecordVisible) {
                echo "❌ ERROR: Teacher can see attendance from other class!\n";
            } else {
                echo "✅ SUCCESS: Teacher cannot see attendance from other class\n";
            }

            // Clean up test record
            $otherAttendance->delete();
            echo "Cleaned up test record\n";
        }
    } else {
        echo "No students from other classes found for testing\n";
    }

    echo "\n✅ Teacher attendance filtering test completed!\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
