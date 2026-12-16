@extends('layouts.staff')

@section('title', 'Antrean Pesanan — Staf Hidji')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#3F2616]">Antrean Pesanan</h1>
            <p class="mt-1 text-sm text-[#85766A]">Pesanan yang paling dekat waktu pengambilannya diprioritaskan di bagian atas.</p>
        </div>
        <a href="{{ route('staf.antrean', ['tab' => $tab, 'slot' => $selectedSlot]) }}" class="rounded-full border border-[#E8DECC] bg-white px-4 py-2 text-xs font-semibold text-[#3F2616] hover:border-[#6F4528]">
            Muat Ulang Antrean
        </a>
    </div>

    {{-- 3 Summary Cards --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <a href="{{ route('staf.antrean', ['tab' => 'dibayar']) }}"
            class="rounded-3xl border p-5 shadow-sm transition {{ $tab === 'dibayar' ? 'border-[#6F4528] bg-white ring-2 ring-[#6F4528]/15' : 'border-[#E8DECC] bg-white hover:border-[#C9A98A]' }}">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#85766A]">Dibayar / Menunggu Proses</span>
            <p class="mt-2 text-3xl font-bold text-[#6F4528]">{{ $counts['dibayar'] }}</p>
        </a>
        <a href="{{ route('staf.antrean', ['tab' => 'diproses']) }}"
            class="rounded-3xl border p-5 shadow-sm transition {{ $tab === 'diproses' ? 'border-[#916000] bg-[#FAEDCD]/40 ring-2 ring-[#916000]/15' : 'border-[#E8DECC] bg-white hover:border-[#C9A98A]' }}">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#916000]">Sedang Diproses</span>
            <p class="mt-2 text-3xl font-bold text-[#916000]">{{ $counts['diproses'] }}</p>
        </a>
        <a href="{{ route('staf.antrean', ['tab' => 'siap_ambil']) }}"
            class="rounded-3xl border p-5 shadow-sm transition {{ $tab === 'siap_ambil' ? 'border-[#2E4A34] bg-[#E3EBDA]/60 ring-2 ring-[#2E4A34]/15' : 'border-[#E8DECC] bg-white hover:border-[#C9A98A]' }}">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#2E4A34]">Siap Diambil</span>
            <p class="mt-2 text-3xl font-bold text-[#2E4A34]">{{ $counts['siap_ambil'] }}</p>
        </a>
    </div>

    {{-- Tabs --}}
    <div class="mb-6 flex flex-wrap gap-2">
        <a href="{{ route('staf.antrean', ['tab' => 'dibayar']) }}"
            class="rounded-full px-5 py-2.5 text-sm font-semibold transition {{ $tab === 'dibayar' ? 'bg-[#3F2616] text-white' : 'border border-[#E8DECC] bg-white text-[#3F2616]' }}">
            Dibayar / Mulai proses ({{ $counts['dibayar'] }})
        </a>
        <a href="{{ route('staf.antrean', ['tab' => 'diproses']) }}"
            class="rounded-full px-5 py-2.5 text-sm font-semibold transition {{ $tab === 'diproses' ? 'bg-[#3F2616] text-white' : 'border border-[#E8DECC] bg-white text-[#3F2616]' }}">
            Diproses ({{ $counts['diproses'] }})
        </a>
        <a href="{{ route('staf.antrean', ['tab' => 'siap_ambil']) }}"
            class="rounded-full px-5 py-2.5 text-sm font-semibold transition {{ $tab === 'siap_ambil' ? 'bg-[#3F2616] text-white' : 'border border-[#E8DECC] bg-white text-[#3F2616]' }}">
            Siap ambil ({{ $counts['siap_ambil'] }})
        </a>
    </div>

    <form action="{{ route('staf.antrean') }}" method="GET" class="mb-5 flex flex-wrap items-end gap-3 rounded-2xl border border-[#E8DECC] bg-white p-4">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div>
            <label for="slot" class="mb-1.5 block text-xs font-semibold text-[#5D4B3E]">Filter slot pengambilan</label>
            <select id="slot" name="slot" class="min-w-48 rounded-xl border border-[#E8DECC] bg-[#F8F2E7]/50 px-3 py-2 text-sm text-[#3F2616] focus:border-[#6F4528] focus:outline-none">
                <option value="">Semua slot ({{ $counts[$tab] }})</option>
                @foreach ($slotOptions as $slot)
                    <option value="{{ $slot }}" @selected($selectedSlot === $slot)>{{ $slot }} WIB</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="rounded-full bg-[#6F4528] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#5A371F]">
            Terapkan filter
        </button>
        @if ($selectedSlot !== '')
            <a href="{{ route('staf.antrean', ['tab' => $tab]) }}" class="rounded-full border border-[#E8DECC] px-5 py-2.5 text-sm font-semibold text-[#3F2616] hover:border-[#6F4528]">
                Hapus filter
            </a>
        @endif
    </form>

    @if ($tab === 'diproses' && $orders->isNotEmpty())
        <div class="mb-5 rounded-2xl border border-[#FAEDCD] bg-[#FAEDCD]/70 px-4 py-3 text-xs font-medium text-[#916000]">
            Pesanan pada tab ini sedang diracik. Klik <strong>"Tandai siap &amp; kirim notifikasi"</strong> setelah minuman/makanan siap diletakkan di rak ambil.
        </div>
    @endif

    {{-- Order List --}}
    <div class="space-y-4">
        @forelse ($orders as $order)
            @php
                $urgencyClasses = match ($order->pickup_urgency) {
                    'overdue' => ['card' => 'border-[#9A3A27] bg-[#FBE0D6]/60', 'badge' => 'bg-[#9A3A27] text-white'],
                    'urgent' => ['card' => 'border-[#C2410C] bg-[#FFF1E8]', 'badge' => 'bg-[#C2410C] text-white'],
                    'soon' => ['card' => 'border-[#D4A017] bg-[#FFF8DC]', 'badge' => 'bg-[#FAEDCD] text-[#755000]'],
                    default => ['card' => 'border-[#E8DECC] bg-white', 'badge' => ''],
                };
            @endphp
            <div class="rounded-3xl border p-6 shadow-sm {{ $urgencyClasses['card'] }}">
                <div class="flex flex-col justify-between gap-4 border-b border-[#E8DECC] pb-4 sm:flex-row sm:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="text-lg font-bold text-[#3F2616]">{{ $order->kode_pesanan }}</span>
                            <span class="rounded-full bg-[#3F2616] px-3 py-0.5 text-xs font-semibold text-white">
                                Slot {{ $order->slot_waktu }} WIB
                            </span>
                            @if ($order->pickup_alert)
                                <span class="rounded-full px-3 py-0.5 text-xs font-bold {{ $urgencyClasses['badge'] }}">
                                    {{ $order->pickup_alert }}
                                </span>
                            @endif
                            @if ($order->status === 'siap_ambil')
                                <span class="rounded-full bg-[#E3EBDA] px-3 py-0.5 text-xs font-semibold text-[#2E4A34]">
                                    Notifikasi siap sudah dikirim
                                </span>
                            @endif
                        </div>
                        <p class="mt-1 text-xs text-[#85766A]">
                            Pelanggan: <strong class="text-[#3F2616]">{{ $order->user?->name ?? 'Pelanggan' }}</strong>
                            • Tanggal: {{ $order->tanggal_ambil->translatedFormat('d M Y') }}
                            @if ($order->petugas)
                                • Barista: {{ $order->petugas->name }}
                            @endif
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        @if ($order->status === 'dibayar')
                            <form action="{{ route('staf.antrean.advance', $order->kode_pesanan) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="target_status" value="diproses">
                                <button type="submit" class="rounded-full bg-[#6F4528] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#5A371F]">
                                    Mulai proses
                                </button>
                            </form>
                        @elseif ($order->status === 'diproses')
                            <form action="{{ route('staf.antrean.advance', $order->kode_pesanan) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="target_status" value="siap_ambil">
                                <button type="submit" class="rounded-full bg-[#2E4A34] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#243B29]">
                                    Tandai siap &amp; kirim notifikasi
                                </button>
                            </form>
                        @elseif ($order->status === 'siap_ambil')
                            <form action="{{ route('staf.antrean.advance', $order->kode_pesanan) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="target_status" value="selesai">
                                <button type="submit" class="rounded-full bg-[#2E4A34] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#243B29]">
                                    Serah terima &amp; selesai
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($order->details as $detail)
                        <div class="rounded-2xl bg-[#F8F2E7] px-4 py-3">
                            <div class="flex items-center justify-between text-sm font-bold text-[#3F2616]">
                                <span>{{ $detail->nama_menu_snapshot }}</span>
                                <span class="text-[#6F4528]">&times;{{ $detail->jumlah }}</span>
                            </div>
                            @if ($detail->catatan_item)
                                <p class="mt-1 text-xs font-medium text-[#916000]">Catatan: "{{ $detail->catatan_item }}"</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($order->catatan_pesanan)
                    <p class="mt-3 rounded-2xl border border-[#FAEDCD] bg-[#FAEDCD]/50 px-4 py-2 text-xs text-[#916000]">
                        <strong>Catatan Pesanan:</strong> {{ $order->catatan_pesanan }}
                    </p>
                @endif
            </div>
        @empty
            <div class="rounded-3xl border border-[#E8DECC] bg-white p-12 text-center">
                <p class="text-base font-semibold text-[#3F2616]">Tidak ada pesanan pada antrean ini</p>
                <p class="mt-1 text-sm text-[#85766A]">Semua pesanan pada tahap ini sudah selesai ditangani.</p>
            </div>
        @endforelse
    </div>
@endsection
