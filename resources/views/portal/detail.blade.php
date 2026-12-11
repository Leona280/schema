@extends('layouts.portal')
@section('judul', $pengumuman->judul)

@section('isi')
<article class="mx-auto mt-6 max-w-3xl">
    <a href="{{ route('portal.pengumuman', [$peran, $slug]) }}" class="font-semibold text-[#777] hover:text-sage">← Semua pengumuman</a>

    <div class="mt-6 rounded-3xl border border-[#dcdcd8] bg-white p-6 sm:p-10">
        <span class="inline-block rounded-full px-4 py-0.5 text-xs font-semibold" style="background: {{ $pengumuman->warna['latar'] }}; color: {{ $pengumuman->warna['teks'] }}">{{ $pengumuman->tingkat_penting }}</span>
        <h1 class="mt-3 text-3xl font-bold sm:text-4xl">{{ $pengumuman->judul }}</h1>
        <p class="mt-2 text-sm text-[#666]">
            {{ $pengumuman->tanggal->locale('id')->translatedFormat('l, j F Y | H.i') }} WITA · Untuk {{ $pengumuman->sasaran_teks }}
        </p>

        <div class="mt-6 whitespace-pre-line text-lg leading-relaxed">{{ $pengumuman->isi }}</div>

        @if ($pengumuman->lampiran)
            @php($ekstensi = strtolower(pathinfo($pengumuman->lampiran, PATHINFO_EXTENSION)))
            <div class="mt-8 border-t border-[#ecece6] pt-6">
                <p class="font-bold">Lampiran</p>
                @if (in_array($ekstensi, ['jpg', 'jpeg', 'png']))
                    <img src="{{ asset('storage/' . $pengumuman->lampiran) }}" alt="Lampiran pengumuman" class="mt-3 max-h-96 rounded-xl border border-[#dcdcd8]">
                @endif
                <a href="{{ asset('storage/' . $pengumuman->lampiran) }}" target="_blank" rel="noopener"
                   class="mt-3 inline-block rounded-xl bg-sage px-5 py-2.5 font-bold text-white hover:bg-sage-dark">Buka lampiran (.{{ $ekstensi }})</a>
            </div>
        @endif
    </div>
</article>
@endsection
