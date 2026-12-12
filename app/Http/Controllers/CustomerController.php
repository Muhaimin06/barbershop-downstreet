<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $customers = Customer::query()
            ->withCount(['transactions as visits_count' => function ($q) {
                $q->where('status', 'completed');
            }])
            ->withSum(['transactions as total_spent' => function ($q) {
                $q->where('status', 'completed');
            }], 'total')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('customer_code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'registered_at' => ['nullable', 'date'],
        ]);

        $customer = Customer::create([
            'customer_code' => 'PLG-' . strtoupper(Str::random(6)),
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'registered_at' => $data['registered_at'] ?? now()->toDateString(),
        ]);

        ActivityLog::record('customer.created', "Menambahkan data pelanggan {$customer->name}.", $customer);

        return back()->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'registered_at' => ['nullable', 'date'],
        ]);

        $customer->update([
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'registered_at' => $data['registered_at'] ?? $customer->registered_at,
        ]);

        ActivityLog::record('customer.updated', "Memperbarui data pelanggan {$customer->name}.", $customer);

        return back()->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function show(Customer $customer)
    {
        $transactions = $customer->transactions()
            ->with(['barber', 'details'])
            ->latest('transacted_at')
            ->paginate(15);

        $visitsCount = $customer->transactions()->where('status', 'completed')->count();
        $totalSpent = (float) $customer->transactions()->where('status', 'completed')->sum('total');

        return view('customers.show', compact('customer', 'transactions', 'visitsCount', 'totalSpent'));
    }

    public function destroy(Customer $customer)
    {
        $name = $customer->name;
        $customer->delete();

        ActivityLog::record('customer.deleted', "Menghapus data pelanggan {$name}.");

        return back()->with('success', 'Data pelanggan berhasil dihapus.');
    }
}