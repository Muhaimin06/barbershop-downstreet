<x-app-layout title="Laporan Keuangan" :breadcrumbs="[['label' => 'Manajemen'], ['label' => 'Laporan Keuangan']]">
    <div class="space-y-6">
        {{-- Filter Periode & Kapster --}}
        <form method="GET" action="{{ route('reports.index') }}" class="rounded-2xl border border-neutral-200/90 bg-white p-4 sm:p-5 shadow-xs text-xs no-print">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-12 gap-3.5 items-end">
                <div class="xl:col-span-3 min-w-0">
                    <label for="reportPeriodSelect" class="block font-semibold text-[#777777] mb-1.5">Periode</label>
                    <select
                        id="reportPeriodSelect"
                        name="period"
                        class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2.5 text-xs font-medium text-[#222222] focus:border-[#D4AF37] focus:outline-none"
                    >
                        <option value="daily" @selected($periodType === 'daily')>Harian (Hari Ini)</option>
                        <option value="weekly" @selected($periodType === 'weekly')>Mingguan (7 Hari Terakhir)</option>
                        <option value="monthly" @selected($periodType === 'monthly')>Bulanan (Bulan Ini)</option>
                        <option value="custom" @selected($periodType === 'custom')>Rentang Tanggal Kustom</option>
                    </select>
                </div>

                <div class="xl:col-span-2 min-w-0">
                    <label for="reportStartDate" class="block font-semibold text-[#777777] mb-1.5">Dari Tanggal</label>
                    <input
                        id="reportStartDate"
                        type="date"
                        name="start_date"
                        value="{{ $startDate->format('Y-m-d') }}"
                        class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs text-[#222222] focus:border-[#D4AF37] focus:outline-none"
                    >
                </div>

                <div class="xl:col-span-2 min-w-0">
                    <label for="reportEndDate" class="block font-semibold text-[#777777] mb-1.5">Sampai Tanggal</label>
                    <input
                        id="reportEndDate"
                        type="date"
                        name="end_date"
                        value="{{ $endDate->format('Y-m-d') }}"
                        class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2 text-xs text-[#222222] focus:border-[#D4AF37] focus:outline-none"
                    >
                </div>

                <div class="xl:col-span-2 min-w-0">
                    <label for="reportBarberSelect" class="block font-semibold text-[#777777] mb-1.5">Kapster</label>
                    <select
                        id="reportBarberSelect"
                        name="barber_id"
                        class="w-full rounded-xl border border-neutral-200 bg-white px-3 py-2.5 text-xs font-medium text-[#222222] focus:border-[#D4AF37] focus:outline-none"
                    >
                        <option value="">Semua Kapster</option>
                        @foreach ($barbers as $b)
                            <option value="{{ $b->id }}" @selected($barberId === $b->id)>{{ $b->full_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2 xl:col-span-3 flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0">
                    <button
                        type="submit"
                        class="flex-1 inline-flex items-center justify-center rounded-xl bg-[#171717] px-3.5 py-2.5 text-xs font-bold text-[#D4AF37] hover:bg-[#242424] transition whitespace-nowrap"
                    >
                        Terapkan
                    </button>
                    <a
                        href="{{ route('reports.export', request()->query()) }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-neutral-200 bg-[#FAFAFA] px-3 py-2.5 text-xs font-semibold text-[#222222] hover:border-[#D4AF37] hover:bg-white transition whitespace-nowrap"
                        title="Ekspor CSV"
                    >
                        <i data-lucide="download" class="h-3.5 w-3.5 shrink-0"></i>
                        <span>CSV</span>
                    </a>
                    <button
                        type="button"
                        onclick="window.print()"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#D4AF37] px-3.5 py-2.5 text-xs font-extrabold text-[#111111] hover:bg-[#C09B27] transition whitespace-nowrap"
                        title="Cetak Laporan"
                    >
                        <i data-lucide="printer" class="h-3.5 w-3.5 shrink-0"></i>
                        <span>Cetak</span>
                    </button>
                </div>
            </div>
        </form>

        {{-- Ringkasan Periode Aktif --}}
        <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-neutral-100 pb-4 mb-5">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#171717] px-3 py-1 text-[10px] font-bold tracking-wider text-[#D4AF37]">
                        DOWNSTREET BARBERSHOP • ENDE
                    </span>
                    <h2 class="mt-2 text-base font-bold text-[#111111]">Ringkasan Keuangan</h2>
                </div>
                <p class="text-xs text-[#777777]">
                    Periode: <strong class="text-[#222222]">{{ $startDate->format('d M Y') }}</strong> – <strong class="text-[#222222]">{{ $endDate->format('d M Y') }}</strong>
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="rounded-xl border border-neutral-200/80 bg-[#FAFAFA] p-4 flex flex-col justify-between">
                    <span class="text-xs font-semibold text-[#777777]">Pendapatan Kotor</span>
                    <p class="mt-2 text-xl font-extrabold tracking-tight text-[#D4AF37]">Rp {{ number_format($grossRevenue, 0, ',', '.') }}</p>
                    <span class="mt-1.5 text-[11px] text-[#777777]">{{ number_format($totalTransactions) }} transaksi selesai</span>
                </div>

                <div class="rounded-xl border border-neutral-200/80 bg-[#FAFAFA] p-4 flex flex-col justify-between">
                    <span class="text-xs font-semibold text-[#777777]">Total Pengeluaran</span>
                    <p class="mt-2 text-xl font-extrabold tracking-tight text-red-600">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</p>
                    <span class="mt-1.5 text-[11px] text-[#777777]">Diskon diberikan: Rp {{ number_format($totalDiscount, 0, ',', '.') }}</span>
                </div>

                <div class="rounded-xl border border-neutral-200/80 bg-[#FAFAFA] p-4 flex flex-col justify-between">
                    <span class="text-xs font-semibold text-[#777777]">Laba Bersih</span>
                    <p class="mt-2 text-xl font-extrabold tracking-tight {{ $netProfit >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                        Rp {{ number_format($netProfit, 0, ',', '.') }}
                    </p>
                    <span class="mt-1.5 text-[11px] text-[#777777]">Pendapatan kotor dikurangi pengeluaran</span>
                </div>

                <div class="rounded-xl border border-neutral-200/80 bg-[#FAFAFA] p-4 flex flex-col justify-between">
                    <span class="text-xs font-semibold text-[#777777]">Rata-rata per Transaksi</span>
                    @php($avgTrx = $totalTransactions > 0 ? $grossRevenue / $totalTransactions : 0)
                    <p class="mt-2 text-xl font-extrabold tracking-tight text-[#111111]">Rp {{ number_format($avgTrx, 0, ',', '.') }}</p>
                    <span class="mt-1.5 text-[11px] text-[#777777]">Berdasarkan periode terpilih</span>
                </div>
            </div>
        </div>

        {{-- Grafik Tren Keuangan --}}
        <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-4">
                <h3 class="text-sm font-bold text-[#111111]">Grafik Pendapatan, Pengeluaran & Laba Bersih Harian</h3>
                <span class="text-[11px] text-[#777777]">Dalam Rupiah (Rp)</span>
            </div>
            <div class="relative h-72 sm:h-80 w-full">
                <canvas id="reportFinanceChart"></canvas>
            </div>
        </div>

        {{-- Tabel Rincian per Kapster & per Layanan --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 sm:p-6 shadow-xs">
                <h3 class="text-sm font-bold text-[#111111] mb-4">Rincian Pendapatan per Kapster</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-neutral-200 text-[#777777]">
                                <th class="py-2.5 pr-3 font-semibold">Kapster</th>
                                <th class="py-2.5 px-3 font-semibold text-center">Transaksi</th>
                                <th class="py-2.5 px-3 font-semibold text-right">Diskon</th>
                                <th class="py-2.5 pl-3 font-semibold text-right">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100">
                            @foreach ($barberBreakdown as $row)
                                <tr class="hover:bg-[#FAFAFA] transition">
                                    <td class="py-2.5 pr-3 font-semibold text-[#111111] whitespace-nowrap">
                                        {{ $row->full_name }} <span class="text-[11px] font-normal text-[#777777]">({{ $row->barber_code }})</span>
                                    </td>
                                    <td class="py-2.5 px-3 text-center text-[#222222]">{{ $row->trx_count }}</td>
                                    <td class="py-2.5 px-3 text-right text-[#777777] whitespace-nowrap">Rp {{ number_format((float) $row->discount_amount, 0, ',', '.') }}</td>
                                    <td class="py-2.5 pl-3 text-right font-bold text-[#D4AF37] whitespace-nowrap">Rp {{ number_format((float) $row->revenue_amount, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl border border-neutral-200/90 bg-white p-5 sm:p-6 shadow-xs">
                <h3 class="text-sm font-bold text-[#111111] mb-4">Rincian Pendapatan per Layanan</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-neutral-200 text-[#777777]">
                                <th class="py-2.5 pr-3 font-semibold">Layanan</th>
                                <th class="py-2.5 px-3 font-semibold text-center">Jumlah</th>
                                <th class="py-2.5 pl-3 font-semibold text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100">
                            @forelse ($serviceBreakdown as $svc)
                                <tr class="hover:bg-[#FAFAFA] transition">
                                    <td class="py-2.5 pr-3 font-semibold text-[#111111]">{{ $svc->service_name_snapshot }}</td>
                                    <td class="py-2.5 px-3 text-center text-[#222222] whitespace-nowrap">{{ $svc->total_qty }}x</td>
                                    <td class="py-2.5 pl-3 text-right font-bold text-[#222222] whitespace-nowrap">Rp {{ number_format((float) $svc->total_revenue, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-6 text-center text-[#777777]">Belum ada data layanan pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('reportFinanceChart');
            if (!ctx || !window.Chart) return;

            new window.Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Pendapatan Kotor (Rp)',
                            data: @json($revenueSeries),
                            backgroundColor: '#D4AF37',
                            borderRadius: 5,
                            maxBarThickness: 22,
                        },
                        {
                            label: 'Pengeluaran (Rp)',
                            data: @json($expenseSeries),
                            backgroundColor: '#EF4444',
                            borderRadius: 5,
                            maxBarThickness: 22,
                        },
                        {
                            label: 'Laba Bersih (Rp)',
                            data: @json($profitSeries),
                            type: 'line',
                            borderColor: '#171717',
                            backgroundColor: '#171717',
                            borderWidth: 2,
                            pointRadius: 2.5,
                            pointHoverRadius: 5,
                            tension: 0.3,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                boxWidth: 12,
                                padding: 14,
                                font: { size: 11 },
                            },
                        },
                        tooltip: {
                            callbacks: {
                                label: (context) => {
                                    const val = Number(context.parsed.y || 0);
                                    return `${context.dataset.label}: Rp ${val.toLocaleString('id-ID')}`;
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            ticks: {
                                maxRotation: 45,
                                minRotation: 0,
                                autoSkip: true,
                                maxTicksLimit: 16,
                                font: { size: 10 },
                            },
                            grid: { display: false },
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                font: { size: 11 },
                                callback: (value) => 'Rp ' + Number(value).toLocaleString('id-ID'),
                            },
                        },
                    },
                },
            });
        });
    </script>
</x-app-layout>