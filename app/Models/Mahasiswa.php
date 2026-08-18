<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = ['nim', 'nama', 'jk', 'hp', 'kelas_id', 'jabatan_id'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function kegiatanPJ()
    {
        return $this->hasMany(Kegiatan::class, 'pj_id');
    }
}
