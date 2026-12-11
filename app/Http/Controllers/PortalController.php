<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Notifikasi;
use App\Models\Pengumuman;
use App\Support\Kelas;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function jurusan(string $peran)
    {
        return view('portal.jurusan', compact('peran'));
    }

    public function kelas(string $peran, string $jurusan)
    {
        abort_unless(array_key_exists($jurusan, config('sekolah.jurusan')), 404);

        return view('portal.kelas', [
            'peran' => $peran,
            'kode' => $jurusan,
            'info' => config("sekolah.jurusan.$jurusan"),
        ]);
    }

    public function jadwal(string $peran, string $kelas)
    {
        $nama = $this->namaKelas($kelas);

        $perHari = Jadwal::with('guru')
            ->where('kelas', $nama)
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        return view('portal.jadwal', $this->konteks($peran, $kelas, $nama) + compact('perHari'));
    }

    public function pengumuman(Request $request, string $peran, string $kelas)
    {
        $nama = $this->namaKelas($kelas);
        $q = trim((string) $request->query('q', ''));

        $daftar = Pengumuman::untukKelas($nama)
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('judul', 'like', "%$q%")->orWhere('isi', 'like', "%$q%");
            }))
            ->orderByDesc('tanggal')
            ->get();

        return view('portal.pengumuman', $this->konteks($peran, $kelas, $nama) + compact('daftar', 'q'));
    }

    public function detail(string $peran, string $kelas, Pengumuman $pengumuman)
    {
        $nama = $this->namaKelas($kelas);

        // Pastikan pengumuman memang ditujukan untuk kelas ini.
        abort_unless(
            $pengumuman->sasaran_kelas === null || in_array($nama, $pengumuman->sasaran_kelas, true),
            404
        );

        return view('portal.detail', $this->konteks($peran, $kelas, $nama) + compact('pengumuman'));
    }

    private function namaKelas(string $slug): string
    {
        return Kelas::dariSlug($slug) ?? abort(404);
    }

    private function konteks(string $peran, string $slug, string $nama): array
    {
        $dibaca = session('notif_dibaca', []);

        $notifikasi = Notifikasi::untukKelas($nama)->latest()->limit(15)->get();
        foreach ($notifikasi as $n) {
            $n->dibaca = in_array($n->id, $dibaca, true);
        }

        return [
            'peran' => $peran,
            'slug' => $slug,
            'namaKelas' => $nama,
            'notifikasi' => $notifikasi,
        ];
    }
}
