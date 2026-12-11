@extends('layouts.admin')
@section('judul', 'Profil')

@section('isi')
@php $u = auth()->user(); @endphp
    
    <div class="max-w-xl mx-auto px-4 py-6">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali</a>

    <div class="mt-4 bg-white rounded-2xl border border-gray-200 max-w-4xl mx-auto px-4 py-6">

        <div class="flex items-center gap-4 pb-5">
            <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center shrink-0 overflow-hidden">
                @if (!empty($u->foto))
                    <img src="{{ asset('storage/' . $u->foto) }}" alt="{{ $u->name }}" class="w-full h-full object-cover">
                @else
                    <svg class="w-14 h-14 text-white mt-1" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12a4 4 0 100-8 4 4 0 000 8zm0 2c-4 0-8 2-8 5v1h16v-1c0-3-4-5-8-5z"/>
                    </svg>
                @endif
            </div>
            <div>
                <h1 class="text-4xl font-bold text-gray-900 leading-tight">{{ $u->name }}</h1>
                <p class="text-base text-gray-600">{{ ucfirst($u->peran ?? '-') }}</p>
            </div>
        </div>

        <section class="py-5 border-t border-gray-300">
            <dl class="grid grid-cols-[120px_1fr] gap-y-1 text-base text-gray-900">
                <dt>Nama Lengkap</dt>
                <dd>: {{ $u->name }}</dd>
                <dt>Email</dt>
                <dd>: {{ $u->email }}</dd>
                <dt>Peran</dt>
                <dd>: {{ ucfirst($u->peran ?? '-') }}</dd>
            </dl>
        </section>

        <div class="flex justify-end">
            <form method="POST" action="{{ route('keluar') }}">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-gray-100 text-red-600 text-sm hover:bg-gray-200 font-bold">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</div>

@endsection