@extends('layouts.admin')
@section('judul', 'Mata Pelajaran')

@section('isi')
<h1 class="text-3xl font-bold">Mata Pelajaran</h1>
<p class="mt-1 text-[#555]">Daftar ini muncul sebagai pilihan saat mengisi jadwal.</p>

<form method="POST" action="{{ route('admin.mapel.store') }}" class="mt-6 flex flex-wrap items-start gap-3">
    @csrf
    <div class="min-w-64 flex-1">
        <label for="nama" class="sr-only">Nama mata pelajaran</label>
        <input id="nama" name="nama" value="{{ old('nama') }}" placeholder="Nama mata pelajaran baru" required maxlength="100"
               class="w-full rounded-xl border border-[#cacaca] bg-white px-4 py-3 outline-none focus:border-sage focus:ring-2 focus:ring-sage/30">
        @error('nama') <p class="mt-1 text-sm font-medium text-red-600" role="alert">{{ $message }}</p> @enderror
    </div>
    <button class="rounded-xl bg-sage px-6 py-3 font-bold text-white hover:bg-sage-dark">Tambah</button>
</form>

<div class="mt-6 overflow-x-auto rounded-2xl border border-[#dcdcd8] bg-white">
    <table class="w-full min-w-[480px] text-left">
        <thead><tr class="border-b border-[#dcdcd8] bg-[#fafaf6] font-semibold">
            <th class="px-4 py-3">Mata pelajaran</th><th class="px-4 py-3">Dipakai di</th><th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
        </tr></thead>
        <tbody>
        @forelse ($daftar as $m)
            @php($jumlah = $dipakai[$m->nama] ?? 0)
            <tr class="border-b border-[#ecece6] last:border-0">
                <td class="px-4 py-3 font-semibold">{{ $m->nama }}</td>
                <td class="px-4 py-3 text-sm">{{ $jumlah }} jadwal</td>
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    <a href="{{ route('admin.mapel.edit', $m) }}" class="font-semibold text-sage-dark hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.mapel.destroy', $m) }}" class="ml-4 inline" onsubmit="return confirm('Hapus mata pelajaran {{ addslashes($m->nama) }}?')">
                        @csrf @method('DELETE')
                        <button class="font-semibold text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="px-4 py-10 text-center text-[#555]">Belum ada mata pelajaran. Tulis namanya di kolom atas, lalu pilih “Tambah”.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
