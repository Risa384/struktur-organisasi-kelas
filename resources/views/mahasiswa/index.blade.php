@extends('layouts.app')
@section('title', 'Data Mahasiswa')
@section('content')
<div class="page-title">
  <h2><i class="fa-solid fa-users me-2"></i>Data Mahasiswa</h2>
  <a href="{{ route('mahasiswa.create') }}" class="btn btn-navy"><i class="fa-solid fa-plus me-1"></i>Tambah Mahasiswa</a>
</div>
<div class="table-card p-3">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>#</th><th>NIM</th><th>Nama</th><th>JK</th><th>Kelas</th><th>Jabatan</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
      @forelse($items as $i => $item)
      <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $item->nim }}</td>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->jk }}</td>
        <td>{{ $item->kelas->nama ?? '-' }}</td>
        <td><span class="badge bg-secondary">{{ $item->jabatan->nama ?? '-' }}</span></td>
        <td class="text-end">
          <a href="{{ route('mahasiswa.edit', $item) }}" class="btn btn-sm btn-gold"><i class="fa-solid fa-pen"></i></a>
          <form action="{{ route('mahasiswa.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data mahasiswa.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
