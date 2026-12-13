<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\Pengumuman;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin: akun tanpa profil mahasiswa/dosen
        $admin = User::create(['username' => 'admin', 'password' => 'admin123']);

        // Dosen
        $dosen = collect([['19800101', 'Dosen A'], ['19850202', 'Dosen B']])
            ->map(fn ($d) => Dosen::create([
                'user_id' => User::create(['username' => $d[0], 'password' => 'dosen123'])->id,
                'nidn'    => $d[0],
                'nama'    => $d[1],
            ]));

        // Mahasiswa
        $mhs = collect([['2301001', 'Mahasiswa 1'], ['2301002', 'Mahasiswa 2'], ['2301003', 'Mahasiswa 3']])
            ->map(fn ($m) => Mahasiswa::create([
                'user_id'  => User::create(['username' => $m[0], 'password' => 'mahasiswa123'])->id,
                'nim'      => $m[0],
                'nama'     => $m[1],
                'prodi'    => 'Sistem Informasi',
                'angkatan' => 2023,
            ]));

        // Mata kuliah
        $mk = collect([
            ['IF501', 'Pemrograman Framework', 3],
            ['IF502', 'Basis Data Lanjut', 3],
            ['IF503', 'Jaringan Komputer', 3],
        ])->map(fn ($m) => MataKuliah::create(['kode' => $m[0], 'nama' => $m[1], 'sks' => $m[2]]));

        // Semester
        $semAktif = Semester::create(['tahun_ajaran' => '2026/2027', 'periode' => 'ganjil', 'is_aktif' => true]);
        Semester::create(['tahun_ajaran' => '2025/2026', 'periode' => 'genap', 'is_aktif' => false]);

        // Kelas (semester aktif)
        $kelas = collect([
            [$mk[0], $dosen[0], 'B', 'Senin',  '08:00', '10:30', 'Lab 2'],
            [$mk[1], $dosen[1], 'A', 'Selasa', '10:00', '12:30', 'R 3.1'],
            [$mk[2], $dosen[0], 'C', 'Rabu',   '13:00', '15:30', 'R 2.4'],
        ])->map(fn ($k) => Kelas::create([
            'mata_kuliah_id' => $k[0]->id,
            'dosen_id'       => $k[1]->id,
            'semester_id'    => $semAktif->id,
            'nama_kelas'     => $k[2],
            'hari'           => $k[3],
            'jam_mulai'      => $k[4],
            'jam_selesai'    => $k[5],
            'ruangan'        => $k[6],
        ]));

        // KRS: semua mahasiswa ambil kelas pertama, Mahasiswa 1 juga ambil kelas kedua
        $krs = $mhs->map(fn ($m) => Krs::create(['mahasiswa_id' => $m->id, 'kelas_id' => $kelas[0]->id]));
        Krs::create(['mahasiswa_id' => $mhs[0]->id, 'kelas_id' => $kelas[1]->id]);

        // Nilai (nilai akhir dan grade dihitung otomatis oleh model)
        $skor = [[85, 80, 90], [70, 65, 72], [78, 82, 75]];
        foreach ($krs as $i => $k) {
            Nilai::create([
                'krs_id' => $k->id,
                'tugas'  => $skor[$i][0],
                'uts'    => $skor[$i][1],
                'uas'    => $skor[$i][2],
            ]);
        }

        // Absensi pertemuan 1
        foreach ($mhs as $m) {
            Absensi::create([
                'kelas_id'     => $kelas[0]->id,
                'mahasiswa_id' => $m->id,
                'pertemuan_ke' => 1,
                'tanggal'      => now()->toDateString(),
                'status'       => 'hadir',
            ]);
        }

        // Pengumuman: satu umum (admin), satu khusus kelas (dosen)
        Pengumuman::create([
            'user_id'  => $admin->id,
            'kelas_id' => null,
            'judul'    => 'Selamat datang',
            'isi'      => 'Selamat datang di Sistem Informasi Pengelolaan Nilai Mahasiswa.',
            'tanggal'  => now()->toDateString(),
        ]);
        Pengumuman::create([
            'user_id'  => $dosen[0]->user_id,
            'kelas_id' => $kelas[0]->id,
            'judul'    => 'Tugas minggu ini',
            'isi'      => 'Kumpulkan tugas CRUD Laravel sebelum pertemuan berikutnya.',
            'tanggal'  => now()->toDateString(),
        ]);
    }
}
