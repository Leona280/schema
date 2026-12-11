<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-krem font-sans text-ink antialiased">
    <header class="flex items-center justify-between gap-4 border-b border-[#dcdcd8] bg-krem px-5 py-3 sm:px-14">
        <a href="{{ route('beranda') }}" aria-label="Beranda Schema">@include('partials.logo')</a>
        @yield('aksi-header')
    </header>
    @yield('isi')
</body>
</html>
