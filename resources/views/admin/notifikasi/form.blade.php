@extends('layouts.admin')
@section('judul', $notifikasi->exists ? 'Ubah Notifikasi' : 'Kirim Notifikasi')

@section('isi')
@php
    $ubah = $notifikasi->exists;
    $kolom = 'mt-1 w-full rounded-xl border border-[#cacaca] bg-white px-4 py-3 outline-none focus:border-sage focus:ring-2 focus:ring-sage/30';
    $kelompok = collect(\App\Support\Kelas::semua())->groupBy(fn ($k) => \Illuminate\Support\Str::after($k, ' '));
    $kelasTerpilih = old('kelas', []);
@endphp
<a href="{{ route('admin.notifikasi.index') }}" class="font-semibold text-[#777] hover:text-sage">← Semua notifikasi</a>
<h1 class="mt-4 text-3xl font-bold">{{ $ubah ? 'Ubah notifikasi' : 'Kirim notifikasi' }}</h1>

<form method="POST" action="{{ $ubah ? route('admin.notifikasi.update', $notifikasi) : route('admin.notifikasi.store') }}"
      class="mt-8 space-y-6 rounded-3xl border border-[#dcdcd8] bg-white p-6 sm:p-8"
      x-data="{ sasaran: '{{ old('sasaran', 'semua') }}' }">
    @csrf
    @if ($ubah) @method('PUT') @endif

    <div>
        <label for="pesan" class="font-semibold">Pesan</label>
        <input id="pesan" name="pesan" value="{{ old('pesan', $notifikasi->pesan) }}" required maxlength="255" class="{{ $kolom }}">
        @error('pesan') <p class="mt-1 text-sm font-medium text-red-600" role="alert">{{ $message }}</p> @enderror
    </div>

    @if ($ubah)
        <div>
            <label for="kelas_tunggal" class="font-semibold">Kelas</label>
            <select id="kelas_tunggal" name="kelas_tunggal" class="{{ $kolom }}">
                <option value="">Semua kelas</option>
                @foreach (\App\Support\Kelas::semua() as $k)
                    <option value="{{ $k }}" @selected(old('kelas_tunggal', $notifikasi->kelas) === $k)>{{ $k }}</option>
                @endforeach
            </select>
            @error('kelas_tunggal') <p class="mt-1 text-sm font-medium text-red-600" role="alert">{{ $message }}</p> @enderror
        </div>
    @else
        <fieldset>
            <legend class="font-semibold">Kirim ke</legend>
            <div class="mt-2 flex gap-6">
                <label class="flex items-center gap-2"><input type="radio" name="sasaran" value="semua" x-model="sasaran" class="size-4 accent-[#64a98a]"> Semua kelas</label>
                <label class="flex items-center gap-2"><input type="radio" name="sasaran" value="tertentu" x-model="sasaran" class="size-4 accent-[#64a98a]"> Kelas tertentu</label>
            </div>
            <div x-show="sasaran === 'tertentu'" x-cloak class="mt-4 space-y-3 rounded-2xl bg-[#fafaf6] p-4">
                @foreach ($kelompok as $kode => $daftar)
                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                        <span class="w-12 font-bold">{{ $kode }}</span>
                        @foreach ($daftar as $k)
                            <label class="flex items-center gap-2"><input type="checkbox" name="kelas[]" value="{{ $k }}" class="size-4 accent-[#64a98a]" @checked(in_array($k, $kelasTerpilih, true))> {{ $k }}</label>
                        @endforeach
                    </div>
                @endforeach
            </div>
            @error('kelas') <p class="mt-2 text-sm font-medium text-red-600" role="alert">{{ $message }}</p> @enderror
        </fieldset>
    @endif

    <div class="flex gap-3">
        <button class="rounded-xl bg-sage px-8 py-3 text-lg font-bold text-white hover:bg-sage-dark">{{ $ubah ? 'Simpan perubahan' : 'Kirim' }}</button>
        <a href="{{ route('admin.notifikasi.index') }}" class="rounded-xl px-6 py-3 text-lg font-semibold text-[#555] hover:bg-sage-mist">Batal</a>
    </div>
</form>
@endsection
