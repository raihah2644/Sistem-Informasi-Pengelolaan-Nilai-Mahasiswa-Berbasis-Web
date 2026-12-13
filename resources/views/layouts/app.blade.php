<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('simnilai.svg') }}?v=1">
    <title>@yield('judul') | SIMNILAI</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #F4F6F8; color: #14213D; }
        .bar { background: #14213D; color: #fff; padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; }
        .bar b { font-size: 18px; }
        .bar button { background: #0F766E; color: #fff; border: 0; border-radius: 6px; padding: 8px 16px; cursor: pointer; }
        .isi { padding: 28px; }
        .kartu { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px; margin-bottom: 20px; }
        .sub { color: #64748B; margin: 6px 0 20px; }
        table { width: 100%; border-collapse: collapse; background: #fff; border: 1px solid #E2E8F0; }
        th { text-align: left; font-size: 12px; color: #64748B; padding: 12px 14px; border-bottom: 1px solid #E2E8F0; }
        td { padding: 11px 14px; border-bottom: 1px solid #F1F5F9; vertical-align: middle; }
        .tombol { display: inline-block; background: #0F766E; color: #fff; border: 0; border-radius: 7px; padding: 8px 12px; font: inherit; cursor: pointer; }
        .tombol.bahaya { background: #B91C1C; }
        .sukses, .gagal { padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        .sukses { background: #CCFBF1; color: #0F766E; }
        .gagal { background: #FEE2E2; color: #B91C1C; }
        .galat { color: #B91C1C; font-size: 13px; margin: 8px 0; }
        .kosong { color: #64748B; text-align: center; padding: 20px; }
        .halaman-mhs { max-width: 1440px; margin: 0 auto; }
        .hero-mhs { background: linear-gradient(120deg,#14213D,#0F766E); color: #fff; border-radius: 18px; padding: 28px; margin-bottom: 20px; box-shadow: 0 12px 30px #14213D20; }
        .hero-mhs h1 { margin: 0; font-size: 28px; }
        .hero-mhs p { color: #D8F3EE; margin: 8px 0 0; }
        .ringkasan-mhs { display: grid; grid-template-columns: repeat(5,minmax(130px,1fr)); gap: 12px; margin-bottom: 20px; }
        .angka-mhs { text-align: left; color: #14213D; border: 1px solid #E2E8F0; transition: .18s ease; }
        .angka-mhs:hover,.angka-mhs:focus-visible { transform: translateY(-2px); border-color: #0F766E; box-shadow: 0 8px 20px #14213D12; outline: none; }
        .angka-mhs span { display: block; color: #64748B; font-size: 12px; margin-bottom: 7px; }
        .angka-mhs strong { font-size: 25px; }
        .navigasi-mhs { display: flex; gap: 8px; overflow-x: auto; padding: 4px 0 14px; }
        .tab-mhs { flex: 0 0 auto; background: #E2E8F0; color: #334155; border: 0; border-radius: 9px; padding: 10px 15px; font: inherit; font-weight: 600; cursor: pointer; }
        .tab-mhs:hover,.tab-mhs.aktif { background: #0F766E; color: #fff; }
        .panel-mhs { background: #fff; border: 1px solid #E2E8F0; border-radius: 14px; padding: 20px; box-shadow: 0 5px 18px #14213D08; }
        .panel-mhs[hidden] { display: none; }
        .panel-mhs h2 { margin: 0 0 5px; }
        .panel-mhs .sub { margin: 0 0 18px; }
        .tabel-bungkus { width: 100%; overflow-x: auto; border-radius: 10px; }
        .tabel-bungkus table { min-width: 720px; }
        .panel-mhs tbody tr:hover { background: #F0FDFA; }
        .status-pill { display: inline-block; padding: 4px 9px; border-radius: 99px; background: #CCFBF1; color: #0F766E; font-size: 12px; font-weight: 700; }
        .absensi-kelas { border: 1px solid #E2E8F0; border-radius: 11px; margin: 10px 0; overflow: hidden; }
        .absensi-kelas summary { cursor: pointer; list-style: none; padding: 15px 17px; background: #F8FAFC; font-weight: 700; }
        .absensi-kelas summary::-webkit-details-marker { display: none; }
        .absensi-kelas summary::after { content: '+'; float: right; color: #0F766E; font-size: 18px; }
        .absensi-kelas[open] summary::after { content: '−'; }
        .absensi-kelas .isi-absensi { padding: 14px; }
        .tombol.ringan { color: #0F766E; background: #CCFBF1; }
        .cta-mhs { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin: 0 0 14px; }
        .hero-peran { background: linear-gradient(120deg,#14213D,#0F766E); color: white; border-radius: 16px; padding: 26px; margin-bottom: 18px; box-shadow: 0 12px 28px #14213D20; }
        .hero-peran h1 { color: white; margin: 0 0 6px; }
        .hero-peran p { color: #D8F3EE; margin: 0; }
        .grid-peran { display: grid; grid-template-columns: repeat(4,minmax(140px,1fr)); gap: 12px; margin: 18px 0; }
        .kartu-peran { display: block; width: 100%; color: #14213D; text-align: left; font: inherit; cursor: pointer; text-decoration: none; border: 1px solid #E2E8F0; transition: .18s ease; }
        .kartu-peran:hover,.kartu-peran:focus-visible { transform: translateY(-2px); border-color: #0F766E; box-shadow: 0 8px 20px #14213D12; outline: none; }
        .kartu-peran span { display: block; color: #64748B; font-size: 12px; margin-bottom: 8px; }
        .kartu-peran strong { font-size: 26px; }
        .tabs-peran { display: flex; gap: 8px; flex-wrap: wrap; margin: 18px 0; }
        .tabs-peran a { display: inline-block; text-decoration: none; color: #0F766E; background: #CCFBF1; border-radius: 8px; padding: 9px 13px; font-weight: 700; }
        .tabs-peran button { display: inline-block; border: 0; text-decoration: none; color: #0F766E; background: #CCFBF1; border-radius: 8px; padding: 9px 13px; font: inherit; font-weight: 700; cursor: pointer; }
        .tabs-peran button.aktif { color: #fff; background: #0F766E; }
        .tabs-peran a:hover { color: white; background: #0F766E; }
        .tabs-peran button:hover { color: white; background: #0F766E; }
        .panel-dosen[hidden] { display: none; }
        .baris-dosen:hover { background: #F0FDFA; }
        .tautan-baris { color: #0F766E; font-weight: 700; text-decoration: none; }
        .tautan-baris:hover { text-decoration: underline; }
        @media(max-width:800px) { .grid-peran { grid-template-columns: repeat(2,minmax(130px,1fr)); } }
        @media(max-width:600px) { .isi { padding: 16px; } .hero-peran { padding: 21px; } }
        @media(max-width:900px) { .ringkasan-mhs { grid-template-columns: repeat(3,minmax(110px,1fr)); } }
        @media(max-width:600px) { .isi { padding: 16px; } .hero-mhs { padding: 22px; } .hero-mhs h1 { font-size: 23px; } .ringkasan-mhs { grid-template-columns: repeat(2,minmax(0,1fr)); gap: 8px; } .angka-mhs { padding: 14px; } .panel-mhs { padding: 14px; } }
    </style>
</head>
<body>
    <div class="bar">
        <b>SIMNILAI</b>
        <a href="{{ route('api.docs') }}" style="color:#CCFBF1;text-decoration:none;margin-left:auto;margin-right:18px">Dokumentasi API</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </div>
    <div class="isi">
        @if (session('sukses'))<div class="sukses">{{ session('sukses') }}</div>@endif
        @if (session('galat'))<div class="gagal">{{ session('galat') }}</div>@endif
        @if ($errors->any())<div class="gagal">{{ $errors->first() }}</div>@endif
        @yield('isi')
    </div>
    @stack('skrip')
</body>
</html>
