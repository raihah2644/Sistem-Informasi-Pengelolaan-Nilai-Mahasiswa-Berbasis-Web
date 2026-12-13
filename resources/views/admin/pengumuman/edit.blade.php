@extends('layouts.admin')
@section('judul','Ubah Pengumuman')
@section('isi')<h1>Ubah Pengumuman Umum</h1><form class="kartu form" method="POST" action="{{ route('admin.pengumuman.update',$pengumuman) }}">@csrf @method('PUT') @include('admin.pengumuman._form')<p><button class="tombol">Simpan Perubahan</button> <a class="tombol o" href="{{ route('admin.pengumuman.index') }}">Batal</a></p></form>@endsection
