<x-app-layout title="Dashboard Owner" :breadcrumbs="[['label' => 'Dashboard']]">
    <div class="space-y-6">
        {{-- Filter Tanggal & Kapster --}}
        <form method="GET" action="{{ route('dashboard') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 rounded-2xl border border-neutral-200 bg-white p-4 shadow-xs">
            <div>
                <label class="block text-[11px] font-semibold text-[#777777] mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="w-full rounded-xl border border-neutral-200 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#777777] mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="w-full rounded-xl border border-neutral-200 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#777777] mb-1">Filter Kapster</label>
                <select name="barber_id" class="w-full rounded-xl border border-neutral-200 px-3 py-2 text-xs">
                    <option value="">Semua Kapster</option>
                    @foreach ($barbers as $b)
                        <option value="{{ $b->id }}" @selected($selectedBarberId === $b->id)>{{ $b->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-[#171717] px-4 py-2 text-xs font-bold text-[#D4AF37] hover:bg-[#1E1E1E] transition">
                    Terapkan Filter
                </button>
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-neutral-200 px-3 py-2 text-xs font-semibold text-[#777777] hover:bg-[#F5F5F5]">
                    Reset
                </a>
            </div>
        </form>

        {{-- 6 Kartu Statistik --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <span class="text-xs font-semibold text-[#777777]">Total Pendapatan Hari Ini</span>
                <p class="mt-2 text-2xl font-extrabold text-[#D4AF37]">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <span class="text-xs font-semibold text-[#777777]">Total Transaksi Hari Ini</span>
                <p class="mt-2 text-2xl font-extrabold text-[#111111]">{{ number_format($todayTransactions) }}</p>
            </div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <span class="text-xs font-semibold text-[#777777]">Jumlah Pelanggan Hari Ini</span>
                <p class="mt-2 text-2xl font-extrabold text-[#111111]">{{ number_format($todayCustomers) }}</p>
            </div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <span class="text-xs font-semibold text-[#777777]">Total Pendapatan Bulan Ini</span>
                <p class="mt-2 text-2xl font-extrabold text-[#111111]">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <span class="text-xs font-semibold text-[#777777]">Jumlah Kapster Aktif</span>
                <p class="mt-2 text-2xl font-extrabold text-[#111111]">{{ number_format($activeBarbersCount) }}</p>
            </div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <span class="text-xs font-semibold text-[#777777]">Total Transaksi Keseluruhan</span>
                <p class="mt-2 text-2xl font-extrabold text-[#111111]">{{ number_format($allTimeTransactions) }}</p>
            </div>
        </div>

        {{-- Grafik Pendapatan Harian, Bulanan & Performa Kapster --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <h3 class="text-sm font-bold text-[#111111] mb-3">Grafik Pendapatan & Transaksi Harian</h3>
                <canvas id="dailyChart" height="140"></canvas>
            </div>
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <h3 class="text-sm font-bold text-[#111111] mb-3">Grafik Pendapatan Bulanan (6 Bulan)</h3>
                <canvas id="monthlyChart" height="140"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Performa Setiap Kapster --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <h3 class="text-sm font-bold text-[#111111] mb-4">Performa Setiap Kapster</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-neutral-200 text-[#777777]">
                                <th class="py-2">Kapster</th>
                                <th class="py-2">Transaksi</th>
                                <th class="py-2 text-right">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100">
                            @foreach ($barberPerformance as $bp)
                                <tr>
                                    <td class="py-2.5 font-semibold text-[#111111]">{{ $bp->full_name }}</td>
                                    <td class="py-2.5">{{ $bp->trx_count }}</td>
                                    <td class="py-2.5 text-right font-bold text-[#222222]">Rp {{ number_format($bp->total_revenue, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Layanan Paling Populer --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <h3 class="text-sm font-bold text-[#111111] mb-4">Layanan Paling Populer</h3>
                <ul class="space-y-2.5">
                    @forelse ($popularServices as $ps)
                        <li class="flex items-center justify-between rounded-xl bg-[#F5F5F5] px-3.5 py-2.5 text-xs">
                            <span class="font-semibold text-[#222222]">{{ $ps->service_name_snapshot }}</span>
                            <span class="font-bold text-[#111111]">{{ $ps->total_qty }}x • Rp {{ number_format($ps->total_revenue, 0, ',', '.') }}</span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-xs text-[#777777]">Belum ada data transaksi pada periode ini.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Transaksi Terbaru & Aktivitas Terbaru --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <h3 class="text-sm font-bold text-[#111111] mb-4">Transaksi Terbaru</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-neutral-200 text-[#777777]">
                                <th class="py-2">Kode</th>
                                <th class="py-2">Kapster</th>
                                <th class="py-2">Pelanggan</th>
                                <th class="py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100">
                            @forelse ($recentTransactions as $rt)
                                <tr>
                                    <td class="py-2 font-semibold">{{ $rt->transaction_code }}</td>
                                    <td class="py-2">{{ $rt->barber?->full_name ?? '-' }}</td>
                                    <td class="py-2">{{ $rt->customer_display_name }}</td>
                                    <td class="py-2 text-right font-bold">Rp {{ number_format($rt->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-[#777777]">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-xs">
                <h3 class="text-sm font-bold text-[#111111] mb-4">Aktivitas Terbaru</h3>
                <ul class="divide-y divide-neutral-100 text-xs">
                    @forelse ($recentActivities as $act)
                        <li class="py-2.5 flex items-start justify-between gap-3">
                            <div>
                                <p class="font-medium text-[#222222]">{{ $act->description }}</p>
                                <span class="text-[11px] text-[#777777]">{{ $act->user?->name ?? 'Sistem' }}</span>
                            </div>
                            <span class="text-[11px] text-[#777777] shrink-0">{{ $act->created_at?->diffForHumans() }}</span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-[#777777]">Belum ada aktivitas tercatat.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Chart) return;

            const dailyCtx = document.getElementById('dailyChart');
            if (dailyCtx) {
                new window.Chart(dailyCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [
                            {
                                label: 'Pendapatan (Rp)',
                                data: @json($dailyRevenueSeries),
                                backgroundColor: '#D4AF37',
                                borderRadius: 6,
                                yAxisID: 'y',
                            },
                            {
                                label: 'Jumlah Transaksi',
                                data: @json($dailyCountSeries),
                                borderColor: '#171717',
                                backgroundColor: '#171717',
                                type: 'line',
                                tension: 0.3,
                                yAxisID: 'y1',
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: true, position: 'left' },
                            y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } },
                        },
                    },
                });
            }

            const monthlyCtx = document.getElementById('monthlyChart');
            if (monthlyCtx) {
                new window.Chart(monthlyCtx, {
                    type: 'line',
                    data: {
                        labels: @json($monthlyLabels),
                        datasets: [{
                            label: 'Pendapatan Bulanan (Rp)',
                            data: @json($monthlyRevenueSeries),
                            borderColor: '#D4AF37',
                            backgroundColor: 'rgba(212, 175, 55, 0.15)',
                            fill: true,
                            tension: 0.35,
                        }],
                    },
                    options: {
                        responsive: true,
                        scales: { y: { beginAtZero: true } },
                    },
                });
            }
        });
    </script>
</x-app-layout>