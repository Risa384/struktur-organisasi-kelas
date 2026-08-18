@extends('layouts.app')
@section('title', 'Edit Jabatan')
@section('content')
<div class="page-title"><h2><i class="fa-solid fa-ranking-star me-2"></i>Edit Jabatan</h2></div>
<div class="row"><div class="col-md-5">
<div class="table-card p-4">
  <form method="POST" action="{{ route('jabatan.update', $item) }}">
    @csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Nama Jabatan</label><input type="text" name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required></div>
    <div class="mb-3"><label class="form-label">Tingkat (1 = tertinggi)</label><input type="number" name="tingkat" class="form-control" min="1" value="{{ old('tingkat', $item->tingkat) }}" required></div>
    <button type="submit" class="btn btn-navy w-100">Simpan Perubahan</button>
    <a href="{{ route('jabatan.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
  </form>
</div>
</div></div>
@endsection
