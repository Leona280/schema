@extends('layouts.admin')
@section('judul', $akun->exists ? 'Ubah Akun' : 'Tambah Akun')

@section('isi')
@php
    $ubah = $akun->exists;
    $dirisendiri = $ubah && $akun->id === auth()->id();
    $kolom = 'mt-1 w-full rounded-xl border border-[#cacaca] bg-white px-4 py-3 outline-none focus:border-sage focus:ring-2 focus:ring-sage/30';
@endphp
<a href="{{ route('admin.guru.index') }}" class="font-semibold text-[#777] hover:text-sage">← Semua akun</a>
<h1 class="mt-4 text-3xl font-bold">{{ $ubah ? 'Ubah akun' : 'Tambah akun' }}</h1>

<form method="POST" action="{{ $ubah ? route('admin.guru.update', $akun) : route('admin.guru.store') }}"
      class="mt-8 grid gap-6 rounded-3xl border border-[#dcdcd8] bg-white p-6 sm:grid-cols-2 sm:p-8">
    @csrf
    @if ($ubah) @method('PUT') @endif

    <div class="sm:col-span-2">
        <label for="name" class="font-semibold">Nama lengkap</label>
        <input id="name" name="name" value="{{ old('name', $akun->name) }}" required maxlength="100" class="{{ $kolom }}">
        @error('name') <p class="mt-1 text-sm font-medium text-red-600" role="alert">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="font-semibold">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $akun->email) }}" required maxlength="150" class="{{ $kolom }}">
        @error('email') <p class="mt-1 text-sm font-medium text-red-600" role="alert">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="peran" class="font-semibold">Peran</label>
        <select id="peran" name="peran" class="{{ $kolom }}" @disabled($dirisendiri)>
            <option value="guru" @selected(old('peran', $akun->peran) === 'guru')>Guru</option>
            <option value="admin" @selected(old('peran', $akun->peran) === 'admin')>Admin</option>
        </select>
        @if ($dirisendiri)
            <input type="hidden" name="peran" value="{{ $akun->peran }}">
            <p class="mt-1 text-sm text-[#555]">Peran akun yang sedang Anda pakai tidak bisa diubah.</p>
        @endif
        @error('peran') <p class="mt-1 text-sm font-medium text-red-600" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="password" class="font-semibold">Kata sandi{{ $ubah ? ' baru' : '' }}</label>
        <input id="password" type="password" name="password" autocomplete="new-password" @required(!$ubah) class="{{ $kolom }}">
        <p class="mt-1 text-sm text-[#555]">{{ $ubah ? 'Kosongkan jika tidak ingin mengganti kata sandi.' : 'Minimal 8 karakter.' }}</p>
        @error('password') <p class="mt-1 text-sm font-medium text-red-600" role="alert">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3 sm:col-span-2">
        <button class="rounded-xl bg-sage px-8 py-3 text-lg font-bold text-white hover:bg-sage-dark">{{ $ubah ? 'Simpan perubahan' : 'Tambah akun' }}</button>
        <a href="{{ route('admin.guru.index') }}" class="rounded-xl px-6 py-3 text-lg font-semibold text-[#555] hover:bg-sage-mist">Batal</a>
    </div>
</form>
@endsection
