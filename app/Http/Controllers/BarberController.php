<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barber;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class BarberController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $barbers = Barber::with('user')
            ->withCount(['transactions as completed_transactions_count' => function ($q) {
                $q->where('status', 'completed');
            }])
            ->withSum(['transactions as completed_revenue' => function ($q) {
                $q->where('status', 'completed');
            }], 'total')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('barber_code', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('barber_code')
            ->paginate(10)
            ->withQueryString();

        return view('barbers.index', compact('barbers', 'search'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'barber_code' => ['required', 'string', 'max:30', 'unique:barbers,barber_code'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'joined_date' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $kapsterRole = Role::where('name', 'kapster')->firstOrFail();
        $isActive = $request->boolean('is_active', true);

        DB::transaction(function () use ($data, $kapsterRole, $isActive) {
            $user = User::create([
                'role_id' => $kapsterRole->id,
                'name' => $data['full_name'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'is_active' => $isActive,
            ]);

            $barber = Barber::create([
                'user_id' => $user->id,
                'barber_code' => strtoupper($data['barber_code']),
                'full_name' => $data['full_name'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'joined_date' => $data['joined_date'] ?? now()->toDateString(),
                'is_active' => $isActive,
            ]);

            ActivityLog::record('barber.created', "Menambahkan kapster {$barber->full_name} ({$barber->barber_code}).", $barber);
        });

        return back()->with('success', 'Data kapster dan akun login berhasil ditambahkan.');
    }

    public function update(Request $request, Barber $barber)
    {
        $barber->load('user');

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'barber_code' => ['required', 'string', 'max:30', Rule::unique('barbers', 'barber_code')->ignore($barber->id)],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($barber->user_id)],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($barber->user_id)],
            'password' => ['nullable', 'string', 'min:8'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'joined_date' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($barber, $data, $isActive) {
            if ($barber->user) {
                $userPayload = [
                    'name' => $data['full_name'],
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'is_active' => $isActive,
                ];

                if (! empty($data['password'])) {
                    $userPayload['password'] = Hash::make($data['password']);
                }

                $barber->user->update($userPayload);
            }

            $barber->update([
                'barber_code' => strtoupper($data['barber_code']),
                'full_name' => $data['full_name'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'joined_date' => $data['joined_date'] ?? $barber->joined_date,
                'is_active' => $isActive,
            ]);

            ActivityLog::record('barber.updated', "Memperbarui data kapster {$barber->full_name}.", $barber);
        });

        return back()->with('success', 'Data kapster berhasil diperbarui.');
    }

    public function show(Barber $barber)
    {
        $barber->load('user');
        $transactions = Transaction::with('details')
            ->where('barber_id', $barber->id)
            ->latest('transacted_at')
            ->paginate(15);

        return view('barbers.show', compact('barber', 'transactions'));
    }
}