@extends('layouts.admin')
@section('judul', 'Tambah Mahasiswa')
@section('isi')
    <h1>Tambah Mahasiswa</h1>
    <div class="sub">Username login diisi NIM, dan password awal sama dengan NIM.</div>

    <div class="kartu form">
        <form method="POST" action="{{ route('admin.mahasiswa.store') }}">
            @csrf
            @include('admin.mahasiswa._form')
            <div style="margin-top:20px; display:flex; gap:8px">
                <button type="submit" class="tombol">Simpan</button>
                <a href="{{ route('admin.mahasiswa.index') }}" class="tombol o">Batal</a>
            </div>
        </form>
    </div>
@endsection
