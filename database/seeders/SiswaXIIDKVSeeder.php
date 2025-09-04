<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;
use App\Models\User;

class SiswaXIIDKVSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelasId = 27; // XII - DKV

        $students = [
            ['nama' => 'Aditya Pratama', 'nis' => '12270001', 'jenis_kelamin' => 'L'],
            ['nama' => 'Bella Sari', 'nis' => '12270002', 'jenis_kelamin' => 'P'],
            ['nama' => 'Candra Kirana', 'nis' => '12270003', 'jenis_kelamin' => 'P'],
            ['nama' => 'Dian Anggraini', 'nis' => '12270004', 'jenis_kelamin' => 'P'],
            ['nama' => 'Eko Wibowo', 'nis' => '12270005', 'jenis_kelamin' => 'L'],
            ['nama' => 'Fina Lestari', 'nis' => '12270006', 'jenis_kelamin' => 'P'],
            ['nama' => 'Gilang Ramadhan', 'nis' => '12270007', 'jenis_kelamin' => 'L'],
            ['nama' => 'Hana Maulida', 'nis' => '12270008', 'jenis_kelamin' => 'P'],
            ['nama' => 'Irfan Hakim', 'nis' => '12270009', 'jenis_kelamin' => 'L'],
            ['nama' => 'Jasmine Putri', 'nis' => '12270010', 'jenis_kelamin' => 'P'],
            ['nama' => 'Kevin Aditya', 'nis' => '12270011', 'jenis_kelamin' => 'L'],
            ['nama' => 'Luna Melati', 'nis' => '12270012', 'jenis_kelamin' => 'P'],
            ['nama' => 'Miko Santoso', 'nis' => '12270013', 'jenis_kelamin' => 'L'],
            ['nama' => 'Nadia Rahayu', 'nis' => '12270014', 'jenis_kelamin' => 'P'],
            ['nama' => 'Oscar Nugraha', 'nis' => '12270015', 'jenis_kelamin' => 'L'],
            ['nama' => 'Putri Amelia', 'nis' => '12270016', 'jenis_kelamin' => 'P'],
            ['nama' => 'Raka Perdana', 'nis' => '12270017', 'jenis_kelamin' => 'L'],
            ['nama' => 'Sinta Dewanti', 'nis' => '12270018', 'jenis_kelamin' => 'P'],
            ['nama' => 'Tito Rahman', 'nis' => '12270019', 'jenis_kelamin' => 'L'],
            ['nama' => 'Ulya Fitria', 'nis' => '12270020', 'jenis_kelamin' => 'P'],
            ['nama' => 'Vicky Mahendra', 'nis' => '12270021', 'jenis_kelamin' => 'L'],
            ['nama' => 'Winda Kusuma', 'nis' => '12270022', 'jenis_kelamin' => 'P'],
            ['nama' => 'Yoga Permana', 'nis' => '12270023', 'jenis_kelamin' => 'L'],
            ['nama' => 'Zara Indah', 'nis' => '12270024', 'jenis_kelamin' => 'P'],
            ['nama' => 'Ahmad Fauzi', 'nis' => '12270025', 'jenis_kelamin' => 'L'],
            ['nama' => 'Maya Sari', 'nis' => '12270026', 'jenis_kelamin' => 'P'],
            ['nama' => 'Rizki Pratama', 'nis' => '12270027', 'jenis_kelamin' => 'L'],
            ['nama' => 'Sari Dewi', 'nis' => '12270028', 'jenis_kelamin' => 'P'],
            ['nama' => 'Budi Santoso', 'nis' => '12270029', 'jenis_kelamin' => 'L'],
            ['nama' => 'Lina Kusuma', 'nis' => '12270030', 'jenis_kelamin' => 'P'],
            ['nama' => 'Dika Rahman', 'nis' => '12270031', 'jenis_kelamin' => 'L'],
            ['nama' => 'Rina Amelia', 'nis' => '12270032', 'jenis_kelamin' => 'P'],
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

            // Create or update student record
            $siswa = Siswa::updateOrCreate(
                ['email' => $email],
                [
                    'nama' => $student['nama'],
                    'nis' => $student['nis'],
                    'tanggal_lahir' => $tanggalLahir,
                    'alamat' => 'Jl. Contoh No. ' . ($index + 1) . ', Kota Dummy',
                    'no_telp' => $phoneNumber,
                    'jenis_kelamin' => $student['jenis_kelamin'],
                    'kelas_id' => $kelasId,
                ]
            );

            // Create or update user account for the student
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $student['nama'],
                    'password' => Hash::make('password123'), // Default password
                    'siswa_id' => $siswa->id,
                    'email_verified_at' => now(),
                ]
            );

            $this->command->info("Created student: {$student['nama']} with email: {$email}");
        }

        $this->command->info('Successfully created 32 students for XII DKV class with their user accounts!');
    }
}
