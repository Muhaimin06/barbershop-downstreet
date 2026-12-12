<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $periodType = $request->input('period', 'monthly'); // daily, weekly, monthly, custom
        $barberId = $request->filled('barber_id') ? (int) $request->input('barber_id') : null;

        [$startDate, $endDate] = $this->resolveDateRange($request, $periodType);

        $trxQuery = Transaction::query()
            ->where('status', 'completed')
            ->whereBetween('transacted_at', [$startDate, $endDate])
            ->when($barberId, fn ($q) => $q->where('barber_id', $barberId));

        $grossRevenue = (float) (clone $trxQuery)->sum('total');
        $totalDiscount = (float) (clone $trxQuery)->sum('discount');
        $totalTransactions = (clone $trxQuery)->count();

        $totalExpenses = $this->sumExpenses($startDate, $endDate);
        $netProfit = $grossRevenue - $totalExpenses;

        // Rekap per Kapster
        $barberBreakdown = Barber::query()
            ->leftJoin('transactions', function ($join) use ($startDate, $endDate) {
                $join->on('barbers.id', '=', 'transactions.barber_id')
                    ->where('transactions.status', '=', 'completed')
                    ->whereBetween('transactions.transacted_at', [$startDate, $endDate]);
            })
            ->when($barberId, fn ($q) => $q->where('barbers.id', $barberId))
            ->select(
                'barbers.id',
                'barbers.barber_code',
                'barbers.full_name',
                DB::raw('COUNT(transactions.id) as trx_count'),
                DB::raw('COALESCE(SUM(transactions.subtotal), 0) as subtotal_amount'),
                DB::raw('COALESCE(SUM(transactions.discount), 0) as discount_amount'),
                DB::raw('COALESCE(SUM(transactions.total), 0) as revenue_amount')
            )
            ->groupBy('barbers.id', 'barbers.barber_code', 'barbers.full_name')
            ->orderByDesc('revenue_amount')
            ->get();

        // Rekap per Layanan
        $serviceBreakdown = TransactionDetail::query()
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->where('transactions.status', 'completed')
            ->whereBetween('transactions.transacted_at', [$startDate, $endDate])
            ->when($barberId, fn ($q) => $q->where('transactions.barber_id', $barberId))
            ->select(
                'transaction_details.service_name_snapshot',
                DB::raw('SUM(transaction_details.quantity) as total_qty'),
                DB::raw('SUM(transaction_details.subtotal) as total_revenue')
            )
            ->groupBy('transaction_details.service_name_snapshot')
            ->orderByDesc('total_revenue')
            ->get();

        // Data Grafik Harian dalam rentang terpilih (maks 62 hari agar tetap ringan)
        $chartStart = $startDate->copy()->startOfDay();
        $chartEnd = $endDate->copy()->startOfDay();
        if ($chartStart->diffInDays($chartEnd) > 62) {
            $chartStart = $chartEnd->copy()->subDays(61);
        }

        $dailyTrx = (clone $trxQuery)
            ->select(
                DB::raw('DATE(transacted_at) as d'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as trx_count')
            )
            ->groupBy('d')
            ->get()
            ->keyBy('d');

        $dailyExp = $this->dailyExpensesMap($chartStart->copy()->startOfDay(), $chartEnd->copy()->endOfDay());

        $chartLabels = [];
        $revenueSeries = [];
        $expenseSeries = [];
        $profitSeries = [];

        foreach (CarbonPeriod::create($chartStart, $chartEnd) as $day) {
            $key = $day->format('Y-m-d');
            $rev = isset($dailyTrx[$key]) ? (float) $dailyTrx[$key]->revenue : 0.0;
            $exp = $barberId ? 0.0 : (float) ($dailyExp[$key] ?? 0.0);

            $chartLabels[] = $day->format('d M');
            $revenueSeries[] = $rev;
            $expenseSeries[] = $exp;
            $profitSeries[] = $rev - $exp;
        }

        $barbers = Barber::orderBy('full_name')->get();

        return view('reports.index', compact(
            'periodType',
            'startDate',
            'endDate',
            'barberId',
            'barbers',
            'grossRevenue',
            'totalDiscount',
            'totalTransactions',
            'totalExpenses',
            'netProfit',
            'barberBreakdown',
            'serviceBreakdown',
            'chartLabels',
            'revenueSeries',
            'expenseSeries',
            'profitSeries'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $periodType = $request->input('period', 'monthly');
        $barberId = $request->filled('barber_id') ? (int) $request->input('barber_id') : null;
        [$startDate, $endDate] = $this->resolveDateRange($request, $periodType);

        $transactions = Transaction::with(['barber', 'details'])
            ->where('status', 'completed')
            ->whereBetween('transacted_at', [$startDate, $endDate])
            ->when($barberId, fn ($q) => $q->where('barber_id', $barberId))
            ->orderBy('transacted_at')
            ->get();

        $fileName = 'laporan-keuangan-downstreet-' . $startDate->format('Ymd') . '-' . $endDate->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($transactions) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Excel dan WPS membaca encoding dengan tepat
            fwrite($handle, "\xEF\xBB\xBF");

            $delimiter = ';';

            fputcsv($handle, [
                'Kode Transaksi',
                'Tanggal & Waktu',
                'Kapster',
                'Pelanggan',
                'Layanan',
                'Metode Pembayaran',
                'Subtotal',
                'Diskon',
                'Total',
            ], $delimiter);

            foreach ($transactions as $trx) {
                fputcsv($handle, [
                    $trx->transaction_code,
                    optional($trx->transacted_at)->format('Y-m-d H:i:s'),
                    $trx->barber?->full_name ?? '-',
                    $trx->customer_display_name,
                    $trx->details->pluck('service_name_snapshot')->join(', '),
                    strtoupper((string) $trx->payment_method),
                    (int) round((float) $trx->subtotal),
                    (int) round((float) $trx->discount),
                    (int) round((float) $trx->total),
                ], $delimiter);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function resolveDateRange(Request $request, string $periodType): array
    {
        $now = Carbon::now();

        if ($periodType === 'daily') {
            return [$now->copy()->startOfDay(), $now->copy()->endOfDay()];
        }

        if ($periodType === 'weekly') {
            return [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay()];
        }

        if ($periodType === 'custom' && $request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->input('start_date'))->startOfDay();
            $end = Carbon::parse($request->input('end_date'))->endOfDay();
            if ($start->gt($end)) {
                [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
            }
            return [$start, $end];
        }

        // Default: bulanan (bulan berjalan)
        return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()];
    }

    private function sumExpenses(Carbon $startDate, Carbon $endDate): float
    {
        if (! Schema::hasTable('expenses')) {
            return 0.0;
        }

        $dateCol = Schema::hasColumn('expenses', 'expense_date') ? 'expense_date' : 'created_at';

        return (float) DB::table('expenses')
            ->whereBetween($dateCol, [$startDate->toDateString(), $endDate->toDateString()])
            ->sum('amount');
    }

    private function dailyExpensesMap(Carbon $startDate, Carbon $endDate): array
    {
        if (! Schema::hasTable('expenses')) {
            return [];
        }

        $dateCol = Schema::hasColumn('expenses', 'expense_date') ? 'expense_date' : 'created_at';

        return DB::table('expenses')
            ->select(DB::raw("DATE({$dateCol}) as d"), DB::raw('SUM(amount) as total_exp'))
            ->whereBetween($dateCol, [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('d')
            ->pluck('total_exp', 'd')
            ->toArray();
    }
}