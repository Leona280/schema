<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\MataPelajaran;
use App\Models\RiwayatPerubahan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    public function index()
    {
        return view('admin.mapel.index', [
            'daftar' => MataPelajaran::orderBy('nama')->get(),
            'dipakai' => Jadwal::selectRaw('mata_pelajaran, count(*) as total')->groupBy('mata_pelajaran')->pluck('total', 'mata_pelajaran'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        MataPelajaran::create($data);

        RiwayatPerubahan::catat('Mata Pelajaran', 'Menambah', "Menambah mata pelajaran \"{$data['nama']}\".");

        return redirect()->route('admin.mapel.index')->with('sukses', 'Mata pelajaran ditambahkan.');
    }

    public function edit(MataPelajaran $mapel)
    {
        return view('admin.mapel.form', [
            'mapel' => $mapel,
            'jumlah' => Jadwal::where('mata_pelajaran', $mapel->nama)->count(),
        ]);
    }

    public function update(Request $request, MataPelajaran $mapel)
    {
        $data = $this->validasi($request, $mapel->id);
        $lama = $mapel->nama;

        $mapel->update($data);

        // Nama di jadwal ikut berubah supaya tetap konsisten.
        if ($lama !== $data['nama']) {
            Jadwal::where('mata_pelajaran', $lama)->update(['mata_pelajaran' => $data['nama']]);
        }

        RiwayatPerubahan::catat('Mata Pelajaran', 'Mengubah', "Mengubah mata pelajaran \"$lama\" menjadi \"{$data['nama']}\".");

        return redirect()->route('admin.mapel.index')->with('sukses', 'Mata pelajaran diperbarui.');
    }

    public function destroy(MataPelajaran $mapel)
    {
        $jumlah = Jadwal::where('mata_pelajaran', $mapel->nama)->count();
        if ($jumlah > 0) {
            return back()->withErrors(['hapus' => "\"{$mapel->nama}\" masih dipakai di $jumlah jadwal. Ubah atau hapus jadwal itu dulu, lalu coba lagi."]);
        }

        $nama = $mapel->nama;
        $mapel->delete();

        RiwayatPerubahan::catat('Mata Pelajaran', 'Menghapus', "Menghapus mata pelajaran \"$nama\".");

        return redirect()->route('admin.mapel.index')->with('sukses', 'Mata pelajaran dihapus.');
    }

    private function validasi(Request $request, ?int $kecuali = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('mata_pelajaran', 'nama')->ignore($kecuali)],
        ], [
            'nama.required' => 'Tulis nama mata pelajaran.',
            'nama.unique' => 'Mata pelajaran itu sudah ada.',
        ]);
    }
}
