<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExpenseController extends Controller
{
    private const CATEGORIES = [
        'Operasional',
        'Produk & Alat',
        'Sewa & Utilitas',
        'Gaji & Komisi',
        'Lainnya',
    ];

    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $category = $request->input('category');
        $search = trim((string) $request->input('search'));

        $filteredQuery = Expense::query()
            ->when($startDate, fn ($q) => $q->whereDate('expense_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('expense_date', '<=', $endDate))
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('expense_code', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%");
                });
            });

        $totalFilteredAmount = (float) (clone $filteredQuery)->sum('amount');
        $todayExpenseAmount = (float) Expense::whereDate('expense_date', Carbon::today())->sum('amount');
        $monthExpenseAmount = (float) Expense::whereBetween('expense_date', [
            Carbon::now()->startOfMonth()->toDateString(),
            Carbon::now()->endOfMonth()->toDateString(),
        ])->sum('amount');

        $expenses = (clone $filteredQuery)
            ->with('user')
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $categories = self::CATEGORIES;

        return view('expenses.index', compact(
            'expenses',
            'categories',
            'startDate',
            'endDate',
            'category',
            'search',
            'totalFilteredAmount',
            'todayExpenseAmount',
            'monthExpenseAmount'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:1'],
            'expense_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,qris,transfer'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $expense = Expense::create([
            'expense_code' => 'EXP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'category' => $data['category'],
            'title' => $data['title'],
            'amount' => $data['amount'],
            'expense_date' => $data['expense_date'],
            'payment_method' => $data['payment_method'],
            'user_id' => $request->user()?->id,
            'notes' => $data['notes'] ?? null,
        ]);

        ActivityLog::record(
            'expense.created',
            "Mencatat pengeluaran {$expense->title} ({$expense->expense_code}) sebesar Rp " . number_format((float) $expense->amount, 0, ',', '.') . '.',
            $expense
        );

        return back()->with('success', 'Data pengeluaran berhasil ditambahkan.');
    }

    public function update(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'category' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:1'],
            'expense_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,qris,transfer'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $expense->update([
            'category' => $data['category'],
            'title' => $data['title'],
            'amount' => $data['amount'],
            'expense_date' => $data['expense_date'],
            'payment_method' => $data['payment_method'],
            'notes' => $data['notes'] ?? null,
        ]);

        ActivityLog::record(
            'expense.updated',
            "Memperbarui pengeluaran {$expense->title} ({$expense->expense_code}).",
            $expense
        );

        return back()->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    public function destroy(Expense $expense)
    {
        $label = "{$expense->title} ({$expense->expense_code})";
        $expense->delete();

        ActivityLog::record('expense.deleted', "Menghapus pengeluaran {$label}.");

        return back()->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}