<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\DosenWali;
use App\Models\Mahasiswa;
use App\Models\Kegiatan;
use App\Models\Jabatan;

class DashboardController extends Controller
{
    public function index()
    {
        $statKelas = Kelas::count();
        $statDosen = DosenWali::count();
        $statMhs = Mahasiswa::count();
        $statKegiatan = Kegiatan::count();

        $kelas = Kelas::with('dosenWali')->first();
        $orgTree = [];
        if ($kelas) {
            $orgTree = Mahasiswa::where('kelas_id', $kelas->id)
                ->with('jabatan')
                ->get()
                ->sortBy(fn ($m) => $m->jabatan->tingkat ?? 99)
                ->groupBy(fn ($m) => $m->jabatan->tingkat ?? 99);
        }

        return view('dashboard', compact('statKelas', 'statDosen', 'statMhs', 'statKegiatan', 'kelas', 'orgTree'));
    }
}
