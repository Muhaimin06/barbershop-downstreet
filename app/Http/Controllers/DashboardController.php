<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barber;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load('role', 'barber');
        $role = $user->role?->name ?? 'owner';

        if ($role === 'kapster') {
            return $this->kapsterDashboard($user->barber);
        }

        return $this->ownerDashboard($request);
    }

    private function kapsterDashboard(?Barber $barber)
    {
        if (! $barber) {
            return view('dashboard.kapster', [
                'barber' => null,
                'todayTransactionsCount' => 0,
                'todayCustomersCount' => 0,
                'todayRevenue' => 0,
                'recentTransactions' => collect(),
                'topServices' => collect(),
            ]);
        }

        $todayStart = Carbon::today();
        $todayEnd = Carbon::now()->endOfDay();

        $todayQuery = Transaction::query()
            ->where('barber_id', $barber->id)
            ->where('status', 'completed')
            ->whereBetween('transacted_at', [$todayStart, $todayEnd]);

        $todayTransactionsCount = (clone $todayQuery)->count();
        $todayCustomersCount = (clone $todayQuery)->count();
        $todayRevenue = (float) (clone $todayQuery)->sum('total');

        $recentTransactions = Transaction::with('details')
            ->where('barber_id', $barber->id)
            ->latest('transacted_at')
            ->take(8)
            ->get();

        $topServices = TransactionDetail::query()
            ->select('service_name_snapshot', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_amount'))
            ->whereHas('transaction', function ($q) use ($barber) {
                $q->where('barber_id', $barber->id)
                    ->where('status', 'completed');
            })
            ->groupBy('service_name_snapshot')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return view('dashboard.kapster', compact(
            'barber',
            'todayTransactionsCount',
            'todayCustomersCount',
            'todayRevenue',
            'recentTransactions',
            'topServices'
        ));
    }

    private function ownerDashboard(Request $request)
    {
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->subDays(6)->startOfDay();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now()->endOfDay();

        $selectedBarberId = $request->filled('barber_id') ? (int) $request->input('barber_id') : null;

        $baseCompleted = Transaction::query()->where('status', 'completed');
        if ($selectedBarberId) {
            $baseCompleted->where('barber_id', $selectedBarberId);
        }

        $todayStart = Carbon::today();
        $todayEnd = Carbon::now()->endOfDay();
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        $todayRevenue = (float) (clone $baseCompleted)->whereBetween('transacted_at', [$todayStart, $todayEnd])->sum('total');
        $todayTransactions = (clone $baseCompleted)->whereBetween('transacted_at', [$todayStart, $todayEnd])->count();
        $todayCustomers = $todayTransactions;
        $monthRevenue = (float) (clone $baseCompleted)->whereBetween('transacted_at', [$monthStart, $monthEnd])->sum('total');
        $activeBarbersCount = Barber::where('is_active', true)->count();
        $allTimeTransactions = (clone $baseCompleted)->count();

        // Grafik Pendapatan & Transaksi Harian sesuai rentang filter
        $period = CarbonPeriod::create($startDate->copy()->startOfDay(), $endDate->copy()->startOfDay());
        $dailyRows = (clone $baseCompleted)
            ->select(
                DB::raw('DATE(transacted_at) as trx_date'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as trx_count')
            )
            ->whereBetween('transacted_at', [$startDate, $endDate])
            ->groupBy('trx_date')
            ->get()
            ->keyBy('trx_date');

        $chartLabels = [];
        $dailyRevenueSeries = [];
        $dailyCountSeries = [];

        foreach ($period as $date) {
            $key = $date->format('Y-m-d');
            $row = $dailyRows->get($key);
            $chartLabels[] = $date->format('d M');
            $dailyRevenueSeries[] = $row ? (float) $row->revenue : 0;
            $dailyCountSeries[] = $row ? (int) $row->trx_count : 0;
        }

        // Grafik Mingguan & Bulanan (6 bulan terakhir)
        $monthlyRows = (clone $baseCompleted)
            ->select(
                DB::raw("DATE_FORMAT(transacted_at, '%Y-%m') as ym"),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as trx_count')
            )
            ->where('transacted_at', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('ym')
            ->orderBy('ym')
            ->get()
            ->keyBy('ym');

        $monthlyLabels = [];
        $monthlyRevenueSeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $ymKey = $m->format('Y-m');
            $monthlyLabels[] = $m->format('M Y');
            $monthlyRevenueSeries[] = isset($monthlyRows[$ymKey]) ? (float) $monthlyRows[$ymKey]->revenue : 0;
        }

        // Performa setiap kapster
        $barberPerformance = Barber::query()
            ->leftJoin('transactions', function ($join) use ($startDate, $endDate) {
                $join->on('barbers.id', '=', 'transactions.barber_id')
                    ->where('transactions.status', '=', 'completed')
                    ->whereBetween('transactions.transacted_at', [$startDate, $endDate]);
            })
            ->select(
                'barbers.id',
                'barbers.full_name',
                'barbers.is_active',
                DB::raw('COUNT(transactions.id) as trx_count'),
                DB::raw('COALESCE(SUM(transactions.total), 0) as total_revenue')
            )
            ->groupBy('barbers.id', 'barbers.full_name', 'barbers.is_active')
            ->orderByDesc('total_revenue')
            ->get();

        // Layanan paling populer
        $popularServices = TransactionDetail::query()
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->where('transactions.status', 'completed')
            ->when($selectedBarberId, fn ($q) => $q->where('transactions.barber_id', $selectedBarberId))
            ->whereBetween('transactions.transacted_at', [$startDate, $endDate])
            ->select(
                'transaction_details.service_name_snapshot',
                DB::raw('SUM(transaction_details.quantity) as total_qty'),
                DB::raw('SUM(transaction_details.subtotal) as total_revenue')
            )
            ->groupBy('transaction_details.service_name_snapshot')
            ->orderByDesc('total_qty')
            ->take(6)
            ->get();

        $recentTransactions = Transaction::with(['barber', 'details'])
            ->when($selectedBarberId, fn ($q) => $q->where('barber_id', $selectedBarberId))
            ->latest('transacted_at')
            ->take(8)
            ->get();

        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(8)
            ->get();

        $barbers = Barber::orderBy('full_name')->get();

        return view('dashboard.owner', compact(
            'startDate',
            'endDate',
            'selectedBarberId',
            'todayRevenue',
            'todayTransactions',
            'todayCustomers',
            'monthRevenue',
            'activeBarbersCount',
            'allTimeTransactions',
            'chartLabels',
            'dailyRevenueSeries',
            'dailyCountSeries',
            'monthlyLabels',
            'monthlyRevenueSeries',
            'barberPerformance',
            'popularServices',
            'recentTransactions',
            'recentActivities',
            'barbers'
        ));
    }
}