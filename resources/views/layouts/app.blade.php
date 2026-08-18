<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Struktur Organisasi Kelas')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
@import url('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Inter:wght@400;500;600;700&display=swap');
:root{--navy:#16213E;--navy-light:#223159;--gold:#C9A227;--cream:#F7F5F0;--slate:#3E4756;--line:#E4E0D6;}
body{background:var(--cream);font-family:'Inter',sans-serif;color:var(--slate);}
h1,h2,h3,h4,.brand-font{font-family:'Fraunces',serif;color:var(--navy);}
.app-navbar{background:var(--navy);border-bottom:3px solid var(--gold);}
.app-navbar .navbar-brand{font-family:'Fraunces',serif;letter-spacing:.3px;}
.app-navbar .nav-link{color:#D8DCE8;font-weight:500;}
.app-navbar .nav-link:hover,.app-navbar .nav-link.active{color:var(--gold);}
.stat-card{background:#fff;border:1px solid var(--line);border-left:4px solid var(--gold);border-radius:6px;padding:1.25rem 1.5rem;height:100%;}
.stat-card .stat-number{font-family:'Fraunces',serif;font-size:2.25rem;font-weight:700;color:var(--navy);line-height:1;}
.stat-card .stat-label{font-size:.8rem;text-transform:uppercase;letter-spacing:.06em;color:var(--slate);opacity:.75;}
.page-title{border-bottom:2px solid var(--line);padding-bottom:.75rem;margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between;}
.table-card{background:#fff;border:1px solid var(--line);border-radius:6px;overflow:hidden;}
table thead{background:var(--navy);color:#fff;}
table thead th{font-weight:600;font-size:.85rem;text-transform:uppercase;letter-spacing:.04em;border:none;}
.btn-navy{background:var(--navy);border-color:var(--navy);color:#fff;}
.btn-navy:hover{background:var(--navy-light);border-color:var(--navy-light);color:var(--gold);}
.btn-gold{background:var(--gold);border-color:var(--gold);color:var(--navy);font-weight:600;}
.btn-gold:hover{background:#b5911f;border-color:#b5911f;color:#fff;}
.org-chart{padding:2rem .5rem;overflow-x:auto;}
.org-tier{display:flex;justify-content:center;gap:1.25rem;margin-bottom:2.25rem;flex-wrap:wrap;}
.org-node{background:#fff;border:2px solid var(--navy);border-radius:8px;padding:.85rem 1.1rem;min-width:150px;text-align:center;box-shadow:0 2px 0 var(--gold);}
.org-node .role{font-family:'Fraunces',serif;font-weight:700;font-size:.95rem;display:block;}
.org-node .name{font-size:.8rem;opacity:.85;}
.divider-eyebrow{text-transform:uppercase;letter-spacing:.12em;font-size:.75rem;color:var(--gold);font-weight:700;}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark app-navbar">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}"><i class="fa-solid fa-sitemap me-2"></i>Struktur Organisasi Kelas</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="fa-solid fa-house me-1"></i>Dashboard</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}" href="{{ route('kelas.index') }}"><i class="fa-solid fa-school me-1"></i>Kelas</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}" href="{{ route('dosen.index') }}"><i class="fa-solid fa-chalkboard-user me-1"></i>Dosen Wali</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('jabatan.*') ? 'active' : '' }}" href="{{ route('jabatan.index') }}"><i class="fa-solid fa-ranking-star me-1"></i>Jabatan</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}"><i class="fa-solid fa-users me-1"></i>Mahasiswa</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('kegiatan.*') ? 'active' : '' }}" href="{{ route('kegiatan.index') }}"><i class="fa-solid fa-calendar-days me-1"></i>Kegiatan</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container-fluid py-4 px-md-5">
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
