<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DosenController extends Controller
{
    // Password awal akun dosen baru dan hasil reset password
    private const PASSWORD_AWAL = 'dosen123';

    private const PESAN = [
        'required' => ':attribute wajib diisi.',
        'unique'   => ':attribute sudah dipakai.',
        'max'      => ':attribute maksimal :max karakter.',
    ];

    private const NAMA = [
        'nidn' => 'NIDN',
        'nama' => 'Nama',
    ];

    // Daftar dosen + pencarian
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $dosen = Dosen::query()
            ->withCount('kelas')
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($w) use ($cari) {
                    $w->where('nidn', 'like', "%{$cari}%")
                      ->orWhere('nama', 'like', "%{$cari}%");
                });
            })
            ->orderBy('nidn')
            ->paginate(10)
            ->withQueryString();

        return view('admin.dosen.index', compact('dosen', 'cari'));
    }

    // Form tambah
    public function create()
    {
        return view('admin.dosen.create');
    }

    // Simpan data baru + buat akun login (username = NIDN)
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nidn' => ['required', 'string', 'max:20', 'unique:dosen,nidn', 'unique:users,username'],
            'nama' => ['required', 'string', 'max:100'],
        ], self::PESAN, self::NAMA);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'username' => $data['nidn'],
                'password' => self::PASSWORD_AWAL,
            ]);

            Dosen::create($data + ['user_id' => $user->id]);
        });

        return redirect()->route('admin.dosen.index')
            ->with('sukses', 'Dosen berhasil ditambahkan. Password awal: ' . self::PASSWORD_AWAL);
    }

    // Form ubah
    public function edit(Dosen $dosen)
    {
        return view('admin.dosen.edit', compact('dosen'));
    }

    // Simpan perubahan (kalau NIDN berubah, username login ikut berubah)
    public function update(Request $request, Dosen $dosen): RedirectResponse
    {
        $data = $request->validate([
            'nidn' => [
                'required', 'string', 'max:20',
                Rule::unique('dosen', 'nidn')->ignore($dosen->id),
                Rule::unique('users', 'username')->ignore($dosen->user_id),
            ],
            'nama' => ['required', 'string', 'max:100'],
        ], self::PESAN, self::NAMA);

        DB::transaction(function () use ($data, $dosen) {
            $dosen->update($data);
            $dosen->user->update(['username' => $data['nidn']]);
        });

        return redirect()->route('admin.dosen.index')
            ->with('sukses', 'Data dosen berhasil diubah.');
    }

    // Hapus dosen. Ditolak kalau dosen masih mengampu kelas (kelas.dosen_id dibatasi di database).
    public function destroy(Dosen $dosen): RedirectResponse
    {
        $jumlahKelas = $dosen->kelas()->count();

        if ($jumlahKelas > 0) {
            return redirect()->route('admin.dosen.index')
                ->with('galat', "{$dosen->nama} tidak bisa dihapus karena masih mengampu {$jumlahKelas} kelas. Ganti dosen pengampu atau hapus kelasnya dulu.");
        }

        $dosen->user->delete();

        return redirect()->route('admin.dosen.index')
            ->with('sukses', 'Dosen berhasil dihapus.');
    }

    // Reset password kembali ke password awal
    public function resetPassword(Dosen $dosen): RedirectResponse
    {
        $dosen->user->update(['password' => self::PASSWORD_AWAL]);

        return redirect()->route('admin.dosen.index')
            ->with('sukses', "Password {$dosen->nama} direset menjadi " . self::PASSWORD_AWAL . '.');
    }
}
