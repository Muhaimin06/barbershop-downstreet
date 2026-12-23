<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarberRequest;
use App\Http\Requests\UpdateBarberRequest;
use App\Models\ActivityLog;
use App\Models\Barber;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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

    public function store(StoreBarberRequest $request)
    {
        $data = $request->validated();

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

    public function update(UpdateBarberRequest $request, Barber $barber)
    {
        $barber->load('user');
        $data = $request->validated();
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

    public function destroy(Request $request, Barber $barber)
    {
        if (! $request->user()?->hasRole('owner')) {
            abort(403, 'Hanya owner yang dapat menghapus data kapster.');
        }

        if (method_exists($barber, 'hasOperationalHistory') ? $barber->hasOperationalHistory() : $barber->transactions()->exists()) {
            return back()->with(
                'error',
                'Kapster tidak dapat dihapus karena sudah memiliki riwayat transaksi atau shift. Silakan nonaktifkan status kapster saja.'
            );
        }

        $barber->load('user');
        $fullName = $barber->full_name;
        $barberCode = $barber->barber_code;
        $linkedUser = $barber->user;

        DB::transaction(function () use ($barber, $linkedUser, $fullName, $barberCode) {
            $barber->delete();

            if ($linkedUser) {
                $linkedUser->delete();
            }

            ActivityLog::record('barber.deleted', "Menghapus kapster {$fullName} ({$barberCode}).");
        });

        return back()->with('success', 'Data kapster berhasil dihapus.');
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