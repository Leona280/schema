@extends('layouts.polos')
@section('judul', 'Sistem Jadwal & Pengumuman Digital Sekolah')

@section('aksi-header')
    <a href="{{ route('masuk') }}" class="rounded-xl bg-sage px-6 py-3 font-bold text-white hover:bg-sage-dark">Masuk ke Sistem</a>
@endsection

@section('isi')
<main>
    <section class="mx-auto max-w-4xl px-5 pb-16 pt-20 text-center sm:pt-28">
        <h1 class="text-4xl font-bold leading-tight sm:text-5xl">
            Sistem Jadwal & <span class="text-sage">Pengumuman</span><br>Digital Sekolah
        </h1>
        <p class="mx-auto mt-6 max-w-2xl text-lg font-light sm:text-2xl">
            Akses jadwal pelajaran dan pengumuman sekolah kapan saja, di mana saja — cepat, rapi, dan mudah dipahami oleh siswa, orang tua, maupun guru.
        </p>

        {{-- Pratinjau tampilan --}}
        <div class="mx-auto mt-14 max-w-2xl rounded-[34px] bg-sage-soft p-6 shadow-[inset_2px_2px_10px_2px_rgba(0,0,0,.17)]" aria-hidden="true">
            <div class="grid grid-cols-3 gap-4">
                @foreach ([['Matematika', '#e3f1fb', '#67a6d3'], ['Bahasa Inggris', '#fce9e1', '#da8b6c'], ['Informatika', '#dff3ec', '#61a688']] as [$mapel, $latar, $garis])
                    <div class="rounded-xl px-2 py-4 text-center" style="background: {{ $latar }}; box-shadow: inset 7px 0 0 {{ $garis }}">
                        <p class="font-extrabold">{{ $mapel }}</p>
                        <p class="mt-1 text-sm">07.00-10.00</p>
                    </div>
                @endforeach
            </div>
            <div class="mt-5 flex items-center gap-4 rounded-xl bg-white p-3 text-left shadow">
                <span class="grid size-12 shrink-0 place-items-center rounded-md bg-sage-soft text-sage-dark">@include('partials.ikon', ['nama' => 'toa'])</span>
                <div>
                    <p class="font-bold">Pengumuman Baru</p>
                    <p class="text-sm font-medium">Ujian Tengah Semester dimulai 5 Oktober 2026</p>
                </div>
            </div>
        </div>

        <a href="{{ route('masuk') }}" class="mt-12 inline-block rounded-2xl bg-sage px-10 py-5 text-xl font-bold text-white hover:bg-sage-dark sm:text-2xl">Masuk ke Sistem →</a>
    </section>

    <section class="mx-auto max-w-6xl px-5 py-16">
        <h2 class="text-center text-3xl font-semibold sm:text-4xl">Cara Kerja Sistem</h2>
        <ol class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['Pilih peran', 'Klik “Masuk ke Sistem”, lalu pilih peran Anda: siswa, orang tua, atau guru/admin.'],
                ['Pilih jurusan dan kelas', 'Siswa dan orang tua memilih jurusan serta kelas. Guru dan admin masuk dengan nama dan kata sandi.'],
                ['Lihat informasi', 'Jadwal pelajaran, pengumuman, dan notifikasi perubahan langsung tampil sesuai kelas.'],
            ] as $i => [$judul, $isi])
                <li class="relative rounded-3xl border border-[#cacaca] bg-krem p-6 pt-8">
                    <span class="absolute right-5 top-0 text-6xl font-extrabold text-black/15" aria-hidden="true">0{{ $i + 1 }}</span>
                    <h3 class="mt-10 text-2xl font-extrabold">{{ $judul }}</h3>
                    <p class="mt-3 text-lg text-black/60">{{ $isi }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="mx-auto max-w-6xl px-5 py-16">
        <h2 class="text-center text-3xl font-semibold sm:text-4xl">Manfaat Untuk Semua</h2>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['Siswa', 'siswa', '#dff3ec', '#4f8f72', ['Lihat jadwal mingguan dengan warna berbeda tiap pelajaran', 'Baca pengumuman sesuai kelasmu', 'Notifikasi otomatis jika ada perubahan jadwal']],
                ['Admin/Guru', 'guru', '#e3f1fb', '#4a89b8', ['Kelola jadwal pelajaran dengan mudah', 'Buat dan kirim pengumuman ke kelas tertentu', 'Pantau riwayat perubahan data']],
                ['Orang Tua', 'ortu', '#ffeadc', '#b8765a', ['Pantau jadwal pelajaran anak setiap hari', 'Baca pengumuman sekolah kapan saja', 'Notifikasi langsung ke perangkat Anda']],
            ] as [$judul, $ikon, $latar, $warna, $butir])
                <article class="rounded-3xl border border-[#dbeee7] p-8" style="background: {{ $latar }}">
                    <span style="color: {{ $warna }}">@include('partials.ikon', ['nama' => $ikon, 'kelas' => 'size-14'])</span>
                    <h3 class="mt-6 text-3xl font-bold">{{ $judul }}</h3>
                    <ul class="mt-6 space-y-4 text-lg text-black/80">
                        @foreach ($butir as $b)
                            <li class="flex gap-3"><span class="mt-1.5 shrink-0" style="color: {{ $warna }}">@include('partials.ikon', ['nama' => 'centang'])</span>{{ $b }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
        <div class="mt-16 text-center">
            <a href="{{ route('masuk') }}" class="inline-block rounded-2xl bg-sage px-10 py-5 text-xl font-bold text-white hover:bg-sage-dark sm:text-2xl">Masuk ke Sistem →</a>
        </div>
    </section>
</main>
@endsection
