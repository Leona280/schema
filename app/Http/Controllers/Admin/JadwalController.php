<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\MataPelajaran;
use App\Models\Notifikasi;
use App\Models\RiwayatPerubahan;
use App\Models\User;
use App\Support\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $kelas = $request->query('kelas');
        if ($kelas !== null && !in_array($kelas, Kelas::semua(), true)) $kelas = null;

        $daftar = Jadwal::with('guru')
            ->when($kelas, fn ($q) => $q->where('kelas', $kelas))
            ->orderBy('kelas')
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 ELSE 5 END")
            ->orderBy('jam_mulai')
            ->paginate(20)
            ->withQueryString();

        return view('admin.jadwal.index', compact('daftar', 'kelas'));
    }

    public function create(Request $request)
    {
        return view('admin.jadwal.form', [
            'jadwal' => new Jadwal(['kelas' => $request->query('kelas')]),
            'guru' => $this->daftarGuru(),
            'mapel' => MataPelajaran::orderBy('nama')->pluck('nama'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $jadwal = Jadwal::create($data);

        RiwayatPerubahan::catat('Jadwal', 'Menambah', "Menambah jadwal {$jadwal->mata_pelajaran} kelas {$jadwal->kelas} ({$jadwal->hari} {$jadwal->rentang}).");
        Notifikasi::kirim("Jadwal baru: {$jadwal->mata_pelajaran}, {$jadwal->hari} {$jadwal->rentang}", $jadwal->kelas);

        return redirect()->route('admin.jadwal.index', ['kelas' => $jadwal->kelas])->with('sukses', 'Jadwal ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        return view('admin.jadwal.form', [
            'jadwal' => $jadwal,
            'guru' => $this->daftarGuru(),
            'mapel' => MataPelajaran::orderBy('nama')->pluck('nama'),
        ]);
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $data = $this->validasi($request, $jadwal->id);

        $jadwal->fill($data);
        $berubah = $jadwal->isDirty(['hari', 'jam_mulai', 'jam_selesai', 'kelas', 'ruang', 'id_guru', 'mata_pelajaran']);
        $jadwal->save();

        RiwayatPerubahan::catat('Jadwal', 'Mengubah', "Mengubah jadwal {$jadwal->mata_pelajaran} kelas {$jadwal->kelas} ({$jadwal->hari} {$jadwal->rentang}).");

        // Perubahan hari, jam, ruang, atau guru dianggap penting.
        if ($berubah) {
            Notifikasi::kirim("Jadwal diperbarui: {$jadwal->mata_pelajaran}, {$jadwal->hari} {$jadwal->rentang}", $jadwal->kelas);
        }

        return redirect()->route('admin.jadwal.index', ['kelas' => $jadwal->kelas])->with('sukses', 'Perubahan jadwal disimpan.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $ringkas = "{$jadwal->mata_pelajaran} kelas {$jadwal->kelas} ({$jadwal->hari} {$jadwal->rentang})";
        $kelas = $jadwal->kelas;
        $jadwal->delete();

        RiwayatPerubahan::catat('Jadwal', 'Menghapus', "Menghapus jadwal $ringkas.");
        Notifikasi::kirim("Jadwal dihapus: $ringkas", $kelas);

        return redirect()->route('admin.jadwal.index', ['kelas' => $kelas])->with('sukses', 'Jadwal dihapus.');
    }

    private function daftarGuru()
    {
        return User::whereIn('peran', ['guru', 'admin'])->orderBy('name')->get();
    }

    private function validasi(Request $request, ?int $kecuali = null): array
    {
        $data = $request->validate([
            'hari' => ['required', Rule::in(config('sekolah.hari'))],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'mata_pelajaran' => ['required', Rule::exists('mata_pelajaran', 'nama')],
            'kelas' => ['required', Rule::in(Kelas::semua())],
            'ruang' => ['nullable', 'string', 'max:50'],
            'id_guru' => ['required', Rule::exists('users', 'id')],
        ], [
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
            'jam_mulai.date_format' => 'Isi jam mulai dengan format JJ:MM, mis. 07:15.',
            'jam_selesai.date_format' => 'Isi jam selesai dengan format JJ:MM, mis. 09:30.',
            'id_guru.required' => 'Pilih guru pengajar.',
            'mata_pelajaran.required' => 'Pilih mata pelajaran.',
            'mata_pelajaran.exists' => 'Mata pelajaran belum terdaftar. Tambahkan dulu di menu Mata Pelajaran.',
        ]);

        if ($lain = Jadwal::bentrok($data, $kecuali)) {
            throw ValidationException::withMessages([
                'jam_mulai' => "Bentrok dengan {$lain->mata_pelajaran} kelas {$lain->kelas} ({$lain->rentang}). Ubah jam atau hari, lalu simpan lagi.",
            ]);
        }

        return $data;
    }
}
