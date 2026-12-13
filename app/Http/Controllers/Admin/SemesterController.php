<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SemesterController extends Controller
{
    public function index()
    {
        $semester = Semester::withCount('kelas')->orderByDesc('tahun_ajaran')->orderBy('periode')->paginate(10);
        return view('admin.semester.index', compact('semester'));
    }

    public function create() { return view('admin.semester.create'); }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/', 'max:9', Rule::unique('semester')->where(fn ($q) => $q->where('periode', $request->periode))],
            'periode' => ['required', Rule::in(['ganjil', 'genap'])],
            'is_aktif' => ['sometimes', 'boolean'],
        ], ['tahun_ajaran.regex' => 'Tahun ajaran harus berformat YYYY/YYYY, misalnya 2026/2027.']);

        DB::transaction(function () use ($data) {
            $aktif = (bool) ($data['is_aktif'] ?? false);
            if ($aktif) Semester::query()->update(['is_aktif' => false]);
            Semester::create([...$data, 'is_aktif' => $aktif]);
        });
        return redirect()->route('admin.semester.index')->with('sukses', 'Semester berhasil ditambahkan.');
    }

    public function edit(Semester $semester) { return view('admin.semester.edit', compact('semester')); }

    public function update(Request $request, Semester $semester): RedirectResponse
    {
        $data = $request->validate([
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/', 'max:9', Rule::unique('semester')->where(fn ($q) => $q->where('periode', $request->periode))->ignore($semester->id)],
            'periode' => ['required', Rule::in(['ganjil', 'genap'])],
            'is_aktif' => ['sometimes', 'boolean'],
        ], ['tahun_ajaran.regex' => 'Tahun ajaran harus berformat YYYY/YYYY, misalnya 2026/2027.']);

        DB::transaction(function () use ($data, $semester) {
            $aktif = (bool) ($data['is_aktif'] ?? false);
            if ($aktif) Semester::where('id', '<>', $semester->id)->update(['is_aktif' => false]);
            $semester->update([...$data, 'is_aktif' => $aktif]);
        });
        return redirect()->route('admin.semester.index')->with('sukses', 'Semester berhasil diubah.');
    }

    public function aktifkan(Semester $semester): RedirectResponse
    {
        DB::transaction(function () use ($semester) {
            Semester::query()->update(['is_aktif' => false]);
            $semester->update(['is_aktif' => true]);
        });
        return back()->with('sukses', "Semester {$semester->tahun_ajaran} {$semester->periode} sekarang aktif.");
    }

    public function destroy(Semester $semester): RedirectResponse
    {
        if ($semester->kelas()->exists()) return back()->with('galat', 'Semester tidak bisa dihapus karena masih memiliki kelas.');
        $semester->delete();
        return redirect()->route('admin.semester.index')->with('sukses', 'Semester berhasil dihapus.');
    }
}
