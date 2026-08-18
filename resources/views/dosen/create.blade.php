@extends('layouts.app')
@section('title', 'Tambah Dosen Wali')
@section('content')
<div class="page-title"><h2><i class="fa-solid fa-chalkboard-user me-2"></i>Tambah Dosen Wali</h2></div>
<div class="row"><div class="col-md-5">
<div class="table-card p-4">
  <form method="POST" action="{{ route('dosen.store') }}">
    @csrf
    <div class="mb-3"><label class="form-label">NIP</label><input type="text" name="nip" class="form-control" value="{{ old('nip') }}" required></div>
    <div class="mb-3"><label class="form-label">Nama Dosen</label><input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}"></div>
    <div class="mb-3"><label class="form-label">No. HP</label><input type="text" name="hp" class="form-control" value="{{ old('hp') }}"></div>
    <div class="mb-3"><label class="form-label">Kelas Perwalian</label>
      <select name="kelas_id" class="form-select" required>
        <option value="">-- Pilih Kelas --</option>
        @foreach($kelasList as $k)
          <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn btn-navy w-100">Simpan</button>
    <a href="{{ route('dosen.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
  </form>
</div>
</div></div>
@endsection
