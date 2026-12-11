@extends('layouts.polos')
@section('judul', 'Masuk Guru/Admin')

@section('isi')
<main class="mx-auto max-w-md px-5 py-14">
    <a href="{{ route('masuk') }}" class="text-lg font-semibold text-[#777] hover:text-sage">← Kembali</a>

    <div class="mt-6 rounded-3xl border border-[#dcdcd8] bg-white p-8">
        <span class="grid size-16 place-items-center rounded-2xl bg-[#8fc4ec] text-[#3f7aa8]">@include('partials.ikon', ['nama' => 'guru', 'kelas' => 'size-9'])</span>
        <h1 class="mt-6 text-3xl font-bold">Masuk Guru/Admin</h1>
        <p class="mt-1 text-[#555]">Gunakan nama atau email dan kata sandi yang diberikan sekolah.</p>

        <form method="POST" action="{{ route('login.proses') }}" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="akun" class="font-semibold">Nama atau email</label>
                <input id="akun" name="akun" value="{{ old('akun') }}" required autofocus autocomplete="username"
                       class="mt-1 w-full rounded-xl border border-[#cacaca] px-4 py-3 outline-none focus:border-sage focus:ring-2 focus:ring-sage/30 @error('akun') border-red-500 @enderror">
                @error('akun') <p class="mt-1 text-sm font-medium text-red-600" role="alert">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="font-semibold">Kata sandi</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="mt-1 w-full rounded-xl border border-[#cacaca] px-4 py-3 outline-none focus:border-sage focus:ring-2 focus:ring-sage/30">
                @error('password') <p class="mt-1 text-sm font-medium text-red-600" role="alert">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="ingat" value="1" class="size-4 accent-[#64a98a]"> Ingat saya di perangkat ini</label>
            <button class="w-full rounded-xl bg-sage py-3.5 text-lg font-bold text-white hover:bg-sage-dark">Masuk</button>
        </form>
    </div>
</main>
@endsection
