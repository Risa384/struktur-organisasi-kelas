<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'tanggal', 'deskripsi', 'kelas_id', 'pj_id'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function pj()
    {
        return $this->belongsTo(Mahasiswa::class, 'pj_id');
    }
}
