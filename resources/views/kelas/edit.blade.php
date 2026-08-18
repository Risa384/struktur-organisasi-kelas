@extends('layouts.app')
@section('title', 'Edit Kelas')
@section('content')
<div class="page-title"><h2><i class="fa-solid fa-school me-2"></i>Edit Kelas</h2></div>
<div class="row"><div class="col-md-5">
<div class="table-card p-4">
  <form method="POST" action="{{ route('kelas.update', $item) }}">
    @csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Nama Kelas</label><input type="text" name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required></div>
    <div class="mb-3"><label class="form-label">Program Studi</label><input type="text" name="prodi" class="form-control" value="{{ old('prodi', $item->prodi) }}" required></div>
    <div class="mb-3"><label class="form-label">Tahun Ajaran</label><input type="text" name="tahun_ajaran" class="form-control" value="{{ old('tahun_ajaran', $item->tahun_ajaran) }}" required></div>
    <button type="submit" class="btn btn-navy w-100">Simpan Perubahan</button>
    <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
  </form>
</div>
</div></div>
@endsection
