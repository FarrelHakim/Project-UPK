<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $table = 'sekolahs';

    protected $fillable = [
        'npsn',
        'nama',
        'alamat',
        'desa_id',
        'rw',
        'rt',
        'no_telp',
        'no_fax',
        'lat',
        'long',
        'image',
        'email',
        'website',
        'kepala_sekolah',
    ];

    public function desa()
    {
        return $this->belongsTo(Desa::class);
    }

    public function ekstrakurikulers()
{
    return $this->hasMany(Ekstrakurikuler::class);
}

    public function gurus()
    {
        return $this->hasMany(Guru::class);
    }

    public function fasilitas()
    {
        return $this->hasMany(Fasilitas::class);
    }

        public function prestasis()
    {
        return $this->hasMany(Prestasi::class);
    }

    public function galeris()
    {
        return $this->hasMany(Galeri::class);
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }
}
