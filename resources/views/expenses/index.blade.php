<x-app-layout title="Pengeluaran" :breadcrumbs="[['label' => 'Manajemen'], ['label' => 'Pengeluaran']]">
    <div class="space-y-6" x-data="{ openCreate: false, editExpense: null }">
        {{-- Kartu Ringkasan Pengeluaran --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 shadow-xs">
                <span class="text-xs font-semibold text-[#777777]">Pengeluaran Hari Ini</span>
                <p class="mt-2 text-xl font-extrabold text-red-600">Rp {{ number_format($todayExpenseAmount, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 shadow-xs">
                <span class="text-xs font-semibold text-[#777777]">Pengeluaran Bulan Ini</span>
                <p class="mt-2 text-xl font-extrabold text-red-600">Rp {{ number_format($monthExpenseAmount, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 shadow-xs">
                <span class="text-xs font-semibold text-[#777777]">Total Sesuai Filter</span>
                <p class="mt-2 text-xl font-extrabold text-[#111111]">Rp {{ number_format($totalFilteredAmount, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Filter & Tombol Tambah --}}
        <div class="rounded-2xl border border-neutral-200/90 bg-white p-4 sm:p-5 shadow-xs text-xs">
            <form method="GET" action="{{ route('expenses.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-2">
                    <label class="block font-semibold text-[#777777] mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-xl border border-neutral-200 px-3 py-2 text-xs">
                </div>
                <div class="lg:col-span-2">
                    <label class="block font-semibold text-[#777777] mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-xl border border-neutral-200 px-3 py-2 text-xs">
                </div>
                <div class="lg:col-span-2">
                    <label class="block font-semibold text-[#777777] mb-1">Kategori</label>
                    <select name="category" class="w-full rounded-xl border border-neutral-200 px-3 py-2.5 text-xs">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block font-semibold text-[#777777] mb-1">Cari Keterangan</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Kode / judul / catatan" class="w-full rounded-xl border border-neutral-200 px-3 py-2 text-xs">
                </div>
                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 rounded-xl bg-[#171717] px-3 py-2.5 text-xs font-bold text-[#D4AF37] hover:bg-[#242424] cursor-pointer">
                        Filter
                    </button>
                    <a href="{{ route('expenses.index') }}" class="rounded-xl border border-neutral-200 px-3 py-2.5 text-xs font-semibold text-[#777777] hover:bg-[#F5F5F5]">
                        Reset
                    </a>
                </div>
                <div class="lg:col-span-2 flex justify-end">
                    <button
                        type="button"
                        @click="openCreate = true"
                        class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#D4AF37] px-4 py-2.5 text-xs font-extrabold text-[#111111] hover:bg-[#C09B27] transition whitespace-nowrap cursor-pointer"
                    >
                        <i data-lucide="plus-circle" class="h-4 w-4 shrink-0"></i>
                        <span>Tambah Pengeluaran</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Tabel Data Pengeluaran --}}
        <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 sm:p-6 shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-neutral-200 text-[#777777]">
                            <th class="py-3 pr-3 font-semibold">Kode</th>
                            <th class="py-3 px-3 font-semibold">Tanggal</th>
                            <th class="py-3 px-3 font-semibold">Kategori</th>
                            <th class="py-3 px-3 font-semibold">Keterangan</th>
                            <th class="py-3 px-3 font-semibold">Metode</th>
                            <th class="py-3 px-3 font-semibold text-right">Nominal</th>
                            <th class="py-3 pl-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($expenses as $exp)
                            <tr class="hover:bg-[#FAFAFA] transition">
                                <td class="py-3 pr-3 font-bold text-[#111111] whitespace-nowrap">{{ $exp->expense_code }}</td>
                                <td class="py-3 px-3 text-[#222222] whitespace-nowrap">{{ optional($exp->expense_date)->format('d/m/Y') }}</td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <span class="rounded-full bg-[#F5F5F5] px-2.5 py-0.5 text-[11px] font-semibold text-[#222222]">{{ $exp->category }}</span>
                                </td>
                                <td class="py-3 px-3">
                                    <p class="font-semibold text-[#111111]">{{ $exp->title }}</p>
                                    @if ($exp->notes)
                                        <p class="text-[11px] text-[#777777]">{{ $exp->notes }}</p>
                                    @endif
                                </td>
                                <td class="py-3 px-3 uppercase text-[#777777] whitespace-nowrap">{{ $exp->payment_method }}</td>
                                <td class="py-3 px-3 text-right font-extrabold text-red-600 whitespace-nowrap">
                                    Rp {{ number_format((float) $exp->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3 pl-3 text-right space-x-1.5 whitespace-nowrap">
                                    <button
                                        type="button"
                                        @click="editExpense = {
                                            id: {{ $exp->id }},
                                            category: @js($exp->category),
                                            title: @js($exp->title),
                                            amount: {{ (float) $exp->amount }},
                                            expense_date: @js(optional($exp->expense_date)->format('Y-m-d') ?? now()->toDateString()),
                                            payment_method: @js($exp->payment_method),
                                            notes: @js($exp->notes ?? '')
                                        }"
                                        class="rounded-lg bg-[#171717] px-2.5 py-1 text-[11px] font-semibold text-[#D4AF37] cursor-pointer"
                                    >
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('expenses.destroy', $exp) }}" class="inline" onsubmit="return confirm('Hapus data pengeluaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 hover:bg-red-50 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-[#777777]">Belum ada data pengeluaran tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $expenses->links() }}</div>
        </div>

        {{-- Modal Tambah Pengeluaran --}}
        <div x-show="openCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div @click.outside="openCreate = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-base font-bold text-[#111111] mb-4">Tambah Pengeluaran</h3>
                <form method="POST" action="{{ route('expenses.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold mb-1">Tanggal *</label>
                            <input type="date" name="expense_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Kategori *</label>
                            <select name="category" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Keterangan / Keperluan *</label>
                        <input type="text" name="title" required placeholder="Contoh: Beli hair tonic, bayar listrik" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold mb-1">Nominal (Rp) *</label>
                            <input type="number" name="amount" min="1" step="1" required placeholder="Contoh: 20000" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Metode Pembayaran *</label>
                            <select name="payment_method" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                <option value="cash">Tunai (Cash)</option>
                                <option value="qris">QRIS</option>
                                <option value="transfer">Transfer Bank</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Catatan (Opsional)</label>
                        <textarea name="notes" rows="2" class="w-full rounded-xl border border-neutral-200 px-3 py-2"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openCreate = false" class="rounded-xl border border-neutral-200 px-4 py-2 font-semibold cursor-pointer">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#D4AF37] px-4 py-2 font-extrabold text-[#111111] cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Pengeluaran --}}
        <div x-show="editExpense" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <template x-if="editExpense">
                <div @click.outside="editExpense = null" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                    <h3 class="text-base font-bold text-[#111111] mb-4">Edit Pengeluaran</h3>
                    <form method="POST" :action="'/pengeluaran/' + editExpense.id" class="space-y-3 text-xs">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold mb-1">Tanggal *</label>
                                <input type="date" name="expense_date" x-model="editExpense.expense_date" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">Kategori *</label>
                                <select name="category" x-model="editExpense.category" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat }}">{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Keterangan / Keperluan *</label>
                            <input type="text" name="title" x-model="editExpense.title" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold mb-1">Nominal (Rp) *</label>
                                <input type="number" name="amount" x-model="editExpense.amount" min="1" step="1" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">Metode Pembayaran *</label>
                                <select name="payment_method" x-model="editExpense.payment_method" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                    <option value="cash">Tunai (Cash)</option>
                                    <option value="qris">QRIS</option>
                                    <option value="transfer">Transfer Bank</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Catatan (Opsional)</label>
                            <textarea name="notes" rows="2" x-model="editExpense.notes" class="w-full rounded-xl border border-neutral-200 px-3 py-2"></textarea>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="editExpense = null" class="rounded-xl border border-neutral-200 px-4 py-2 font-semibold cursor-pointer">Batal</button>
                            <button type="submit" class="rounded-xl bg-[#D4AF37] px-4 py-2 font-extrabold text-[#111111] cursor-pointer">Update</button>
                        </div>
                    </form>
                </div>
            </template>
        </div>
    </div>
</x-app-layout>