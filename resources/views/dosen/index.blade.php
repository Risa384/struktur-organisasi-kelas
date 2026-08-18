@extends('layouts.app')
@section('title', 'Data Dosen Wali')
@section('content')
<div class="page-title">
  <h2><i class="fa-solid fa-chalkboard-user me-2"></i>Data Dosen Wali</h2>
  <a href="{{ route('dosen.create') }}" class="btn btn-navy"><i class="fa-solid fa-plus me-1"></i>Tambah Dosen</a>
</div>
<div class="table-card p-3">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>#</th><th>NIP</th><th>Nama Dosen</th><th>Kelas</th><th>Kontak</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
      @forelse($items as $i => $item)
      <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $item->nip }}</td>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->kelas->nama ?? '-' }}</td>
        <td>{{ $item->email }}<br><small class="text-muted">{{ $item->hp }}</small></td>
        <td class="text-end">
          <a href="{{ route('dosen.edit', $item) }}" class="btn btn-sm btn-gold"><i class="fa-solid fa-pen"></i></a>
          <form action="{{ route('dosen.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data dosen wali.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
