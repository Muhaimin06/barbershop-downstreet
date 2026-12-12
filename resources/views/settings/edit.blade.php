@php
    $shopName = old('shop_name', $setting?->shop_name ?? 'Downstreet Barbershop');
    $address = old('address', $setting?->address ?? 'Ende, NTT');
    $phone = old('phone', $setting?->phone ?? '');
    $operationalHours = old('operational_hours', $setting?->operational_hours ?? '09.00–21.00 WITA');
    $transactionPrefix = old('transaction_prefix', $setting?->transaction_prefix ?? 'TRX');
    $allowDiscount = old('allow_discount', $setting?->allow_discount ?? true);
    $receiptFooter = old('receipt_footer', $setting?->receipt_footer ?? 'Terima kasih telah berkunjung ke Downstreet Barbershop.');
@endphp

<x-app-layout
    title="Pengaturan Barbershop"
    :breadcrumbs="[
        ['label' => 'Pengaturan Barbershop', 'url' => null],
    ]"
>
    <div class="space-y-6">
        {{-- Ringkasan Identitas & Operasional --}}
        <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 sm:p-6 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-neutral-100">
                <div>
                    <span class="inline-flex items-center rounded-full bg-[#171717] px-3 py-1 text-[11px] font-bold tracking-wider text-[#D4AF37]">
                        DOWNSTREET BARBERSHOP
                    </span>
                    <h1 class="mt-2 text-lg sm:text-xl font-extrabold text-[#171717]">
                        {{ $shopName }}
                    </h1>
                </div>
                <p class="text-xs text-[#777777]">
                    {{ $address }} • Operasional {{ $operationalHours }}
                </p>
            </div>

            <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div class="rounded-xl border border-neutral-200/80 bg-[#FAFAFA] p-3.5">
                    <span class="block text-[11px] font-semibold text-[#777777]">Prefix Kode Transaksi</span>
                    <span class="mt-1 block text-sm font-extrabold text-[#171717]">{{ strtoupper($transactionPrefix) }}-...</span>
                </div>
                <div class="rounded-xl border border-neutral-200/80 bg-[#FAFAFA] p-3.5">
                    <span class="block text-[11px] font-semibold text-[#777777]">Diskon Transaksi</span>
                    <span class="mt-1 block text-sm font-bold {{ $allowDiscount ? 'text-emerald-700' : 'text-[#777777]' }}">
                        {{ $allowDiscount ? 'Diizinkan' : 'Dinonaktifkan' }}
                    </span>
                </div>
                <div class="rounded-xl border border-neutral-200/80 bg-[#FAFAFA] p-3.5">
                    <span class="block text-[11px] font-semibold text-[#777777]">Kontak / Telepon</span>
                    <span class="mt-1 block text-sm font-bold text-[#171717] truncate">{{ $phone ?: '-' }}</span>
                </div>
            </div>
        </div>

        {{-- Form Pengaturan Barbershop --}}
        <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 sm:p-6 shadow-xs">
            <form method="POST" action="{{ route('settings.update') }}" class="space-y-5 text-xs">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="shop_name" class="block font-semibold text-[#222222] mb-1.5">
                            Nama Barbershop *
                        </label>
                        <input
                            id="shop_name"
                            type="text"
                            name="shop_name"
                            value="{{ $shopName }}"
                            required
                            class="w-full rounded-xl border border-neutral-200 px-3.5 py-2.5 text-sm text-[#171717] focus:border-[#D4AF37] focus:outline-none"
                        >
                        @error('shop_name')
                            <p class="mt-1 text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="operational_hours" class="block font-semibold text-[#222222] mb-1.5">
                            Jam Operasional
                        </label>
                        <input
                            id="operational_hours"
                            type="text"
                            name="operational_hours"
                            value="{{ $operationalHours }}"
                            placeholder="Contoh: 09.00–21.00 WITA"
                            class="w-full rounded-xl border border-neutral-200 px-3.5 py-2.5 text-sm text-[#171717] focus:border-[#D4AF37] focus:outline-none"
                        >
                        @error('operational_hours')
                            <p class="mt-1 text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="address" class="block font-semibold text-[#222222] mb-1.5">
                            Alamat / Lokasi
                        </label>
                        <input
                            id="address"
                            type="text"
                            name="address"
                            value="{{ $address }}"
                            placeholder="Contoh: Jl. Ahmad Yani, Ende, NTT"
                            class="w-full rounded-xl border border-neutral-200 px-3.5 py-2.5 text-sm text-[#171717] focus:border-[#D4AF37] focus:outline-none"
                        >
                        @error('address')
                            <p class="mt-1 text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block font-semibold text-[#222222] mb-1.5">
                            No. Telepon / WhatsApp
                        </label>
                        <input
                            id="phone"
                            type="text"
                            name="phone"
                            value="{{ $phone }}"
                            placeholder="Contoh: 0812-3456-7890"
                            class="w-full rounded-xl border border-neutral-200 px-3.5 py-2.5 text-sm text-[#171717] focus:border-[#D4AF37] focus:outline-none"
                        >
                        @error('phone')
                            <p class="mt-1 text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="transaction_prefix" class="block font-semibold text-[#222222] mb-1.5">
                            Prefix Kode Transaksi *
                        </label>
                        <input
                            id="transaction_prefix"
                            type="text"
                            name="transaction_prefix"
                            value="{{ $transactionPrefix }}"
                            maxlength="15"
                            required
                            class="w-full rounded-xl border border-neutral-200 px-3.5 py-2.5 text-sm font-bold uppercase text-[#171717] focus:border-[#D4AF37] focus:outline-none"
                        >
                        <p class="mt-1 text-[11px] text-[#777777]">Dipakai sebagai awalan kode struk (bawaan: TRX).</p>
                        @error('transaction_prefix')
                            <p class="mt-1 text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center pt-5">
                        <label class="inline-flex items-center gap-2.5 font-semibold text-[#222222] cursor-pointer">
                            <input
                                type="checkbox"
                                name="allow_discount"
                                value="1"
                                @checked((bool) $allowDiscount)
                                class="h-4 w-4 rounded border-neutral-300 text-[#D4AF37] focus:ring-[#D4AF37]"
                            >
                            <span>Izinkan input diskon saat pencatatan transaksi</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="receipt_footer" class="block font-semibold text-[#222222] mb-1.5">
                        Pesan / Catatan Kaki Struk
                    </label>
                    <textarea
                        id="receipt_footer"
                        name="receipt_footer"
                        rows="3"
                        placeholder="Pesan penutup di bagian bawah struk pelanggan..."
                        class="w-full rounded-xl border border-neutral-200 px-3.5 py-2.5 text-sm text-[#171717] focus:border-[#D4AF37] focus:outline-none"
                    >{{ $receiptFooter }}</textarea>
                    @error('receipt_footer')
                        <p class="mt-1 text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-2">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#D4AF37] px-5 py-2.5 text-xs sm:text-sm font-extrabold text-[#111111] shadow-sm hover:bg-[#C09B27] transition cursor-pointer"
                    >
                        <i data-lucide="save" class="h-4 w-4"></i>
                        <span>Simpan Pengaturan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>