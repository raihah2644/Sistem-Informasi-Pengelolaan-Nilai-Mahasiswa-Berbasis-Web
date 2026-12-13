@extends('layouts.admin')
@section('judul', 'Dashboard Admin')
@section('isi')
    <div class="hero-admin"><div><span class="etiket-admin">PANEL ADMINISTRATOR</span><h1>Dashboard</h1><p>Selamat datang, {{ auth()->user()->username }}. Pilih ringkasan untuk membuka tabel datanya.</p></div></div>

    @php
        $tautan = [
            'Mahasiswa' => route('admin.mahasiswa.index'),
            'Dosen' => route('admin.dosen.index'),
            'Mata Kuliah' => route('admin.mata-kuliah.index'),
            'Kelas' => route('admin.kelas.index'),
            'Semester' => route('admin.semester.index'),
            'Pengumuman' => route('admin.pengumuman.index'),
        ];
        $ikon = ['Mahasiswa' => '01', 'Dosen' => '02', 'Mata Kuliah' => '03', 'Kelas' => '04', 'Semester' => '05', 'Pengumuman' => '06'];
    @endphp
    <div class="grid-admin">
        @foreach ($jumlah as $label => $angka)
            <a class="kartu-admin" href="{{ $tautan[$label] }}">
                <span class="ikon-admin">{{ $ikon[$label] }}</span><span class="panah-admin">↗</span>
                <span class="label-admin">{{ $label }}</span><strong>{{ $angka }}</strong>
                <span class="petunjuk-admin">Buka tabel {{ strtolower($label) }}</span>
            </a>
        @endforeach
    </div>
    <div class="kartu-catatan"><strong>Langkah kerja:</strong> atur semester aktif, buat kelas dan jadwal, lalu kelola pengumuman untuk pengguna.</div>
@endsection
