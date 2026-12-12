<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barber;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search'));
        $roleFilter = trim((string) $request->input('role'));

        $users = User::with(['role', 'barber'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($roleFilter !== '', function ($q) use ($roleFilter) {
                $q->whereHas('role', fn ($sub) => $sub->where('name', $roleFilter));
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $roles = Role::orderBy('name')->get();
        $barbers = Barber::orderBy('full_name')->get();

        return view('users.index', compact(
            'users',
            'roles',
            'barbers',
            'search',
            'roleFilter'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('users', 'username')],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'password' => ['required', Password::min(6)],
            'role_id' => ['required', 'exists:roles,id'],
            'barber_id' => ['nullable', 'exists:barbers,id'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Role tidak valid.',
        ]);

        $isActive = $request->boolean('is_active', true);
        $barberId = ! empty($validated['barber_id']) ? (int) $validated['barber_id'] : null;

        DB::transaction(function () use ($validated, $isActive, $barberId, $request) {
            $newUser = User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => (int) $validated['role_id'],
                'is_active' => $isActive,
            ]);

            if ($barberId) {
                Barber::where('id', '!=', $barberId)->where('user_id', $newUser->id)->update(['user_id' => null]);
                Barber::where('id', $barberId)->update(['user_id' => $newUser->id]);
            }

            ActivityLog::record(
                'user.created',
                "Pengguna baru {$newUser->name} ({$newUser->username}) ditambahkan.",
                $newUser,
                $request->user()?->id,
                $request->ip()
            );
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', Password::min(6)],
            'role_id' => ['required', 'exists:roles,id'],
            'barber_id' => ['nullable', 'exists:barbers,id'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Role tidak valid.',
        ]);

        $isActive = $request->boolean('is_active', false);

        if ((int) $user->id === (int) $request->user()?->id && ! $isActive) {
            return back()
                ->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.')
                ->withInput();
        }

        $barberId = ! empty($validated['barber_id']) ? (int) $validated['barber_id'] : null;

        DB::transaction(function () use ($user, $validated, $isActive, $barberId, $request) {
            $payload = [
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'role_id' => (int) $validated['role_id'],
                'is_active' => $isActive,
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = Hash::make($validated['password']);
            }

            $user->update($payload);

            Barber::where('user_id', $user->id)
                ->when($barberId, fn ($q) => $q->where('id', '!=', $barberId))
                ->update(['user_id' => null]);

            if ($barberId) {
                Barber::where('id', $barberId)->update(['user_id' => $user->id]);
            }

            ActivityLog::record(
                'user.updated',
                "Data pengguna {$user->name} ({$user->username}) diperbarui.",
                $user,
                $request->user()?->id,
                $request->ip()
            );
        });

        return redirect()
            ->route('users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ((int) $user->id === (int) $request->user()?->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $label = "{$user->name} ({$user->username})";

        DB::transaction(function () use ($user, $label, $request) {
            Barber::where('user_id', $user->id)->update(['user_id' => null]);
            $user->delete();

            ActivityLog::record(
                'user.deleted',
                "Pengguna {$label} dihapus.",
                null,
                $request->user()?->id,
                $request->ip()
            );
        });

        return redirect()
            ->route('users.index')
            ->with('success', "Pengguna {$label} berhasil dihapus.");
    }
}