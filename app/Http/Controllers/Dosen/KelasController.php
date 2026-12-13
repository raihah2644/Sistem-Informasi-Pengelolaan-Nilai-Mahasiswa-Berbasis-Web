<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Pengumuman;
use App\Models\PertemuanKelas;
use App\Services\AbsensiPertemuanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;

class KelasController extends Controller
{
    private function milikDosen(Kelas $kelas): Kelas
    {
        abort_unless($kelas->dosen_id === auth()->user()->dosen->id, 404);
        return $kelas;
    }

    public function show(Kelas $kelas)
    {
        $this->milikDosen($kelas);
        $kelas->load(['mataKuliah', 'semester']);
        $krs = $kelas->krs()->with(['mahasiswa', 'nilai'])->orderBy('id')->get();
        $pertemuan = $kelas->pertemuan()->with(['absensi.mahasiswa'])->orderBy('pertemuan_ke')->get();
        $pengumuman = $kelas->pengumuman()->latest('tanggal')->get();
        $jumlahAbsensi = $pertemuan->sum(fn ($sesi) => $sesi->absensi->count());
        return view('dosen.kelas', compact('kelas', 'krs', 'pertemuan', 'jumlahAbsensi', 'pengumuman'));
    }

    public function nilai(Request $request, Kelas $kelas): RedirectResponse
    {
        $this->milikDosen($kelas);
        $data = $request->validate([
            'nilai' => ['required', 'array'],
            'nilai.*.krs_id' => ['required', 'integer', Rule::exists('krs', 'id')->where('kelas_id', $kelas->id)],
            'nilai.*.tugas' => ['nullable', 'numeric', 'between:0,100'],
            'nilai.*.uts' => ['nullable', 'numeric', 'between:0,100'],
            'nilai.*.uas' => ['nullable', 'numeric', 'between:0,100'],
        ]);

        DB::transaction(function () use ($data) {
            foreach ($data['nilai'] as $item) {
                $nilai = Krs::findOrFail($item['krs_id'])->nilai()->firstOrNew();
                $nilai->fill(collect($item)->only(['tugas', 'uts', 'uas'])->all());
                $nilai->save();
            }
        });
        return back()->with('sukses', 'Nilai tersimpan. Nilai akhir dan grade dihitung otomatis.');
    }

