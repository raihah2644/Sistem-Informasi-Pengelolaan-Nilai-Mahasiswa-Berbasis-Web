@extends('layouts.admin')
@section('judul', 'Kelas & Jadwal')
@section('isi')
    <h1>Kelas &amp; Jadwal</h1><div class="sub">Atur kelas, dosen pengampu, semester, dan waktu kuliah.</div>
    <form method="GET" action="{{ route('admin.kelas.index') }}" class="cari"><input name="cari" value="{{ $cari }}" placeholder="Cari kelas atau mata kuliah"><button class="tombol o">Cari</button>@if($cari !== '')<a class="tombol o" href="{{ route('admin.kelas.index') }}">Reset</a>@endif<a href="{{ route('admin.kelas.create') }}" class="tombol" style="margin-left:auto">Tambah Kelas &amp; Jadwal</a></form>
    <table><tr><th>No</th><th>Mata Kuliah</th><th>Kelas</th><th>Dosen</th><th>Semester</th><th>Jadwal</th><th>Ruangan</th><th>Aksi</th></tr>
    @forelse($kelas as $k)<tr><td>{{ $kelas->firstItem() + $loop->index }}</td><td>{{ $k->mataKuliah->kode }} — {{ $k->mataKuliah->nama }}</td><td>{{ $k->nama_kelas }}</td><td>{{ $k->dosen->nama }}</td><td>{{ $k->semester->tahun_ajaran }} {{ ucfirst($k->semester->periode) }}</td><td>{{ $k->hari }}, {{ substr($k->jam_mulai,0,5) }}–{{ substr($k->jam_selesai,0,5) }}</td><td>{{ $k->ruangan }}</td><td><div class="aksi"><a class="tombol o kecil" href="{{ route('admin.kelas.edit',$k) }}">Ubah</a><form method="POST" action="{{ route('admin.kelas.destroy',$k) }}" onsubmit="return confirm('Hapus kelas ini?')">@csrf @method('DELETE')<button class="tombol bahaya kecil">Hapus</button></form></div></td></tr>@empty<tr><td colspan="8" class="kosong">Belum ada data kelas.</td></tr>@endforelse</table>
    {{ $kelas->links('pagination.simple') }}
@endsection
