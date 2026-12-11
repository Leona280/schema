@extends('layouts.portal')
@section('judul', "Jadwal $namaKelas")

@section('isi')
@php
    $g = config('sekolah.grid');
    $tinggiTotal = ($g['selesai'] - $g['mulai']) * $g['tinggi_jam'];
    $garis = 'repeating-linear-gradient(to bottom, transparent 0, transparent ' . ($g['tinggi_jam'] - 1) . 'px, #dcdcd8 ' . ($g['tinggi_jam'] - 1) . 'px, #dcdcd8 ' . $g['tinggi_jam'] . 'px)';
@endphp
<h1 class="mt-6 text-4xl font-semibold">Jadwal Pelajaran</h1>
<p class="mt-1 text-[#555]">Semester {{ config('sekolah.semester') }} • Tahun Ajaran {{ config('sekolah.tahun_ajaran') }}</p>

@if ($perHari->isEmpty())
    <p class="mt-10 rounded-2xl border border-dashed border-[#cacaca] p-10 text-center text-lg text-[#555]">
        Jadwal kelas {{ $namaKelas }} belum diisi. Hubungi guru atau admin sekolah.
    </p>
@else
<div class="mt-6 overflow-x-auto rounded-3xl border border-[#dcdcd8] bg-white">
    <div class="min-w-[860px]">
        <div class="grid grid-cols-[72px_repeat(5,1fr)] border-b border-[#dcdcd8] bg-[#fafaf6] text-center text-lg font-bold">
            <div></div>
            @foreach (config('sekolah.hari') as $hari)
                <div class="border-l border-[#dcdcd8] py-3">{{ $hari }}</div>
            @endforeach
        </div>

        <div class="grid grid-cols-[72px_repeat(5,1fr)]">
            <div class="relative" style="height: {{ $tinggiTotal }}px">
                @for ($j = $g['mulai']; $j < $g['selesai']; $j++)
                    <div class="flex items-start justify-center pt-1 text-sm font-semibold text-[#444]" style="height: {{ $g['tinggi_jam'] }}px">{{ sprintf('%02d.00', $j) }}</div>
                @endfor
            </div>

            @foreach (config('sekolah.hari') as $hari)
                <div class="relative border-l border-[#dcdcd8]" style="height: {{ $tinggiTotal }}px; background-image: {{ $garis }}">
                    @foreach ($perHari->get($hari, collect()) as $j)
                        <article class="absolute inset-x-1.5 overflow-hidden rounded-xl border-l-[5px] px-3 py-2"
                                 style="top: {{ $j->posisi_atas + 3 }}px; height: {{ $j->tinggi - 6 }}px; background: {{ $j->warna[0] }}; border-color: {{ $j->warna[1] }}">
                            <h2 class="text-sm font-bold leading-tight">{{ $j->mata_pelajaran }}</h2>
                            <p class="text-xs text-[#444]">{{ $j->guru?->name }}</p>
                            <p class="mt-1 text-xs text-[#555]">{{ $j->rentang }}@if($j->ruang) · {{ $j->ruang }}@endif</p>
                        </article>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection
