<x-app-layout title="Detail Pelanggan — {{ $customer->name }}" :breadcrumbs="[['label' => 'Data Pelanggan', 'url' => route('customers.index')], ['label' => $customer->name]]">
    <div class="space-y-6">
        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-bold text-[#D4AF37]">{{ $customer->customer_code }}</span>
                <h2 class="text-lg font-bold text-[#111111]">{{ $customer->name }}</h2>
                <p class="text-xs text-[#777777]">Kunjungan: <strong>{{ $visitsCount }}x</strong> • Total Pengeluaran: <strong class="text-[#D4AF37]">Rp {{ number_format($totalSpent, 0, ',', '.') }}</strong></p>
            </div>
            <a href="{{ route('customers.index') }}" class="rounded-xl border border-neutral-200 px-4 py-2 text-xs font-semibold">Kembali</a>
        </div>

        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
            <h3 class="text-sm font-bold text-[#111111] mb-4">Riwayat Transaksi Pelanggan</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-neutral-200 text-[#777777]">
                            <th class="py-2.5 pr-3">Kode</th>
                            <th class="py-2.5 pr-3">Kapster</th>
                            <th class="py-2.5 pr-3">Layanan</th>
                            <th class="py-2.5 pr-3">Total</th>
                            <th class="py-2.5">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($transactions as $trx)
                            <tr>
                                <td class="py-2.5 pr-3 font-semibold">{{ $trx->transaction_code }}</td>
                                <td class="py-2.5 pr-3">{{ $trx->barber?->full_name ?? '-' }}</td>
                                <td class="py-2.5 pr-3 text-[#777777]">{{ $trx->details->pluck('service_name_snapshot')->join(', ') }}</td>
                                <td class="py-2.5 pr-3 font-bold">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                                <td class="py-2.5 text-[#777777]">{{ optional($trx->transacted_at)->format('d/m/Y H:i') }} WITA</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-[#777777]">Belum ada riwayat transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $transactions->links() }}</div>
        </div>
    </div>
</x-app-layout>