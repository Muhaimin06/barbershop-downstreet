<x-app-layout title="Dashboard Kapster" :breadcrumbs="[['label' => 'Dashboard']]">
    <style nonce="{{ $cspNonce ?? '' }}">
        .top-service-row {
            background-color: #f5f5f5;
            color: #171717;
        }
        .top-service-name {
            color: #171717 !important;
        }
        .top-service-badge {
            background-color: #171717 !important;
            color: #d4af37 !important;
        }
    </style>

    <div class="space-y-6">
        {{-- Header Kapster + Tombol Utama + TAMBAH TRANSAKSI --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#171717] text-base font-extrabold text-[#D4AF37] ring-2 ring-[#D4AF37]/30">
                    {{ strtoupper(substr($barber?->full_name ?? auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <p class="text-xs font-medium text-[#666666]">{{ now()->translatedFormat('l, d F Y') }}</p>
                    <h2 class="text-lg sm:text-xl font-bold text-[#111111]">
                        Halo, {{ $barber?->full_name ?? auth()->user()->name }}
                    </h2>
                    <p class="text-xs text-[#666666]">
                        Status: <span class="font-semibold text-emerald-700">{{ ($barber?->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}</span>
                    </p>
                </div>
            </div>

            <a
                href="{{ route('transactions.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#D4AF37] px-5 py-3 text-sm font-extrabold text-[#111111] shadow-sm hover:bg-[#C09B27] transition shrink-0"
            >
                <i data-lucide="plus-circle" class="h-4 w-4"></i>
                <span>+ TAMBAH TRANSAKSI</span>
            </a>
        </div>

        {{-- 3 Kartu Statistik Pribadi Hari Ini --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#666666]">Transaksi Hari Ini</span>
                <p class="mt-2 text-2xl font-extrabold text-[#111111]">{{ number_format($todayTransactionsCount) }}</p>
            </div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#666666]">Pelanggan Dilayani Hari Ini</span>
                <p class="mt-2 text-2xl font-extrabold text-[#111111]">{{ number_format($todayCustomersCount) }}</p>
            </div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#666666]">Total Transaksi Hari Ini</span>
                <p class="mt-2 text-2xl font-extrabold text-[#B8921E]">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Riwayat Transaksi Terbaru Kapster --}}
            <div class="lg:col-span-2 rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-[#111111]">Riwayat Transaksi Terbaru Saya</h3>
                    <a href="{{ route('transactions.my') }}" class="text-xs font-semibold text-[#B8921E] hover:underline">Lihat Semua</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-neutral-200 text-[#666666]">
                                <th class="py-2.5 pr-3">Kode</th>
                                <th class="py-2.5 pr-3">Pelanggan</th>
                                <th class="py-2.5 pr-3">Layanan</th>
                                <th class="py-2.5 pr-3">Total</th>
                                <th class="py-2.5">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100">
                            @forelse ($recentTransactions as $trx)
                                <tr>
                                    <td class="py-2.5 pr-3 font-semibold text-[#111111]">{{ $trx->transaction_code }}</td>
                                    <td class="py-2.5 pr-3 text-[#222222]">{{ $trx->customer_display_name }}</td>
                                    <td class="py-2.5 pr-3 text-[#555555]">
                                        {{ $trx->details->pluck('service_name_snapshot')->join(', ') ?: '-' }}
                                    </td>
                                    <td class="py-2.5 pr-3 font-bold text-[#111111]">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                                    <td class="py-2.5 text-[#555555]">{{ optional($trx->transacted_at)->format('H:i') }} WITA</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-[#666666]">Belum ada transaksi tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Layanan Paling Sering Dikerjakan --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <h3 class="text-sm font-bold text-[#111111] mb-4">Layanan Paling Sering Dikerjakan</h3>
                <ul class="space-y-3">
                    @forelse ($topServices as $svc)
                        <li class="top-service-row flex items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-xs">
                            <span class="top-service-name font-semibold">{{ $svc->service_name_snapshot }}</span>
                            <span class="top-service-badge shrink-0 rounded-full px-2.5 py-0.5 font-bold">{{ $svc->total_qty }}x</span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-xs text-[#666666]">Belum ada data layanan.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>