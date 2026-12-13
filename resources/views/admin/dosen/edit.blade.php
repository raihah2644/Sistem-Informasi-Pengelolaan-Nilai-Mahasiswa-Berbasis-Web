@extends('layouts.admin')
@section('judul', 'Ubah Dosen')
@section('isi')
    <h1>Ubah Dosen</h1>
    <div class="sub">Mengubah NIDN juga mengubah username login dosen ini.</div>

    <div class="kartu form">
        <form method="POST" action="{{ route('admin.dosen.update', $dosen) }}">
            @csrf
            @method('PUT')
            @include('admin.dosen._form')
            <div style="margin-top:20px; display:flex; gap:8px">
                <button type="submit" class="tombol">Simpan perubahan</button>
                <a href="{{ route('admin.dosen.index') }}" class="tombol o">Batal</a>
            </div>
        </form>
    </div>
@endsection
