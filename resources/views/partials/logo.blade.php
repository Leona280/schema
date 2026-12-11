{{-- Taruh logo dari Figma di public/images/logo.svg agar tampil di sini. --}}
@if (file_exists(public_path('images/logo.svg')))
    <img src="{{ asset('images/logo.svg') }}" alt="Schema" class="h-10 w-auto">
@else
    <span class="text-3xl font-extrabold tracking-tight text-sage">Schema</span>
@endif
