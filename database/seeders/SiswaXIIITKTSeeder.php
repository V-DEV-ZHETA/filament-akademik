<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;
use App\Models\User;

class SiswaXIIITKTSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelasId = 25; // XII - TJKT

        $students = [
            ['nama' => 'Ahmad Fauzi', 'nis' => '12250001'],
            ['nama' => 'Budi Santoso', 'nis' => '12250002'],
            ['nama' => 'Citra Dewi', 'nis' => '12250003'],
            ['nama' => 'Dedi Rahman', 'nis' => '12250004'],
            ['nama' => 'Eka Putri', 'nis' => '12250005'],
            ['nama' => 'Fajar Nugroho', 'nis' => '12250006'],
            ['nama' => 'Gita Sari', 'nis' => '12250007'],
            ['nama' => 'Hendra Wijaya', 'nis' => '12250008'],
            ['nama' => 'Indah Permata', 'nis' => '12250009'],
            ['nama' => 'Joko Susanto', 'nis' => '12250010'],
            ['nama' => 'Kartika Ayu', 'nis' => '12250011'],
            ['nama' => 'Lutfi Hakim', 'nis' => '12250012'],
            ['nama' => 'Maya Sari', 'nis' => '12250013'],
            ['nama' => 'Nanda Putra', 'nis' => '12250014'],
            ['nama' => 'Olivia Rahmawati', 'nis' => '12250015'],
            ['nama' => 'Putra Mahendra', 'nis' => '12250016'],
            ['nama' => 'Qoriatul Fitri', 'nis' => '12250017'],
            ['nama' => 'Rizki Ramadhan', 'nis' => '12250018'],
            ['nama' => 'Sari Indah', 'nis' => '12250019'],
            ['nama' => 'Taufik Hidayat', 'nis' => '12250020'],
            ['nama' => 'Umi Kalsum', 'nis' => '12250021'],
            ['nama' => 'Vino Pratama', 'nis' => '12250022'],
            ['nama' => 'Wulan Sari', 'nis' => '12250023'],
        ];

        $birthYears = [2006, 2007];
        $months = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
        $days = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28'];

        foreach ($students as $index => $student) {
            // Generate random birth date between 2006-2007
            $birthYear = $birthYears[array_rand($birthYears)];
            $birthMonth = $months[array_rand($months)];
            $birthDay = $days[array_rand($days)];
            $tanggalLahir = $birthYear . '-' . $birthMonth . '-' . $birthDay;

            // Generate dummy phone number (Indonesian format)
            $phoneNumber = '08' . rand(100000000, 999999999);

            // Create email with format: 23_namasiswa@student.smkti.net
            $emailName = str_replace(' ', '', strtolower($student['nama']));
            $email = '23_' . $emailName . '@student.smkti.net';

            // Create student record
            $siswa = Siswa::create([
                'nama' => $student['nama'],
                'nis' => $student['nis'],
                'tanggal_lahir' => $tanggalLahir,
                'alamat' => 'Jl. Contoh No. ' . ($index + 1) . ', Kota Dummy',
                'no_telp' => $phoneNumber,
                'email' => $email,
                'kelas_id' => $kelasId,
            ]);

            // Create user account for the student
            User::create([
                'name' => $student['nama'],
                'email' => $email,
                'password' => Hash::make('password123'), // Default password
                'siswa_id' => $siswa->id,
                'email_verified_at' => now(),
            ]);

            $this->command->info("Created student: {$student['nama']} with email: {$email}");
        }

        $this->command->info('Successfully created 23 students for XII TJKT class with their user accounts!');
    }
}
