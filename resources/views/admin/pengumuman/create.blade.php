@extends('layouts.admin')
@section('judul','Buat Pengumuman')
@section('isi')<h1>Buat Pengumuman Umum</h1><form class="kartu form" method="POST" action="{{ route('admin.pengumuman.store') }}">@csrf @include('admin.pengumuman._form')<p><button class="tombol">Terbitkan</button> <a class="tombol o" href="{{ route('admin.pengumuman.index') }}">Batal</a></p></form>@endsection
