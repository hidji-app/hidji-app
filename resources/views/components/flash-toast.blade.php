@if (session('success') || session('error') || $errors->any())
    <div class="mb-6 space-y-2" x-data="{ show: true }" x-show="show" x-transition>
        @if (session('success'))
            <div class="flex items-center justify-between gap-3 rounded-2xl border border-[#B4C9A8] bg-[#E3EBDA] px-4 py-3 text-sm font-medium text-[#2E4A34]">
                <div class="flex items-center gap-2.5">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" class="rounded-full p-1 hover:bg-[#B4C9A8]/40">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="flex items-center justify-between gap-3 rounded-2xl border border-[#FBE0D6] bg-[#FBE0D6] px-4 py-3 text-sm font-medium text-[#9A3A27]">
                <div class="flex items-center gap-2.5">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" @click="show = false" class="rounded-full p-1 hover:bg-[#9A3A27]/10">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl border border-[#FBE0D6] bg-[#FBE0D6] px-4 py-3 text-sm text-[#9A3A27]">
                <p class="font-semibold">Periksa kembali input Anda:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
