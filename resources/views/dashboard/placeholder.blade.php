@php($heading = $pageTitle ?? 'Dashboard')

<x-app-layout :title="$heading" :breadcrumbs="[['label' => $heading]]">
    <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-neutral-100 pb-4">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#171717] px-3 py-1 text-[11px] font-semibold tracking-wider text-[#D4AF37]">
                    <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
                    DOWNSTREET BARBERSHOP
                </span>
                <h2 class="mt-2.5 text-lg font-bold text-[#111111]">{{ $heading }}</h2>
            </div>
            <div class="text-xs text-[#777777]">
                Ende, NTT • Operasional 09.00–21.00 WITA
            </div>
        </div>

        <p class="mt-4 text-sm leading-relaxed text-[#777777]">
            Halaman <span class="font-semibold text-[#222222]">{{ $heading }}</span> sudah terhubung dengan layout utama dan hak akses role.
            Silakan uji navigasi menu, collapse sidebar di desktop, dan drawer di mobile sebelum lanjut ke tahap berikutnya.
        </p>
    </div>
</x-app-layout>