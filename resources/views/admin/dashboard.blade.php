@extends('layouts.admin')
@section('judul', 'Dasbor')

@section('isi')
<h1 class="text-4xl font-bold">Selamat Datang, {{ auth()->user()->name }}!</h1>
<p class="text-sm text-[#555]">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>

<section class="mt-8 overflow-hidden rounded-2xl border border-[#dcdcd8] bg-white shadow-sm" aria-labelledby="jt">
    <h2 id="jt" class="bg-sage py-3 text-center text-xl font-semibold text-white">Jadwal Mengajar Hari Ini</h2>
    @forelse ($jadwalHariIni as $j)
        @php
            $status = $j->statusSaatIni();
        @endphp
        <div @class(['grid grid-cols-3 items-center border-t border-[#dcdcd8] text-center text-lg', 'bg-[#e4efe9]' => $status === 'Selesai', 'bg-[#fff8e6]' => $status === 'Sedang Berlangsung'])>
            <div class="px-3 py-4">{{ $j->rentang }}</div>
            <div class="border-x border-[#dcdcd8] px-3 py-4">{{ $j->kelas }}@if($j->ruang) ({{ $j->ruang }})@endif · {{ $j->mata_pelajaran }}</div>
            <div class="px-3 py-4 font-semibold">{{ $status }}</div>
        </div>
    @empty
        <p class="border-t border-[#dcdcd8] px-6 py-8 text-center text-[#555]">Tidak ada jadwal mengajar untuk Anda pada hari {{ $hari }}.</p>
    @endforelse
</section>

<section class="mt-14" aria-labelledby="mk">
    <h2 id="mk" class="text-center text-2xl font-bold">Manajemen Konten</h2>
    @php
        $kartu = [
            ['admin.pengumuman.index', 'toa', 'Kelola Pengumuman', 'Buat pengumuman baru atau perbarui informasi terkini.'],
            ['admin.jadwal.index', 'kalender', 'Kelola Jadwal', 'Lihat, tambah, atau ubah jadwal mengajar dengan mudah.'],
            ['admin.mapel.index', 'centang', 'Mata Pelajaran', 'Atur daftar mata pelajaran yang bisa dipilih di jadwal.'],
            ['admin.notifikasi.index', 'lonceng', 'Notifikasi', 'Kirim, ubah, atau hapus notifikasi untuk siswa dan orang tua.'],
        ];
        if (auth()->user()->peran === 'admin') {
            $kartu[] = ['admin.guru.index', 'guru', 'Guru & Admin', 'Tambah akun, ubah peran, atau atur ulang kata sandi.'];
        }
    @endphp
    <div class="mx-auto mt-8 grid max-w-4xl gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($kartu as [$rute, $ikon, $judul, $isi])
            <a href="{{ route($rute) }}" class="rounded-2xl border border-[#cacaca] bg-krem p-6 hover:border-sage hover:shadow-sm">
                <span class="text-sage">@include('partials.ikon', ['nama' => $ikon, 'kelas' => 'size-8'])</span>
                <h3 class="mt-4 font-extrabold">{{ $judul }}</h3>
                <p class="mt-1 text-sm text-[#555]">{{ $isi }}</p>
            </a>
        @endforeach
    </div>
</section>

<section class="mt-14" aria-labelledby="rp">
    <h2 id="rp" class="text-center text-2xl font-bold">Riwayat Perubahan</h2>
    <div class="mt-6 overflow-x-auto rounded-2xl border border-[#dcdcd8] bg-white shadow-sm">
        <table class="w-full min-w-[640px] text-left">
            <thead>
                <tr class="border-b border-[#dcdcd8] text-center font-semibold">
                    <th class="px-4 py-4">Waktu Perubahan</th><th class="px-4 py-4">Pengguna</th><th class="px-4 py-4">Kategori Data</th><th class="px-4 py-4">Detail Perubahan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $r)
                    <tr class="border-b border-[#ecece6] last:border-0">
                        <td class="px-4 py-4 text-center">{{ $r->created_at->format('d-m-Y H.i') }}</td>
                        <td class="px-4 py-4 text-center">{{ $r->pengguna?->name ?? '—' }}</td>
                        <td class="px-4 py-4 text-center">{{ $r->jenis_data }}</td>
                        <td class="px-4 py-4">{{ $r->detail }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-[#555]">Belum ada perubahan data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="mt-4 text-center"><a href="{{ route('admin.riwayat.index') }}" class="font-semibold text-sage-dark hover:underline">Lihat semua riwayat</a></p>
</section>
@endsection