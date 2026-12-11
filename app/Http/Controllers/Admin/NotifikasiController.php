<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\RiwayatPerubahan;
use App\Support\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NotifikasiController extends Controller
{
    public function index()
    {
        return view('admin.notifikasi.index', [
            'daftar' => Notifikasi::latest()->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.notifikasi.form', ['notifikasi' => new Notifikasi()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pesan' => ['required', 'string', 'max:255'],
            'sasaran' => ['required', Rule::in(['semua', 'tertentu'])],
            'kelas' => ['required_if:sasaran,tertentu', 'array'],
            'kelas.*' => [Rule::in(Kelas::semua())],
        ], [
            'pesan.required' => 'Tulis isi notifikasi.',
            'kelas.required_if' => 'Pilih minimal satu kelas, atau pilih "Semua kelas".',
        ]);

        $target = $data['sasaran'] === 'semua' ? null : array_values($data['kelas']);
        Notifikasi::kirim($data['pesan'], $target);

        $tujuan = $target ? implode(', ', $target) : 'semua kelas';
        RiwayatPerubahan::catat('Notifikasi', 'Menambah', "Mengirim notifikasi ke $tujuan: \"{$data['pesan']}\".");

        return redirect()->route('admin.notifikasi.index')->with('sukses', 'Notifikasi terkirim.');
    }

    public function edit(Notifikasi $notifikasi)
    {
        return view('admin.notifikasi.form', compact('notifikasi'));
    }

    public function update(Request $request, Notifikasi $notifikasi)
    {
        $data = $request->validate([
            'pesan' => ['required', 'string', 'max:255'],
            'kelas_tunggal' => ['nullable', Rule::in(Kelas::semua())],
        ], [
            'pesan.required' => 'Tulis isi notifikasi.',
        ]);

        $notifikasi->update(['pesan' => $data['pesan'], 'kelas' => $data['kelas_tunggal'] ?: null]);

        RiwayatPerubahan::catat('Notifikasi', 'Mengubah', "Mengubah notifikasi: \"{$data['pesan']}\".");

        return redirect()->route('admin.notifikasi.index')->with('sukses', 'Notifikasi diperbarui.');
    }

    public function destroy(Notifikasi $notifikasi)
    {
        $pesan = $notifikasi->pesan;
        $notifikasi->delete();

        RiwayatPerubahan::catat('Notifikasi', 'Menghapus', "Menghapus notifikasi: \"$pesan\".");

        return redirect()->route('admin.notifikasi.index')->with('sukses', 'Notifikasi dihapus.');
    }
}
