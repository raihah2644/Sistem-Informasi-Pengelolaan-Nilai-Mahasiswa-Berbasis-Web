@extends('layouts.admin')
@section('judul', 'Ubah Kelas')
@section('isi')<h1>Ubah Kelas &amp; Jadwal</h1><div class="sub">Perbarui informasi kelas dan jadwal perkuliahan.</div><form class="kartu form" method="POST" action="{{ route('admin.kelas.update',$kelas) }}">@csrf @method('PUT') @include('admin.kelas._form')<p><button class="tombol">Simpan Perubahan</button> <a class="tombol o" href="{{ route('admin.kelas.index') }}">Batal</a></p></form>@endsection
