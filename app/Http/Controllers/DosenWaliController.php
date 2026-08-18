<?php

namespace App\Http\Controllers;

use App\Models\DosenWali;
use App\Models\Kelas;
use Illuminate\Http\Request;

class DosenWaliController extends Controller
{
    public function index()
    {
        $items = DosenWali::with('kelas')->orderBy('nama')->get();
        return view('dosen.index', compact('items'));
    }

    public function create()
    {
        $kelasList = Kelas::orderBy('nama')->get();
        return view('dosen.create', compact('kelasList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nip' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'hp' => 'nullable|string|max:20',
            'kelas_id' => 'required|exists:kelas,id',
        ]);
        DosenWali::create($data);
        return redirect()->route('dosen.index')->with('success', 'Dosen wali berhasil ditambahkan.');
    }

    public function edit(DosenWali $dosen)
    {
        $kelasList = Kelas::orderBy('nama')->get();
        return view('dosen.edit', ['item' => $dosen, 'kelasList' => $kelasList]);
    }

    public function update(Request $request, DosenWali $dosen)
    {
        $data = $request->validate([
            'nip' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'hp' => 'nullable|string|max:20',
            'kelas_id' => 'required|exists:kelas,id',
        ]);
        $dosen->update($data);
        return redirect()->route('dosen.index')->with('success', 'Dosen wali berhasil diperbarui.');
    }

    public function destroy(DosenWali $dosen)
    {
        $dosen->delete();
        return redirect()->route('dosen.index')->with('success', 'Dosen wali berhasil dihapus.');
    }
}
