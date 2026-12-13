@extends('layouts.admin')
@section('judul', 'Ubah Mahasiswa')
@section('isi')
    <h1>Ubah Mahasiswa</h1>
    <div class="sub">Mengubah NIM juga mengubah username login mahasiswa ini.</div>

    <div class="kartu form">
        <form method="POST" action="{{ route('admin.mahasiswa.update', $mahasiswa) }}">
            @csrf
            @method('PUT')
            @include('admin.mahasiswa._form')
            <div style="margin-top:20px; display:flex; gap:8px">
                <button type="submit" class="tombol">Simpan perubahan</button>
                <a href="{{ route('admin.mahasiswa.index') }}" class="tombol o">Batal</a>
            </div>
        </form>
    </div>
@endsection
