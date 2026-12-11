@extends('layouts.polos')
@section('judul', 'Pilih Peran')

@section('isi')
<main class="mx-auto max-w-6xl px-5 py-14 text-center">
    <h1 class="text-4xl font-bold">Selamat Datang!</h1>
    <p class="mt-3 text-lg">Pilih peran Anda untuk melanjutkan</p>

    <div class="mt-14 grid gap-6 text-left md:grid-cols-3">
        @foreach ([
            ['Saya Siswa', 'Lihat jadwal pelajaran, pengumuman, dan notifikasi perubahan untuk kelasmu.', 'siswa', route('pilih.jurusan', 'siswa'), '#dff3ec', '#a3c9b8', '#3f7a60'],
            ['Saya Guru/Admin', 'Kelola jadwal pelajaran, buat pengumuman, dan pantau semua perubahan data sekolah.', 'guru', route('login'), '#e3f1fb', '#8fc4ec', '#3f7aa8'],
            ['Saya Orang Tua', 'Pantau jadwal pelajaran dan baca pengumuman penting dari sekolah untuk anak Anda.', 'ortu', route('pilih.jurusan', 'ortu'), '#ffeadc', '#e0b090', '#a8623e'],
        ] as [$judul, $isi, $ikon, $url, $latar, $kotak, $warna])
            <a href="{{ $url }}" class="group block rounded-3xl p-8 transition hover:-translate-y-0.5 hover:shadow-md" style="background: {{ $latar }}">
                <span class="grid size-20 place-items-center rounded-2xl" style="background: {{ $kotak }}; color: {{ $warna }}">
                    @include('partials.ikon', ['nama' => $ikon, 'kelas' => 'size-11'])
                </span>
                <h2 class="mt-8 text-2xl font-bold">{{ $judul }}</h2>
                <p class="mt-4 text-lg leading-relaxed">{{ $isi }}</p>
            </a>
        @endforeach
    </div>
</main>
@endsection
