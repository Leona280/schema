<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\RiwayatPerubahan;

class DashboardController extends Controller
{
    public function index()
    {
        $hari = ucfirst(now()->locale('id')->translatedFormat('l'));

        $jadwalHariIni = Jadwal::where('id_guru', auth()->id())
            ->where('hari', $hari)
            ->orderBy('jam_mulai')
            ->get();

        $riwayat = RiwayatPerubahan::with('pengguna')->latest()->limit(10)->get();

        return view('admin.dashboard', compact('hari', 'jadwalHariIni', 'riwayat'));
    }
}
