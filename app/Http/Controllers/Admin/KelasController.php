<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\MataKuliah;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    private function pilihan(): array
    {
        return [
            'mataKuliah' => MataKuliah::orderBy('kode')->get(),
            'dosen' => Dosen::orderBy('nama')->get(),
            'semester' => Semester::orderByDesc('tahun_ajaran')->orderBy('periode')->get(),
        ];
    }

    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));
        $kelas = Kelas::with(['mataKuliah', 'dosen', 'semester'])
            ->when($cari !== '', fn ($q) => $q->where('nama_kelas', 'like', "%{$cari}%")
                ->orWhereHas('mataKuliah', fn ($mk) => $mk->where('kode', 'like', "%{$cari}%")->orWhere('nama', 'like', "%{$cari}%")))
            ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
            ->orderBy('jam_mulai')->paginate(10)->withQueryString();
        return view('admin.kelas.index', compact('kelas', 'cari'));
    }

    public function create() { return view('admin.kelas.create', $this->pilihan()); }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        Kelas::create($data);
        return redirect()->route('admin.kelas.index')->with('sukses', 'Kelas dan jadwal berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas)
    {
        return view('admin.kelas.edit', [...$this->pilihan(), 'kelas' => $kelas]);
    }

    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        $kelas->update($this->validasi($request, $kelas));
        return redirect()->route('admin.kelas.index')->with('sukses', 'Kelas dan jadwal berhasil diubah.');
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        if ($kelas->krs()->exists()) return back()->with('galat', 'Kelas tidak bisa dihapus karena sudah dipakai pada KRS.');
        $kelas->delete();
        return redirect()->route('admin.kelas.index')->with('sukses', 'Kelas berhasil dihapus.');
    }

    private function validasi(Request $request, ?Kelas $kelas = null): array
    {
        $data = $request->validate([
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'dosen_id' => ['required', 'exists:dosen,id'],
            'semester_id' => ['required', 'exists:semester,id'],
            'nama_kelas' => ['required', 'string', 'max:20', Rule::unique('kelas')->where(fn ($q) => $q->where('mata_kuliah_id', $request->mata_kuliah_id)->where('semester_id', $request->semester_id))->ignore($kelas?->id)],
            'hari' => ['required', Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'])],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'ruangan' => ['required', 'string', 'max:50'],
        ], [
            'nama_kelas.unique' => 'Nama kelas untuk mata kuliah dan semester ini sudah digunakan.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $bentrok = Kelas::query()->where('semester_id', $data['semester_id'])->where('hari', $data['hari'])
            ->where('jam_mulai', '<', $data['jam_selesai'])->where('jam_selesai', '>', $data['jam_mulai'])
            ->when($kelas, fn ($q) => $q->where('id', '<>', $kelas->id))
            ->where(function ($q) use ($data) {
                $q->where('dosen_id', $data['dosen_id'])
                    ->orWhereRaw('LOWER(ruangan) = ?', [mb_strtolower(trim($data['ruangan']))]);
            })->first();

        if ($bentrok) {
            $siapa = $bentrok->dosen_id == $data['dosen_id'] ? 'Dosen' : 'Ruangan';
            throw \Illuminate\Validation\ValidationException::withMessages([
                'jam_mulai' => "Jadwal bentrok dengan kelas {$bentrok->nama_kelas} ({$siapa} sudah memiliki jadwal pada waktu tersebut).",
            ]);
        }

        return [...$data, 'nama_kelas' => strtoupper(trim($data['nama_kelas'])), 'ruangan' => trim($data['ruangan'])];
    }
}
