<x-app-layout title="Data Layanan" :breadcrumbs="[['label' => 'Data Master'], ['label' => 'Data Layanan']]">
    @php($isOwner = auth()->user()?->hasRole('owner'))

    <div class="space-y-6" x-data="{ openServiceModal: false, openCategoryModal: false, editService: null }">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 rounded-2xl border border-neutral-200 bg-white p-4 shadow-xs">
            <form method="GET" action="{{ route('services.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
                <select name="category_id" class="rounded-xl border border-neutral-200 px-3 py-2 text-xs">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected($categoryId === $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama layanan..."
                    class="rounded-xl border border-neutral-200 px-3.5 py-2 text-xs flex-1 min-w-[180px] max-w-xs"
                >
                <button type="submit" class="rounded-xl bg-[#171717] px-4 py-2 text-xs font-bold text-[#D4AF37]">Filter</button>
            </form>

            @if ($isOwner)
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="openCategoryModal = true" class="rounded-xl border border-neutral-300 px-3.5 py-2 text-xs font-bold text-[#222222] hover:bg-[#F5F5F5]">
                        + Kategori
                    </button>
                    <button type="button" @click="openServiceModal = true" class="inline-flex items-center gap-1.5 rounded-xl bg-[#D4AF37] px-4 py-2 text-xs font-extrabold text-[#111111] hover:bg-[#C09B27]">
                        <i data-lucide="plus" class="h-4 w-4"></i>
                        <span>Tambah Layanan</span>
                    </button>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-neutral-200 text-[#777777]">
                            <th class="py-3 pr-3">Layanan</th>
                            <th class="py-3 pr-3">Kategori</th>
                            <th class="py-3 pr-3">Harga</th>
                            <th class="py-3 pr-3">Durasi</th>
                            <th class="py-3 pr-3">Status</th>
                            @if ($isOwner)
                                <th class="py-3 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($services as $svc)
                            <tr>
                                <td class="py-3 pr-3">
                                    <p class="font-bold text-[#111111]">{{ $svc->name }}</p>
                                    @if ($svc->description)
                                        <p class="text-[11px] text-[#777777]">{{ $svc->description }}</p>
                                    @endif
                                </td>
                                <td class="py-3 pr-3 font-semibold text-[#777777]">{{ $svc->category?->name ?? '-' }}</td>
                                <td class="py-3 pr-3 font-extrabold text-[#D4AF37]">Rp {{ number_format((float) $svc->price, 0, ',', '.') }}</td>
                                <td class="py-3 pr-3">{{ $svc->duration_minutes }} menit</td>
                                <td class="py-3 pr-3">
                                    @if ($svc->is_active)
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">Aktif</span>
                                    @else
                                        <span class="rounded-full bg-neutral-200 px-2.5 py-0.5 text-[11px] font-bold text-neutral-600">Nonaktif</span>
                                    @endif
                                </td>
                                @if ($isOwner)
                                    <td class="py-3 text-right space-x-2 whitespace-nowrap">
                                        <button
                                            type="button"
                                            @click="editService = {
                                                id: {{ $svc->id }},
                                                service_category_id: {{ $svc->service_category_id }},
                                                name: @js($svc->name),
                                                description: @js($svc->description ?? ''),
                                                price: {{ (float) $svc->price }},
                                                duration_minutes: {{ (int) $svc->duration_minutes }},
                                                is_active: {{ $svc->is_active ? 'true' : 'false' }}
                                            }"
                                            class="rounded-lg bg-[#171717] px-2.5 py-1 text-[11px] font-semibold text-[#D4AF37]"
                                        >
                                            Edit / Atur Harga
                                        </button>
                                        <form method="POST" action="{{ route('services.destroy', $svc) }}" class="inline" onsubmit="return confirm('Hapus layanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-[#777777]">Belum ada layanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $services->links() }}</div>
        </div>

        {{-- Modal Tambah Kategori --}}
        <div x-show="openCategoryModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div @click.outside="openCategoryModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-base font-bold text-[#111111] mb-4">Tambah Kategori Layanan</h3>
                <form method="POST" action="{{ route('services.categories.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold mb-1">Nama Kategori *</label>
                        <input type="text" name="name" required placeholder="Contoh: GROOMING" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Deskripsi</label>
                        <textarea name="description" rows="2" class="w-full rounded-xl border border-neutral-200 px-3 py-2"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openCategoryModal = false" class="rounded-xl border border-neutral-200 px-4 py-2 font-semibold">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#D4AF37] px-4 py-2 font-extrabold text-[#111111]">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Tambah Layanan --}}
        <div x-show="openServiceModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div @click.outside="openServiceModal = false" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-base font-bold text-[#111111] mb-4">Tambah Layanan</h3>
                <form method="POST" action="{{ route('services.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold mb-1">Kategori *</label>
                        <select name="service_category_id" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Nama Layanan *</label>
                        <input type="text" name="name" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold mb-1">Harga (Rp) *</label>
                            <input type="number" name="price" step="500" min="0" value="0" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Durasi (menit) *</label>
                            <input type="number" name="duration_minutes" min="1" max="240" value="30" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Deskripsi</label>
                        <textarea name="description" rows="2" class="w-full rounded-xl border border-neutral-200 px-3 py-2"></textarea>
                    </div>
                    <label class="inline-flex items-center gap-2 font-semibold">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-neutral-300">
                        <span>Aktifkan Layanan</span>
                    </label>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openServiceModal = false" class="rounded-xl border border-neutral-200 px-4 py-2 font-semibold">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#D4AF37] px-4 py-2 font-extrabold text-[#111111]">Simpan Layanan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Layanan & Harga --}}
        <div x-show="editService" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div @click.outside="editService = null" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl" x-if="editService">
                <h3 class="text-base font-bold text-[#111111] mb-4">Edit Layanan — <span x-text="editService.name"></span></h3>
                <form method="POST" :action="'/layanan/' + editService.id" class="space-y-3 text-xs">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block font-semibold mb-1">Kategori *</label>
                        <select name="service_category_id" x-model="editService.service_category_id" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Nama Layanan *</label>
                        <input type="text" name="name" x-model="editService.name" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold mb-1">Harga (Rp) *</label>
                            <input type="number" name="price" x-model="editService.price" step="500" min="0" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Durasi (menit) *</label>
                            <input type="number" name="duration_minutes" x-model="editService.duration_minutes" min="1" max="240" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Deskripsi</label>
                        <textarea name="description" rows="2" x-model="editService.description" class="w-full rounded-xl border border-neutral-200 px-3 py-2"></textarea>
                    </div>
                    <label class="inline-flex items-center gap-2 font-semibold">
                        <input type="checkbox" name="is_active" value="1" :checked="editService.is_active" class="rounded border-neutral-300">
                        <span>Aktifkan Layanan</span>
                    </label>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="editService = null" class="rounded-xl border border-neutral-200 px-4 py-2 font-semibold">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#D4AF37] px-4 py-2 font-extrabold text-[#111111]">Update Layanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>