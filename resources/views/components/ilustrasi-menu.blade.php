@props([
    'kategori' => 'Kopi',
    'nama' => 'Minuman Hidji',
    'fotoUrl' => null,
    'size' => 'md',
])

@php
    $lowerName = mb_strtolower((string) $nama);
    $isMatcha = str_contains($lowerName, 'matcha');
    $isCokelat = str_contains($lowerName, 'cokelat') || str_contains($lowerName, 'chocolate');
    $isAmericano = str_contains($lowerName, 'americano') || str_contains($lowerName, 'es ');
    $isMakanan = $kategori === 'Makanan' || str_contains($lowerName, 'cookie') || str_contains($lowerName, 'roti');

    $bgClass = match (true) {
        $isMatcha => 'bg-[#E3EBDA]',
        $isMakanan => 'bg-[#FAEDCD]/60',
        $isCokelat => 'bg-[#E8DECC]',
        default => 'bg-[#B4C9A8]/35',
    };

    $heightClass = match ($size) {
        'sm' => 'h-16 w-16 rounded-2xl',
        'lg' => 'h-56 w-full rounded-3xl',
        default => 'h-44 w-full rounded-2xl',
    };
@endphp

<div {{ $attributes->merge(['class' => "relative overflow-hidden flex items-center justify-center {$bgClass} {$heightClass}"]) }}>
    @if ($fotoUrl)
        <img src="{{ $fotoUrl }}" alt="{{ $nama }}" class="h-full w-full object-cover" />
    @elseif ($isMakanan)
        <svg class="{{ $size === 'sm' ? 'h-10 w-10' : 'h-28 w-28' }}" viewBox="0 0 120 120" fill="none">
            <circle cx="60" cy="60" r="46" fill="#F8F2E7" stroke="#E8DECC" stroke-width="2" />
            <circle cx="60" cy="62" r="28" fill="#C9A98A" />
            <circle cx="60" cy="60" r="26" fill="#D9B99B" />
            <circle cx="48" cy="54" r="4" fill="#3F2616" />
            <circle cx="68" cy="50" r="4.5" fill="#3F2616" />
            <circle cx="58" cy="68" r="5" fill="#3F2616" />
            <circle cx="72" cy="67" r="3.5" fill="#6F4528" />
            <circle cx="46" cy="70" r="3" fill="#6F4528" />
        </svg>
    @elseif ($isMatcha)
        <svg class="{{ $size === 'sm' ? 'h-10 w-10' : 'h-28 w-28' }}" viewBox="0 0 120 120" fill="none">
            <rect x="34" y="34" width="52" height="62" rx="10" fill="#FFFFFF" stroke="#2E4A34" stroke-width="2.5" />
            <rect x="38" y="48" width="44" height="44" rx="7" fill="#6F9168" />
            <path d="M38 50 Q60 44 82 50 L82 60 Q60 55 38 60 Z" fill="#E3EBDA" />
            <rect x="30" y="28" width="60" height="8" rx="4" fill="#2E4A34" />
            <path d="M68 12 L62 34" stroke="#3F2616" stroke-width="3.5" stroke-linecap="round" />
            <circle cx="52" cy="68" r="4" fill="#E3EBDA" opacity="0.65" />
            <circle cx="67" cy="77" r="3" fill="#E3EBDA" opacity="0.65" />
        </svg>
    @elseif ($isCokelat)
        <svg class="{{ $size === 'sm' ? 'h-10 w-10' : 'h-28 w-28' }}" viewBox="0 0 120 120" fill="none">
            <rect x="34" y="34" width="52" height="62" rx="10" fill="#FFFFFF" stroke="#3F2616" stroke-width="2.5" />
            <rect x="38" y="47" width="44" height="45" rx="7" fill="#6F4528" />
            <path d="M38 48 Q60 55 82 48 L82 42 Q60 45 38 42 Z" fill="#F8F2E7" />
            <rect x="30" y="28" width="60" height="8" rx="4" fill="#3F2616" />
            <path d="M68 12 L62 34" stroke="#6F4528" stroke-width="3.5" stroke-linecap="round" />
            <rect x="46" y="60" width="12" height="12" rx="3" fill="#C9A98A" opacity="0.45" />
            <rect x="62" y="72" width="10" height="10" rx="2.5" fill="#C9A98A" opacity="0.45" />
        </svg>
    @elseif ($isAmericano)
        <svg class="{{ $size === 'sm' ? 'h-10 w-10' : 'h-28 w-28' }}" viewBox="0 0 120 120" fill="none">
            <path d="M36 36 L42 94 C42.5 97 45 99 48 99 L72 99 C75 99 77.5 97 78 94 L84 36 Z" fill="#FFFFFF" stroke="#3F2616" stroke-width="2.5" />
            <path d="M40 50 L44 92 C44.5 94 46 95 48 95 L72 95 C74 95 75.5 94 76 92 L80 50 Z" fill="#3F2616" />
            <rect x="48" y="54" width="12" height="12" rx="2.5" fill="#F8F2E7" opacity="0.35" />
            <rect x="62" y="64" width="11" height="11" rx="2.5" fill="#F8F2E7" opacity="0.35" />
            <rect x="32" y="29" width="56" height="8" rx="4" fill="#2E4A34" />
            <path d="M68 12 L62 34" stroke="#6F4528" stroke-width="3.5" stroke-linecap="round" />
        </svg>
    @else
        <svg class="{{ $size === 'sm' ? 'h-10 w-10' : 'h-28 w-28' }}" viewBox="0 0 120 120" fill="none">
            <path d="M34 38 L41 94 C41.5 97 44 99 47 99 L73 99 C76 99 78.5 97 79 94 L86 38 Z" fill="#FFFFFF" stroke="#3F2616" stroke-width="2.5" />
            <path d="M38 53 L43 92 C43.5 94 45 95 47 95 L73 95 C75 95 76.5 94 77 92 L82 53 Z" fill="#C9A98A" />
            <path d="M41 72 L43 92 C43.5 94 45 95 47 95 L73 95 C75 95 76.5 94 77 92 L79 72 Z" fill="#6F4528" opacity="0.7" />
            <rect x="31" y="30" width="58" height="9" rx="4.5" fill="#3F2616" />
            <path d="M52 20 C52 15 56 15 56 11" stroke="#6F4528" stroke-width="2.5" stroke-linecap="round" />
            <path d="M64 21 C64 16 68 16 68 12" stroke="#2E4A34" stroke-width="2.5" stroke-linecap="round" />
        </svg>
    @endif
</div>
