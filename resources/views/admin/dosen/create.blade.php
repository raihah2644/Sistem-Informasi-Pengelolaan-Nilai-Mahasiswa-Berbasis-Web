@extends('layouts.admin')
@section('judul', 'Tambah Dosen')
@section('isi')
    <h1>Tambah Dosen</h1>
    <div class="sub">Username login diisi NIDN, dan password awal adalah dosen123.</div>

    <div class="kartu form">
        <form method="POST" action="{{ route('admin.dosen.store') }}">
            @csrf
            @include('admin.dosen._form')
            <div style="margin-top:20px; display:flex; gap:8px">
                <button type="submit" class="tombol">Simpan</button>
                <a href="{{ route('admin.dosen.index') }}" class="tombol o">Batal</a>
            </div>
        </form>
    </div>
@endsection
