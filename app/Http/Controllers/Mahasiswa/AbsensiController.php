<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\PertemuanKelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function checkIn(Request $request, PertemuanKelas $pertemuan): RedirectResponse
    {
        $mahasiswa = $request->user()->mahasiswa;
        abort_unless($mahasiswa->kelas()->whereKey($pertemuan->kelas_id)->exists(), 404);

        if (! $pertemuan->is_terbuka) return back()->with('galat', 'Sesi absensi sudah ditutup dosen.');
        $absensi = Absensi::firstOrNew(['pertemuan_id' => $pertemuan->id, 'mahasiswa_id' => $mahasiswa->id]);
        if ($absensi->exists && $absensi->status !== 'alpa') return back()->with('galat', 'Kehadiran untuk pertemuan ini sudah tercatat.');
        $absensi->fill([
                'kelas_id' => $pertemuan->kelas_id,
                'pertemuan_ke' => $pertemuan->pertemuan_ke,
                'tanggal' => $pertemuan->tanggal,
                'status' => 'hadir',
            ])->save();

        return back()->with('sukses', 'Kehadiran berhasil dicatat untuk kelas ' . $pertemuan->kelas->nama_kelas . '.');
    }
}
