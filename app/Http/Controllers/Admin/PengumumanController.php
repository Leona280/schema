<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pengumuman;
use App\Models\RiwayatPerubahan;
use App\Support\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengumumanController extends Controller
{
    public function index()
    {
        return view('admin.pengumuman.index', [
            'daftar' => Pengumuman::orderByDesc('tanggal')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.pengumuman.form', ['pengumuman' => new Pengumuman(['tingkat_penting' => 'Biasa'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['tanggal'] = now();
        $data['id_pembuat'] = auth()->id();

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('lampiran', 'public');
        }

        $pengumuman = Pengumuman::create($data);

        RiwayatPerubahan::catat('Pengumuman', 'Menambah', "Membuat pengumuman baru: \"{$pengumuman->judul}\".");
        $this->notifikasiJikaPenting($pengumuman);

        return redirect()->route('admin.pengumuman.index')->with('sukses', 'Pengumuman diterbitkan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.form', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('lampiran')) {
            if ($pengumuman->lampiran) Storage::disk('public')->delete($pengumuman->lampiran);
            $data['lampiran'] = $request->file('lampiran')->store('lampiran', 'public');
        } elseif ($request->boolean('hapus_lampiran') && $pengumuman->lampiran) {
            Storage::disk('public')->delete($pengumuman->lampiran);
            $data['lampiran'] = null;
        }

        $pengumuman->update($data);

        RiwayatPerubahan::catat('Pengumuman', 'Mengubah', "Memperbarui pengumuman: \"{$pengumuman->judul}\".");
        $this->notifikasiJikaPenting($pengumuman, true);

        return redirect()->route('admin.pengumuman.index')->with('sukses', 'Perubahan pengumuman disimpan.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        if ($pengumuman->lampiran) Storage::disk('public')->delete($pengumuman->lampiran);
        $judul = $pengumuman->judul;
        $pengumuman->delete();

        RiwayatPerubahan::catat('Pengumuman', 'Menghapus', "Menghapus pengumuman: \"$judul\".");

        return redirect()->route('admin.pengumuman.index')->with('sukses', 'Pengumuman dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string'],
            'tingkat_penting' => ['required', Rule::in(array_keys(config('sekolah.tingkat_penting')))],
            'sasaran' => ['required', Rule::in(['semua', 'tertentu'])],
            'kelas' => ['required_if:sasaran,tertentu', 'array'],
            'kelas.*' => [Rule::in(Kelas::semua())],
            'lampiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:4096'],
        ], [
            'judul.required' => 'Tulis judul pengumuman.',
            'isi.required' => 'Tulis isi pengumuman.',
            'kelas.required_if' => 'Pilih minimal satu kelas, atau pilih "Semua kelas".',
            'lampiran.mimes' => 'Lampiran harus berupa gambar, PDF, atau dokumen Word.',
            'lampiran.max' => 'Ukuran lampiran maksimal 4 MB.',
        ]);

        return [
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'tingkat_penting' => $data['tingkat_penting'],
            'sasaran_kelas' => $data['sasaran'] === 'semua' ? null : array_values($data['kelas']),
        ];
    }

    /** Hanya pengumuman bertingkat "Penting" yang memicu notifikasi otomatis. */
    private function notifikasiJikaPenting(Pengumuman $p, bool $diubah = false): void
    {
        if ($p->tingkat_penting !== 'Penting') return;

        $awal = $diubah ? 'Pengumuman penting diperbarui' : 'Pengumuman penting';
        Notifikasi::kirim("$awal: {$p->judul}", $p->sasaran_kelas);
    }
}
