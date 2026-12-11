<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul', 'Sistem Jadwal & Pengumuman') · Schema</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
{{-- Untuk produksi, ganti CDN Tailwind ini dengan build Vite (lihat README). --}}
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: { sans: ['Manrope', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                colors: {
                    sage: { DEFAULT: '#64a98a', dark: '#4f8f72', soft: '#b4d3c5', mist: '#dff3ec' },
                    krem: '#fcfcf6',
                    ink: '#161616',
                },
            },
        },
    }
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
<style>
    [x-cloak] { display: none !important; }
    :focus-visible { outline: 2px solid #4f8f72; outline-offset: 2px; }
</style>
