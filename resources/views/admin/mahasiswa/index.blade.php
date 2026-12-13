@extends('layouts.admin')
@section('judul', 'Data Mahasiswa')
@section('isi')
    <h1>Data Mahasiswa</h1>
    <div class="sub">Kelola data mahasiswa dan akun login mereka.</div>

    <form method="GET" action="{{ route('admin.mahasiswa.index') }}" class="cari">
        <input name="cari" value="{{ $cari }}" placeholder="Cari NIM atau nama">
        <button type="submit" class="tombol o">Cari</button>
        @if ($cari !== '')
            <a href="{{ route('admin.mahasiswa.index') }}" class="tombol o">Reset</a>
        @endif
        <a href="{{ route('admin.mahasiswa.create') }}" class="tombol" style="margin-left:auto">Tambah Mahasiswa</a>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program studi</th>
            <th>Angkatan</th>
            <th>Aksi</th>
        </tr>
        @forelse ($mahasiswa as $m)
            <tr>
                <td>{{ $mahasiswa->firstItem() + $loop->index }}</td>
                <td>{{ $m->nim }}</td>
                <td>{{ $m->nama }}</td>
                <td>{{ $m->prodi }}</td>
                <td>{{ $m->angkatan }}</td>
                <td>
                    <div class="aksi">
                        <a href="{{ route('admin.mahasiswa.edit', $m) }}" class="tombol o kecil">Ubah</a>

                        <form method="POST" action="{{ route('admin.mahasiswa.reset-password', $m) }}"
                              onsubmit="return confirm('Reset password mahasiswa ini menjadi NIM?')">
                            @csrf
                            <button type="submit" class="tombol o kecil">Reset password</button>
                        </form>

                        <form method="POST" action="{{ route('admin.mahasiswa.destroy', $m) }}"
                              onsubmit="return confirm('Hapus mahasiswa ini? KRS, nilai, dan absensinya ikut terhapus.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tombol bahaya kecil">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="kosong">Belum ada data mahasiswa.</td></tr>
        @endforelse
    </table>

    {{ $mahasiswa->links('pagination.simple') }}
@endsection
