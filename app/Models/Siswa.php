<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis',
        'nama',
        'email',
        'no_telp',
        'alamat',
        'tanggal_lahir',
        'jenis_kelamin',
        'kelas_id',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];


    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'siswa_id');
    }
}
