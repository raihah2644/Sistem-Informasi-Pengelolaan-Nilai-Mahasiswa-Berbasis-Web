@extends('layouts.app')
@section('judul', 'Kelola Kelas')
@section('isi')
<main style="max-width:1400px;margin:auto">
    <h1>{{ $kelas->mataKuliah->kode }} — {{ $kelas->mataKuliah->nama }} ({{ $kelas->nama_kelas }})</h1>
    <div class="sub">{{ $kelas->semester->tahun_ajaran }} {{ ucfirst($kelas->semester->periode) }} · {{ $kelas->hari }} {{ substr($kelas->jam_mulai,0,5) }}–{{ substr($kelas->jam_selesai,0,5) }} · {{ $kelas->ruangan }}</div>
    <a class="tautan-baris" href="{{ route('dosen.dashboard') }}">← Kembali ke daftar kelas</a>

    <div class="grid-peran" style="margin-top:20px">
        <button type="button" class="kartu kartu-peran" data-panel="nilai"><span>Mahasiswa di kelas · buka nilai</span><strong>{{ $krs->count() }}</strong></button>
        <button type="button" class="kartu kartu-peran" data-panel="nilai"><span>Nilai tersimpan · buka tabel</span><strong>{{ $krs->filter(fn($item) => $item->nilai?->nilai_akhir !== null)->count() }}</strong></button>
        <button type="button" class="kartu kartu-peran" data-panel="absensi"><span>Pertemuan · buka absensi</span><strong>{{ $pertemuan->count() }}</strong></button>
        <button type="button" class="kartu kartu-peran" data-panel="pengumuman"><span>Pengumuman · buka bagian</span><strong>{{ $pengumuman->count() }}</strong></button>
    </div>

    <nav class="tabs-peran" aria-label="Data kelas dosen">
        <button type="button" class="tab-dosen aktif" data-panel="nilai" role="tab" aria-selected="true">Nilai &amp; Rekap</button>
        <button type="button" class="tab-dosen" data-panel="absensi" role="tab" aria-selected="false">Absensi &amp; Pertemuan</button>
        <button type="button" class="tab-dosen" data-panel="pengumuman" role="tab" aria-selected="false">Pengumuman</button>
    </nav>

    <section class="panel-dosen kartu" data-section="nilai">
        <div class="cta-mhs"><div><h2 style="margin:0">Input / Edit Nilai</h2><p class="sub" style="margin:5px 0 0">Nilai akhir dan grade dihitung otomatis.</p></div><a class="tombol" href="{{ route('dosen.kelas.nilai.ekspor',$kelas) }}">Ekspor Rekap CSV</a></div>
        <form method="POST" action="{{ route('dosen.kelas.nilai',$kelas) }}">@csrf @method('PUT')
            <div style="overflow-x:auto"><table><thead><tr><th>Mahasiswa</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Nilai Akhir</th><th>Grade</th></tr></thead><tbody>
            @forelse($krs as $i => $item)<tr><td>{{ $item->mahasiswa->nim }} · {{ $item->mahasiswa->nama }}<input type="hidden" name="nilai[{{ $i }}][krs_id]" value="{{ $item->id }}"></td>
            @foreach(['tugas','uts','uas'] as $komponen)<td><input type="number" min="0" max="100" step="0.01" name="nilai[{{ $i }}][{{ $komponen }}]" value="{{ old("nilai.$i.$komponen",$item->nilai?->{$komponen}) }}" style="width:90px"></td>@endforeach
            <td>{{ $item->nilai?->nilai_akhir ?? '—' }}</td><td>{{ $item->nilai?->grade ?? '—' }}</td></tr>
            @empty<tr><td colspan="6" class="kosong">Belum ada mahasiswa di kelas ini.</td></tr>@endforelse
            </tbody></table></div>
            @if($krs->isNotEmpty())<p class="sub" style="margin-top:12px">Bobot saat ini: tugas 30%, UTS 30%, UAS 40%.</p><button class="tombol">Simpan Nilai</button>@endif
        </form>
    </section>

    <section class="panel-dosen kartu" data-section="absensi" hidden>
        <h2 style="margin-top:0">Absensi &amp; Pertemuan</h2>
        <p class="sub">Buat sesi sesuai jadwal aktual. Jika kuliah digeser, ubah tanggal dan jam mulai; jam selesai mengikuti durasi kelas. Daftar mahasiswa otomatis mengikuti KRS kelas ini.</p>
        <form class="kartu" method="POST" action="{{ route('dosen.kelas.pertemuan.store',$kelas) }}">@csrf
            <h3 style="margin-top:0">Jadwalkan pertemuan</h3>
            <label>Pertemuan ke <input type="number" name="pertemuan_ke" min="1" max="16" required value="{{ old('pertemuan_ke', $pertemuan->count()+1) }}"></label>
            <label>Tanggal aktual <input type="date" name="tanggal" required value="{{ old('tanggal',now()->toDateString()) }}"></label>
            <label>Jam mulai <input type="time" name="jam_mulai" required value="{{ old('jam_mulai',substr($kelas->jam_mulai,0,5)) }}"></label>
            <p class="sub">Durasi mengikuti jadwal kelas: {{ substr($kelas->jam_mulai,0,5) }}–{{ substr($kelas->jam_selesai,0,5) }} ({{ \Carbon\Carbon::parse($kelas->jam_mulai)->diffInMinutes(\Carbon\Carbon::parse($kelas->jam_selesai)) }} menit).</p>
            <p><input type="hidden" name="is_terbuka" value="0"><label><input type="checkbox" name="is_terbuka" value="1" checked> Buka check-in mahasiswa</label></p>
            <button class="tombol">Buat Pertemuan</button>
        </form>
        @forelse($pertemuan as $sesi)
            <details class="absensi-kelas"><summary>Pertemuan {{ $sesi->pertemuan_ke }} · {{ $sesi->tanggal->format('d/m/Y') }} · {{ substr($sesi->jam_mulai,0,5) }}–{{ substr($sesi->jam_selesai,0,5) }} · {{ $sesi->is_terbuka ? 'Check-in dibuka' : 'Ditutup' }}</summary>
                <div class="isi-absensi">
                    <form class="kartu" method="POST" action="{{ route('dosen.pertemuan.update',$sesi) }}">@csrf @method('PATCH')
                        <strong>Ubah jadwal aktual</strong><br>
                        <label>Tanggal <input type="date" name="tanggal" required value="{{ $sesi->tanggal->format('Y-m-d') }}"></label>
                        <label>Jam mulai <input type="time" name="jam_mulai" required value="{{ substr($sesi->jam_mulai,0,5) }}"></label>
                        <p class="sub">Jam selesai otomatis {{ \Carbon\Carbon::parse($kelas->jam_mulai)->diffInMinutes(\Carbon\Carbon::parse($kelas->jam_selesai)) }} menit setelah mulai.</p>
                        <button class="tombol ringan">Simpan Perubahan Waktu</button>
                    </form>
                    <form method="POST" action="{{ route('dosen.pertemuan.absensi.update',$sesi) }}">@csrf @method('PUT')
                        <div style="overflow-x:auto"><table><thead><tr><th>Mahasiswa</th><th>Status saat ini / status akhir</th></tr></thead><tbody>
                        @forelse($krs as $item)@php $catatan=$sesi->absensi->firstWhere('mahasiswa_id',$item->mahasiswa_id); @endphp
                            <tr><td>{{ $item->mahasiswa->nim }} · {{ $item->mahasiswa->nama }}</td><td><select name="status[{{ $item->mahasiswa_id }}]" required>@foreach(\App\Models\Absensi::STATUS as $status)<option value="{{ $status }}" @selected(($catatan?->status ?? 'alpa')===$status)>{{ ucfirst($status) }}{{ !$catatan && $status==='alpa' ? ' (belum check-in)' : '' }}</option>@endforeach</select></td></tr>
                        @empty<tr><td colspan="2" class="kosong">Belum ada mahasiswa di KRS kelas ini.</td></tr>@endforelse
                        </tbody></table></div>
                        @if($krs->isNotEmpty())<p><button class="tombol">Simpan Rekap Kehadiran</button></p>@endif
                    </form>
                    @if($sesi->is_terbuka)<form method="POST" action="{{ route('dosen.pertemuan.tutup',$sesi) }}" onsubmit="return confirm('Tutup pertemuan? Mahasiswa yang belum check-in akan ditandai alpa.')">@csrf<button class="tombol bahaya">Tutup Check-in</button></form>@else<form method="POST" action="{{ route('dosen.pertemuan.buka',$sesi) }}">@csrf<button class="tombol">Buka Check-in</button></form>@endif
                    <p class="sub">Sudah check-in: {{ $sesi->absensi->where('status','hadir')->count() }} dari {{ $krs->count() }} mahasiswa.</p>
                </div>
            </details>
        @empty<div class="kartu">Belum ada sesi pertemuan. Buat sesi untuk membuka check-in mahasiswa.</div>@endforelse
    </section>

    <section class="panel-dosen kartu" data-section="pengumuman" hidden>
        <h2 style="margin-top:0">Pengumuman Kelas</h2>
        <form class="kartu" method="POST" action="{{ route('dosen.kelas.pengumuman',$kelas) }}">@csrf
            <p><label>Judul<br><input name="judul" required maxlength="150"></label></p>
            <p><label>Isi<br><textarea name="isi" required rows="4" style="width:100%"></textarea></label></p>
            <p><label>Tanggal<br><input type="date" name="tanggal" required value="{{ now()->toDateString() }}"></label></p>
            <button class="tombol">Terbitkan Pengumuman</button>
        </form>
        @forelse($pengumuman as $p)<article class="kartu"><strong>{{ $p->judul }}</strong> · {{ $p->tanggal->format('d/m/Y') }}<p>{{ $p->isi }}</p></article>@empty<p class="kosong">Belum ada pengumuman.</p>@endforelse
    </section>
</main>
@endsection
@push('skrip')
<script>
    (() => {
        const tabKey = 'simnilai-dosen-tab';
        const tabs = [...document.querySelectorAll('.tab-dosen')];
        const panels = [...document.querySelectorAll('.panel-dosen')];
        const bukaPanel = (id) => {
            tabs.forEach((tab) => {
                const aktif = tab.dataset.panel === id;
                tab.classList.toggle('aktif', aktif);
                tab.setAttribute('aria-selected', aktif ? 'true' : 'false');
            });
            panels.forEach((panel) => panel.hidden = panel.dataset.section !== id);
            sessionStorage.setItem(tabKey, id);
        };
        document.querySelectorAll('[data-panel]').forEach((button) => button.addEventListener('click', () => bukaPanel(button.dataset.panel)));
        const panelHash = window.location.hash.slice(1);
        const panelHashValid = ['nilai', 'absensi', 'pengumuman'].includes(panelHash);
        bukaPanel(panelHashValid ? panelHash : (sessionStorage.getItem(tabKey) || 'nilai'));
    })();
</script>
@endpush
