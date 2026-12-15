
<x-app-layout title="Struk Transaksi — {{ $transaction->transaction_code }}" :breadcrumbs="[['label' => 'Transaksi'], ['label' => $transaction->transaction_code]]">

    <div class="max-w-lg mx-auto space-y-5">

        {{-- TOMBOL AKSI --}}
        <div class="flex flex-wrap items-center justify-between gap-3 no-print">

            {{-- TRANSAKSI BARU --}}
            <a href="{{ route('transactions.create') }}"
               class="ds-gold-action text-xs">
                <i data-lucide="plus-circle" class="h-4 w-4"></i>
                <span>Transaksi Baru</span>
            </a>

            <div class="flex items-center gap-2">

                {{-- RIWAYAT --}}
                <a href="{{ auth()->user()?->hasRole('kapster') ? route('transactions.my') : route('transactions.index') }}"
                   class="ds-gold-action text-xs">
                    <i data-lucide="history" class="h-4 w-4"></i>
                    <span>Riwayat</span>
                </a>

                {{-- CETAK STRUK --}}
                <button
                    type="button"
                    onclick="window.print()"
                    class="ds-gold-action text-xs"
                >
                    <i data-lucide="printer" class="h-4 w-4"></i>
                    <span>Cetak Struk</span>
                </button>

            </div>
        </div>


        {{-- AREA STRUK --}}
        <div id="receipt-area"
             class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm text-xs text-[#222222]">

            {{-- HEADER TOKO --}}
            <div class="text-center border-b border-dashed border-neutral-300 pb-4">

                <h2 class="text-base font-extrabold tracking-wider text-[#111111]">
                    {{ strtoupper($shopSetting?->shop_name ?? 'DOWNSTREET BARBERSHOP') }}
                </h2>

                <p class="mt-1 text-[11px] text-[#777777]">
                    {{ $shopSetting?->address ?? 'Jalan Ahmad Yani (Jalan Bawah), Kel. Tetandara, Kec. Ende Selatan, Kab. Ende' }}
                </p>

                @if (!empty($shopSetting?->phone))
                    <p class="text-[11px] text-[#777777]">
                        Telp: {{ $shopSetting->phone }}
                    </p>
                @endif

            </div>


            {{-- INFORMASI TRANSAKSI --}}
            <div class="py-3 border-b border-dashed border-neutral-300 space-y-2 text-[11px]">

                <div class="flex justify-between gap-3">
                    <span class="text-[#777777]">No. Struk</span>
                    <span class="font-bold text-[#111111]">
                        {{ $transaction->transaction_code }}
                    </span>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-[#777777]">Tanggal / Jam</span>
                    <span>
                        {{ optional($transaction->transacted_at)->format('d/m/Y H:i') }} WITA
                    </span>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-[#777777]">Kapster</span>
                    <span class="font-semibold">
                        {{ $transaction->barber?->full_name ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-[#777777]">Pelanggan</span>
                    <span class="font-semibold">
                        {{ $transaction->customer_display_name }}
                    </span>
                </div>

            </div>


            {{-- DAFTAR LAYANAN --}}
            <div class="py-3 border-b border-dashed border-neutral-300 space-y-3">

                @foreach ($transaction->details as $detail)

                    <div>

                        <div class="flex justify-between gap-3 font-semibold text-[#111111]">
                            <span>{{ $detail->service_name_snapshot }}</span>

                            <span class="whitespace-nowrap">
                                Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="text-[11px] text-[#777777] mt-1">
                            {{ $detail->quantity }} x Rp {{ number_format((float) $detail->price, 0, ',', '.') }}
                        </div>

                    </div>

                @endforeach

            </div>


            {{-- RINCIAN PEMBAYARAN --}}
            <div class="py-3 border-b border-dashed border-neutral-300 space-y-2 text-[11px]">

                <div class="flex justify-between">
                    <span class="text-[#777777]">Subtotal</span>
                    <span>
                        Rp {{ number_format((float) $transaction->subtotal, 0, ',', '.') }}
                    </span>
                </div>

                @if ((float) $transaction->discount > 0)

                    <div class="flex justify-between text-emerald-700">
                        <span>Diskon</span>
                        <span>
                            - Rp {{ number_format((float) $transaction->discount, 0, ',', '.') }}
                        </span>
                    </div>

                @endif

                <div class="flex justify-between pt-2 text-sm font-extrabold text-[#111111] border-t border-neutral-200">
                    <span>TOTAL</span>
                    <span>
                        Rp {{ number_format((float) $transaction->total, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between pt-1">
                    <span class="text-[#777777]">Metode Bayar</span>
                    <span class="uppercase font-semibold">
                        {{ $transaction->payment_method }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-[#777777]">Uang Bayar</span>
                    <span>
                        Rp {{ number_format((float) $transaction->payment_amount, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between font-bold">
                    <span class="text-[#777777]">Kembalian</span>
                    <span>
                        Rp {{ number_format((float) $transaction->change_amount, 0, ',', '.') }}
                    </span>
                </div>

            </div>


            {{-- CATATAN --}}
            @if ($transaction->notes)

                <div class="py-3 border-b border-dashed border-neutral-300 text-[11px] text-[#777777]">
                    <span class="font-bold text-[#222222]">Catatan:</span>
                    {{ $transaction->notes }}
                </div>

            @endif


            {{-- FOOTER STRUK --}}
            <div class="pt-5 text-center text-[11px] text-[#777777]">

                <p class="font-semibold text-[#222222]">
                    Terima kasih telah berkunjung ke Downstreet Barbershop!
                </p>

                <p class="mt-1">
                    Sampai jumpa kembali di Ende.
                </p>

            </div>

        </div>

    </div>


    {{-- PENGATURAN CETAK --}}
    @push('styles')
        <style>
            @media print {

                @page {
                    margin: 10mm;
                }

                body {
                    background: white !important;
                    color: black !important;
                }

                .no-print {
                    display: none !important;
                }

                #receipt-area {
                    width: 100% !important;
                    max-width: 100% !important;
                    margin: 0 auto !important;
                    padding: 10px !important;
                    border: none !important;
                    border-radius: 0 !important;
                    box-shadow: none !important;
                }

                #receipt-area * {
                    color: black !important;
                    text-shadow: none !important;
                }

            }
        </style>
    @endpush

</x-app-layout>
