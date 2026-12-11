@extends('layouts.polos')
@section('judul', 'Pilih Kelas')

@section('isi')
<main class="mx-auto max-w-5xl px-5 py-8" x-data="{ pilih: null }">
    <a href="{{ route('pilih.jurusan', $peran) }}" class="text-lg font-semibold text-[#777] hover:text-sage">← Kembali</a>

    <div class="mt-8 flex items-center gap-5">
        <span class="grid size-16 place-items-center rounded-xl bg-sage-soft text-4xl font-bold" aria-hidden="true">2</span>
        <div>
            <h1 class="text-4xl font-bold">Pilih Kelas</h1>
            <p class="mt-1 text-lg">Jurusan {{ $info['nama'] }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-3" role="radiogroup" aria-label="Kelas">
        @foreach (config('sekolah.tingkat') as $tingkat)
            @php($nama = "$tingkat $kode")
            <button type="button" role="radio" :aria-checked="pilih === '{{ \App\Support\Kelas::slug($nama) }}'" @click="pilih = '{{ \App\Support\Kelas::slug($nama) }}'"
                    class="flex items-center gap-4 rounded-2xl border bg-white p-4 text-left transition"
                    :class="pilih === '{{ \App\Support\Kelas::slug($nama) }}' ? 'border-sage ring-2 ring-sage' : 'border-[#e3e3de] hover:border-sage-soft'">
                <span class="grid size-20 shrink-0 place-items-center rounded-xl text-xl font-extrabold" style="background: {{ $info['latar'] }}; color: {{ $info['teks'] }}">{{ $tingkat }}</span>
                <span class="text-lg font-bold">Kelas {{ $nama }}</span>
            </button>
        @endforeach
    </div>

    <div class="mt-8 flex justify-end">
        <a :href="pilih ? '{{ url($peran) }}/' + pilih + '/jadwal' : '#'"
           :class="pilih ? 'bg-sage hover:bg-sage-dark' : 'pointer-events-none bg-sage/40'"
           :aria-disabled="!pilih"
           class="rounded-xl px-8 py-4 text-xl font-bold text-white">Lihat jadwal →</a>
    </div>
</main>
@endsection
