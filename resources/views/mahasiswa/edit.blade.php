@extends('layouts.app')
@section('title', 'Edit Mahasiswa')
@section('content')
<div class="page-title"><h2><i class="fa-solid fa-users me-2"></i>Edit Mahasiswa</h2></div>
<div class="row"><div class="col-md-5">
<div class="table-card p-4">
  <form method="POST" action="{{ route('mahasiswa.update', $item) }}">
    @csrf @method('PUT')
    <div class="mb-3"><label class="form-label">NIM</label><input type="text" name="nim" class="form-control" value="{{ old('nim', $item->nim) }}" required></div>
    <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required></div>
    <div class="mb-3"><label class="form-label">Jenis Kelamin</label>
      <select name="jk" class="form-select" required>
        <option value="L" {{ old('jk', $item->jk) == 'L' ? 'selected' : '' }}>Laki-laki</option>
        <option value="P" {{ old('jk', $item->jk) == 'P' ? 'selected' : '' }}>Perempuan</option>
      </select>
    </div>
    <div class="mb-3"><label class="form-label">No. HP</label><input type="text" name="hp" class="form-control" value="{{ old('hp', $item->hp) }}"></div>
    <div class="mb-3"><label class="form-label">Kelas</label>
      <select name="kelas_id" class="form-select" required>
        @foreach($kelasList as $k)
          <option value="{{ $k->id }}" {{ old('kelas_id', $item->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3"><label class="form-label">Jabatan</label>
      <select name="jabatan_id" class="form-select" required>
        @foreach($jabatanList as $j)
          <option value="{{ $j->id }}" {{ old('jabatan_id', $item->jabatan_id) == $j->id ? 'selected' : '' }}>{{ $j->nama }}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn btn-navy w-100">Simpan Perubahan</button>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
  </form>
</div>
</div></div>
@endsection
