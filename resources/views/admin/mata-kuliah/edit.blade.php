@extends('layouts.admin')
@section('judul', 'Ubah Mata Kuliah')
@section('isi')
    <h1>Ubah Mata Kuliah</h1>
    <div class="sub">Perubahan kode, nama, atau SKS berlaku untuk semua kelas mata kuliah ini.</div>

    <div class="kartu form">
        <form method="POST" action="{{ route('admin.mata-kuliah.update', $mataKuliah) }}">
            @csrf
            @method('PUT')
            @include('admin.mata-kuliah._form')
            <div style="margin-top:20px; display:flex; gap:8px">
                <button type="submit" class="tombol">Simpan perubahan</button>
                <a href="{{ route('admin.mata-kuliah.index') }}" class="tombol o">Batal</a>
            </div>
        </form>
    </div>
@endsection
