<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'mapel_id',
        'guru_id',
        'nilai_harian',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'grade',
        'keterangan',
    ];

    protected $casts = [
        'nilai_harian' => 'decimal:2',
        'nilai_uts' => 'decimal:2',
        'nilai_uas' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($nilai) {
            $nilai->calculateNilaiAkhir();
            $nilai->calculateGrade();
        });
    }

    public function calculateNilaiAkhir()
    {
        // Bobot: Harian 30%, UTS 30%, UAS 40%
        $harian = $this->nilai_harian * 0.3;
        $uts = $this->nilai_uts * 0.3;
        $uas = $this->nilai_uas * 0.4;
        
        $this->nilai_akhir = round($harian + $uts + $uas, 2);
    }

    public function calculateGrade()
    {
        $nilai = $this->nilai_akhir;

        if ($nilai >= 90) {
            $this->grade = 'A';
            $this->keterangan = 'Sangat Baik';
        } elseif ($nilai >= 80) {
            $this->grade = 'B';
            $this->keterangan = 'Baik';
        } elseif ($nilai >= 70) {
            $this->grade = 'C';
            $this->keterangan = 'Cukup';
        } elseif ($nilai >= 60) {
            $this->grade = 'D';
            $this->keterangan = 'Kurang';
        } else {
            $this->grade = 'E';
            $this->keterangan = 'Sangat Kurang';
        }
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
