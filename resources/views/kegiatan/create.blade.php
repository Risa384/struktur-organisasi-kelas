@extends('layouts.app')
@section('title', 'Tambah Kegiatan')
@section('content')
<div class="page-title"><h2><i class="fa-solid fa-calendar-days me-2"></i>Tambah Kegiatan</h2></div>
<div class="row"><div class="col-md-5">
<div class="table-card p-4">
  <form method="POST" action="{{ route('kegiatan.store') }}">
    @csrf
    <div class="mb-3"><label class="form-label">Nama Kegiatan</label><input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required></div>
    <div class="mb-3"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required></div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi') }}</textarea></div>
    <div class="mb-3"><label class="form-label">Kelas</label>
      <select name="kelas_id" class="form-select" required>
        <option value="">-- Pilih Kelas --</option>
        @foreach($kelasList as $k)
          <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3"><label class="form-label">Penanggung Jawab</label>
      <select name="pj_id" class="form-select" required>
        <option value="">-- Pilih Mahasiswa --</option>
        @foreach($mahasiswaList as $m)
          <option value="{{ $m->id }}" {{ old('pj_id') == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn btn-navy w-100">Simpan</button>
    <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
  </form>
</div>
</div></div>
@endsection
