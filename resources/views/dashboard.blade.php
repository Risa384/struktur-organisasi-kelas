@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="page-title"><h2><i class="fa-solid fa-house me-2"></i>Dashboard</h2></div>
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3"><div class="stat-card"><span class="stat-number">{{ $statKelas }}</span><div class="stat-label">Kelas</div></div></div>
  <div class="col-6 col-md-3"><div class="stat-card"><span class="stat-number">{{ $statDosen }}</span><div class="stat-label">Dosen Wali</div></div></div>
  <div class="col-6 col-md-3"><div class="stat-card"><span class="stat-number">{{ $statMhs }}</span><div class="stat-label">Mahasiswa</div></div></div>
  <div class="col-6 col-md-3"><div class="stat-card"><span class="stat-number">{{ $statKegiatan }}</span><div class="stat-label">Kegiatan</div></div></div>
</div>

<div class="table-card p-4">
  <span class="divider-eyebrow">Bagan Organisasi</span>
  <h3 class="mb-1">Struktur Organisasi Kelas @if($kelas){{ $kelas->nama }}@endif</h3>
  <p class="text-muted mb-0">Dosen Wali: {{ $kelas?->dosenWali?->nama ?? '-' }}</p>

  <div class="org-chart">
    @if(count($orgTree) > 0)
      @foreach($orgTree as $tingkat => $group)
        <div class="org-tier">
          @foreach($group as $m)
            <div class="org-node {{ $loop->parent->first ? 'top' : '' }}">
              <span class="role">{{ $m->jabatan->nama ?? '-' }}</span>
              <span class="name">{{ $m->nama }}</span>
            </div>
          @endforeach
        </div>
      @endforeach
    @else
      <p class="text-muted text-center py-4">Belum ada data mahasiswa/kelas. Tambahkan data di menu Kelas, Jabatan, dan Mahasiswa.</p>
    @endif
  </div>
</div>
@endsection
