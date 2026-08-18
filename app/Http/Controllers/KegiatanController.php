<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Kelas;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index()
    {
        $items = Kegiatan::with(['kelas', 'pj'])->orderByDesc('tanggal')->get();
        return view('kegiatan.index', compact('items'));
    }

    public function create()
    {
        $kelasList = Kelas::orderBy('nama')->get();
        $mahasiswaList = Mahasiswa::orderBy('nama')->get();
        return view('kegiatan.create', compact('kelasList', 'mahasiswaList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'kelas_id' => 'required|exists:kelas,id',
            'pj_id' => 'required|exists:mahasiswas,id',
        ]);
        Kegiatan::create($data);
        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        $kelasList = Kelas::orderBy('nama')->get();
        $mahasiswaList = Mahasiswa::orderBy('nama')->get();
        return view('kegiatan.edit', ['item' => $kegiatan, 'kelasList' => $kelasList, 'mahasiswaList' => $mahasiswaList]);
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'kelas_id' => 'required|exists:kelas,id',
            'pj_id' => 'required|exists:mahasiswas,id',
        ]);
        $kegiatan->update($data);
        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->delete();
        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
