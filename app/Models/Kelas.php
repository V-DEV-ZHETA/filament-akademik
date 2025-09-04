<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_kelas',
        'nama_kelas',
        'tingkat',
        'guru_id',
        'ketua_kelas',
        'wakil_ketua_kelas',
        'seksi_kebersihan',
        'seksi_keamanan',
        'seksi_kesehatan',
        'seksi_olahraga',
        'seksi_kesenian',
        'seksi_keagamaan',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }
}
