@extends('layouts.app')
@section('title', 'Data Kegiatan')
@section('content')
<div class="page-title">
  <h2><i class="fa-solid fa-calendar-days me-2"></i>Data Kegiatan</h2>
  <a href="{{ route('kegiatan.create') }}" class="btn btn-navy"><i class="fa-solid fa-plus me-1"></i>Tambah Kegiatan</a>
</div>
<div class="table-card p-3">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>#</th><th>Nama Kegiatan</th><th>Tanggal</th><th>Kelas</th><th>Penanggung Jawab</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
      @forelse($items as $i => $item)
      <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $item->nama }}
          @if($item->deskripsi)<div class="small text-muted">{{ $item->deskripsi }}</div>@endif
        </td>
        <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</td>
        <td>{{ $item->kelas->nama ?? '-' }}</td>
        <td>{{ $item->pj->nama ?? '-' }}</td>
        <td class="text-end">
          <a href="{{ route('kegiatan.edit', $item) }}" class="btn btn-sm btn-gold"><i class="fa-solid fa-pen"></i></a>
          <form action="{{ route('kegiatan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data kegiatan.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
