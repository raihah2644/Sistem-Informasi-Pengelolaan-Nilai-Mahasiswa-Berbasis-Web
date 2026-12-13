@extends('layouts.admin')
@section('judul', 'Semester')
@section('isi')
    <h1>Semester</h1><div class="sub">Atur tahun ajaran dan semester yang sedang berjalan.</div>
    <div class="cari"><a href="{{ route('admin.semester.create') }}" class="tombol" style="margin-left:auto">Tambah Semester</a></div>
    <table><tr><th>No</th><th>Tahun Ajaran</th><th>Periode</th><th>Kelas</th><th>Status</th><th>Aksi</th></tr>
    @forelse ($semester as $s)<tr><td>{{ $semester->firstItem() + $loop->index }}</td><td>{{ $s->tahun_ajaran }}</td><td>{{ ucfirst($s->periode) }}</td><td>{{ $s->kelas_count }}</td><td>{{ $s->is_aktif ? 'Aktif' : 'Tidak aktif' }}</td><td><div class="aksi">
        @unless($s->is_aktif)<form method="POST" action="{{ route('admin.semester.aktifkan', $s) }}">@csrf<button class="tombol kecil">Aktifkan</button></form>@endunless
        <a class="tombol o kecil" href="{{ route('admin.semester.edit', $s) }}">Ubah</a>
        <form method="POST" action="{{ route('admin.semester.destroy', $s) }}" onsubmit="return confirm('Hapus semester ini?')">@csrf @method('DELETE')<button class="tombol bahaya kecil">Hapus</button></form>
    </div></td></tr>@empty<tr><td colspan="6" class="kosong">Belum ada data semester.</td></tr>@endforelse
    </table>{{ $semester->links('pagination.simple') }}
@endsection
