<x-app-layout title="Data Pelanggan" :breadcrumbs="[['label' => 'Data Master'], ['label' => 'Data Pelanggan']]">
    <div class="space-y-6" x-data="{ openCreate: false, editCustomer: null }">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-2xl border border-neutral-200 bg-white p-4 shadow-xs">
            <form method="GET" action="{{ route('customers.index') }}" class="flex items-center gap-2 flex-1 max-w-md">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama, kode, atau no. HP pelanggan..."
                    class="w-full rounded-xl border border-neutral-200 px-3.5 py-2 text-xs"
                >
                <button type="submit" class="rounded-xl bg-[#171717] px-4 py-2 text-xs font-bold text-[#D4AF37]">Cari</button>
            </form>

            <button type="button" @click="openCreate = true" class="inline-flex items-center gap-1.5 rounded-xl bg-[#D4AF37] px-4 py-2.5 text-xs font-extrabold text-[#111111] hover:bg-[#C09B27]">
                <i data-lucide="user-plus" class="h-4 w-4"></i>
                <span>Tambah Pelanggan</span>
            </button>
        </div>

        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-neutral-200 text-[#777777]">
                            <th class="py-3 pr-3">ID</th>
                            <th class="py-3 pr-3">Nama Pelanggan</th>
                            <th class="py-3 pr-3">Kontak & Alamat</th>
                            <th class="py-3 pr-3">Kunjungan</th>
                            <th class="py-3 pr-3">Total Pengeluaran</th>
                            <th class="py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($customers as $c)
                            <tr>
                                <td class="py-3 pr-3 font-bold text-[#111111]">{{ $c->customer_code }}</td>
                                <td class="py-3 pr-3 font-semibold text-[#222222]">{{ $c->name }}</td>
                                <td class="py-3 pr-3 text-[#777777]">
                                    {{ $c->phone ?: '-' }} {{ $c->email ? '• ' . $c->email : '' }}<br>
                                    <span class="text-[11px]">{{ $c->address ?: '-' }}</span>
                                </td>
                                <td class="py-3 pr-3 font-semibold">{{ $c->visits_count ?? 0 }}x</td>
                                <td class="py-3 pr-3 font-bold text-[#D4AF37]">Rp {{ number_format((float) ($c->total_spent ?? 0), 0, ',', '.') }}</td>
                                <td class="py-3 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('customers.show', $c) }}" class="inline-block rounded-lg border border-neutral-200 px-2.5 py-1 text-[11px] font-semibold">Detail</a>
                                    <button
                                        type="button"
                                        @click="editCustomer = {
                                            id: {{ $c->id }},
                                            name: @js($c->name),
                                            phone: @js($c->phone ?? ''),
                                            email: @js($c->email ?? ''),
                                            address: @js($c->address ?? ''),
                                            registered_at: @js(optional($c->registered_at)->format('Y-m-d') ?? '')
                                        }"
                                        class="rounded-lg bg-[#171717] px-2.5 py-1 text-[11px] font-semibold text-[#D4AF37]"
                                    >
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('customers.destroy', $c) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus data pelanggan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-[#777777]">Belum ada data pelanggan terdaftar. Pelanggan walk-in tanpa nama tetap bisa dilayani langsung di pencatatan transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $customers->links() }}</div>
        </div>

        {{-- Modal Tambah Pelanggan --}}
        <div x-show="openCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div @click.outside="openCreate = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-base font-bold text-[#111111] mb-4">Tambah Pelanggan</h3>
                <form method="POST" action="{{ route('customers.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold mb-1">Nama Pelanggan *</label>
                        <input type="text" name="name" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Nomor Telepon</label>
                        <input type="text" name="phone" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Email (opsional)</label>
                        <input type="email" name="email" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Alamat (opsional)</label>
                        <textarea name="address" rows="2" class="w-full rounded-xl border border-neutral-200 px-3 py-2"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openCreate = false" class="rounded-xl border border-neutral-200 px-4 py-2 font-semibold">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#D4AF37] px-4 py-2 font-extrabold text-[#111111]">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Pelanggan --}}
        <div x-show="editCustomer" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div @click.outside="editCustomer = null" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl" x-if="editCustomer">
                <h3 class="text-base font-bold text-[#111111] mb-4">Edit Pelanggan</h3>
                <form method="POST" :action="'/pelanggan/' + editCustomer.id" class="space-y-3 text-xs">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block font-semibold mb-1">Nama Pelanggan *</label>
                        <input type="text" name="name" x-model="editCustomer.name" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Nomor Telepon</label>
                        <input type="text" name="phone" x-model="editCustomer.phone" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Email (opsional)</label>
                        <input type="email" name="email" x-model="editCustomer.email" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Alamat (opsional)</label>
                        <textarea name="address" rows="2" x-model="editCustomer.address" class="w-full rounded-xl border border-neutral-200 px-3 py-2"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="editCustomer = null" class="rounded-xl border border-neutral-200 px-4 py-2 font-semibold">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#D4AF37] px-4 py-2 font-extrabold text-[#111111]">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>