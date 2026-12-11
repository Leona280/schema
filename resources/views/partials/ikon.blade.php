@switch($nama)
    @case('lonceng')
        <svg viewBox="0 0 24 24" fill="currentColor" class="{{ $kelas ?? 'size-6' }}" aria-hidden="true"><path d="M12 22a2.5 2.5 0 0 0 2.45-2h-4.9A2.5 2.5 0 0 0 12 22Zm7-6v-5a7 7 0 1 0-14 0v5l-2 2v1h18v-1l-2-2Z"/></svg>
        @break
    @case('kalender')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{ $kelas ?? 'size-6' }}" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="3"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        @break
    @case('toa')
        <svg viewBox="0 0 24 24" fill="currentColor" class="{{ $kelas ?? 'size-6' }}" aria-hidden="true"><path d="M3 10v4a1 1 0 0 0 1 1h2l5 4V5L6 9H4a1 1 0 0 0-1 1Zm13.5 2A4.5 4.5 0 0 0 14 8v8a4.5 4.5 0 0 0 2.5-4Z"/></svg>
        @break
    @case('cari')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="{{ $kelas ?? 'size-5' }}" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        @break
    @case('centang')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="{{ $kelas ?? 'size-4' }}" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>
        @break
    @case('siswa')
        <svg viewBox="0 0 24 24" fill="currentColor" class="{{ $kelas ?? 'size-8' }}" aria-hidden="true"><circle cx="12" cy="7.5" r="4.5"/><path d="M3.5 21c0-4.4 3.8-7.5 8.5-7.5s8.5 3.1 8.5 7.5v.5h-17V21Z"/></svg>
        @break
    @case('guru')
        <svg viewBox="0 0 24 24" fill="currentColor" class="{{ $kelas ?? 'size-8' }}" aria-hidden="true"><circle cx="9" cy="7.5" r="4.5"/><path d="M2 21c0-3.900 3.100-7 7-7 .9 0 1.700.1 2.500.4-.3.800-.5 1.600-.5 2.600V21H2Z"/><path d="m17 13 5 2v3.500c0 2.500-2.200 4.200-5 5-2.800-.8-5-2.500-5-5V15l5-2Z"/></svg>
        @break
    @case('ortu')
        <svg viewBox="0 0 24 24" fill="currentColor" class="{{ $kelas ?? 'size-8' }}" aria-hidden="true"><circle cx="8.500" cy="7" r="4"/><circle cx="17" cy="9.500" r="3"/><path d="M1 21c0-4 3.200-7 7.500-7s7.500 3 7.500 7v.500H1V21Z"/><path d="M17 14.500c3 0 6 1.800 6 5.500v1.500h-5.500V20c0-2-.5-3.700-1.500-5 .3-.3.700-.5 1-.5Z"/></svg>
        @break
@endswitch
