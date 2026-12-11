@extends('layouts.portal')
@section('judul', "Pengumuman $namaKelas")

@section('isi')
<div class="mt-6 grid gap-8 lg:grid-cols-[1fr_340px]">
    <section>
        <h1 class="text-4xl font-semibold">Pengumuman Terbaru</h1>
        <p class="mt-1 text-[#555]">{{ now()->locale('id')->translatedFormat('l, j F Y | H.i') }} WITA</p>

        @if ($q !== '')
            <p class="mt-4 text-[#555]">Hasil pencarian “{{ $q }}”: {{ $daftar->count() }} pengumuman.
                <a href="{{ route('portal.pengumuman', [$peran, $slug]) }}" class="font-semibold text-sage-dark hover:underline">Hapus pencarian</a></p>
        @endif

        <ul class="mt-6 space-y-4">
            @forelse ($daftar as $p)
                <li>
                    <a href="{{ route('portal.detail', [$peran, $slug, $p]) }}" class="flex gap-5 rounded-3xl border border-[#dcdcd8] bg-white p-5 hover:border-sage-soft hover:shadow-sm">
                        <div class="grid size-20 shrink-0 place-items-center self-start rounded-xl text-center font-bold leading-tight"
                             style="background: {{ $p->warna['latar'] }}; color: {{ $p->warna['teks'] }}">
                            <span><span class="block text-3xl">{{ $p->tanggal->format('j') }}</span><span class="block text-sm">{{ mb_strtoupper($p->tanggal->locale('id')->translatedFormat('M')) }}</span></span>
                        </div>
                        <div class="min-w-0">
                            <span class="inline-block rounded-full px-4 py-0.5 text-xs font-semibold" style="background: {{ $p->warna['latar'] }}; color: {{ $p->warna['teks'] }}">{{ $p->tingkat_penting }}</span>
                            <h2 class="mt-1 text-2xl font-bold">{{ $p->judul }}</h2>
                            <p class="mt-1 text-[#444]">{{ $p->ringkasan }}</p>
                            <span class="mt-2 inline-block text-sm font-medium text-[#2f7fc0]">Lihat Detail ›</span>
                        </div>
                    </a>
                </li>
            @empty
                <li class="rounded-2xl border border-dashed border-[#cacaca] p-10 text-center text-lg text-[#555]">
                    {{ $q !== '' ? 'Tidak ada pengumuman yang cocok. Coba kata kunci lain.' : 'Belum ada pengumuman untuk kelas ini.' }}
                </li>
            @endforelse
        </ul>
    </section>

    <aside class="space-y-4 lg:pt-[7.5rem]">
        <form method="GET" action="{{ route('portal.pengumuman', [$peran, $slug]) }}" role="search"
              class="flex items-center gap-2 rounded-xl border border-[#dcdcd8] bg-white px-3 py-2.5">
            <span class="text-[#777]">@include('partials.ikon', ['nama' => 'cari'])</span>
            <label class="sr-only" for="q">Cari pengumuman</label>
            <input id="q" name="q" value="{{ $q }}" placeholder="Cari Pengumuman" class="w-full bg-transparent text-sm outline-none">
        </form>

        <div class="rounded-3xl border border-sage-soft bg-[#cfe6da] p-4 text-center">
            <div class="grid h-28 place-items-center rounded-2xl bg-sage-soft text-sage-dark">@include('partials.ikon', ['nama' => 'toa', 'kelas' => 'size-12'])</div>
            <p class="mt-4 font-bold">Jangan lewatkan info!</p>
            <p class="mt-1 text-xs text-[#444]">Buka lonceng di pojok kanan atas agar kamu selalu tahu kabar terbaru dari sekolah.</p>
        </div>
    </aside>
</div>
@endsection
