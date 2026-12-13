<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $riwayat = DB::table('absensi')
            ->select('kelas_id', 'pertemuan_ke')
            ->selectRaw('MIN(tanggal) as tanggal')
            ->groupBy('kelas_id', 'pertemuan_ke')
            ->get();

        foreach ($riwayat as $baris) {
            $kelas = DB::table('kelas')->where('id', $baris->kelas_id)->first();
            if (! $kelas) continue;

            $pertemuanId = DB::table('pertemuan_kelas')->where('kelas_id', $baris->kelas_id)
                ->where('pertemuan_ke', $baris->pertemuan_ke)->value('id');
            if (! $pertemuanId) {
                $pertemuanId = DB::table('pertemuan_kelas')->insertGetId([
                    'kelas_id' => $baris->kelas_id,
                    'pertemuan_ke' => $baris->pertemuan_ke,
                    'tanggal' => $baris->tanggal,
                    'jam_mulai' => $kelas->jam_mulai,
                    'jam_selesai' => $kelas->jam_selesai,
                    'is_terbuka' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('absensi')->where('kelas_id', $baris->kelas_id)
                ->where('pertemuan_ke', $baris->pertemuan_ke)
                ->whereNull('pertemuan_id')->update(['pertemuan_id' => $pertemuanId]);
        }
    }

    public function down(): void
    {
        // Pertemuan dan absensi historis tetap disimpan saat rollback.
    }
};
