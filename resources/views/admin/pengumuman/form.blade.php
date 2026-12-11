@extends('layouts.admin')
@section('judul', $pengumuman->exists ? 'Ubah Pengumuman' : 'Tulis Pengumuman')

@section('isi')
@php
    $ubah = $pengumuman->exists;
    $sasaranAwal = old('sasaran', $ubah && $pengumuman->sasaran_kelas ? 'tertentu' : 'semua');
    $kelasTerpilih = old('kelas', $pengumuman->sasaran_kelas ?? []);
    $kelasKelompok = collect(\App\Support\Kelas::semua())->groupBy(fn ($k) => \Illuminate\Support\Str::after($k, ' '));
@endphp
<a href="{{ route('admin.pengumuman.index') }}" class="font-semibold text-[#777] hover:text-sage">← Semua pengumuman</a>
<h1 class="mt-4 text-3xl font-bold">{{ $ubah ? 'Ubah pengumuman' : 'Tulis pengumuman' }}</h1>

<form method="POST" enctype="multipart/form-data" class="mt-8 space-y-6 rounded-3xl border border-[#dcdcd8] bg-white p-6 sm:p-8"
      action="{{ $ubah ? route('admin.pengumuman.update', $pengumuman) : route('admin.pengumuman.store') }}"
      x-data="{ sasaran: '{{ $sasaranAwal }}' }">
    @csrf
    @if ($ubah) @method('PUT') @endif

    <div>
        <label for="judul" class="font-semibold">Judul</label>
        <input id="judul" name="judul" value="{{ old('judul', $pengumuman->judul) }}" required maxlength="150"
               class="mt-1 w-full rounded-xl border border-[#cacaca] px-4 py-3 outline-none focus:border-sage focus:ring-2 focus:ring-sage/30">
        @error('judul') <p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="isi" class="font-semibold">Isi pengumuman</label>
        <textarea id="isi" name="isi" rows="7" required class="mt-1 w-full rounded-xl border border-[#cacaca] px-4 py-3 outline-none focus:border-sage focus:ring-2 focus:ring-sage/30">{{ old('isi', $pengumuman->isi) }}</textarea>
        @error('isi') <p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
    </div>

    <fieldset>
        <legend class="font-semibold">Tingkat kepentingan</legend>
        <div class="mt-2 flex flex-wrap gap-3">
            @foreach (config('sekolah.tingkat_penting') as $nama => $w)
                <label class="cursor-pointer">
                    <input type="radio" name="tingkat_penting" value="{{ $nama }}" class="peer sr-only" @checked(old('tingkat_penting', $pengumuman->tingkat_penting) === $nama)>
                    <span class="block rounded-full border-2 border-transparent px-5 py-1.5 font-semibold peer-checked:border-ink peer-focus-visible:ring-2 peer-focus-visible:ring-sage" style="background: {{ $w['latar'] }}; color: {{ $w['teks'] }}">{{ $nama }}</span>
                </label>
            @endforeach
        </div>
        <p class="mt-2 text-sm text-[#555]">Pengumuman “Penting” otomatis dikirim sebagai notifikasi ke kelas sasaran.</p>
    </fieldset>

    <fieldset>
        <legend class="font-semibold">Sasaran kelas</legend>
        <div class="mt-2 flex gap-6">
            <label class="flex items-center gap-2"><input type="radio" name="sasaran" value="semua" x-model="sasaran" class="size-4 accent-[#64a98a]"> Semua kelas</label>
            <label class="flex items-center gap-2"><input type="radio" name="sasaran" value="tertentu" x-model="sasaran" class="size-4 accent-[#64a98a]"> Kelas tertentu</label>
        </div>
        <div x-show="sasaran === 'tertentu'" x-cloak class="mt-4 space-y-3 rounded-2xl bg-[#fafaf6] p-4">
            @foreach ($kelasKelompok as $kode => $daftar)
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                    <span class="w-12 font-bold">{{ $kode }}</span>
                    @foreach ($daftar as $k)
                        <label class="flex items-center gap-2"><input type="checkbox" name="kelas[]" value="{{ $k }}" class="size-4 accent-[#64a98a]" @checked(in_array($k, $kelasTerpilih, true))> {{ $k }}</label>
                    @endforeach
                </div>
            @endforeach
        </div>
        @error('kelas') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
    </fieldset>

    <div>
        <label for="lampiran" class="font-semibold">Lampiran <span class="font-normal text-[#666]">(opsional — gambar, PDF, atau dokumen Word, maks. 4 MB)</span></label>
        <input id="lampiran" type="file" name="lampiran" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" class="mt-1 block w-full rounded-xl border border-[#cacaca] bg-white px-3 py-2">
        @if ($ubah && $pengumuman->lampiran)
            <label class="mt-2 flex items-center gap-2 text-sm"><input type="checkbox" name="hapus_lampiran" value="1" class="size-4 accent-[#64a98a]"> Hapus lampiran saat ini ({{ basename($pengumuman->lampiran) }})</label>
        @endif
        @error('lampiran') <p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button class="rounded-xl bg-sage px-8 py-3 text-lg font-bold text-white hover:bg-sage-dark">{{ $ubah ? 'Simpan perubahan' : 'Terbitkan' }}</button>
        <a href="{{ route('admin.pengumuman.index') }}" class="rounded-xl px-6 py-3 text-lg font-semibold text-[#555] hover:bg-sage-mist">Batal</a>
    </div>
</form>
@endsection
