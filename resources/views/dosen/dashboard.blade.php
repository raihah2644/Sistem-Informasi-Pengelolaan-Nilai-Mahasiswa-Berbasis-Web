@extends('layouts.app')
@section('judul', 'Dashboard Dosen')
@section('isi')
<main class="halaman-mhs" style="max-width:1400px">
    <header class="hero-mhs">
        <h1>Halo, {{ $dosen->nama }}</h1>
        <p>Kelola kelas yang kamu ampu, nilai mahasiswa, absensi, dan pengumuman.</p>
    </header>

    <nav class="ringkasan-mhs" aria-label="Ringkasan dosen">
        <button type="button" class="kartu angka-mhs" data-panel="kelas"><span>Kelas diampu</span><strong>{{ $kelas->count() }}</strong></button>
        <button type="button" class="kartu angka-mhs" data-panel="kelas"><span>Peserta kelas</span><strong>{{ $totalPeserta }}</strong></button>
        <button type="button" class="kartu angka-mhs" data-panel="nilai"><span>Nilai tersimpan</span><strong>{{ $nilaiTerisi }}</strong></button>
        <button type="button" class="kartu angka-mhs" data-panel="absensi"><span>Catatan absensi</span><strong>{{ $jumlahAbsensi }}</strong></button>
        <button type="button" class="kartu angka-mhs" data-panel="pengumuman"><span>Pengumuman kelas</span><strong>{{ $jumlahPengumuman }}</strong></button>
    </nav>

    <nav class="navigasi-mhs" aria-label="Menu dosen">
        <button type="button" class="tab-mhs aktif" data-panel="kelas" role="tab" aria-selected="true">Kelas Diampu</button>
        <button type="button" class="tab-mhs" data-panel="nilai" role="tab" aria-selected="false">Nilai &amp; Rekap</button>
        <button type="button" class="tab-mhs" data-panel="absensi" role="tab" aria-selected="false">Absensi</button>
        <button type="button" class="tab-mhs" data-panel="pengumuman" role="tab" aria-selected="false">Pengumuman</button>
    </nav>

    <section class="panel-mhs" data-section="kelas">
        <h2>Kelas yang Diampu</h2><div class="sub">Klik tombol kelola untuk membuka nilai, pertemuan, absensi, dan pengumuman kelas.</div>
        <div class="tabel-bungkus"><table><thead><tr><th>Mata Kuliah</th><th>Kelas</th><th>Semester</th><th>Jadwal rutin</th><th>Ruangan</th><th>Peserta</th><th>Aksi</th></tr></thead><tbody>
        @forelse($kelas as $k)<tr><td><strong>{{ $k->mataKuliah->kode }}</strong><br>{{ $k->mataKuliah->nama }}</td><td>{{ $k->nama_kelas }}</td><td>{{ $k->semester->tahun_ajaran }} {{ ucfirst($k->semester->periode) }}</td><td>{{ $k->hari }}, {{ substr($k->jam_mulai,0,5) }}–{{ substr($k->jam_selesai,0,5) }}</td><td>{{ $k->ruangan }}</td><td>{{ $k->mahasiswa_count }}</td><td><a class="tombol" href="{{ route('dosen.kelas.show',$k) }}">Kelola kelas</a></td></tr>
        @empty<tr><td colspan="7" class="kosong">Belum ada kelas yang ditugaskan.</td></tr>@endforelse</tbody></table></div>
    </section>

    <section class="panel-mhs" data-section="nilai" hidden>
        <h2>Rekap Nilai</h2><div class="sub">Ringkasan input nilai per kelas. Klik kelas untuk mengisi atau mengubah nilai.</div>
        <div class="tabel-bungkus"><table><thead><tr><th>Mata Kuliah</th><th>Kelas</th><th>Jumlah peserta</th><th>Nilai terisi</th><th>Aksi</th></tr></thead><tbody>
        @forelse($kelas as $k)<tr><td>{{ $k->mataKuliah->kode }} · {{ $k->mataKuliah->nama }}</td><td>{{ $k->nama_kelas }}</td><td>{{ $k->krs_count }}</td><td>{{ $k->nilai_terisi_count }} / {{ $k->krs_count }}</td><td><a class="tombol" href="{{ route('dosen.kelas.show',$k) }}#nilai">Buka nilai</a></td></tr>@empty<tr><td colspan="5" class="kosong">Belum ada kelas.</td></tr>@endforelse</tbody></table></div>
    </section>

    <section class="panel-mhs" data-section="absensi" hidden>
        <h2>Pertemuan &amp; Absensi</h2><div class="sub">Pantau check-in pada tiap pertemuan dan buka rekap kelas.</div>
        <div class="tabel-bungkus"><table><thead><tr><th>Tanggal aktual</th><th>Pertemuan</th><th>Mata Kuliah</th><th>Kelas</th><th>Status sesi</th><th>Hadir</th><th>Aksi</th></tr></thead><tbody>
        @forelse($pertemuan as $sesi)<tr><td>{{ $sesi->tanggal->format('d/m/Y') }}<br>{{ substr($sesi->jam_mulai,0,5) }}–{{ substr($sesi->jam_selesai,0,5) }}</td><td>{{ $sesi->pertemuan_ke }}</td><td>{{ $sesi->kelas->mataKuliah->nama }}</td><td>{{ $sesi->kelas->nama_kelas }}</td><td>{{ $sesi->is_terbuka ? 'Check-in dibuka' : 'Ditutup' }}</td><td>{{ $sesi->hadir_count }} / {{ $sesi->kelas->krs_count }}</td><td><a class="tombol" href="{{ route('dosen.kelas.show',$sesi->kelas) }}#absensi">Kelola absensi</a></td></tr>
        @empty<tr><td colspan="7" class="kosong">Belum ada sesi pertemuan yang dijadwalkan.</td></tr>@endforelse</tbody></table></div>
    </section>

    <section class="panel-mhs" data-section="pengumuman" hidden>
        <h2>Pengumuman Kelas</h2><div class="sub">Pengumuman untuk mahasiswa di kelas yang kamu ampu.</div>
        <div class="tabel-bungkus"><table><thead><tr><th>Tanggal</th><th>Mata Kuliah</th><th>Kelas</th><th>Judul</th><th>Isi</th><th>Aksi</th></tr></thead><tbody>
        @forelse($pengumuman as $p)<tr><td>{{ $p->tanggal->format('d/m/Y') }}</td><td>{{ $p->kelas->mataKuliah->nama }}</td><td>{{ $p->kelas->nama_kelas }}</td><td><strong>{{ $p->judul }}</strong></td><td>{{ \Illuminate\Support\Str::limit($p->isi,90) }}</td><td><a class="tombol" href="{{ route('dosen.kelas.show',$p->kelas) }}#pengumuman">Buka kelas</a></td></tr>@empty<tr><td colspan="6" class="kosong">Belum ada pengumuman kelas.</td></tr>@endforelse</tbody></table></div>
    </section>
</main>
@endsection
@push('skrip')
<script>
    (() => {
        const tabKey = 'simnilai-dosen-dashboard-tab';
        const tabs = [...document.querySelectorAll('.tab-mhs')];
        const panels = [...document.querySelectorAll('[data-section]')];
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
        bukaPanel(sessionStorage.getItem(tabKey) || 'kelas');
    })();
</script>
@endpush
