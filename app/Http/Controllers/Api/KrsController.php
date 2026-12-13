<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Absensi;
use App\Models\PertemuanKelas;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KrsController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate(['kelas_id' => ['required', 'integer', 'exists:kelas,id']]);
        $mahasiswa = $request->user()->mahasiswa;
        $kelas = Kelas::with('semester')->findOrFail($data['kelas_id']);

        if (! $kelas->semester?->is_aktif) {
            throw ValidationException::withMessages(['kelas_id' => ['KRS hanya dapat diisi untuk kelas pada semester aktif.']]);
        }
        if ($mahasiswa->kelas()->whereKey($kelas->id)->exists()) {
            throw ValidationException::withMessages(['kelas_id' => ['Kelas ini sudah ada di KRS.']]);
        }
        $bentrok = $mahasiswa->kelas()->where('semester_id', $kelas->semester_id)->where('hari', $kelas->hari)
            ->where('jam_mulai', '<', $kelas->jam_selesai)->where('jam_selesai', '>', $kelas->jam_mulai)->exists();
        if ($bentrok) throw ValidationException::withMessages(['kelas_id' => ['Jadwal kelas ini bentrok dengan kelas lain di KRS.']]);

        $krs = Krs::create(['mahasiswa_id' => $mahasiswa->id, 'kelas_id' => $kelas->id]);
        return response()->json(['message' => 'Kelas berhasil ditambahkan ke KRS.', 'data' => $krs->load('kelas.mataKuliah')], 201);
    }

    public function destroy(Request $request, Krs $krs)
    {
        abort_unless($krs->mahasiswa_id === $request->user()->mahasiswa->id, 404);
        if ($krs->nilai()->exists()) {
            throw ValidationException::withMessages(['krs' => ['Kelas tidak dapat dikeluarkan karena nilainya sudah tersedia.']]);
        }
        $krs->delete();
        return response()->json(['message' => 'Kelas berhasil dikeluarkan dari KRS.']);
    }

    public function checkIn(Request $request, PertemuanKelas $pertemuan)
    {
        $mahasiswa = $request->user()->mahasiswa;
        abort_unless($mahasiswa->kelas()->whereKey($pertemuan->kelas_id)->exists(), 404);
        if (! $pertemuan->is_terbuka) return response()->json(['message' => 'Sesi absensi sudah ditutup dosen.'], 422);
        $absensi = Absensi::firstOrNew(['pertemuan_id' => $pertemuan->id, 'mahasiswa_id' => $mahasiswa->id]);
        if ($absensi->exists && $absensi->status !== 'alpa') return response()->json(['message' => 'Kehadiran untuk pertemuan ini sudah tercatat.'], 409);
        $absensi->fill(['kelas_id' => $pertemuan->kelas_id, 'pertemuan_ke' => $pertemuan->pertemuan_ke, 'tanggal' => $pertemuan->tanggal, 'status' => 'hadir'])->save();
        return response()->json(['message' => 'Kehadiran berhasil dicatat.', 'data' => $absensi], 201);
    }
}
