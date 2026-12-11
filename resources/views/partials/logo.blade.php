{{-- Logo: public/images/logo.png (atau logo.svg). Tanpa file logo, dipakai teks "Schema". --}}
@if (file_exists(public_path('images/logo.png')))
    <img src="{{ asset('images/logo.png') }}" alt="Schema" class="h-10 w-auto sm:h-12">
@elseif (file_exists(public_path('images/logo.svg')))
    <img src="{{ asset('images/logo.svg') }}" alt="Schema" class="h-10 w-auto sm:h-12">
@else
    <span class="text-3xl font-extrabold tracking-tight text-sage">Schema</span>
@endif