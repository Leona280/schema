@extends('layouts.admin')
@section('judul', 'Notifikasi')

@section('isi')
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-3xl font-bold">Notifikasi</h1>
    <a href="{{ route('admin.notifikasi.create') }}" class="rounded-xl bg-sage px-6 py-3 font-bold text-white hover:bg-sage-dark">Kirim notifikasi</a>
</div>
<p class="mt-1 text-[#555]">Notifikasi dari perubahan jadwal dan pengumuman penting terkirim otomatis dan muncul di daftar ini.</p>

<div class="mt-6 overflow-x-auto rounded-2xl border border-[#dcdcd8] bg-white">
    <table class="w-full min-w-[640px] text-left">
        <thead><tr class="border-b border-[#dcdcd8] bg-[#fafaf6] font-semibold">
            <th class="px-4 py-3">Pesan</th><th class="px-4 py-3">Kelas</th><th class="px-4 py-3">Dikirim</th><th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
        </tr></thead>
        <tbody>
        @forelse ($daftar as $n)
            <tr class="border-b border-[#ecece6] last:border-0">
                <td class="px-4 py-3">{{ $n->pesan }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-sm">{{ $n->kelas ?? 'Semua kelas' }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-sm">{{ $n->created_at->format('d-m-Y H.i') }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    <a href="{{ route('admin.notifikasi.edit', $n) }}" class="font-semibold text-sage-dark hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.notifikasi.destroy', $n) }}" class="ml-4 inline" onsubmit="return confirm('Hapus notifikasi ini? Notifikasi akan hilang dari lonceng siswa.')">
                        @csrf @method('DELETE')
                        <button class="font-semibold text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-4 py-10 text-center text-[#555]">Belum ada notifikasi. Pilih “Kirim notifikasi” untuk membuat yang pertama.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $daftar->links() }}</div>
@endsection
