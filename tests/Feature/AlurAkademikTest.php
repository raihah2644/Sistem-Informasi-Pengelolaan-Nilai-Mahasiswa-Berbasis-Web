<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\PertemuanKelas;
use App\Models\Semester;
use App\Models\User;
use App\Services\AbsensiPertemuanService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlurAkademikTest extends TestCase
{
    use RefreshDatabase;

    private User $dosenUser;
    private User $mahasiswaUser;
    private Kelas $kelas;
    private Mahasiswa $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();

        User::create(['username' => 'admin-test', 'password' => 'password']);
        $this->dosenUser = User::create(['username' => 'dosen-test', 'password' => 'password']);
        Dosen::create(['user_id' => $this->dosenUser->id, 'nidn' => 'D-001', 'nama' => 'Dosen Uji']);
        $this->mahasiswaUser = User::create(['username' => 'mhs-test', 'password' => 'password']);
        $this->mahasiswa = Mahasiswa::create([
            'user_id' => $this->mahasiswaUser->id,
            'nim' => 'M-001',
            'nama' => 'Mahasiswa Uji',
            'prodi' => 'Informatika',
            'angkatan' => 2025,
        ]);
        $semester = Semester::create(['tahun_ajaran' => '2026/2027', 'periode' => 'ganjil', 'is_aktif' => true]);
        $mataKuliah = MataKuliah::create(['kode' => 'IF101', 'nama' => 'Algoritma', 'sks' => 2]);
        $this->kelas = Kelas::create([
            'mata_kuliah_id' => $mataKuliah->id,
            'dosen_id' => $this->dosenUser->dosen->id,
            'semester_id' => $semester->id,
            'nama_kelas' => 'A',
            'hari' => 'Senin',
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '14:40:00',
            'ruangan' => 'R-1',
        ]);
        Krs::create(['mahasiswa_id' => $this->mahasiswa->id, 'kelas_id' => $this->kelas->id]);
    }

    public function test_mahasiswa_krs_bisa_check_in_ke_sesi_yang_dibuka_dosen(): void
    {
        $pertemuan = $this->pertemuan();
        $this->actingAs($this->mahasiswaUser)
            ->post(route('mahasiswa.absensi.check-in', $pertemuan))
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertDatabaseHas('absensi', [
            'pertemuan_id' => $pertemuan->id,
            'mahasiswa_id' => $this->mahasiswa->id,
            'kelas_id' => $this->kelas->id,
            'status' => 'hadir',
        ]);
    }

    public function test_mahasiswa_di_luar_krs_tidak_bisa_check_in(): void
    {
        $mahasiswaLainUser = User::create(['username' => 'mhs-lain', 'password' => 'password']);
        Mahasiswa::create([
            'user_id' => $mahasiswaLainUser->id,
            'nim' => 'M-002',
            'nama' => 'Mahasiswa Lain',
            'prodi' => 'Informatika',
            'angkatan' => 2025,
        ]);

        $this->actingAs($mahasiswaLainUser)
            ->post(route('mahasiswa.absensi.check-in', $this->pertemuan()))
            ->assertNotFound();
    }

    public function test_dosen_mengubah_waktu_dan_durasi_sesi_mengikuti_sks_kelas(): void
    {
        $this->actingAs($this->dosenUser)->post(route('dosen.kelas.pertemuan.store', $this->kelas), [
            'pertemuan_ke' => 1,
            'tanggal' => '2026-12-02',
            'jam_mulai' => '13:00',
            'is_terbuka' => 1,
        ])->assertRedirect()->assertSessionHas('sukses');

        $this->assertDatabaseHas('pertemuan_kelas', [
            'kelas_id' => $this->kelas->id,
            'pertemuan_ke' => 1,
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '14:40:00',
        ]);

        $sesi = PertemuanKelas::firstOrFail();
        $this->actingAs($this->dosenUser)->patch(route('dosen.pertemuan.update', $sesi), [
            'tanggal' => '2026-12-03',
            'jam_mulai' => '15:00',
        ])->assertRedirect()->assertSessionHas('sukses');
        $this->assertDatabaseHas('pertemuan_kelas', [
            'id' => $sesi->id,
            'tanggal' => '2026-12-03 00:00:00',
            'jam_mulai' => '15:00:00',
            'jam_selesai' => '16:40:00',
        ]);
    }

    public function test_mahasiswa_tidak_bisa_check_in_saat_dosen_menutup_sesi(): void
    {
        $pertemuan = $this->pertemuan();
        $pertemuan->update(['is_terbuka' => false]);

        $this->actingAs($this->mahasiswaUser)
            ->post(route('mahasiswa.absensi.check-in', $pertemuan))
            ->assertRedirect()
            ->assertSessionHas('galat');
        $this->assertDatabaseMissing('absensi', ['pertemuan_id' => $pertemuan->id, 'mahasiswa_id' => $this->mahasiswa->id]);
    }

    public function test_dashboard_dosen_menampilkan_tab_ringkasan_kelas(): void
    {
        $this->actingAs($this->dosenUser)
            ->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertSee('Kelas Diampu')
            ->assertSee('Nilai &amp; Rekap', false)
            ->assertSee('Pertemuan &amp; Absensi', false);
    }

    public function test_sesi_otomatis_ditutup_di_akhir_jam_dan_peserta_yang_belum_check_in_menjadi_alpa(): void
    {
        $pertemuan = $this->pertemuan();
        Carbon::setTestNow(Carbon::parse('2026-12-02 14:40:00', 'Asia/Jakarta'));

        $jumlah = app(AbsensiPertemuanService::class)->tutupKedaluwarsa();

        $this->assertSame(1, $jumlah);
        $this->assertDatabaseHas('pertemuan_kelas', ['id' => $pertemuan->id, 'is_terbuka' => false]);
        $this->assertDatabaseHas('absensi', [
            'pertemuan_id' => $pertemuan->id,
            'mahasiswa_id' => $this->mahasiswa->id,
            'status' => 'alpa',
        ]);
        Carbon::setTestNow();
    }

    public function test_api_login_menghasilkan_token_sanctum_dan_token_bisa_mengakses_profil(): void
    {
        $response = $this->postJson('/api/login', ['username' => 'mhs-test', 'password' => 'password']);
        $response->assertOk()->assertJsonPath('data.token_type', 'Bearer');

        $this->withToken($response->json('data.token'))
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.role', 'mahasiswa');
    }

    public function test_api_logout_mencabut_token_yang_digunakan(): void
    {
        $token = $this->mahasiswaUser->createToken('test')->plainTextToken;
        $this->withToken($token)->deleteJson('/api/logout')->assertOk();
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $this->mahasiswaUser->id,
            'name' => 'test',
        ]);
    }

    private function pertemuan(): PertemuanKelas
    {
        return PertemuanKelas::create([
            'kelas_id' => $this->kelas->id,
            'pertemuan_ke' => 1,
            'tanggal' => '2026-12-02',
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '14:40:00',
            'is_terbuka' => true,
        ]);
    }
}
