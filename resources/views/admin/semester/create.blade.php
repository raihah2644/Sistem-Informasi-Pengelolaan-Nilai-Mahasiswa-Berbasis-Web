@extends('layouts.admin')
@section('judul', 'Tambah Semester')
@section('isi')<h1>Tambah Semester</h1><div class="sub">Masukkan tahun ajaran dan periodenya.</div><form class="kartu form" method="POST" action="{{ route('admin.semester.store') }}">@csrf @include('admin.semester._form')<p><button class="tombol">Simpan</button> <a class="tombol o" href="{{ route('admin.semester.index') }}">Batal</a></p></form>@endsection
