@extends('layouts.admin')
@section('judul', 'Ubah Semester')
@section('isi')<h1>Ubah Semester</h1><div class="sub">Perbarui tahun ajaran atau status semester.</div><form class="kartu form" method="POST" action="{{ route('admin.semester.update', $semester) }}">@csrf @method('PUT') @include('admin.semester._form')<p><button class="tombol">Simpan Perubahan</button> <a class="tombol o" href="{{ route('admin.semester.index') }}">Batal</a></p></form>@endsection
