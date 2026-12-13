<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumuman = Pengumuman::umum()->latest('tanggal')->paginate(10);
        return view('admin.pengumuman.index', compact('pengumuman'));
    }

    public function create() { return view('admin.pengumuman.create'); }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['judul' => ['required','string','max:150'], 'isi' => ['required','string','max:10000'], 'tanggal' => ['required','date']]);
        Pengumuman::create([...$data, 'user_id' => $request->user()->id, 'kelas_id' => null]);
        return redirect()->route('admin.pengumuman.index')->with('sukses', 'Pengumuman umum berhasil diterbitkan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        abort_if($pengumuman->kelas_id !== null, 404);
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        abort_if($pengumuman->kelas_id !== null, 404);
        $pengumuman->update($request->validate(['judul' => ['required','string','max:150'], 'isi' => ['required','string','max:10000'], 'tanggal' => ['required','date']]));
        return redirect()->route('admin.pengumuman.index')->with('sukses', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        abort_if($pengumuman->kelas_id !== null, 404);
        $pengumuman->delete();
        return redirect()->route('admin.pengumuman.index')->with('sukses', 'Pengumuman berhasil dihapus.');
    }
}
