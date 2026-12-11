@extends('layouts.admin')
@section('judul', 'Kelola Pengumuman')

@section('isi')
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-3xl font-bold">Kelola Pengumuman</h1>
    <a href="{{ route('admin.pengumuman.create') }}" class="rounded-xl bg-sage px-6 py-3 font-bold text-white hover:bg-sage-dark">Tulis pengumuman</a>
</div>

<div class="mt-6 overflow-x-auto rounded-2xl border border-[#dcdcd8] bg-white">
    <table class="w-full min-w-[720px] text-left">
        <thead><tr class="border-b border-[#dcdcd8] bg-[#fafaf6] font-semibold">
            <th class="px-4 py-3">Judul</th><th class="px-4 py-3">Tingkat</th><th class="px-4 py-3">Sasaran</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
        </tr></thead>
        <tbody>
        @forelse ($daftar as $p)
            <tr class="border-b border-[#ecece6] last:border-0">
                <td class="px-4 py-3 font-semibold">{{ $p->judul }}@if($p->lampiran) <span class="text-xs font-normal text-[#666]">(ada lampiran)</span>@endif</td>
                <td class="px-4 py-3"><span class="rounded-full px-3 py-0.5 text-xs font-semibold" style="background: {{ $p->warna['latar'] }}; color: {{ $p->warna['teks'] }}">{{ $p->tingkat_penting }}</span></td>
                <td class="px-4 py-3 text-sm">{{ $p->sasaran_teks }}</td>
                <td class="px-4 py-3 text-sm">{{ $p->tanggal->format('d-m-Y H.i') }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    <a href="{{ route('admin.pengumuman.edit', $p) }}" class="font-semibold text-sage-dark hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.pengumuman.destroy', $p) }}" class="ml-4 inline" onsubmit="return confirm('Hapus pengumuman &quot;{{ addslashes($p->judul) }}&quot;? Tindakan ini tidak bisa dibatalkan.')">
                        @csrf @method('DELETE')
                        <button class="font-semibold text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-10 text-center text-[#555]">Belum ada pengumuman. Pilih “Tulis pengumuman” untuk membuat yang pertama.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $daftar->links() }}</div>
@endsection
