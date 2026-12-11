@extends('layouts.admin')
@section('judul', 'Riwayat Perubahan')

@section('isi')
<h1 class="text-3xl font-bold">Riwayat Perubahan</h1>
<p class="mt-1 text-[#555]">Catatan semua perubahan data. Riwayat tidak bisa diubah atau dihapus.</p>

<form method="GET" class="mt-6 flex flex-wrap items-center gap-3">
    <label for="jenis" class="font-semibold">Kategori</label>
    <select id="jenis" name="jenis" onchange="this.form.submit()" class="rounded-xl border border-[#cacaca] bg-white px-4 py-2.5">
        <option value="">Semua kategori</option>
        @foreach ($jenisSemua as $j)
            <option value="{{ $j }}" @selected($jenis === $j)>{{ $j }}</option>
        @endforeach
    </select>
    <noscript><button class="rounded-xl bg-sage px-4 py-2 font-bold text-white">Tampilkan</button></noscript>
</form>

<div class="mt-6 overflow-x-auto rounded-2xl border border-[#dcdcd8] bg-white">
    <table class="w-full min-w-[720px] text-left">
        <thead><tr class="border-b border-[#dcdcd8] bg-[#fafaf6] font-semibold">
            <th class="px-4 py-3">Waktu</th><th class="px-4 py-3">Pengguna</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Aksi</th><th class="px-4 py-3">Detail</th>
        </tr></thead>
        <tbody>
        @forelse ($daftar as $r)
            <tr class="border-b border-[#ecece6] last:border-0">
                <td class="whitespace-nowrap px-4 py-3 text-sm">{{ $r->created_at->format('d-m-Y H.i') }}</td>
                <td class="px-4 py-3">{{ $r->pengguna?->name ?? '—' }}</td>
                <td class="px-4 py-3">{{ $r->jenis_data }}</td>
                <td class="px-4 py-3">{{ $r->aksi }}</td>
                <td class="px-4 py-3 text-sm">{{ $r->detail }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-10 text-center text-[#555]">Belum ada perubahan{{ $jenis ? " pada kategori $jenis" : '' }}.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $daftar->links() }}</div>
@endsection
