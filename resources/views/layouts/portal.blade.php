<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
@php($belumDibaca = $notifikasi->where('dibaca', false)->count())
<body class="min-h-screen bg-krem font-sans text-ink antialiased">
    <header class="border-b border-[#dcdcd8] bg-krem">
        <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-4 px-5 py-3 sm:px-14">
            <a href="{{ route('beranda') }}" aria-label="Beranda Schema">@include('partials.logo')</a>

            <nav class="flex items-center gap-6 sm:gap-14" aria-label="Menu utama">
                @foreach ([
                    ['portal.jadwal', 'Jadwal', 'kalender'],
                    ['portal.pengumuman', 'Pengumuman', 'toa'],
                ] as [$rute, $label, $ikon])
                    @php($aktif = request()->routeIs($rute) || ($rute === 'portal.pengumuman' && request()->routeIs('portal.detail')))
                    <a href="{{ route($rute, [$peran, $slug]) }}"
                       @class(['flex items-center gap-2 border-b-[3px] pb-1 text-lg font-semibold sm:text-2xl', 'border-sage text-sage' => $aktif, 'border-transparent text-[#444] hover:text-sage' => !$aktif])
                       @if($aktif) aria-current="page" @endif>
                        @include('partials.ikon', ['nama' => $ikon, 'kelas' => 'size-5 sm:size-6'])
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="relative" x-data="{ buka: false }" @click.outside="buka = false" @keydown.escape="buka = false">
                <button type="button" @click="buka = !buka" :aria-expanded="buka"
                        class="relative grid size-11 place-items-center rounded-xl bg-sage text-white hover:bg-sage-dark" aria-label="Notifikasi">
                    @include('partials.ikon', ['nama' => 'lonceng', 'kelas' => 'size-5'])
                    @if ($belumDibaca)
                        <span class="absolute -right-1.5 -top-1.5 grid min-w-5 place-items-center rounded-full bg-[#da8b6c] px-1 text-xs font-bold text-white">{{ $belumDibaca }}</span>
                    @endif
                </button>

                <div x-show="buka" x-cloak x-transition.opacity
                     class="absolute right-0 z-20 mt-3 w-[min(22rem,calc(100vw-2.5rem))] rounded-2xl border border-[#dcdcd8] bg-white p-3 shadow-lg">
                    <div class="flex items-center justify-between px-2 pb-2">
                        <p class="font-bold">Notifikasi</p>
                        @if ($belumDibaca)
                            <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                                @csrf
                                <input type="hidden" name="kelas" value="{{ $namaKelas }}">
                                <button class="text-sm font-semibold text-sage-dark hover:underline">Tandai semua dibaca</button>
                            </form>
                        @endif
                    </div>
                    <ul class="max-h-80 space-y-1 overflow-y-auto">
                        @forelse ($notifikasi as $n)
                            <li>
                                @if ($n->dibaca)
                                    <div class="rounded-xl px-3 py-2 text-sm text-[#666]">
                                        {{ $n->pesan }}
                                        <span class="mt-0.5 block text-xs">{{ $n->created_at->locale('id')->diffForHumans() }} · sudah dibaca</span>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('notifikasi.baca', $n) }}">
                                        @csrf
                                        <button class="w-full rounded-xl bg-sage-mist px-3 py-2 text-left text-sm font-semibold hover:bg-sage-soft">
                                            {{ $n->pesan }}
                                            <span class="mt-0.5 block text-xs font-normal text-[#555]">{{ $n->created_at->locale('id')->diffForHumans() }} · ketuk untuk menandai dibaca</span>
                                        </button>
                                    </form>
                                @endif
                            </li>
                        @empty
                            <li class="px-3 py-6 text-center text-sm text-[#666]">Belum ada notifikasi untuk kelas {{ $namaKelas }}.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-[1440px] px-5 py-6 sm:px-14">
        <a href="{{ route('pilih.kelas', [$peran, \Illuminate\Support\Str::after($namaKelas, ' ')]) }}"
           class="inline-block rounded-full bg-[#bddaf2] px-5 py-1 text-sm font-semibold text-[#2f6f9f] hover:bg-[#a9cdea]"
           title="Ganti kelas">{{ $namaKelas }}</a>
        @yield('isi')
    </main>
</body>
</html>
