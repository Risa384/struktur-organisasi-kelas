<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Kelas;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $items = Mahasiswa::with(['kelas', 'jabatan'])
            ->get()
            ->sortBy(fn ($m) => $m->jabatan->tingkat ?? 99);
        return view('mahasiswa.index', compact('items'));
    }

    public function create()
    {
        $kelasList = Kelas::orderBy('nama')->get();
        $jabatanList = Jabatan::orderBy('tingkat')->get();
        return view('mahasiswa.create', compact('kelasList', 'jabatanList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|string|max:30',
            'nama' => 'required|string|max:255',
            'jk' => 'required|in:L,P',
            'hp' => 'nullable|string|max:20',
            'kelas_id' => 'required|exists:kelas,id',
            'jabatan_id' => 'required|exists:jabatans,id',
        ]);
        Mahasiswa::create($data);
        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $kelasList = Kelas::orderBy('nama')->get();
        $jabatanList = Jabatan::orderBy('tingkat')->get();
        return view('mahasiswa.edit', ['item' => $mahasiswa, 'kelasList' => $kelasList, 'jabatanList' => $jabatanList]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'nim' => 'required|string|max:30',
            'nama' => 'required|string|max:255',
            'jk' => 'required|in:L,P',
            'hp' => 'nullable|string|max:20',
            'kelas_id' => 'required|exists:kelas,id',
            'jabatan_id' => 'required|exists:jabatans,id',
        ]);
        $mahasiswa->update($data);
        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus.');
    }
}
