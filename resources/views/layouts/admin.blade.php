<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('simnilai.svg') }}?v=1">
    <title>@yield('judul') | SIMNILAI</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #F4F6F8; color: #14213D; font-size: 14px; display: flex; min-height: 100vh; }
        .sb { width: 230px; background: #14213D; color: #CBD5E1; padding: 24px 16px; display: flex; flex-direction: column; gap: 6px; }
        .sb b { color: #fff; font-size: 18px; margin: 0 0 20px 10px; }
        .sb a, .sb span, .sb button { display: block; padding: 10px; border-radius: 8px; color: inherit; text-decoration: none; background: none; border: 0; font: inherit; text-align: left; cursor: pointer; width: 100%; }
        .sb a.aktif { background: #0F766E; color: #fff; }
        .sb span.mati { color: #64748B; cursor: default; }
        .sb form { margin-top: auto; }
        .utama { flex: 1; padding: 28px 36px; min-width: 0; }
        h1 { margin: 0 0 4px; font-size: 24px; }
        .sub { color: #64748B; margin-bottom: 20px; }
        .kartu { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; padding: 18px; }
        .baris { display: flex; gap: 16px; margin-bottom: 20px; flex-wrap: wrap; }
        .baris .kartu { flex: 1; min-width: 150px; }
        .baris em { display: block; font-style: normal; color: #64748B; font-size: 12px; }
        .baris strong { font-size: 28px; }
        table { width: 100%; border-collapse: collapse; background: #fff; border: 1px solid #E2E8F0; }
        th { text-align: left; font-size: 12px; color: #64748B; padding: 12px 14px; border-bottom: 1px solid #E2E8F0; }
        td { padding: 11px 14px; border-bottom: 1px solid #F1F5F9; vertical-align: middle; }
        .tombol { display: inline-block; background: #0F766E; color: #fff; border: 0; border-radius: 8px; padding: 9px 16px; font: inherit; font-weight: 600; text-decoration: none; cursor: pointer; }
        .tombol.o { background: #fff; color: #0F766E; border: 1px solid #0F766E; }
        .kecil { padding: 5px 10px; font-size: 12px; border-radius: 6px; }
        .bahaya { background: #B91C1C; }
        .aksi { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
        .aksi form { margin: 0; }
        .sukses { background: #CCFBF1; color: #0F766E; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        .gagal { background: #FEE2E2; color: #B91C1C; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        .galat { color: #B91C1C; font-size: 12px; margin-top: 4px; }
        .cari { display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap; align-items: center; }
        .cari input { padding: 9px; border: 1px solid #CBD5E1; border-radius: 8px; font: inherit; width: 260px; }
        .form { max-width: 480px; }
        .form label { display: block; font-size: 12px; color: #64748B; margin: 14px 0 4px; }
        .form input { width: 100%; padding: 10px; border: 1px solid #CBD5E1; border-radius: 8px; font: inherit; }
        .form input.salah { border-color: #B91C1C; }
        .halaman { display: flex; gap: 16px; align-items: center; margin-top: 16px; }
        .halaman a { color: #0F766E; font-weight: 600; text-decoration: none; }
        .halaman .mati { color: #94A3B8; }
        .kosong { text-align: center; color: #64748B; padding: 24px; }
        .hero-admin { background: linear-gradient(115deg,#14213D,#0F766E); color: #fff; border-radius: 16px; padding: 26px 30px; margin-bottom: 22px; box-shadow: 0 12px 28px #14213D20; }
        .hero-admin h1 { color: #fff; margin: 8px 0 4px; font-size: 28px; }
        .hero-admin p { color: #D8F3EE; margin: 0; }
        .etiket-admin { color: #99F6E4; font-size: 11px; font-weight: 700; letter-spacing: 1.3px; }
        .grid-admin { display: grid; grid-template-columns: repeat(3,minmax(180px,1fr)); gap: 15px; }
        .kartu-admin { position: relative; display: flex; flex-direction: column; gap: 8px; min-height: 150px; padding: 18px; border-radius: 13px; border: 1px solid #E2E8F0; background: #fff; color: #14213D; text-decoration: none; transition: .18s ease; }
        .kartu-admin:hover,.kartu-admin:focus-visible { transform: translateY(-3px); border-color: #0F766E; box-shadow: 0 10px 25px #14213D12; outline: none; }
        .ikon-admin { color: #0F766E; font-size: 11px; font-weight: 800; letter-spacing: 1px; }
        .panah-admin { position: absolute; top: 16px; right: 18px; color: #0F766E; font-size: 20px; }
        .label-admin { color: #64748B; font-size: 13px; }
        .kartu-admin strong { font-size: 30px; }
        .petunjuk-admin { margin-top: auto; color: #0F766E; font-size: 12px; font-weight: 600; }
        .kartu-catatan { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; border-radius: 12px; padding: 16px 18px; margin-top: 20px; }
        @media(max-width:900px) { .sb { width: 190px; } .utama { padding: 24px; } .grid-admin { grid-template-columns: repeat(2,minmax(160px,1fr)); } }
        @media(max-width:650px) { body { display: block; } .sb { width: 100%; padding: 12px; flex-direction: row; align-items: center; overflow-x: auto; } .sb b { margin: 0 8px 0 0; white-space: nowrap; } .sb a,.sb button { width: auto; white-space: nowrap; } .sb form { margin: 0 0 0 auto; } .utama { padding: 18px 14px; } .grid-admin { grid-template-columns: repeat(2,minmax(0,1fr)); gap: 9px; } .kartu-admin { min-height: 135px; padding: 14px; } .hero-admin { padding: 22px; } }
    </style>
</head>
<body>
    <div class="sb">
        <b>SIMNILAI</b>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}">Dashboard</a>
        <a href="{{ route('admin.mahasiswa.index') }}" class="{{ request()->routeIs('admin.mahasiswa.*') ? 'aktif' : '' }}">Data Mahasiswa</a>
        <a href="{{ route('admin.dosen.index') }}" class="{{ request()->routeIs('admin.dosen.*') ? 'aktif' : '' }}">Data Dosen</a>
        <a href="{{ route('admin.mata-kuliah.index') }}" class="{{ request()->routeIs('admin.mata-kuliah.*') ? 'aktif' : '' }}">Mata Kuliah</a>
        <a href="{{ route('admin.semester.index') }}" class="{{ request()->routeIs('admin.semester.*') ? 'aktif' : '' }}">Semester</a>
        <a href="{{ route('admin.kelas.index') }}" class="{{ request()->routeIs('admin.kelas.*') ? 'aktif' : '' }}">Kelas &amp; Jadwal</a>
        <a href="{{ route('admin.pengumuman.index') }}" class="{{ request()->routeIs('admin.pengumuman.*') ? 'aktif' : '' }}">Pengumuman</a>
        <a href="{{ route('api.docs') }}">Dokumentasi API ↗</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </div>
    <div class="utama">
        @if (session('sukses'))
            <div class="sukses">{{ session('sukses') }}</div>
        @endif
        @if (session('galat'))
            <div class="gagal">{{ session('galat') }}</div>
        @endif
        @yield('isi')
    </div>
</body>
</html>
