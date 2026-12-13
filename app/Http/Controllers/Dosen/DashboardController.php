<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Krs;
use App\Models\Pengumuman;

class DashboardController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;
        $kelas = $dosen->kelas()->with(['mataKuliah', 'semester'])
            ->withCount(['mahasiswa', 'krs', 'pertemuan'])
            ->withCount(['krs as nilai_terisi_count' => fn ($q) => $q->whereHas('nilai')])
            ->orderBy('hari')->orderBy('jam_mulai')->get();
        $totalPeserta = $kelas->sum('mahasiswa_count');
        $nilaiTerisi = Krs::whereHas('kelas', fn ($q) => $q->where('dosen_id', $dosen->id))->whereHas('nilai')->count();
        $pertemuan = \App\Models\PertemuanKelas::with(['kelas' => fn ($q) => $q->with('mataKuliah')->withCount('krs')])
            ->withCount('absensi')
            ->withCount(['absensi as hadir_count' => fn ($q) => $q->where('status', 'hadir')])
            ->whereHas('kelas', fn ($q) => $q->where('dosen_id', $dosen->id))
            ->orderByDesc('tanggal')->orderByDesc('pertemuan_ke')->get();
        $jumlahAbsensi = $pertemuan->sum('absensi_count');
        $pengumuman = Pengumuman::with('kelas.mataKuliah')
            ->whereHas('kelas', fn ($q) => $q->where('dosen_id', $dosen->id))
            ->latest('tanggal')->get();
        $jumlahPengumuman = $pengumuman->count();

        return view('dosen.dashboard', compact('dosen', 'kelas', 'totalPeserta', 'nilaiTerisi', 'jumlahAbsensi', 'pertemuan', 'pengumuman', 'jumlahPengumuman'));
    }
}
