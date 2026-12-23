<x-app-layout title="Data Kapster" :breadcrumbs="[['label' => 'Data Master'], ['label' => 'Data Kapster']]">
    @php($isOwner = auth()->user()?->hasRole('owner'))

    <div class="space-y-6" x-data="{ openCreate: {{ $errors->any() && old('_form') === 'create_barber' ? 'true' : 'false' }}, editBarber: null }">
        @if (session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                <p class="font-bold mb-1">Periksa kembali inputan form:</p>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-2xl border border-neutral-200 bg-white p-4 shadow-xs">
            <form method="GET" action="{{ route('barbers.index') }}" class="flex items-center gap-2 flex-1 max-w-md">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama, kode, atau no. HP kapster..."
                    class="w-full rounded-xl border border-neutral-200 px-3.5 py-2 text-xs focus:border-[#D4AF37] focus:outline-none"
                >
                <button type="submit" class="rounded-xl bg-[#171717] px-4 py-2 text-xs font-bold text-[#D4AF37] hover:bg-[#1E1E1E]">
                    Cari
                </button>
            </form>

            @if ($isOwner)
                <button
                    type="button"
                    @click="openCreate = true"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#D4AF37] px-4 py-2.5 text-xs font-extrabold text-[#111111] hover:bg-[#C09B27] transition"
                >
                    <i data-lucide="user-plus" class="h-4 w-4"></i>
                    <span>Tambah Kapster</span>
                </button>
            @endif
        </div>

        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-neutral-200 text-[#777777]">
                            <th class="py-3 pr-3">ID / Kode</th>
                            <th class="py-3 pr-3">Nama Kapster</th>
                            <th class="py-3 pr-3">Akun Login</th>
                            <th class="py-3 pr-3">No. HP & Alamat</th>
                            <th class="py-3 pr-3">Bergabung</th>
                            <th class="py-3 pr-3">Transaksi</th>
                            <th class="py-3 pr-3">Status</th>
                            <th class="py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($barbers as $b)
                            <tr>
                                <td class="py-3 pr-3 font-bold text-[#111111]">{{ $b->barber_code }}</td>
                                <td class="py-3 pr-3 font-semibold text-[#222222]">{{ $b->full_name }}</td>
                                <td class="py-3 pr-3 text-[#777777]">
                                    {{ $b->user?->username ?? '-' }}<br>
                                    <span class="text-[11px]">{{ $b->user?->email ?? '-' }}</span>
                                </td>
                                <td class="py-3 pr-3 text-[#777777]">
                                    {{ $b->phone ?: '-' }}<br>
                                    <span class="text-[11px]">{{ $b->address ?: '-' }}</span>
                                </td>
                                <td class="py-3 pr-3">{{ optional($b->joined_date)->format('d/m/Y') ?: '-' }}</td>
                                <td class="py-3 pr-3 font-semibold">
                                    {{ $b->completed_transactions_count ?? 0 }}x<br>
                                    <span class="text-[11px] text-[#D4AF37]">Rp {{ number_format((float) ($b->completed_revenue ?? 0), 0, ',', '.') }}</span>
                                </td>
                                <td class="py-3 pr-3">
                                    @if ($b->is_active)
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">Aktif</span>
                                    @else
                                        <span class="rounded-full bg-neutral-200 px-2.5 py-0.5 text-[11px] font-bold text-neutral-600">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="py-3 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('barbers.show', $b) }}" class="inline-block rounded-lg border border-neutral-200 px-2.5 py-1 text-[11px] font-semibold hover:border-[#D4AF37]">
                                        Riwayat
                                    </a>
                                    @if ($isOwner)
                                        <button
                                            type="button"
                                            @click="editBarber = {
                                                id: {{ $b->id }},
                                                barber_code: @js($b->barber_code),
                                                full_name: @js($b->full_name),
                                                username: @js($b->user?->username ?? ''),
                                                email: @js($b->user?->email ?? ''),
                                                phone: @js($b->phone ?? ''),
                                                address: @js($b->address ?? ''),
                                                joined_date: @js(optional($b->joined_date)->format('Y-m-d') ?? ''),
                                                is_active: {{ $b->is_active ? 'true' : 'false' }}
                                            }"
                                            class="rounded-lg bg-[#171717] px-2.5 py-1 text-[11px] font-semibold text-[#D4AF37] hover:bg-[#1E1E1E]"
                                        >
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('barbers.destroy', $b) }}" class="inline" onsubmit="return confirm('Hapus data kapster {{ addslashes($b->full_name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-[#777777]">Belum ada data kapster.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $barbers->links() }}</div>
        </div>

        @if ($isOwner)
            {{-- Modal Tambah Kapster --}}
            <div x-show="openCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
                <div @click.outside="openCreate = false" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
                    <h3 class="text-base font-bold text-[#111111] mb-4">Tambah Kapster & Akun Login</h3>
                    <form method="POST" action="{{ route('barbers.store') }}" class="space-y-3 text-xs">
                        @csrf
                        <input type="hidden" name="_form" value="create_barber">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold mb-1">Kode Kapster *</label>
                                <input type="text" name="barber_code" value="{{ old('barber_code') }}" required placeholder="KPS-006" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                @error('barber_code')
                                    <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">Nama Lengkap *</label>
                                <input type="text" name="full_name" value="{{ old('full_name') }}" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                @error('full_name')
                                    <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold mb-1">Username Login *</label>
                                <input type="text" name="username" value="{{ old('username') }}" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                @error('username')
                                    <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">Email Login *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                @error('email')
                                    <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold mb-1">Password Awal *</label>
                                <input type="password" name="password" required minlength="8" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                @error('password')
                                    <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">Nomor Telepon</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                @error('phone')
                                    <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold mb-1">Tanggal Bergabung</label>
                                <input type="date" name="joined_date" value="{{ old('joined_date', now()->toDateString()) }}" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                @error('joined_date')
                                    <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex items-end pb-2">
                                <label class="inline-flex items-center gap-2 font-semibold">
                                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="rounded border-neutral-300">
                                    <span>Kapster Aktif</span>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Alamat</label>
                            <textarea name="address" rows="2" class="w-full rounded-xl border border-neutral-200 px-3 py-2">{{ old('address') }}</textarea>
                            @error('address')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex justify-end gap-2 pt-3">
                            <button type="button" @click="openCreate = false" class="rounded-xl border border-neutral-200 px-4 py-2 font-semibold">Batal</button>
                            <button type="submit" class="rounded-xl bg-[#D4AF37] px-4 py-2 font-extrabold text-[#111111]">Simpan Kapster</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Modal Edit Kapster --}}
            <div x-show="editBarber" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
                <div @click.outside="editBarber = null" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl" x-if="editBarber">
                    <h3 class="text-base font-bold text-[#111111] mb-4">Edit Kapster — <span x-text="editBarber.full_name"></span></h3>
                    <form method="POST" :action="`{{ url('kapster') }}/${editBarber.id}`" class="space-y-3 text-xs">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold mb-1">Kode Kapster *</label>
                                <input type="text" name="barber_code" x-model="editBarber.barber_code" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">Nama Lengkap *</label>
                                <input type="text" name="full_name" x-model="editBarber.full_name" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold mb-1">Username Login *</label>
                                <input type="text" name="username" x-model="editBarber.username" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">Email Login *</label>
                                <input type="email" name="email" x-model="editBarber.email" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold mb-1">Password Baru (opsional)</label>
                                <input type="password" name="password" minlength="8" placeholder="Kosongkan jika tidak diubah" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">Nomor Telepon</label>
                                <input type="text" name="phone" x-model="editBarber.phone" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold mb-1">Tanggal Bergabung</label>
                                <input type="date" name="joined_date" x-model="editBarber.joined_date" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </div>
                            <div class="flex items-end pb-2">
                                <label class="inline-flex items-center gap-2 font-semibold">
                                    <input type="checkbox" name="is_active" value="1" :checked="editBarber.is_active" class="rounded border-neutral-300">
                                    <span>Kapster Aktif</span>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Alamat</label>
                            <textarea name="address" rows="2" x-model="editBarber.address" class="w-full rounded-xl border border-neutral-200 px-3 py-2"></textarea>
                        </div>
                        <div class="flex justify-end gap-2 pt-3">
                            <button type="button" @click="editBarber = null" class="rounded-xl border border-neutral-200 px-4 py-2 font-semibold">Batal</button>
                            <button type="submit" class="rounded-xl bg-[#D4AF37] px-4 py-2 font-extrabold text-[#111111]">Update Kapster</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>