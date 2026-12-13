@extends('layouts.admin')
@section('judul', 'Tambah Mata Kuliah')
@section('isi')
    <h1>Tambah Mata Kuliah</h1>
    <div class="sub">Kode otomatis disimpan dengan huruf besar.</div>

    <div class="kartu form">
        <form method="POST" action="{{ route('admin.mata-kuliah.store') }}">
            @csrf
            @include('admin.mata-kuliah._form')
            <div style="margin-top:20px; display:flex; gap:8px">
                <button type="submit" class="tombol">Simpan</button>
                <a href="{{ route('admin.mata-kuliah.index') }}" class="tombol o">Batal</a>
            </div>
        </form>
    </div>
@endsection
