<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataKuliahController extends Controller
{
    private const PESAN = [
        'required' => ':attribute wajib diisi.',
        'unique'   => ':attribute sudah dipakai.',
        'integer'  => ':attribute harus berupa angka bulat.',
        'between'  => ':attribute harus antara :min dan :max.',
        'max'      => ':attribute maksimal :max karakter.',
    ];

    private const NAMA = [
        'kode' => 'Kode',
        'nama' => 'Nama',
        'sks'  => 'SKS',
    ];

    // Daftar mata kuliah + pencarian
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $mataKuliah = MataKuliah::query()
            ->withCount('kelas')
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($w) use ($cari) {
                    $w->where('kode', 'like', "%{$cari}%")
                      ->orWhere('nama', 'like', "%{$cari}%");
                });
            })
            ->orderBy('kode')
            ->paginate(10)
            ->withQueryString();

        return view('admin.mata-kuliah.index', compact('mataKuliah', 'cari'));
    }

    // Form tambah
    public function create()
    {
        return view('admin.mata-kuliah.create');
    }

    // Simpan data baru
    public function store(Request $request): RedirectResponse
    {
        $this->rapikanKode($request);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:mata_kuliah,kode'],
            'nama' => ['required', 'string', 'max:100'],
            'sks'  => ['required', 'integer', 'between:1,6'],
        ], self::PESAN, self::NAMA);

        MataKuliah::create($data);

        return redirect()->route('admin.mata-kuliah.index')
            ->with('sukses', 'Mata kuliah berhasil ditambahkan.');
    }

    // Form ubah
    public function edit(MataKuliah $mataKuliah)
    {
        return view('admin.mata-kuliah.edit', compact('mataKuliah'));
    }

    // Simpan perubahan
    public function update(Request $request, MataKuliah $mataKuliah): RedirectResponse
    {
        $this->rapikanKode($request);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('mata_kuliah', 'kode')->ignore($mataKuliah->id)],
            'nama' => ['required', 'string', 'max:100'],
            'sks'  => ['required', 'integer', 'between:1,6'],
        ], self::PESAN, self::NAMA);

        $mataKuliah->update($data);

        return redirect()->route('admin.mata-kuliah.index')
            ->with('sukses', 'Mata kuliah berhasil diubah.');
    }

    // Hapus. Diblokir kalau sudah punya kelas, karena menghapus mata kuliah
    // akan ikut menghapus kelas, KRS, nilai, dan absensinya (cascade di database).
    public function destroy(MataKuliah $mataKuliah): RedirectResponse
    {
        $jumlahKelas = $mataKuliah->kelas()->count();

        if ($jumlahKelas > 0) {
            return redirect()->route('admin.mata-kuliah.index')
                ->with('galat', "{$mataKuliah->nama} tidak bisa dihapus karena sudah punya {$jumlahKelas} kelas. Hapus kelasnya dulu.");
        }

        $mataKuliah->delete();

        return redirect()->route('admin.mata-kuliah.index')
            ->with('sukses', 'Mata kuliah berhasil dihapus.');
    }

    // Kode disimpan huruf besar dan tanpa spasi di pinggir (if501 menjadi IF501)
    private function rapikanKode(Request $request): void
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->input('kode')))]);
    }
}
