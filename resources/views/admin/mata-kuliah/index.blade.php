@extends('layouts.admin')
@section('judul', 'Mata Kuliah')
@section('isi')
    <h1>Mata Kuliah</h1>
    <div class="sub">Daftar mata kuliah di kurikulum.</div>

    <form method="GET" action="{{ route('admin.mata-kuliah.index') }}" class="cari">
        <input name="cari" value="{{ $cari }}" placeholder="Cari kode atau nama">
        <button type="submit" class="tombol o">Cari</button>
        @if ($cari !== '')
            <a href="{{ route('admin.mata-kuliah.index') }}" class="tombol o">Reset</a>
        @endif
        <a href="{{ route('admin.mata-kuliah.create') }}" class="tombol" style="margin-left:auto">Tambah Mata Kuliah</a>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>SKS</th>
            <th>Jumlah kelas</th>
            <th>Aksi</th>
        </tr>
        @forelse ($mataKuliah as $mk)
            <tr>
                <td>{{ $mataKuliah->firstItem() + $loop->index }}</td>
                <td>{{ $mk->kode }}</td>
                <td>{{ $mk->nama }}</td>
                <td>{{ $mk->sks }}</td>
                <td>{{ $mk->kelas_count }}</td>
                <td>
                    <div class="aksi">
                        <a href="{{ route('admin.mata-kuliah.edit', $mk) }}" class="tombol o kecil">Ubah</a>

                        <form method="POST" action="{{ route('admin.mata-kuliah.destroy', $mk) }}"
                              onsubmit="return confirm('Hapus mata kuliah ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tombol bahaya kecil">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="kosong">Belum ada data mata kuliah.</td></tr>
        @endforelse
    </table>

    {{ $mataKuliah->links('pagination.simple') }}
@endsection
