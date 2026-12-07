@props(['dark' => false])

<div class="inline-flex items-center gap-2.5">
    <div class="flex h-10 w-10 items-center justify-center rounded-2xl {{ $dark ? 'bg-[#E3EBDA] text-[#2E4A34]' : 'bg-[#2E4A34] text-[#F8F2E7]' }} shadow-sm">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
        </svg>
    </div>
    <div class="leading-tight">
        <span class="block text-lg font-bold tracking-tight {{ $dark ? 'text-white' : 'text-[#3F2616]' }}">Hidji</span>
        <span class="block text-[10px] font-semibold tracking-[0.18em] uppercase {{ $dark ? 'text-[#B4C9A8]' : 'text-[#85766A]' }}">COFFEE &amp; MATCHA</span>
    </div>
</div>
