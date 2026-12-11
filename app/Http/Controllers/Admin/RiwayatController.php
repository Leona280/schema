<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatPerubahan;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $jenisSemua = RiwayatPerubahan::query()->distinct()->orderBy('jenis_data')->pluck('jenis_data');
        $jenis = $jenisSemua->contains($request->query('jenis')) ? $request->query('jenis') : null;

        $daftar = RiwayatPerubahan::with('pengguna')
            ->when($jenis, fn ($q) => $q->where('jenis_data', $jenis))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.riwayat.index', compact('daftar', 'jenisSemua', 'jenis'));
    }
}
