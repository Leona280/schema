<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Support\Kelas;
use Illuminate\Http\Request;

/**
 * Pengunjung (siswa / orang tua) tidak punya akun, jadi status "sudah dibaca"
 * disimpan di sesi browser masing-masing.
 */
class NotifikasiController extends Controller
{
    public function baca(Notifikasi $notifikasi)
    {
        $this->tandai([$notifikasi->id]);
        return back();
    }

    public function bacaSemua(Request $request)
    {
        $data = $request->validate(['kelas' => ['required', 'in:' . implode(',', Kelas::semua())]]);

        $this->tandai(Notifikasi::untukKelas($data['kelas'])->pluck('id')->all());
        return back();
    }

    private function tandai(array $ids): void
    {
        $sudah = session('notif_dibaca', []);
        session(['notif_dibaca' => array_values(array_unique(array_merge($sudah, $ids)))]);
    }
}
