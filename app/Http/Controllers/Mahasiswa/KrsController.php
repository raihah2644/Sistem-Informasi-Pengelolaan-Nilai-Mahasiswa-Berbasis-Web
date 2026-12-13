<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Semester;
use App\Models\Pengumuman;
use App\Models\PertemuanKelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KrsController extends Controller
{
    public function index()
    {
        $mahasiswa = auth()->user()->mahasiswa;
        $semesterAktif = Semester::saatIni();
        $kelasDiambil = $semesterAktif
            ? $mahasiswa->kelas()->with(['mataKuliah', 'dosen', 'semester'])
                ->where('semester_id', $semesterAktif->id)->orderBy('hari')->orderBy('jam_mulai')->get()
            : collect();
        $kelasTersedia = $semesterAktif
            ? Kelas::with(['mataKuliah', 'dosen'])->where('semester_id', $semesterAktif->id)
                ->whereDoesntHave('krs', fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id))
                ->orderBy('hari')->orderBy('jam_mulai')->get()
            : collect();

        $riwayatKrs = $mahasiswa->krs()->with(['kelas.mataKuliah', 'kelas.semester', 'kelas.dosen', 'nilai'])->get();
        $kelasIds = $riwayatKrs->pluck('kelas_id');
        $pertemuanKelas = PertemuanKelas::with(['absensi' => fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id)])
            ->whereIn('kelas_id', $kelasIds)->orderBy('tanggal')->orderBy('jam_mulai')->get()->groupBy('kelas_id');
        $absensi = $mahasiswa->absensi()->with('kelas.mataKuliah')->orderByDesc('tanggal')->get();
        $pengumuman = Pengumuman::with(['kelas.mataKuliah', 'user'])
            ->whereNull('kelas_id')->orWhereIn('kelas_id', $kelasIds)
            ->orderByDesc('tanggal')->get();
        $nilaiPerSemester = $riwayatKrs->filter(fn ($item) => $item->nilai?->nilai_akhir !== null)
            ->groupBy(fn ($item) => $item->kelas->semester->id)
            ->map(function ($items) {
                $totalSks = $items->sum(fn ($item) => $item->kelas->mataKuliah->sks);
                $totalMutu = $items->sum(fn ($item) => ($item->nilai->mutu ?? 0) * $item->kelas->mataKuliah->sks);
                return ['semester' => $items->first()->kelas->semester, 'ips' => $totalSks ? round($totalMutu / $totalSks, 2) : 0];
            })->values();
        $sksLulus = $riwayatKrs->filter(fn ($item) => $item->nilai?->nilai_akhir !== null)->sum(fn ($item) => $item->kelas->mataKuliah->sks);
        $ipk = $sksLulus ? round($nilaiPerSemester->sum(fn ($item) => $item['ips'] * $riwayatKrs->filter(fn ($r) => $r->kelas->semester_id === $item['semester']->id && $r->nilai?->nilai_akhir !== null)->sum(fn ($r) => $r->kelas->mataKuliah->sks)) / $sksLulus, 2) : 0;

        return view('mahasiswa.dashboard', compact('mahasiswa', 'semesterAktif', 'kelasDiambil', 'kelasTersedia', 'riwayatKrs', 'absensi', 'pertemuanKelas', 'pengumuman', 'nilaiPerSemester', 'ipk'));
    }

    public function cetakKhs()
    {
        $mahasiswa = auth()->user()->mahasiswa;
        $riwayatKrs = $mahasiswa->krs()->with(['kelas.mataKuliah', 'kelas.semester', 'kelas.dosen', 'nilai'])->get();
        $nilaiPerSemester = $riwayatKrs->filter(fn ($item) => $item->nilai?->nilai_akhir !== null)
            ->groupBy(fn ($item) => $item->kelas->semester->id)
            ->map(function ($items) {
                $sks = $items->sum(fn ($item) => $item->kelas->mataKuliah->sks);
                $mutu = $items->sum(fn ($item) => ($item->nilai->mutu ?? 0) * $item->kelas->mataKuliah->sks);
                return ['semester' => $items->first()->kelas->semester, 'ips' => $sks ? round($mutu / $sks, 2) : 0];
            })->values();
        $sksLulus = $riwayatKrs->filter(fn ($item) => $item->nilai?->nilai_akhir !== null)->sum(fn ($item) => $item->kelas->mataKuliah->sks);
        $totalMutu = $riwayatKrs->filter(fn ($item) => $item->nilai?->nilai_akhir !== null)->sum(fn ($item) => ($item->nilai->mutu ?? 0) * $item->kelas->mataKuliah->sks);
        $ipk = $sksLulus ? round($totalMutu / $sksLulus, 2) : 0;
        $data = compact('mahasiswa', 'riwayatKrs', 'nilaiPerSemester', 'ipk');
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView('mahasiswa.khs-pdf', $data)
                ->setPaper('a4', 'landscape')
                ->download('KHS-' . $mahasiswa->nim . '.pdf');
        }

        return view('mahasiswa.khs', $data);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['kelas_id' => ['required', 'integer', 'exists:kelas,id']]);
        $mahasiswa = $request->user()->mahasiswa;
        $kelas = Kelas::with('semester')->findOrFail($data['kelas_id']);

        if (! $kelas->semester?->is_aktif) {
            return back()->with('galat', 'KRS hanya dapat diisi untuk kelas pada semester aktif.');
        }
        if ($mahasiswa->kelas()->whereKey($kelas->id)->exists()) {
            return back()->with('galat', 'Kelas tersebut sudah ada di KRS kamu.');
        }

        $bentrok = $mahasiswa->kelas()->where('semester_id', $kelas->semester_id)->where('hari', $kelas->hari)
            ->where('jam_mulai', '<', $kelas->jam_selesai)->where('jam_selesai', '>', $kelas->jam_mulai)->exists();
        if ($bentrok) {
            throw ValidationException::withMessages(['kelas_id' => 'Jadwal kelas ini bentrok dengan kelas lain di KRS kamu.']);
        }

        Krs::create(['mahasiswa_id' => $mahasiswa->id, 'kelas_id' => $kelas->id]);
        return back()->with('sukses', 'Kelas berhasil ditambahkan ke KRS.');
    }

    public function destroy(Request $request, Krs $krs): RedirectResponse
    {
        abort_unless($krs->mahasiswa_id === $request->user()->mahasiswa->id, 404);
        if ($krs->nilai()->exists()) return back()->with('galat', 'Kelas tidak dapat dikeluarkan karena nilainya sudah tersedia.');
        $krs->delete();
        return back()->with('sukses', 'Kelas berhasil dikeluarkan dari KRS.');
    }
}
