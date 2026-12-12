<x-app-layout title="Riwayat Transaksi" :breadcrumbs="[['label' => 'Manajemen'], ['label' => 'Riwayat Transaksi']]">
    <div class="space-y-6">
        <form method="GET" action="{{ route('transactions.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 rounded-2xl border border-neutral-200 bg-white p-4 shadow-xs text-xs">
            <div>
                <label class="block font-semibold text-[#777777] mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold text-[#777777] mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold text-[#777777] mb-1">Kapster</label>
                <select name="barber_id" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    <option value="">Semua Kapster</option>
                    @foreach ($barbers as $b)
                        <option value="{{ $b->id }}" @selected((string) $barberId === (string) $b->id)>{{ $b->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-[#777777] mb-1">Metode Bayar</label>
                <select name="payment_method" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    <option value="">Semua Metode</option>
                    <option value="cash" @selected($paymentMethod === 'cash')>Tunai (Cash)</option>
                    <option value="qris" @selected($paymentMethod === 'qris')>QRIS</option>
                    <option value="transfer" @selected($paymentMethod === 'transfer')>Transfer</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-[#777777] mb-1">Cari Kode / Nama</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="TRX-... atau nama" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-[#171717] px-3 py-2 font-bold text-[#D4AF37] hover:bg-[#222222] transition cursor-pointer">Filter</button>
                <a href="{{ route('transactions.index') }}" class="rounded-xl border border-neutral-200 px-3 py-2 font-semibold text-[#777777] hover:border-neutral-300 hover:text-[#171717] transition">Reset</a>
            </div>
        </form>

        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-neutral-200 text-[#777777]">
                            <th class="py-2.5 pr-3">Kode</th>
                            <th class="py-2.5 pr-3">Kapster</th>
                            <th class="py-2.5 pr-3">Pelanggan</th>
                            <th class="py-2.5 pr-3">Layanan</th>
                            <th class="py-2.5 pr-3">Total</th>
                            <th class="py-2.5 pr-3">Waktu</th>
                            <th class="py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($transactions as $trx)
                            <tr>
                                <td class="py-2.5 pr-3 font-bold text-[#111111]">{{ $trx->transaction_code }}</td>
                                <td class="py-2.5 pr-3 font-semibold">{{ $trx->barber?->full_name ?? '-' }}</td>
                                <td class="py-2.5 pr-3">{{ $trx->customer_display_name }}</td>
                                <td class="py-2.5 pr-3 text-[#777777]">{{ $trx->details->pluck('service_name_snapshot')->join(', ') }}</td>
                                <td class="py-2.5 pr-3 font-bold text-[#D4AF37]">Rp {{ number_format((float) $trx->total, 0, ',', '.') }}</td>
                                <td class="py-2.5 pr-3 text-[#777777]">{{ optional($trx->transacted_at)->format('d/m/Y H:i') }} WITA</td>
                                <td class="py-2.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('transactions.receipt', $trx) }}" class="rounded-lg border border-neutral-200 px-2.5 py-1 text-[11px] font-semibold hover:border-[#D4AF37] transition">
                                            Struk
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('transactions.destroy', $trx) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus transaksi {{ $trx->transaction_code }}? Tindakan ini tidak dapat dibatalkan.');"
                                            class="inline"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="rounded-lg border border-red-200 bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-700 hover:bg-red-600 hover:text-white hover:border-red-600 transition cursor-pointer"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-[#777777]">Belum ada transaksi yang sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $transactions->links() }}</div>
        </div>
    </div>
</x-app-layout>