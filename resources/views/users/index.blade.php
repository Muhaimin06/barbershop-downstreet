<x-app-layout
    title="Manajemen Pengguna"
    :breadcrumbs="[
        ['label' => 'Home', 'url' => route('dashboard')],
        ['label' => 'Manajemen Pengguna', 'url' => null],
    ]"
>
    <div class="space-y-6" x-data="{ openCreate: false, editUser: null }">
        {{-- Filter & Tombol Tambah --}}
        <div class="rounded-2xl border border-neutral-200/90 bg-white p-4 sm:p-5 shadow-xs text-xs">
            <form method="GET" action="{{ route('users.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-5">
                    <label class="block font-semibold text-[#777777] mb-1">Cari Nama / Username / Email</label>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Ketik nama, username, atau email..."
                        class="w-full rounded-xl border border-neutral-200 px-3 py-2 text-xs focus:border-[#D4AF37] focus:outline-none"
                    >
                </div>
                <div class="lg:col-span-3">
                    <label class="block font-semibold text-[#777777] mb-1">Role</label>
                    <select name="role" class="w-full rounded-xl border border-neutral-200 px-3 py-2.5 text-xs focus:border-[#D4AF37] focus:outline-none">
                        <option value="">Semua Role</option>
                        @foreach ($roles as $r)
                            <option value="{{ $r->name }}" @selected($roleFilter === $r->name)>{{ strtoupper($r->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 rounded-xl bg-[#171717] px-3 py-2.5 text-xs font-bold text-[#D4AF37] hover:bg-[#242424] transition cursor-pointer">
                        Filter
                    </button>
                    <a href="{{ route('users.index') }}" class="rounded-xl border border-neutral-200 px-3 py-2.5 text-xs font-semibold text-[#777777] hover:bg-[#F5F5F5] transition">
                        Reset
                    </a>
                </div>
                <div class="lg:col-span-2 flex justify-end">
                    <button
                        type="button"
                        @click="openCreate = true"
                        class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#D4AF37] px-4 py-2.5 text-xs font-extrabold text-[#111111] hover:bg-[#C09B27] transition whitespace-nowrap cursor-pointer"
                    >
                        <i data-lucide="user-plus" class="h-4 w-4 shrink-0"></i>
                        <span>Tambah Pengguna</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Tabel Daftar Pengguna --}}
        <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 sm:p-6 shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-neutral-200 text-[#777777]">
                            <th class="py-3 pr-3 font-semibold">Nama</th>
                            <th class="py-3 px-3 font-semibold">Username</th>
                            <th class="py-3 px-3 font-semibold">Email</th>
                            <th class="py-3 px-3 font-semibold">Role</th>
                            <th class="py-3 px-3 font-semibold">Kapster Terhubung</th>
                            <th class="py-3 px-3 font-semibold">Status</th>
                            <th class="py-3 pl-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($users as $u)
                            <tr class="hover:bg-[#FAFAFA] transition">
                                <td class="py-3 pr-3 font-bold text-[#111111] whitespace-nowrap">{{ $u->name }}</td>
                                <td class="py-3 px-3 text-[#222222] whitespace-nowrap">{{ $u->username ?? '-' }}</td>
                                <td class="py-3 px-3 text-[#777777] whitespace-nowrap">{{ $u->email }}</td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <span class="rounded-full bg-[#171717] px-2.5 py-0.5 text-[11px] font-bold text-[#D4AF37] uppercase">
                                        {{ $u->role?->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-[#222222] whitespace-nowrap">{{ $u->barber?->full_name ?? '-' }}</td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    @if ($u->is_active ?? true)
                                        <span class="rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-red-50 border border-red-200 px-2.5 py-0.5 text-[11px] font-semibold text-red-700">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 pl-3 text-right space-x-1.5 whitespace-nowrap">
                                    <button
                                        type="button"
                                        @click="editUser = {
                                            id: {{ $u->id }},
                                            name: @js($u->name),
                                            username: @js($u->username ?? ''),
                                            email: @js($u->email),
                                            role_id: @js((string) ($u->role_id ?? '')),
                                            barber_id: @js((string) ($u->barber?->id ?? '')),
                                            is_active: {{ ($u->is_active ?? true) ? 'true' : 'false' }}
                                        }"
                                        class="rounded-lg bg-[#171717] px-2.5 py-1 text-[11px] font-semibold text-[#D4AF37] hover:bg-[#242424] transition cursor-pointer"
                                    >
                                        Edit
                                    </button>

                                    @if ((int) $u->id !== (int) auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $u) }}" class="inline" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-[11px] font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-[#777777]">Belum ada data pengguna yang sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $users->links() }}</div>
        </div>

        {{-- Modal Tambah Pengguna --}}
        <div x-show="openCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div @click.outside="openCreate = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-base font-bold text-[#111111] mb-4">Tambah Pengguna</h3>
                <form method="POST" action="{{ route('users.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold mb-1">Nama Lengkap *</label>
                        <input type="text" name="name" required placeholder="Contoh: Budi Santoso" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold mb-1">Username *</label>
                            <input type="text" name="username" required placeholder="budi_kapster" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Role *</label>
                            <select name="role_id" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                @foreach ($roles as $r)
                                    <option value="{{ $r->id }}">{{ strtoupper($r->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Email *</label>
                        <input type="email" name="email" required placeholder="budi@downstreet.local" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold mb-1">Password *</label>
                            <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Hubungkan Kapster</label>
                            <select name="barber_id" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                <option value="">-- Tidak Dihubungkan --</option>
                                @foreach ($barbers as $b)
                                    <option value="{{ $b->id }}">{{ $b->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="pt-1">
                        <label class="inline-flex items-center gap-2 font-semibold cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded border-neutral-300">
                            <span>Aktifkan akun pengguna</span>
                        </label>
                    </div>
                    <div class="flex justify-end gap-2 pt-3">
                        <button type="button" @click="openCreate = false" class="rounded-xl border border-neutral-200 px-4 py-2 font-semibold cursor-pointer">Batal</button>
                        <button type="submit" class="rounded-xl bg-[#D4AF37] px-4 py-2 font-extrabold text-[#111111] cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Pengguna --}}
        <div x-show="editUser" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <template x-if="editUser">
                <div @click.outside="editUser = null" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                    <h3 class="text-base font-bold text-[#111111] mb-4">Edit Pengguna</h3>
                    <form method="POST" :action="'/pengguna/' + editUser.id" class="space-y-3 text-xs">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block font-semibold mb-1">Nama Lengkap *</label>
                            <input type="text" name="name" x-model="editUser.name" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold mb-1">Username *</label>
                                <input type="text" name="username" x-model="editUser.username" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">Role *</label>
                                <select name="role_id" x-model="editUser.role_id" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                    @foreach ($roles as $r)
                                        <option value="{{ $r->id }}">{{ strtoupper($r->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Email *</label>
                            <input type="email" name="email" x-model="editUser.email" required class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold mb-1">Password Baru (Opsional)</label>
                                <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">Hubungkan Kapster</label>
                                <select name="barber_id" x-model="editUser.barber_id" class="w-full rounded-xl border border-neutral-200 px-3 py-2">
                                    <option value="">-- Tidak Dihubungkan --</option>
                                    @foreach ($barbers as $b)
                                        <option value="{{ $b->id }}">{{ $b->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="pt-1">
                            <label class="inline-flex items-center gap-2 font-semibold cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" x-model="editUser.is_active" class="rounded border-neutral-300">
                                <span>Aktifkan akun pengguna</span>
                            </label>
                        </div>
                        <div class="flex justify-end gap-2 pt-3">
                            <button type="button" @click="editUser = null" class="rounded-xl border border-neutral-200 px-4 py-2 font-semibold cursor-pointer">Batal</button>
                            <button type="submit" class="rounded-xl bg-[#D4AF37] px-4 py-2 font-extrabold text-[#111111] cursor-pointer">Update</button>
                        </div>
                    </form>
                </div>
            </template>
        </div>
    </div>
</x-app-layout>