    public function buatPertemuan(Request $request, Kelas $kelas): RedirectResponse
    {
        $this->milikDosen($kelas);
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'is_terbuka' => ['sometimes', 'boolean'],
            'pertemuan_ke' => [
                'required', 'integer', 'between:1,16',
                Rule::unique('pertemuan_kelas', 'pertemuan_ke')->where('kelas_id', $kelas->id),
            ],
        ]);
        $durasi = $this->durasiKelas($kelas);
        $mulai = Carbon::createFromFormat('Y-m-d H:i', $data['tanggal'].' '.$data['jam_mulai'], config('app.timezone'));
        $selesai = $mulai->copy()->addMinutes($durasi);
        $data['jam_mulai'] = $mulai->format('H:i:s');
        $data['jam_selesai'] = $selesai->format('H:i:s');
        $sesi = $kelas->pertemuan()->create([...$data, 'is_terbuka' => $data['is_terbuka'] ?? true]);
        return back()->with('sukses', "Pertemuan {$sesi->pertemuan_ke} dijadwalkan pukul {$mulai->format('H:i')}–{$selesai->format('H:i')} ({$durasi} menit).");
    }

    public function ubahPertemuan(Request $request, PertemuanKelas $pertemuan): RedirectResponse
    {
        abort_unless($pertemuan->kelas->dosen_id === auth()->user()->dosen->id, 404);
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
        ]);
        $durasi = $this->durasiKelas($pertemuan->kelas);
        $mulai = Carbon::createFromFormat('Y-m-d H:i', $data['tanggal'].' '.$data['jam_mulai'], config('app.timezone'));
        $data['jam_mulai'] = $mulai->format('H:i:s');
        $data['jam_selesai'] = $mulai->copy()->addMinutes($durasi)->format('H:i:s');
        $pertemuan->update($data);
        return back()->with('sukses', 'Tanggal dan jam pertemuan berhasil diubah.');
    }

    public function statusAbsensi(Request $request, PertemuanKelas $pertemuan): RedirectResponse
    {
        abort_unless($pertemuan->kelas->dosen_id === auth()->user()->dosen->id, 404);
        $data = $request->validate([
            'status' => ['required', 'array'],
            'status.*' => ['required', Rule::in(Absensi::STATUS)],
        ]);
        $anggota = $pertemuan->kelas->krs()->pluck('mahasiswa_id')->map(fn ($id) => (int) $id)->all();
        foreach ($data['status'] as $mahasiswaId => $status) {
            abort_unless(in_array((int) $mahasiswaId, $anggota, true), 422, 'Mahasiswa bukan anggota kelas ini.');
            Absensi::updateOrCreate(
                ['pertemuan_id' => $pertemuan->id, 'mahasiswa_id' => $mahasiswaId],
                ['kelas_id' => $pertemuan->kelas_id, 'pertemuan_ke' => $pertemuan->pertemuan_ke, 'tanggal' => $pertemuan->tanggal, 'status' => $status]
            );
        }
        return back()->with('sukses', 'Rekap kehadiran pertemuan berhasil diperbarui.');
    }

    public function tutupPertemuan(PertemuanKelas $pertemuan, AbsensiPertemuanService $service): RedirectResponse
    {
        abort_unless($pertemuan->kelas->dosen_id === auth()->user()->dosen->id, 404);
        $service->tutup($pertemuan);
        return back()->with('sukses', 'Pertemuan ditutup; mahasiswa yang belum check-in ditandai alpa.');
    }

    public function bukaPertemuan(PertemuanKelas $pertemuan): RedirectResponse
    {
        abort_unless($pertemuan->kelas->dosen_id === auth()->user()->dosen->id, 404);
        $pertemuan->update(['is_terbuka' => true]);
        return back()->with('sukses', 'Check-in pertemuan dibuka kembali. Mahasiswa dengan status alpa dapat check-in.');
    }

    public function pengumuman(Request $request, Kelas $kelas): RedirectResponse
    {
        $this->milikDosen($kelas);
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string', 'max:10000'],
            'tanggal' => ['required', 'date'],
        ]);
        Pengumuman::create([...$data, 'user_id' => $request->user()->id, 'kelas_id' => $kelas->id]);
        return back()->with('sukses', 'Pengumuman kelas berhasil dibuat.');
    }

    public function eksporNilai(Kelas $kelas): StreamedResponse
    {
        $this->milikDosen($kelas);
        $nama = 'rekap-nilai-' . $kelas->mataKuliah()->value('kode') . '-' . $kelas->nama_kelas . '.csv';
        return response()->streamDownload(function () use ($kelas) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['NIM', 'Nama Mahasiswa', 'Tugas', 'UTS', 'UAS', 'Nilai Akhir', 'Grade']);
            $kelas->krs()->with(['mahasiswa', 'nilai'])->orderBy('id')->chunk(100, function ($items) use ($out) {
                foreach ($items as $item) {
                    fputcsv($out, [$item->mahasiswa->nim, $item->mahasiswa->nama, $item->nilai?->tugas, $item->nilai?->uts, $item->nilai?->uas, $item->nilai?->nilai_akhir, $item->nilai?->grade]);
                }
            });
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function durasiKelas(Kelas $kelas): int
    {
        $mulai = Carbon::createFromFormat('H:i:s', $kelas->jam_mulai);
        $selesai = Carbon::createFromFormat('H:i:s', $kelas->jam_selesai);
        $menitMulai = $mulai->hour * 60 + $mulai->minute;
        $menitSelesai = $selesai->hour * 60 + $selesai->minute;
        $durasi = $menitSelesai - $menitMulai;
        return $durasi > 0 ? $durasi : $durasi + (24 * 60);
    }
}
