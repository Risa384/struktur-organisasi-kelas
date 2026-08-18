@extends('layouts.app')
@section('title', 'Data Kelas')
@section('content')
<div class="page-title">
  <h2><i class="fa-solid fa-school me-2"></i>Data Kelas</h2>
  <a href="{{ route('kelas.create') }}" class="btn btn-navy"><i class="fa-solid fa-plus me-1"></i>Tambah Kelas</a>
</div>
<div class="table-card p-3">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>#</th><th>Nama Kelas</th><th>Program Studi</th><th>Tahun Ajaran</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
      @forelse($items as $i => $item)
      <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->prodi }}</td>
        <td>{{ $item->tahun_ajaran }}</td>
        <td class="text-end">
          <a href="{{ route('kelas.edit', $item) }}" class="btn btn-sm btn-gold"><i class="fa-solid fa-pen"></i></a>
          <form action="{{ route('kelas.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kelas.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
