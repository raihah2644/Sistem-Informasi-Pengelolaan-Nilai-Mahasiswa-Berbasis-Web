@extends('layouts.admin')
@section('judul', 'Tambah Kelas')
@section('isi')<h1>Tambah Kelas &amp; Jadwal</h1><div class="sub">Lengkapi informasi kelas dan jadwal perkuliahan.</div><form class="kartu form" method="POST" action="{{ route('admin.kelas.store') }}">@csrf @include('admin.kelas._form')<p><button class="tombol">Simpan</button> <a class="tombol o" href="{{ route('admin.kelas.index') }}">Batal</a></p></form>@endsection
