<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Pengumuman;
use App\Models\PertemuanKelas;
use App\Models\Semester;

class DashboardController extends Controller
{
    public function me()
    {
        $user = request()->user();
        return response()->json([
            'data' => [
                'username' => $user->username,
                'role' => $user->peran,
                'profile' => $user->mahasiswa ?? $user->dosen,
            ],
        ]);
    }

    public function admin()
    {
        return response()->json(['data' => [
            'mahasiswa' => Mahasiswa::count(),
            'dosen' => Dosen::count(),
            'mata_kuliah' => MataKuliah::count(),
            'kelas' => Kelas::count(),
            'semester' => Semester::count(),
            'pengumuman_umum' => Pengumuman::umum()->count(),
            'semester_aktif' => Semester::saatIni(),
        ]]);
    }

    public function dosen()
    {
        $dosen = request()->user()->dosen;
        $kelas = $dosen->kelas()->with(['mataKuliah', 'semester'])->withCount('mahasiswa')->orderBy('hari')->orderBy('jam_mulai')->get();
        return response()->json(['data' => [
            'dosen' => $dosen,
            'jumlah_kelas' => $kelas->count(),
            'kelas' => $kelas,
        ]]);
    }

    public function mahasiswa()
    {
        $mahasiswa = request()->user()->mahasiswa;
        $kelasIds = $mahasiswa->kelas()->pluck('kelas.id');
        $semesterAktif = Semester::saatIni();
        $krs = $mahasiswa->krs()->with(['kelas.mataKuliah', 'kelas.dosen', 'kelas.semester', 'nilai'])->get();
        return response()->json(['data' => [
            'mahasiswa' => $mahasiswa,
            'semester_aktif' => $semesterAktif,
            'krs' => $krs,
            'pertemuan' => PertemuanKelas::with(['kelas.mataKuliah', 'absensi' => fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id)])
                ->whereIn('kelas_id', $kelasIds)->orderBy('tanggal')->orderBy('jam_mulai')->get(),
            'kelas_tersedia' => $semesterAktif ? Kelas::with(['mataKuliah', 'dosen'])
                ->where('semester_id', $semesterAktif->id)
                ->whereDoesntHave('krs', fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id))->get() : [],
            'absensi' => Absensi::with('kelas.mataKuliah')->where('mahasiswa_id', $mahasiswa->id)->orderByDesc('tanggal')->get(),
            'pengumuman' => Pengumuman::with('kelas.mataKuliah')->where(fn ($q) => $q->whereNull('kelas_id')->orWhereIn('kelas_id', $kelasIds))->latest('tanggal')->get(),
        ]]);
    }
}
