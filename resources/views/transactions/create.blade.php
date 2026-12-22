@php
    $flatServices = $categories->flatMap(function ($cat) {
        return $cat->services->map(function ($svc) use ($cat) {
            return [
                'id' => $svc->id,
                'name' => $svc->name,
                'category' => $cat->name,
                'price' => (float) $svc->price,
                'duration' => (int) $svc->duration_minutes,
            ];
        });
    })->values();
@endphp

<x-app-layout title="Pencatatan Transaksi" :breadcrumbs="[['label' => 'Menu Utama'], ['label' => 'Pencatatan Transaksi']]">
    <div
        x-data="posTransaction({
            services: @js($flatServices),
            allowDiscount: @js($allowDiscount),
            defaultBarberId: @js($isKapster ? ($user->barber?->id ?? '') : ($barbers->first()?->id ?? '')),
            oldCustomerId: @js(old('customer_id', '')),
            oldCustomerName: @js(old('customer_name', '')),
            oldPaymentMethod: @js(old('payment_method', 'cash')),
            oldPaymentAmount: @js(old('payment_amount', '')),
            oldDiscount: @js(old('discount', 0)),
            oldNotes: @js(old('notes', '')),
            oldItems: @js(old('items', []))
        })"
        class="space-y-6"
    >
        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-xs text-red-700 space-y-1">
                <p class="font-bold">Periksa kembali data transaksi:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('transactions.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf

            {{-- Kolom Kiri: Identitas Kapster, Pelanggan & Pilih Layanan --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Identitas Kapster & Pelanggan --}}
                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-neutral-100 pb-3">
                        <h2 class="text-sm font-bold text-[#111111]">1. Kapster & Pelanggan</h2>
                        <span class="text-[11px] font-semibold text-[#777777]">{{ now()->translatedFormat('d M Y, H:i') }} WITA</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="block font-semibold text-[#222222] mb-1">Kapster Bertugas *</label>
                            @if ($isKapster)
                                <input type="hidden" name="barber_id" :value="barberId">
                                <div class="flex items-center justify-between rounded-xl border border-[#D4AF37]/50 bg-[#171717] px-3.5 py-2.5 text-white">
                                    <div>
                                        <span class="font-bold text-[#D4AF37]">{{ $user->barber?->full_name ?? $user->name }}</span>
                                        <span class="block text-[10px] text-neutral-400">Otomatis dari akun login ({{ $user->barber?->barber_code ?? 'KAPSTER' }})</span>
                                    </div>
                                    <span class="rounded-full bg-[#D4AF37]/20 px-2.5 py-0.5 text-[10px] font-bold text-[#D4AF37]">AKTIF</span>
                                </div>
                            @else
                                <select name="barber_id" x-model="barberId" required class="w-full rounded-xl border border-neutral-200 px-3.5 py-2.5 text-xs">
                                    <option value="">-- Pilih Kapster --</option>
                                    @foreach ($barbers as $b)
                                        <option value="{{ $b->id }}">{{ $b->full_name }} ({{ $b->barber_code }})</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>

                        <div>
                            <label class="block font-semibold text-[#222222] mb-1">Pelanggan Terdaftar (Opsional)</label>
                            <select
                                name="customer_id"
                                x-model="customerId"
                                @change="syncSelectedCustomer()"
                                class="w-full rounded-xl border border-neutral-200 px-3.5 py-2.5 text-xs"
                            >
                                <option value="">Tanpa Nama / Walk-in Umum</option>
                                @foreach ($customers as $c)
                                    <option value="{{ $c->id }}" data-name="{{ $c->name }}">{{ $c->name }} {{ $c->phone ? '(' . $c->phone . ')' : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="text-xs">
                        <label class="block font-semibold text-[#222222] mb-1">Nama Pelanggan di Struk (Opsional)</label>
                        <input
                            type="text"
                            name="customer_name"
                            x-model="customerName"
                            placeholder="Kosongkan jika pelanggan tanpa nama (otomatis tertulis 'Tanpa Nama')"
                            class="w-full rounded-xl border border-neutral-200 px-3.5 py-2 text-xs"
                        >
                    </div>
                </div>

                {{-- Pilih Layanan --}}
                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-neutral-100 pb-3">
                        <h2 class="text-sm font-bold text-[#111111]">2. Pilih Layanan</h2>
                        <span class="text-[11px] text-[#777777]">Klik layanan untuk menambahkan ke daftar</span>
                    </div>

                    @foreach ($categories as $category)
                        <div class="space-y-2.5">
                            <h3 class="text-[11px] font-bold uppercase tracking-wider text-[#777777]">{{ $category->name }}</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                                @forelse ($category->services as $svc)
                                    <button
                                        type="button"
                                        @click="addService({{ $svc->id }})"
                                        class="service-card group flex min-h-[105px] flex-col justify-between rounded-xl p-3 text-left"
                                    >
                                        <div class="flex items-start justify-between gap-2">
                                            <span class="service-card-name text-xs font-bold">
                                                {{ $svc->name }}
                                            </span>

                                            <span class="service-card-plus rounded-md px-2 py-1 text-[10px] font-bold">
                                                +
                                            </span>
                                        </div>

                                        <div class="mt-3 flex items-center justify-between gap-2 text-[11px]">
                                            <span class="service-card-price font-extrabold">
                                                Rp {{ number_format((float) $svc->price, 0, ',', '.') }}
                                            </span>

                                            <span class="service-card-duration">
                                                {{ $svc->duration_minutes }} mnt
                                            </span>
                                        </div>
                                    </button>
                                @empty
                                    <p class="col-span-full text-xs text-[#777777]">Belum ada layanan aktif di kategori ini.</p>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Kolom Kanan: Ringkasan Item & Pembayaran --}}
            <div class="space-y-6">
                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs space-y-4">
                    <h2 class="text-sm font-bold text-[#111111] border-b border-neutral-100 pb-3">3. Ringkasan & Pembayaran</h2>

                    <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
                        <template x-if="cart.length === 0">
                            <div class="rounded-xl border border-dashed border-neutral-200 p-6 text-center text-xs text-[#777777]">
                                Belum ada layanan dipilih. Klik salah satu layanan di sebelah kiri.
                            </div>
                        </template>

                       
                        <template x-for="(item, index) in cart" :key="item.uid">
                            <div class="ds-cart-item flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0 flex-1">
                                    <p class="ds-cart-name truncate" x-text="item.name"></p>

                                    <p class="ds-cart-price text-[11px]"
                                    x-text="formatRupiah(item.price) + ' / item'">
                                    </p>

                                    <input
                                        type="hidden"
                                        :name="`items[${index}][service_id]`"
                                        :value="item.service_id"
                                    >
                                </div>

                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button
                                        type="button"
                                        @click="decrementQty(index)"
                                        class="ds-cart-control h-7 w-7 rounded-md font-bold"
                                    >
                                        -
                                    </button>

                                    <input
                                        type="number"
                                        min="1"
                                        max="50"
                                        :name="`items[${index}][quantity]`"
                                        x-model.number="item.quantity"
                                        @change="normalizeQty(index)"
                                        class="ds-cart-quantity w-11 rounded-md py-1 text-center text-xs font-bold"
                                    >

                                    <button
                                        type="button"
                                        @click="incrementQty(index)"
                                        class="ds-cart-control h-7 w-7 rounded-md font-bold"
                                    >
                                        +
                                    </button>

                                    <button
                                        type="button"
                                        @click="removeItem(index)"
                                        class="ds-cart-delete ml-1"
                                        title="Hapus layanan"
                                    >
                                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </div>
                        </template>

                    </div>

                    {{-- Perhitungan Total --}}
                    <div class="space-y-2 border-t border-neutral-100 pt-3 text-xs">
                        <div class="flex justify-between text-[#777777]">
                            <span>Subtotal</span>
                            <span class="font-semibold text-[#222222]" x-text="formatRupiah(subtotal)"></span>
                        </div>

                        <div x-show="allowDiscount" class="flex items-center justify-between gap-2">
                            <label for="discountInput" class="text-[#777777]">Diskon (Rp)</label>
                            <input
                                id="discountInput"
                                type="number"
                                name="discount"
                                min="0"
                                step="500"
                                x-model.number="discount"
                                @input="normalizeDiscount()"
                                class="w-32 rounded-lg border border-neutral-200 px-2.5 py-1 text-right text-xs font-semibold"
                            >
                        </div>

                        <div class="flex justify-between border-t border-neutral-200 pt-2.5 text-sm font-extrabold text-[#111111]">
                            <span>Total Akhir</span>
                            <span class="text-[#D4AF37]" x-text="formatRupiah(total)"></span>
                        </div>
                    </div>

                    {{-- Metode Pembayaran & Uang Bayar --}}
                    <div class="space-y-3 border-t border-neutral-100 pt-3 text-xs">
                        <div>
                            <label class="block font-semibold mb-1">Metode Pembayaran *</label>
                            <select
                                name="payment_method"
                                x-model="paymentMethod"
                                @change="onPaymentMethodChange()"
                                class="w-full rounded-xl border border-neutral-200 px-3 py-2 text-xs"
                            >
                                <option value="cash">Tunai (Cash)</option>
                                <option value="qris">QRIS</option>
                                <option value="transfer">Transfer Bank</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">
                                <span x-text="isNonCash ? 'Nominal Dibayarkan (Rp) (Otomatis Sesuai Total)' : 'Jumlah Uang Bayar (Rp) *'"></span>
                            </label>
                            <input
                                type="number"
                                name="payment_amount"
                                :min="isNonCash ? total : 0"
                                step="500"
                                x-model.number="paymentAmount"
                                :readonly="isNonCash"
                                :required="true"
                                placeholder="Masukkan nominal bayar"
                                :class="isNonCash ? 'bg-neutral-100 text-[#555555] cursor-not-allowed' : 'bg-white text-[#111111]'"
                                class="w-full rounded-xl border border-neutral-200 px-3 py-2 text-xs font-semibold"
                            >
                            <p x-show="isNonCash" class="mt-1 text-[11px] text-[#777777]">
                                Pembayaran <span class="font-semibold" x-text="paymentMethod === 'qris' ? 'QRIS' : 'Transfer Bank'"></span> otomatis menggunakan nominal pas sesuai Total Akhir.
                            </p>
                            <p x-show="!isNonCash && isInsufficientCash" class="mt-1 text-[11px] font-semibold text-red-600">
                                Uang bayar kurang <span x-text="formatRupiah(Math.abs(changeAmount))"></span> dari Total Akhir.
                            </p>
                        </div>

                        <div x-show="!isNonCash" class="flex items-center justify-between rounded-xl bg-[#F5F5F5] px-3.5 py-2.5">
                            <span class="font-semibold text-[#777777]">Kembalian</span>
                            <span
                                class="text-sm font-extrabold"
                                :class="isInsufficientCash ? 'text-red-600' : 'text-emerald-700'"
                                x-text="formatRupiah(Math.max(0, changeAmount))"
                            ></span>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Catatan (Opsional)</label>
                            <input
                                type="text"
                                name="notes"
                                x-model="notes"
                                placeholder="Contoh: minta dirapikan bagian pelipis"
                                class="w-full rounded-xl border border-neutral-200 px-3 py-2 text-xs"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        :disabled="!canSubmit"
                        class="w-full rounded-xl bg-[#D4AF37] px-4 py-3 text-sm font-extrabold text-[#111111] shadow-sm hover:bg-[#C09B27] disabled:opacity-50 disabled:cursor-not-allowed transition"
                    >
                        Simpan & Cetak Struk
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            window.Alpine.data('posTransaction', (config) => ({
                services: config.services || [],
                allowDiscount: Boolean(config.allowDiscount),
                barberId: config.defaultBarberId || '',
                customerId: config.oldCustomerId || '',
                customerName: config.oldCustomerName || '',
                paymentMethod: config.oldPaymentMethod || 'cash',
                paymentAmount: config.oldPaymentAmount !== '' ? Number(config.oldPaymentAmount) : '',
                discount: Number(config.oldDiscount || 0),
                notes: config.oldNotes || '',
                cart: [],
                uidCounter: 1,

                init() {
                    if (Array.isArray(config.oldItems) && config.oldItems.length > 0) {
                        config.oldItems.forEach((row) => {
                            const found = this.services.find((s) => Number(s.id) === Number(row.service_id));
                            if (found) {
                                this.cart.push({
                                    uid: this.uidCounter++,
                                    service_id: found.id,
                                    name: found.name,
                                    price: Number(found.price),
                                    quantity: Math.max(1, Number(row.quantity || 1)),
                                });
                            }
                        });
                    }

                    this.$watch('total', () => {
                        if (this.isNonCash) {
                            this.paymentAmount = this.total;
                        }
                    });

                    if (this.isNonCash) {
                        this.paymentAmount = this.total;
                    }
                },

                get isNonCash() {
                    return this.paymentMethod === 'qris' || this.paymentMethod === 'transfer';
                },

                get isInsufficientCash() {
                    if (this.isNonCash) return false;
                    return Number(this.paymentAmount || 0) < this.total;
                },

                get canSubmit() {
                    if (this.cart.length === 0) return false;
                    if (this.isNonCash) return true;
                    return Number(this.paymentAmount || 0) >= this.total;
                },

                onPaymentMethodChange() {
                    if (this.isNonCash) {
                        this.paymentAmount = this.total;
                    }
                },

                normalizeDiscount() {
                    let d = Number(this.discount || 0);
                    if (!Number.isFinite(d) || d < 0) d = 0;
                    if (d > this.subtotal) d = this.subtotal;
                    this.discount = d;
                },

                syncSelectedCustomer() {
                    if (!this.customerId) return;
                    const selectEl = document.querySelector('select[name="customer_id"]');
                    const opt = selectEl?.querySelector(`option[value="${this.customerId}"]`);
                    const nameAttr = opt?.getAttribute('data-name');
                    if (nameAttr && !this.customerName) {
                        this.customerName = nameAttr;
                    }
                },

                addService(serviceId) {
                    const found = this.services.find((s) => Number(s.id) === Number(serviceId));
                    if (!found) return;

                    const existingIndex = this.cart.findIndex((i) => Number(i.service_id) === Number(found.id));
                    if (existingIndex !== -1) {
                        this.cart[existingIndex].quantity += 1;
                    } else {
                        this.cart.push({
                            uid: this.uidCounter++,
                            service_id: found.id,
                            name: found.name,
                            price: Number(found.price),
                            quantity: 1,
                        });
                    }

                    this.$nextTick(() => {
                        if (window.lucide && typeof window.lucide.createIcons === 'function') {
                            window.lucide.createIcons();
                        }
                    });
                },

                incrementQty(index) {
                    this.cart[index].quantity = Math.min(50, Number(this.cart[index].quantity || 1) + 1);
                },

                decrementQty(index) {
                    const next = Number(this.cart[index].quantity || 1) - 1;
                    if (next <= 0) {
                        this.removeItem(index);
                    } else {
                        this.cart[index].quantity = next;
                    }
                },

                normalizeQty(index) {
                    let q = Number(this.cart[index].quantity);
                    if (!Number.isFinite(q) || q < 1) q = 1;
                    if (q > 50) q = 50;
                    this.cart[index].quantity = Math.floor(q);
                },

                removeItem(index) {
                    this.cart.splice(index, 1);
                },

                get subtotal() {
                    return this.cart.reduce((sum, item) => sum + (Number(item.price) * Number(item.quantity || 0)), 0);
                },

                get total() {
                    const disc = this.allowDiscount ? Math.max(0, Number(this.discount || 0)) : 0;
                    return Math.max(0, this.subtotal - disc);
                },

                get changeAmount() {
                    if (this.isNonCash) return 0;
                    return Number(this.paymentAmount || 0) - this.total;
                },

                formatRupiah(value) {
                    return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
                },
            }));
        });
    </script>
</x-app-layout>