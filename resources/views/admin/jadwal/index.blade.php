@extends('layouts.admin')
@section('judul', 'Kelola Jadwal')

@section('isi')
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-3xl font-bold">Kelola Jadwal</h1>
    <a href="{{ route('admin.jadwal.create', ['kelas' => $kelas]) }}" class="rounded-xl bg-sage px-6 py-3 font-bold text-white hover:bg-sage-dark">Tambah jadwal</a>
</div>

<form method="GET" class="mt-6 flex flex-wrap items-center gap-3">
    <label for="kelas" class="font-semibold">Kelas</label>
    <select id="kelas" name="kelas" onchange="this.form.submit()" class="rounded-xl border border-[#cacaca] bg-white px-4 py-2.5">
        <option value="">Semua kelas</option>
        @foreach (\App\Support\Kelas::semua() as $k)
            <option value="{{ $k }}" @selected($kelas === $k)>{{ $k }}</option>
        @endforeach
    </select>
    <noscript><button class="rounded-xl bg-sage px-4 py-2 font-bold text-white">Tampilkan</button></noscript>
</form>

<div class="mt-6 overflow-x-auto rounded-2xl border border-[#dcdcd8] bg-white">
    <table class="w-full min-w-[760px] text-left">
        <thead><tr class="border-b border-[#dcdcd8] bg-[#fafaf6] font-semibold">
            <th class="px-4 py-3">Kelas</th><th class="px-4 py-3">Hari</th><th class="px-4 py-3">Jam</th><th class="px-4 py-3">Mata pelajaran</th><th class="px-4 py-3">Guru</th><th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
        </tr></thead>
        <tbody>
        @forelse ($daftar as $j)
            <tr class="border-b border-[#ecece6] last:border-0">
                <td class="px-4 py-3 font-semibold">{{ $j->kelas }}</td>
                <td class="px-4 py-3">{{ $j->hari }}</td>
                <td class="whitespace-nowrap px-4 py-3">{{ $j->rentang }}</td>
                <td class="px-4 py-3">
                    <span class="inline-block size-3 rounded-sm align-middle" style="background: {{ $j->warna[1] }}"></span>
                    {{ $j->mata_pelajaran }}@if($j->ruang) <span class="text-sm text-[#666]">· {{ $j->ruang }}</span>@endif
                </td>
                <td class="px-4 py-3 text-sm">{{ $j->guru?->name ?? '—' }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    <a href="{{ route('admin.jadwal.edit', $j) }}" class="font-semibold text-sage-dark hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.jadwal.destroy', $j) }}" class="ml-4 inline" onsubmit="return confirm('Hapus jadwal {{ addslashes($j->mata_pelajaran) }} kelas {{ $j->kelas }}? Siswa di kelas itu akan menerima notifikasi.')">
                        @csrf @method('DELETE')
                        <button class="font-semibold text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-10 text-center text-[#555]">Belum ada jadwal{{ $kelas ? " untuk kelas $kelas" : '' }}. Pilih “Tambah jadwal” untuk mengisinya.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $daftar->links() }}</div>
@endsection
