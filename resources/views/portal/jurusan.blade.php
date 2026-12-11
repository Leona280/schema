@extends('layouts.polos')
@section('judul', 'Pilih Jurusan')

@section('isi')
<main class="mx-auto max-w-5xl px-5 py-8" x-data="{ pilih: null }">
    <a href="{{ route('masuk') }}" class="text-lg font-semibold text-[#777] hover:text-sage">← Kembali</a>

    <div class="mt-8 flex items-center gap-5">
        <span class="grid size-16 place-items-center rounded-xl bg-sage-soft text-4xl font-bold" aria-hidden="true">1</span>
        <div>
            <h1 class="text-4xl font-bold">Pilih Jurusan</h1>
            <p class="mt-1 text-lg">Agar kami bisa menampilkan informasi yang tepat untukmu.</p>
        </div>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-3" role="radiogroup" aria-label="Jurusan">
        @foreach (config('sekolah.jurusan') as $kode => $j)
            <button type="button" role="radio" :aria-checked="pilih === '{{ $kode }}'" @click="pilih = '{{ $kode }}'"
                    class="flex items-center gap-4 rounded-2xl border bg-white p-4 text-left transition"
                    :class="pilih === '{{ $kode }}' ? 'border-sage ring-2 ring-sage' : 'border-[#e3e3de] hover:border-sage-soft'">
                <span class="grid size-20 shrink-0 place-items-center rounded-xl text-2xl font-extrabold" style="background: {{ $j['latar'] }}; color: {{ $j['teks'] }}">{{ $kode }}</span>
                <span>
                    <span class="block text-lg font-bold leading-snug">{{ $j['nama'] }}</span>
                    <span class="mt-1 block text-xs text-[#666]">Program Keahlian</span>
                </span>
            </button>
        @endforeach
    </div>

    <div class="mt-8 flex justify-end">
        <a :href="pilih ? '{{ url("pilih/$peran/jurusan") }}/' + pilih : '#'"
           :class="pilih ? 'bg-sage hover:bg-sage-dark' : 'pointer-events-none bg-sage/40'"
           :aria-disabled="!pilih"
           class="rounded-xl px-8 py-4 text-xl font-bold text-white">Lanjut →</a>
    </div>
</main>
@endsection
