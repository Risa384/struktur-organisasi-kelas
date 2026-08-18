<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index()
    {
        $items = Jabatan::orderBy('tingkat')->get();
        return view('jabatan.index', compact('items'));
    }

    public function create()
    {
        return view('jabatan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'tingkat' => 'required|integer|min:1',
        ]);
        Jabatan::create($data);
        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(Jabatan $jabatan)
    {
        return view('jabatan.edit', ['item' => $jabatan]);
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'tingkat' => 'required|integer|min:1',
        ]);
        $jabatan->update($data);
        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan)
    {
        $jabatan->delete();
        return redirect()->route('jabatan.index')->with('success', 'Jabatan berhasil dihapus.');
    }
}
