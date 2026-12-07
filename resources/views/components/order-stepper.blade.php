@props(['active' => 1])

@php
    $steps = [
        1 => 'Keranjang',
        2 => 'Checkout',
        3 => 'Pembayaran',
        4 => 'Proses',
        5 => 'Selesai',
    ];
@endphp

<div class="mb-8 rounded-2xl border border-[#E8DECC] bg-white px-5 py-4 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3">
        @foreach ($steps as $num => $label)
            @php
                $isDone = $num < $active;
                $isCurrent = $num === $active;
            @endphp
            <div class="flex items-center gap-2.5">
                <div class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-semibold transition
                    {{ $isDone ? 'bg-[#2E4A34] text-white' : ($isCurrent ? 'bg-[#6F4528] text-white ring-4 ring-[#F8F2E7]' : 'bg-[#F8F2E7] text-[#85766A] border border-[#E8DECC]') }}">
                    @if ($isDone)
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    @else
                        {{ $num }}
                    @endif
                </div>
                <span class="text-sm font-medium {{ $isCurrent ? 'text-[#3F2616] font-semibold' : ($isDone ? 'text-[#2E4A34]' : 'text-[#85766A]') }}">
                    {{ $label }}
                </span>
            </div>
            @if (! $loop->last)
                <div class="hidden h-0.5 flex-1 rounded-full sm:block {{ $num < $active ? 'bg-[#2E4A34]' : 'bg-[#E8DECC]' }}"></div>
            @endif
        @endforeach
    </div>
</div>
