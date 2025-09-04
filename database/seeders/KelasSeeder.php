<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelas = [
            [
                'nama_kelas' => 'XII TIK T',
                'tingkat' => 'XII',
                'jurusan' => 'Teknik Informatika dan Komputer',
                'sub_jurusan' => 'Teknik Telekomunikasi',
                'tahun_ajaran' => '2024/2025',
            ],
            [
                'nama_kelas' => 'XII TIK DK',
                'tingkat' => 'XII',
                'jurusan' => 'Teknik Informatika dan Komputer',
                'sub_jurusan' => 'Desain Komunikasi Visual',
                'tahun_ajaran' => '2024/2025',
            ],
            [
                'nama_kelas' => 'XII MPLB',
                'tingkat' => 'XII',
                'jurusan' => 'Manajemen Perkantoran dan Layanan Bisnis',
                'sub_jurusan' => null,
                'tahun_ajaran' => '2024/2025',
            ],
            [
                'nama_kelas' => 'XI TIK T',
                'tingkat' => 'XI',
                'jurusan' => 'Teknik Informatika dan Komputer',
                'sub_jurusan' => 'Teknik Telekomunikasi',
                'tahun_ajaran' => '2024/2025',
            ],
            [
                'nama_kelas' => 'XI TIK DK',
                'tingkat' => 'XI',
                'jurusan' => 'Teknik Informatika dan Komputer',
                'sub_jurusan' => 'Desain Komunikasi Visual',
                'tahun_ajaran' => '2024/2025',
            ],
            [
                'nama_kelas' => 'XI MPLB',
                'tingkat' => 'XI',
                'jurusan' => 'Manajemen Perkantoran dan Layanan Bisnis',
                'sub_jurusan' => null,
                'tahun_ajaran' => '2024/2025',
            ],
        ];

        foreach ($kelas as $data) {
            Kelas::create($data);
        }
    }
}
