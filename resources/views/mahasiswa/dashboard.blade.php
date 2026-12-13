@extends('layouts.app')
@section('judul', 'Dashboard Mahasiswa')
@section('isi')
<main class="halaman-mhs">
    <header class="hero-mhs">
        <h1>Halo, {{ $mahasiswa->nama }} 👋</h1>
        <p>NIM {{ $mahasiswa->nim }} · {{ $mahasiswa->prodi }}
            @if($semesterAktif) · Semester {{ $semesterAktif->tahun_ajaran }} {{ ucfirst($semesterAktif->periode) }}@endif
        </p>
    </header>

    <nav class="ringkasan-mhs" aria-label="Ringkasan akademik">
        <button type="button" class="kartu angka-mhs" data-panel="krs"><span>Kelas di KRS aktif</span><strong>{{ $kelasDiambil->count() }}</strong></button>
        <button type="button" class="kartu angka-mhs" data-panel="jadwal"><span>Jadwal kuliah</span><strong>{{ $kelasDiambil->count() }}</strong></button>
        <button type="button" class="kartu angka-mhs" data-panel="nilai"><span>IPK sementara</span><strong>{{ number_format($ipk,2) }}</strong></button>
        <button type="button" class="kartu angka-mhs" data-panel="absensi"><span>Catatan absensi</span><strong>{{ $absensi->count() }}</strong></button>
        <button type="button" class="kartu angka-mhs" data-panel="pengumuman"><span>Pengumuman</span><strong>{{ $pengumuman->count() }}</strong></button>
    </nav>

    <nav class="navigasi-mhs" aria-label="Menu akademik">
        <button type="button" class="tab-mhs aktif" data-panel="krs">KRS</button>
        <button type="button" class="tab-mhs" data-panel="jadwal">Jadwal</button>
        <button type="button" class="tab-mhs" data-panel="nilai">Nilai Akademik</button>
        <button type="button" class="tab-mhs" data-panel="absensi">Absensi</button>
        <button type="button" class="tab-mhs" data-panel="pengumuman">Pengumuman</button>
    </nav>

    <section class="panel-mhs" data-section="krs">
        <div class="cta-mhs"><div><h2>Kartu Rencana Studi</h2><div class="sub">Kelola kelas untuk semester yang sedang aktif.</div></div>
            @if($semesterAktif)<span class="status-pill">{{ $semesterAktif->tahun_ajaran }} · {{ ucfirst($semesterAktif->periode) }}</span>@endif
        </div>
        @if($semesterAktif)
            <h3>Kelas yang diambil</h3>
            <div class="tabel-bungkus"><table><thead><tr><th>Mata Kuliah</th><th>Kelas</th><th>Dosen</th><th>Jadwal</th><th>Ruangan</th><th>Aksi</th></tr></thead><tbody>
            @forelse($kelasDiambil as $k)<tr><td><strong>{{ $k->mataKuliah->kode }}</strong><br>{{ $k->mataKuliah->nama }} · {{ $k->mataKuliah->sks }} SKS</td><td>{{ $k->nama_kelas }}</td><td>{{ $k->dosen->nama }}</td><td>{{ $k->hari }}, {{ substr($k->jam_mulai,0,5) }}–{{ substr($k->jam_selesai,0,5) }}</td><td>{{ $k->ruangan }}</td><td><form method="POST" action="{{ route('mahasiswa.krs.destroy', $mahasiswa->krs()->where('kelas_id',$k->id)->first()) }}" onsubmit="return confirm('Keluarkan kelas ini dari KRS?')">@csrf @method('DELETE')<button class="tombol bahaya">Keluarkan</button></form></td></tr>
            @empty<tr><td colspan="6" class="kosong">KRS semester aktif masih kosong.</td></tr>@endforelse</tbody></table></div>
            <h3 style="margin-top:24px">Kelas tersedia</h3>
            <div class="tabel-bungkus"><table><thead><tr><th>Mata Kuliah</th><th>Kelas</th><th>Dosen</th><th>Jadwal</th><th>Ruangan</th><th>Aksi</th></tr></thead><tbody>
            @forelse($kelasTersedia as $k)<tr><td><strong>{{ $k->mataKuliah->kode }}</strong><br>{{ $k->mataKuliah->nama }} · {{ $k->mataKuliah->sks }} SKS</td><td>{{ $k->nama_kelas }}</td><td>{{ $k->dosen->nama }}</td><td>{{ $k->hari }}, {{ substr($k->jam_mulai,0,5) }}–{{ substr($k->jam_selesai,0,5) }}</td><td>{{ $k->ruangan }}</td><td><form method="POST" action="{{ route('mahasiswa.krs.store') }}">@csrf<input type="hidden" name="kelas_id" value="{{ $k->id }}"><button class="tombol">Ambil kelas</button></form></td></tr>
            @empty<tr><td colspan="6" class="kosong">Tidak ada kelas lain yang tersedia.</td></tr>@endforelse</tbody></table></div>
        @else<div class="kartu">Belum ada semester aktif. KRS akan dibuka setelah admin mengaktifkan semester.</div>@endif
    </section>

    <section class="panel-mhs" data-section="jadwal" hidden>
        <h2>Jadwal Kuliah</h2><div class="sub">Jadwal kelas yang sudah masuk ke KRS semester aktif.</div>
        <div class="tabel-bungkus"><table><thead><tr><th>Hari</th><th>Waktu</th><th>Kode</th><th>Mata Kuliah</th><th>Kelas</th><th>Dosen</th><th>Ruangan</th></tr></thead><tbody>
        @forelse($kelasDiambil->sortBy('jam_mulai') as $k)<tr><td>{{ $k->hari }}</td><td>{{ substr($k->jam_mulai,0,5) }}–{{ substr($k->jam_selesai,0,5) }}</td><td>{{ $k->mataKuliah->kode }}</td><td>{{ $k->mataKuliah->nama }}</td><td>{{ $k->nama_kelas }}</td><td>{{ $k->dosen->nama }}</td><td>{{ $k->ruangan }}</td></tr>
        @empty<tr><td colspan="7" class="kosong">Jadwal akan muncul setelah kamu mengambil kelas melalui KRS.</td></tr>@endforelse</tbody></table></div>
    </section>

    <section class="panel-mhs" data-section="nilai" hidden>
        <div class="cta-mhs"><div><h2>Nilai, KHS &amp; Transkrip</h2><div class="sub">Nilai akhir dihitung dari tugas, UTS, dan UAS.</div></div><a class="tombol" href="{{ route('mahasiswa.khs.cetak') }}" target="_blank">Cetak Nilai</a></div>
        <div class="tabel-bungkus"><table><thead><tr><th>Semester</th><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Nilai Akhir</th><th>Grade</th></tr></thead><tbody>
        @forelse($riwayatKrs as $item)<tr><td>{{ $item->kelas->semester->tahun_ajaran }} {{ ucfirst($item->kelas->semester->periode) }}</td><td>{{ $item->kelas->mataKuliah->kode }}</td><td>{{ $item->kelas->mataKuliah->nama }}</td><td>{{ $item->kelas->mataKuliah->sks }}</td><td>{{ $item->nilai?->tugas ?? '—' }}</td><td>{{ $item->nilai?->uts ?? '—' }}</td><td>{{ $item->nilai?->uas ?? '—' }}</td><td>{{ $item->nilai?->nilai_akhir ?? '—' }}</td><td>{{ $item->nilai?->grade ?? '—' }}</td></tr>
        @empty<tr><td colspan="9" class="kosong">Nilai akan muncul setelah dosen menginputnya.</td></tr>@endforelse</tbody></table></div>
        <h3 style="margin-top:24px">IPS per semester · IPK {{ number_format($ipk,2) }}</h3>
        <div class="tabel-bungkus"><table><thead><tr><th>Semester</th><th>IPS</th></tr></thead><tbody>@forelse($nilaiPerSemester as $item)<tr><td>{{ $item['semester']->tahun_ajaran }} {{ ucfirst($item['semester']->periode) }}</td><td><strong>{{ number_format($item['ips'],2) }}</strong></td></tr>@empty<tr><td colspan="2" class="kosong">IPS tersedia setelah nilai dimasukkan dosen.</td></tr>@endforelse</tbody></table></div>
    </section>

    <section class="panel-mhs" data-section="absensi" hidden>
        <h2>Absensi per Kelas</h2><div class="sub">Daftar kelas mengikuti KRS kamu. Status kehadiran diisi dosen dan tampil otomatis di sini.</div>
        @forelse($riwayatKrs as $item)
            @php $sesiKelas = $pertemuanKelas->get($item->kelas_id, collect()); @endphp
            <details class="absensi-kelas"><summary>{{ $item->kelas->mataKuliah->kode }} · {{ $item->kelas->mataKuliah->nama }} — Kelas {{ $item->kelas->nama_kelas }} <span style="color:#64748B;font-weight:400">({{ $item->kelas->semester->tahun_ajaran }} {{ ucfirst($item->kelas->semester->periode) }})</span></summary>
                <div class="isi-absensi">@if($sesiKelas->isNotEmpty())<div class="tabel-bungkus"><table><thead><tr><th>Pertemuan</th><th>Jadwal aktual</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
                    @foreach($sesiKelas as $sesi)@php
                        $catatan = $sesi->absensi->first();
                        $bisaCheckin = $sesi->is_terbuka;
                    @endphp<tr><td>{{ $sesi->pertemuan_ke }}</td><td>{{ $sesi->tanggal->format('d/m/Y') }}<br>{{ substr($sesi->jam_mulai,0,5) }}–{{ substr($sesi->jam_selesai,0,5) }}</td><td>@if($catatan)<span class="status-pill">{{ ucfirst($catatan->status) }}</span>@elseif(!$sesi->is_terbuka)<span class="status-pill" style="background:#FEE2E2;color:#B91C1C">Alpa</span>@else<span style="color:#64748B">Belum check-in</span>@endif</td><td>@if((!$catatan || $catatan->status === 'alpa') && $bisaCheckin)<form method="POST" action="{{ route('mahasiswa.absensi.check-in',$sesi) }}" onsubmit="return confirm('Catat kehadiran untuk pertemuan ini?')">@csrf<button class="tombol">Isi Kehadiran</button></form>@elseif(!$catatan && $sesi->is_terbuka)<span style="color:#64748B;font-size:12px">Sesi dibuka dosen</span>@else<span style="color:#64748B">—</span>@endif</td></tr>@endforeach
                </tbody></table></div><p class="sub">Check-in tersedia selama dosen membuka sesi. Tanggal dan jam menunjukkan jadwal aktual kuliah.</p>@else<p class="kosong">Dosen belum membuat sesi untuk kelas ini.</p>@endif</div>
            </details>
        @empty<div class="kartu">Belum ada kelas di KRS. Absensi akan tampil setelah kamu mengambil kelas dan dosen menginput pertemuan.</div>@endforelse
    </section>

    <section class="panel-mhs" data-section="pengumuman" hidden>
        <h2>Pengumuman</h2><div class="sub">Informasi umum dan pengumuman dari kelas yang kamu ambil.</div>
        <div class="tabel-bungkus"><table><thead><tr><th>Tanggal</th><th>Jenis</th><th>Judul</th><th>Isi</th></tr></thead><tbody>
        @forelse($pengumuman as $p)<tr><td>{{ $p->tanggal->format('d/m/Y') }}</td><td><span class="status-pill">{{ $p->kelas ? 'Kelas' : 'Umum' }}</span></td><td><strong>{{ $p->judul }}</strong>@if($p->kelas)<br>{{ $p->kelas->mataKuliah->nama }} / {{ $p->kelas->nama_kelas }}@endif</td><td>{{ $p->isi }}</td></tr>@empty<tr><td colspan="4" class="kosong">Belum ada pengumuman.</td></tr>@endforelse</tbody></table></div>
    </section>
</main>
@endsection
@push('skrip')
<script>
    (() => {
        const tabs = [...document.querySelectorAll('.tab-mhs')];
        const panels = [...document.querySelectorAll('[data-section]')];
        const openPanel = (id) => {
            tabs.forEach((tab) => {
                const active = tab.dataset.panel === id;
                tab.classList.toggle('aktif', active);
                tab.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            panels.forEach((panel) => panel.hidden = panel.dataset.section !== id);
        };
        document.querySelectorAll('[data-panel]').forEach((button) => button.addEventListener('click', () => openPanel(button.dataset.panel)));
        tabs.forEach((tab) => tab.setAttribute('role', 'tab'));
    })();
</script>
@endpush
