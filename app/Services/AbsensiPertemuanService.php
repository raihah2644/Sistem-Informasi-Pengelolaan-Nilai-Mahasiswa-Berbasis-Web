<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\PertemuanKelas;
use Illuminate\Support\Facades\DB;

class AbsensiPertemuanService
{
    /** Menutup sesi dan menetapkan alpa bagi peserta yang belum check-in. */
    public function tutup(PertemuanKelas $pertemuan): bool
    {
        return DB::transaction(function () use ($pertemuan) {
            $pertemuan = PertemuanKelas::query()->lockForUpdate()->findOrFail($pertemuan->id);
            if (! $pertemuan->is_terbuka) return false;

            foreach ($pertemuan->kelas->krs()->pluck('mahasiswa_id') as $mahasiswaId) {
                Absensi::firstOrCreate(
                    ['pertemuan_id' => $pertemuan->id, 'mahasiswa_id' => $mahasiswaId],
                    [
                        'kelas_id' => $pertemuan->kelas_id,
                        'pertemuan_ke' => $pertemuan->pertemuan_ke,
                        'tanggal' => $pertemuan->tanggal,
                        'status' => 'alpa',
                    ]
                );
            }

            $pertemuan->update(['is_terbuka' => false]);
            return true;
        });
    }

    /** Menutup semua sesi terbuka yang telah melewati tanggal/jam selesai. */
    public function tutupKedaluwarsa(): int
    {
        $sekarang = now();
        $sesi = PertemuanKelas::query()->where('is_terbuka', true)
            ->where(function ($query) use ($sekarang) {
                $query->whereDate('tanggal', '<', $sekarang->toDateString())
                    ->orWhere(function ($query) use ($sekarang) {
                        $query->whereDate('tanggal', $sekarang->toDateString())
                            ->whereColumn('jam_selesai', '>', 'jam_mulai')
                            ->where('jam_selesai', '<=', $sekarang->format('H:i:s'));
                    });
            })->get();

        $jumlah = 0;
        foreach ($sesi as $pertemuan) {
            if ($this->tutup($pertemuan)) $jumlah++;
        }
        return $jumlah;
    }
}
