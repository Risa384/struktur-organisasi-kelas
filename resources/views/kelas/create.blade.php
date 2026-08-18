@extends('layouts.app')
@section('title', 'Tambah Kelas')
@section('content')
<div class="page-title"><h2><i class="fa-solid fa-school me-2"></i>Tambah Kelas</h2></div>
<div class="row"><div class="col-md-5">
<div class="table-card p-4">
  <form method="POST" action="{{ route('kelas.store') }}">
    @csrf
    <div class="mb-3"><label class="form-label">Nama Kelas</label><input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required></div>
    <div class="mb-3"><label class="form-label">Program Studi</label><input type="text" name="prodi" class="form-control" value="{{ old('prodi') }}" required></div>
    <div class="mb-3"><label class="form-label">Tahun Ajaran</label><input type="text" name="tahun_ajaran" class="form-control" placeholder="2025/2026" value="{{ old('tahun_ajaran') }}" required></div>
    <button type="submit" class="btn btn-navy w-100">Simpan</button>
    <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
  </form>
</div>
</div></div>
@endsection
