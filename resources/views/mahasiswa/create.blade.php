@extends('layouts.app')
@section('title', 'Tambah Mahasiswa')
@section('content')
<div class="page-title"><h2><i class="fa-solid fa-users me-2"></i>Tambah Mahasiswa</h2></div>
<div class="row"><div class="col-md-5">
<div class="table-card p-4">
  <form method="POST" action="{{ route('mahasiswa.store') }}">
    @csrf
    <div class="mb-3"><label class="form-label">NIM</label><input type="text" name="nim" class="form-control" value="{{ old('nim') }}" required></div>
    <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required></div>
    <div class="mb-3"><label class="form-label">Jenis Kelamin</label>
      <select name="jk" class="form-select" required>
        <option value="L" {{ old('jk') == 'L' ? 'selected' : '' }}>Laki-laki</option>
        <option value="P" {{ old('jk') == 'P' ? 'selected' : '' }}>Perempuan</option>
      </select>
    </div>
    <div class="mb-3"><label class="form-label">No. HP</label><input type="text" name="hp" class="form-control" value="{{ old('hp') }}"></div>
    <div class="mb-3"><label class="form-label">Kelas</label>
      <select name="kelas_id" class="form-select" required>
        <option value="">-- Pilih Kelas --</option>
        @foreach($kelasList as $k)
          <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3"><label class="form-label">Jabatan</label>
      <select name="jabatan_id" class="form-select" required>
        <option value="">-- Pilih Jabatan --</option>
        @foreach($jabatanList as $j)
          <option value="{{ $j->id }}" {{ old('jabatan_id') == $j->id ? 'selected' : '' }}>{{ $j->nama }}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn btn-navy w-100">Simpan</button>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
  </form>
</div>
</div></div>
@endsection
