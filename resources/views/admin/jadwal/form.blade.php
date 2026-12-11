@extends('layouts.admin')
@section('judul', $jadwal->exists ? 'Ubah Jadwal' : 'Tambah Jadwal')

@section('isi')
@php
    $ubah = $jadwal->exists;
    $kolom = 'mt-1 w-full rounded-xl border border-[#cacaca] bg-white px-4 py-3 outline-none focus:border-sage focus:ring-2 focus:ring-sage/30';
@endphp
<a href="{{ route('admin.jadwal.index', ['kelas' => $jadwal->kelas]) }}" class="font-semibold text-[#777] hover:text-sage">← Semua jadwal</a>
<h1 class="mt-4 text-3xl font-bold">{{ $ubah ? 'Ubah jadwal' : 'Tambah jadwal' }}</h1>

<form method="POST" class="mt-8 grid gap-6 rounded-3xl border border-[#dcdcd8] bg-white p-6 sm:grid-cols-2 sm:p-8"
      action="{{ $ubah ? route('admin.jadwal.update', $jadwal) : route('admin.jadwal.store') }}">
    @csrf
    @if ($ubah) @method('PUT') @endif

    <div>
        <label for="kelas" class="font-semibold">Kelas</label>
        <select id="kelas" name="kelas" required class="{{ $kolom }}">
            <option value="">Pilih kelas</option>
            @foreach (\App\Support\Kelas::semua() as $k)
                <option value="{{ $k }}" @selected(old('kelas', $jadwal->kelas) === $k)>{{ $k }}</option>
            @endforeach
        </select>
        @error('kelas') <p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="hari" class="font-semibold">Hari</label>
        <select id="hari" name="hari" required class="{{ $kolom }}">
            @foreach (config('sekolah.hari') as $h)
                <option value="{{ $h }}" @selected(old('hari', $jadwal->hari) === $h)>{{ $h }}</option>
            @endforeach
        </select>
        @error('hari') <p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="jam_mulai" class="font-semibold">Jam mulai</label>
        <input id="jam_mulai" type="time" name="jam_mulai" value="{{ old('jam_mulai', $jadwal->jam_mulai) }}" required class="{{ $kolom }}">
        @error('jam_mulai') <p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="jam_selesai" class="font-semibold">Jam selesai</label>
        <input id="jam_selesai" type="time" name="jam_selesai" value="{{ old('jam_selesai', $jadwal->jam_selesai) }}" required class="{{ $kolom }}">
        @error('jam_selesai') <p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="mata_pelajaran" class="font-semibold">Mata pelajaran</label>
        <select id="mata_pelajaran" name="mata_pelajaran" required class="{{ $kolom }}">
            <option value="">Pilih mata pelajaran</option>
            @foreach ($mapel as $m)
                <option value="{{ $m }}" @selected(old('mata_pelajaran', $jadwal->mata_pelajaran) === $m)>{{ $m }}</option>
            @endforeach
        </select>
        @if ($mapel->isEmpty())
            <p class="mt-1 text-sm text-[#555]">Belum ada mata pelajaran. <a href="{{ route('admin.mapel.index') }}" class="font-semibold text-sage-dark hover:underline">Tambahkan dulu</a>.</p>
        @endif
        @error('mata_pelajaran') <p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="ruang" class="font-semibold">Ruang <span class="font-normal text-[#666]">(opsional)</span></label>
        <input id="ruang" name="ruang" value="{{ old('ruang', $jadwal->ruang) }}" maxlength="50" class="{{ $kolom }}">
        @error('ruang') <p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="id_guru" class="font-semibold">Guru pengajar</label>
        <select id="id_guru" name="id_guru" required class="{{ $kolom }}">
            <option value="">Pilih guru</option>
            @foreach ($guru as $g)
                <option value="{{ $g->id }}" @selected((int) old('id_guru', $jadwal->id_guru) === $g->id)>{{ $g->name }}</option>
            @endforeach
        </select>
        @error('id_guru') <p class="mt-1 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3 sm:col-span-2">
        <button class="rounded-xl bg-sage px-8 py-3 text-lg font-bold text-white hover:bg-sage-dark">{{ $ubah ? 'Simpan perubahan' : 'Simpan jadwal' }}</button>
        <a href="{{ route('admin.jadwal.index', ['kelas' => $jadwal->kelas]) }}" class="rounded-xl px-6 py-3 text-lg font-semibold text-[#555] hover:bg-sage-mist">Batal</a>
    </div>
</form>
@endsection
