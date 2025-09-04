<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;
use App\Models\User;

class SiswaXIIMPLBSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelasId = 26; // XII - MPLB

        $students = [
            [
                'nama' => 'Siti Nurhaliza',
                'nis' => '12260001',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Maya Sari Dewi',
                'nis' => '12260002',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Aisyah Putri',
                'nis' => '12260003',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Nadia Rahma',
                'nis' => '12260004',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Zahra Indah',
                'nis' => '12260005',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Rina Amelia',
                'nis' => '12260006',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Dwi Lestari',
                'nis' => '12260007',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Fitri Handayani',
                'nis' => '12260008',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Sri Wahyuni',
                'nis' => '12260009',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Dewi Sartika',
                'nis' => '12260010',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Intan Permata',
                'nis' => '12260011',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Wulan Kirana',
                'nis' => '12260012',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Mega Puspita',
                'nis' => '12260013',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Lina Marlina',
                'nis' => '12260014',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Tuti Wulandari',
                'nis' => '12260015',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Yuni Astuti',
                'nis' => '12260016',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Sari Dewanti',
                'nis' => '12260017',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Ratih Pratiwi',
                'nis' => '12260018',
                'jenis_kelamin' => 'P'
            ],
            [
                'nama' => 'Ahmad Rahman',
                'nis' => '12260019',
                'jenis_kelamin' => 'L'
            ],
            [
                'nama' => 'Dika Pratama',
                'nis' => '12260020',
                'jenis_kelamin' => 'L'
            ],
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
                'jenis_kelamin' => $student['jenis_kelamin'],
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

        $this->command->info('Successfully created 20 students for XII MPLB class with their user accounts!');
    }
}
