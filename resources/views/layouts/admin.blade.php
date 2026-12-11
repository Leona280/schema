<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
@php
    $menu = [
        ['admin.dashboard', 'admin.dashboard', 'Dasbor'],
        ['admin.pengumuman.*', 'admin.pengumuman.index', 'Pengumuman'],
        ['admin.jadwal.*', 'admin.jadwal.index', 'Jadwal'],
        ['admin.mapel.*', 'admin.mapel.index', 'Mata Pelajaran'],
        ['admin.notifikasi.*', 'admin.notifikasi.index', 'Notifikasi'],
        ['admin.riwayat.*', 'admin.riwayat.index', 'Riwayat'],
    ];
    if (auth()->user()->peran === 'admin') {
        $menu[] = ['admin.guru.*', 'admin.guru.index', 'Guru & Admin'];
    }
@endphp
<body class="min-h-screen bg-krem font-sans text-ink antialiased">
    <header class="border-b border-[#dcdcd8] bg-krem">
        <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-4 px-5 py-3 sm:px-14">
            <a href="{{ route('admin.dashboard') }}" aria-label="Dasbor Schema">@include('partials.logo')</a>

            <div class="relative" x-data="{ buka: false }" @click.outside="buka = false" @keydown.escape="buka = false">
                <button type="button" @click="buka = !buka" class="flex items-center gap-2 rounded-xl px-2 py-1 font-semibold hover:bg-sage-mist">
                    <span class="grid size-9 place-items-center rounded-full bg-sage text-white">@include('partials.ikon', ['nama' => 'siswa', 'kelas' => 'size-5'])</span>
                    {{ auth()->user()->name }}
                </button>
                <div x-show="buka" x-cloak class="absolute right-0 z-20 mt-2 w-48 rounded-xl border border-[#dcdcd8] bg-white p-2 shadow-lg">
                    
                    <a href="{{ route('admin.profil') }}" class="block w-full rounded-lg px-3 py-2 text-left font-semibold hover:bg-sage-mist">
                        Profil
                    </a>
                    
                    <form method="POST" action="{{ route('keluar') }}">
                        @csrf
                        <button class="w-full rounded-lg px-3 py-2 text-left font-semibold hover:bg-sage-mist">Keluar</button>
                    </form>
                </div>
            </div>
        </div>

        <nav class="mx-auto flex max-w-[1440px] gap-6 overflow-x-auto px-5 text-base font-semibold sm:px-14" aria-label="Menu admin">
            @foreach ($menu as [$pola, $rute, $label])
                <a href="{{ route($rute) }}" @if(request()->routeIs($pola)) aria-current="page" @endif
                   @class(['shrink-0 border-b-[3px] pb-2', 'border-sage text-sage' => request()->routeIs($pola), 'border-transparent text-[#444] hover:text-sage' => !request()->routeIs($pola)])>{{ $label }}</a>
            @endforeach
        </nav>
    </header>

    <main class="mx-auto max-w-[1100px] px-5 py-8 sm:px-14">
        @if (session('sukses'))
            <div class="mb-6 rounded-xl border border-sage-soft bg-sage-mist px-4 py-3 font-semibold text-[#2f6b52]" role="status">{{ session('sukses') }}</div>
        @endif
        @error('hapus')
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 font-semibold text-red-700" role="alert">{{ $message }}</div>
        @enderror
        @yield('isi')
    </main>
</body>
</html>
