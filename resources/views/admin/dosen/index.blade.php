@extends('layouts.admin')
@section('judul', 'Data Dosen')
@section('isi')
    <h1>Data Dosen</h1>
    <div class="sub">Kelola data dosen dan akun login mereka.</div>

    <form method="GET" action="{{ route('admin.dosen.index') }}" class="cari">
        <input name="cari" value="{{ $cari }}" placeholder="Cari NIDN atau nama">
        <button type="submit" class="tombol o">Cari</button>
        @if ($cari !== '')
            <a href="{{ route('admin.dosen.index') }}" class="tombol o">Reset</a>
        @endif
        <a href="{{ route('admin.dosen.create') }}" class="tombol" style="margin-left:auto">Tambah Dosen</a>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>NIDN</th>
            <th>Nama</th>
            <th>Kelas diampu</th>
            <th>Aksi</th>
        </tr>
        @forelse ($dosen as $d)
            <tr>
                <td>{{ $dosen->firstItem() + $loop->index }}</td>
                <td>{{ $d->nidn }}</td>
                <td>{{ $d->nama }}</td>
                <td>{{ $d->kelas_count }}</td>
                <td>
                    <div class="aksi">
                        <a href="{{ route('admin.dosen.edit', $d) }}" class="tombol o kecil">Ubah</a>

                        <form method="POST" action="{{ route('admin.dosen.reset-password', $d) }}"
                              onsubmit="return confirm('Reset password dosen ini menjadi dosen123?')">
                            @csrf
                            <button type="submit" class="tombol o kecil">Reset password</button>
                        </form>

                        <form method="POST" action="{{ route('admin.dosen.destroy', $d) }}"
                              onsubmit="return confirm('Hapus dosen ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tombol bahaya kecil">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="kosong">Belum ada data dosen.</td></tr>
        @endforelse
    </table>

    {{ $dosen->links('pagination.simple') }}
@endsection
