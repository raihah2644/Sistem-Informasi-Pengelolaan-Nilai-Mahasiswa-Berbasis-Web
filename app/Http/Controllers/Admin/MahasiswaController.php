<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    private const PESAN = [
        'required' => ':attribute wajib diisi.',
        'unique'   => ':attribute sudah dipakai.',
        'integer'  => ':attribute harus berupa angka.',
        'between'  => ':attribute harus antara :min dan :max.',
        'max'      => ':attribute maksimal :max karakter.',
    ];

    private const NAMA = [
        'nim'      => 'NIM',
        'nama'     => 'Nama',
        'prodi'    => 'Program studi',
        'angkatan' => 'Angkatan',
    ];

    // Daftar mahasiswa + pencarian
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $mahasiswa = Mahasiswa::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($w) use ($cari) {
                    $w->where('nim', 'like', "%{$cari}%")
                      ->orWhere('nama', 'like', "%{$cari}%");
                });
            })
            ->orderBy('nim')
            ->paginate(10)
            ->withQueryString();

        return view('admin.mahasiswa.index', compact('mahasiswa', 'cari'));
    }

    // Form tambah
    public function create()
    {
        return view('admin.mahasiswa.create');
    }

    // Simpan data baru + buat akun login (username = NIM, password awal = NIM)
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nim'      => ['required', 'string', 'max:20', 'unique:mahasiswa,nim', 'unique:users,username'],
            'nama'     => ['required', 'string', 'max:100'],
            'prodi'    => ['required', 'string', 'max:100'],
            'angkatan' => ['required', 'integer', 'between:2000,2100'],
        ], self::PESAN, self::NAMA);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'username' => $data['nim'],
                'password' => $data['nim'],
            ]);

            Mahasiswa::create($data + ['user_id' => $user->id]);
        });

        return redirect()->route('admin.mahasiswa.index')
            ->with('sukses', 'Mahasiswa berhasil ditambahkan. Password awal sama dengan NIM.');
    }

    // Form ubah
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }

    // Simpan perubahan (kalau NIM berubah, username login ikut berubah)
    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $data = $request->validate([
            'nim' => [
                'required', 'string', 'max:20',
                Rule::unique('mahasiswa', 'nim')->ignore($mahasiswa->id),
                Rule::unique('users', 'username')->ignore($mahasiswa->user_id),
            ],
            'nama'     => ['required', 'string', 'max:100'],
            'prodi'    => ['required', 'string', 'max:100'],
            'angkatan' => ['required', 'integer', 'between:2000,2100'],
        ], self::PESAN, self::NAMA);

        DB::transaction(function () use ($data, $mahasiswa) {
            $mahasiswa->update($data);
            $mahasiswa->user->update(['username' => $data['nim']]);
        });

        return redirect()->route('admin.mahasiswa.index')
            ->with('sukses', 'Data mahasiswa berhasil diubah.');
    }

    // Hapus mahasiswa. Menghapus akun ikut menghapus profil, KRS, nilai, dan absensinya (cascade).
    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        $mahasiswa->user->delete();

        return redirect()->route('admin.mahasiswa.index')
            ->with('sukses', 'Mahasiswa berhasil dihapus.');
    }

    // Reset password kembali ke NIM
    public function resetPassword(Mahasiswa $mahasiswa): RedirectResponse
    {
        $mahasiswa->user->update(['password' => $mahasiswa->nim]);

        return redirect()->route('admin.mahasiswa.index')
            ->with('sukses', "Password {$mahasiswa->nama} direset menjadi NIM.");
    }
}
