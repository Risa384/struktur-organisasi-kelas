@extends('layouts.app')
@section('title', 'Edit Dosen Wali')
@section('content')
<div class="page-title"><h2><i class="fa-solid fa-chalkboard-user me-2"></i>Edit Dosen Wali</h2></div>
<div class="row"><div class="col-md-5">
<div class="table-card p-4">
  <form method="POST" action="{{ route('dosen.update', $item) }}">
    @csrf @method('PUT')
    <div class="mb-3"><label class="form-label">NIP</label><input type="text" name="nip" class="form-control" value="{{ old('nip', $item->nip) }}" required></div>
    <div class="mb-3"><label class="form-label">Nama Dosen</label><input type="text" name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $item->email) }}"></div>
    <div class="mb-3"><label class="form-label">No. HP</label><input type="text" name="hp" class="form-control" value="{{ old('hp', $item->hp) }}"></div>
    <div class="mb-3"><label class="form-label">Kelas Perwalian</label>
      <select name="kelas_id" class="form-select" required>
        @foreach($kelasList as $k)
          <option value="{{ $k->id }}" {{ old('kelas_id', $item->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn btn-navy w-100">Simpan Perubahan</button>
    <a href="{{ route('dosen.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
  </form>
</div>
</div></div>
@endsection
