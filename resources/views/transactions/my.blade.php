<x-app-layout title="Riwayat Transaksi Saya" :breadcrumbs="[['label' => 'Menu Utama'], ['label' => 'Riwayat Transaksi Saya']]">
    <div class="space-y-6">
        <div class="flex items-center justify-between rounded-2xl border border-neutral-200 bg-white p-4 shadow-xs">
            <div>
                <h2 class="text-sm font-bold text-[#111111]">Riwayat Transaksi — {{ $barber?->full_name ?? auth()->user()->name }}</h2>
                <p class="text-xs text-[#777777]">Daftar transaksi yang ditangani oleh akun kapster Anda.</p>
            </div>
            <a href="{{ route('transactions.create') }}" class="rounded-xl bg-[#D4AF37] px-4 py-2 text-xs font-extrabold text-[#111111] hover:bg-[#C09B27]">
                + Tambah Transaksi
            </a>
        </div>

        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-neutral-200 text-[#777777]">
                            <th class="py-2.5 pr-3">Kode</th>
                            <th class="py-2.5 pr-3">Pelanggan</th>
                            <th class="py-2.5 pr-3">Layanan</th>
                            <th class="py-2.5 pr-3">Total</th>
                            <th class="py-2.5 pr-3">Waktu</th>
                            <th class="py-2.5 text-right">Struk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($transactions as $trx)
                            <tr>
                                <td class="py-2.5 pr-3 font-bold text-[#111111]">{{ $trx->transaction_code }}</td>
                                <td class="py-2.5 pr-3">{{ $trx->customer_display_name }}</td>
                                <td class="py-2.5 pr-3 text-[#777777]">{{ $trx->details->pluck('service_name_snapshot')->join(', ') }}</td>
                                <td class="py-2.5 pr-3 font-bold text-[#D4AF37]">Rp {{ number_format((float) $trx->total, 0, ',', '.') }}</td>
                                <td class="py-2.5 pr-3 text-[#777777]">{{ optional($trx->transacted_at)->format('d/m/Y H:i') }} WITA</td>
                                <td class="py-2.5 text-right">
                                    <a href="{{ route('transactions.receipt', $trx) }}" class="rounded-lg border border-neutral-200 px-2.5 py-1 text-[11px] font-semibold hover:border-[#D4AF37]">
                                        Struk
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-[#777777]">Belum ada transaksi tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $transactions->links() }}</div>
        </div>
    </div>
</x-app-layout>