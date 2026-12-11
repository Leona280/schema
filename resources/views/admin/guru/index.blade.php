@extends('layouts.admin')
@section('judul', 'Guru & Admin')

@section('isi')
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-3xl font-bold">Guru & Admin</h1>
    <a href="{{ route('admin.guru.create') }}" class="rounded-xl bg-sage px-6 py-3 font-bold text-white hover:bg-sage-dark">Tambah akun</a>
</div>

<div class="mt-6 overflow-x-auto rounded-2xl border border-[#dcdcd8] bg-white">
    <table class="w-full min-w-[680px] text-left">
        <thead><tr class="border-b border-[#dcdcd8] bg-[#fafaf6] font-semibold">
            <th class="px-4 py-3">Nama</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Peran</th><th class="px-4 py-3">Jadwal</th><th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
        </tr></thead>
        <tbody>
        @foreach ($daftar as $u)
            <tr class="border-b border-[#ecece6] last:border-0">
                <td class="px-4 py-3 font-semibold">{{ $u->name }}@if($u->id === auth()->id()) <span class="text-xs font-normal text-[#666]">(Anda)</span>@endif</td>
                <td class="px-4 py-3 text-sm">{{ $u->email }}</td>
                <td class="px-4 py-3"><span @class(['rounded-full px-3 py-0.5 text-xs font-semibold', 'bg-[#e3f1fb] text-[#3f7aa8]' => $u->peran === 'admin', 'bg-sage-mist text-[#3f7a60]' => $u->peran !== 'admin'])>{{ ucfirst($u->peran) }}</span></td>
                <td class="px-4 py-3 text-sm">{{ $u->jadwal_count }} jadwal</td>
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    <a href="{{ route('admin.guru.edit', $u) }}" class="font-semibold text-sage-dark hover:underline">Ubah</a>
                    @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.guru.destroy', $u) }}" class="ml-4 inline"
                              onsubmit="return confirm('Hapus akun {{ addslashes($u->name) }}? {{ $u->jadwal_count ? 'Kolom guru di '.$u->jadwal_count.' jadwal akan menjadi kosong.' : '' }}')">
                            @csrf @method('DELETE')
                            <button class="font-semibold text-red-600 hover:underline">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
