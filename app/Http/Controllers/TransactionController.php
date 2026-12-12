<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barber;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ShopSetting;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function create(Request $request)
    {
        $user = $request->user()->load('role', 'barber');
        $role = $user->role?->name ?? 'kapster';
        $isKapster = $role === 'kapster';

        if ($isKapster && ! $user->barber) {
            return redirect()->route('dashboard')
                ->with('error', 'Profil kapster Anda belum terhubung ke akun ini. Hubungi owner.');
        }

        $barbers = Barber::where('is_active', true)->orderBy('full_name')->get();
        $customers = Customer::orderBy('name')->get();
        $categories = ServiceCategory::with(['services' => function ($q) {
            $q->where('is_active', true)->orderBy('name');
        }])->where('is_active', true)->orderBy('name')->get();

        $shopSetting = ShopSetting::first();
        $allowDiscount = (bool) ($shopSetting?->allow_discount ?? true);

        return view('transactions.create', compact(
            'user',
            'role',
            'isKapster',
            'barbers',
            'customers',
            'categories',
            'shopSetting',
            'allowDiscount'
        ));
    }

    public function store(Request $request)
    {
        $user = $request->user()->load('role', 'barber');
        $role = $user->role?->name ?? 'kapster';
        $isKapster = $role === 'kapster';

        $shopSetting = ShopSetting::first();
        $allowDiscount = (bool) ($shopSetting?->allow_discount ?? true);

        $rules = [
            'customer_id' => ['nullable', 'exists:customers,id'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'payment_method' => ['required', 'in:cash,qris,transfer'],
            'payment_amount' => ['nullable', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.service_id' => ['required', 'exists:services,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ];

        if (! $isKapster) {
            $rules['barber_id'] = ['required', 'exists:barbers,id'];
        }

        $validated = $request->validate($rules);

        if ($isKapster) {
            if (! $user->barber) {
                return back()->with('error', 'Profil kapster tidak ditemukan.')->withInput();
            }
            $barberId = $user->barber->id;
        } else {
            $barberId = (int) $validated['barber_id'];
        }

        $barber = Barber::findOrFail($barberId);
        if (! $barber->is_active) {
            return back()->with('error', 'Kapster yang dipilih sedang nonaktif.')->withInput();
        }

        // Gabungkan layanan yang sama jika dipilih lebih dari satu baris
        $aggregatedQty = [];
        foreach ($validated['items'] as $row) {
            $sid = (int) $row['service_id'];
            $qty = (int) $row['quantity'];
            $aggregatedQty[$sid] = ($aggregatedQty[$sid] ?? 0) + $qty;
        }

        $services = Service::whereIn('id', array_keys($aggregatedQty))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        if ($services->count() !== count($aggregatedQty)) {
            return back()->with('error', 'Salah satu layanan yang dipilih tidak tersedia atau nonaktif.')->withInput();
        }

        $subtotal = 0;
        $detailRows = [];
        foreach ($aggregatedQty as $sid => $qty) {
            $svc = $services->get($sid);
            $price = (float) $svc->price;
            $lineSubtotal = $price * $qty;
            $subtotal += $lineSubtotal;

            $detailRows[] = [
                'service_id' => $svc->id,
                'service_name_snapshot' => $svc->name,
                'price' => $price,
                'quantity' => $qty,
                'subtotal' => $lineSubtotal,
            ];
        }

        $discount = $allowDiscount ? (float) ($validated['discount'] ?? 0) : 0;
        if ($discount > $subtotal) {
            return back()->with('error', 'Diskon tidak boleh melebihi subtotal transaksi.')->withInput();
        }

        $total = max(0, $subtotal - $discount);
        $paymentMethod = $validated['payment_method'];

        if ($paymentMethod === 'cash') {
            $paymentAmount = (float) ($validated['payment_amount'] ?? 0);
            if ($paymentAmount < $total) {
                return back()
                    ->with('error', 'Jumlah uang bayar tunai kurang dari total transaksi (Rp ' . number_format($total, 0, ',', '.') . ').')
                    ->withInput();
            }
            $changeAmount = $paymentAmount - $total;
        } else {
            $paymentAmount = isset($validated['payment_amount']) && $validated['payment_amount'] !== null && $validated['payment_amount'] !== ''
                ? (float) $validated['payment_amount']
                : $total;
            $changeAmount = max(0, $paymentAmount - $total);
        }

        // Tentukan nama pelanggan (opsional)
        $customerId = ! empty($validated['customer_id']) ? (int) $validated['customer_id'] : null;
        $customerNameSnapshot = null;

        if (! empty($validated['customer_name'])) {
            $customerNameSnapshot = trim($validated['customer_name']);
        } elseif ($customerId) {
            $customer = Customer::find($customerId);
            $customerNameSnapshot = $customer?->name;
        }

        $prefix = strtoupper(trim((string) ($shopSetting?->transaction_prefix ?? 'TRX'))) ?: 'TRX';
        $transactionCode = $prefix . '-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));

        $transaction = DB::transaction(function () use (
            $transactionCode,
            $customerId,
            $customerNameSnapshot,
            $barber,
            $user,
            $subtotal,
            $discount,
            $total,
            $paymentMethod,
            $paymentAmount,
            $changeAmount,
            $validated,
            $detailRows
        ) {
            $trx = Transaction::create([
                'transaction_code' => $transactionCode,
                'customer_id' => $customerId,
                'customer_name_snapshot' => $customerNameSnapshot,
                'barber_id' => $barber->id,
                'user_id' => $user->id,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'payment_amount' => $paymentAmount,
                'change_amount' => $changeAmount,
                'status' => 'completed',
                'notes' => $validated['notes'] ?? null,
                'transacted_at' => now(),
            ]);

            foreach ($detailRows as $row) {
                TransactionDetail::create([
                    'transaction_id' => $trx->id,
                    'service_id' => $row['service_id'],
                    'service_name_snapshot' => $row['service_name_snapshot'],
                    'price' => $row['price'],
                    'quantity' => $row['quantity'],
                    'subtotal' => $row['subtotal'],
                ]);
            }

            $custLabel = $customerNameSnapshot ?: 'Tanpa Nama';
            ActivityLog::record(
                'transaction.created',
                "Transaksi {$trx->transaction_code} (Kapster: {$barber->full_name}, Pelanggan: {$custLabel}) sebesar Rp " . number_format($total, 0, ',', '.') . '.',
                $trx,
                $user->id,
                request()?->ip()
            );

            return $trx;
        });

        return redirect()
            ->route('transactions.receipt', $transaction)
            ->with('success', 'Transaksi berhasil disimpan. Struk siap dicetak.');
    }

    public function receipt(Request $request, Transaction $transaction)
    {
        $this->authorizeTransactionAccess($request, $transaction);
        $transaction->load(['barber', 'user', 'details']);
        $shopSetting = ShopSetting::first();

        return view('transactions.receipt', compact('transaction', 'shopSetting'));
    }

    public function myTransactions(Request $request)
    {
        $user = $request->user()->load('barber');
        $barber = $user->barber;

        $transactions = Transaction::with('details')
            ->when($barber, fn ($q) => $q->where('barber_id', $barber->id), fn ($q) => $q->where('user_id', $user->id))
            ->latest('transacted_at')
            ->paginate(15);

        return view('transactions.my', compact('barber', 'transactions'));
    }

    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $barberId = $request->input('barber_id');
        $paymentMethod = $request->input('payment_method');
        $search = trim((string) $request->input('search'));

        $transactions = Transaction::with(['barber', 'user', 'details'])
            ->when($startDate, fn ($q) => $q->whereDate('transacted_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('transacted_at', '<=', $endDate))
            ->when($barberId, fn ($q) => $q->where('barber_id', (int) $barberId))
            ->when($paymentMethod, fn ($q) => $q->where('payment_method', $paymentMethod))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('transaction_code', 'like', "%{$search}%")
                        ->orWhere('customer_name_snapshot', 'like', "%{$search}%");
                });
            })
            ->latest('transacted_at')
            ->paginate(15)
            ->withQueryString();

        $barbers = Barber::orderBy('full_name')->get();

        return view('transactions.index', compact(
            'transactions',
            'barbers',
            'startDate',
            'endDate',
            'barberId',
            'paymentMethod',
            'search'
        ));
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $code = $transaction->transaction_code ?: ('#' . $transaction->id);
        $totalFormatted = number_format((float) $transaction->total, 0, ',', '.');
        $actorId = $request->user()?->id;

        DB::transaction(function () use ($transaction, $code, $totalFormatted, $actorId, $request) {
            TransactionDetail::where('transaction_id', $transaction->id)->delete();
            $transaction->delete();

            ActivityLog::record(
                'transaction.deleted',
                "Transaksi {$code} sebesar Rp {$totalFormatted} dihapus.",
                null,
                $actorId,
                $request->ip()
            );
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', "Transaksi {$code} berhasil dihapus.");
    }

    private function authorizeTransactionAccess(Request $request, Transaction $transaction): void
    {
        $user = $request->user()->load('role', 'barber');
        $role = $user->role?->name ?? 'kapster';

        if ($role === 'owner' || $role === 'admin') {
            return;
        }

        $ownsByBarber = $user->barber && (int) $transaction->barber_id === (int) $user->barber->id;
        $ownsByUser = (int) $transaction->user_id === (int) $user->id;

        if (! ($ownsByBarber || $ownsByUser)) {
            abort(403, 'Anda tidak berhak mengakses struk transaksi milik kapster lain.');
        }
    }
}