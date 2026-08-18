<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $items = Kelas::orderBy('nama')->get();
        return view('kelas.index', compact('items'));
    }

    public function create()
    {
        return view('kelas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'prodi' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:20',
        ]);
        Kelas::create($data);
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas)
    {
        return view('kelas.edit', ['item' => $kelas]);
    }

    public function update(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'prodi' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:20',
        ]);
        $kelas->update($data);
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
