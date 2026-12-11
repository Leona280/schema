@extends('layouts.admin')
@section('judul', 'Ubah Mata Pelajaran')

@section('isi')
<a href="{{ route('admin.mapel.index') }}" class="font-semibold text-[#777] hover:text-sage">← Semua mata pelajaran</a>
<h1 class="mt-4 text-3xl font-bold">Ubah mata pelajaran</h1>

<form method="POST" action="{{ route('admin.mapel.update', $mapel) }}" class="mt-8 max-w-xl space-y-6 rounded-3xl border border-[#dcdcd8] bg-white p-6 sm:p-8">
    @csrf @method('PUT')
    <div>
        <label for="nama" class="font-semibold">Nama mata pelajaran</label>
        <input id="nama" name="nama" value="{{ old('nama', $mapel->nama) }}" required maxlength="100"
               class="mt-1 w-full rounded-xl border border-[#cacaca] px-4 py-3 outline-none focus:border-sage focus:ring-2 focus:ring-sage/30">
        @error('nama') <p class="mt-1 text-sm font-medium text-red-600" role="alert">{{ $message }}</p> @enderror
        @if ($jumlah > 0)
            <p class="mt-2 text-sm text-[#555]">Mata pelajaran ini dipakai di {{ $jumlah }} jadwal. Namanya di semua jadwal itu ikut berubah.</p>
        @endif
    </div>
    <div class="flex gap-3">
        <button class="rounded-xl bg-sage px-8 py-3 text-lg font-bold text-white hover:bg-sage-dark">Simpan perubahan</button>
        <a href="{{ route('admin.mapel.index') }}" class="rounded-xl px-6 py-3 text-lg font-semibold text-[#555] hover:bg-sage-mist">Batal</a>
    </div>
</form>
@endsection
