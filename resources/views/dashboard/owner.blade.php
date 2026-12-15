
<x-app-layout title="Dashboard Owner" :breadcrumbs="[['label' => 'Dashboard']]">

    <div class="space-y-7">

        {{-- HERO SECTION --}}
        <section class="relative overflow-hidden rounded-2xl border border-[#65532D] bg-[#171612] p-6 sm:p-8">
            <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full border border-[#C5A45B]/10"></div>
            <div class="pointer-events-none absolute -right-8 -top-16 h-56 w-56 rounded-full border border-[#C5A45B]/15"></div>
            <div class="pointer-events-none absolute right-12 top-12 h-32 w-32 rounded-full bg-[#C5A45B]/5 blur-3xl"></div>

            <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <div class="mb-4 flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-[#D4AF37]"></span>
                        <span class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#D4AF37]">
                            Downstreet Management
                        </span>
                    </div>

                    <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                        Dashboard Overview
                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-neutral-400">
                        Selamat datang kembali, Owner. Pantau perkembangan,
                        performa, dan aktivitas bisnis Downstreet Barbershop.
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-3 rounded-xl border border-[#55482D] bg-[#211F19] p-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D4AF37]">
                        <i data-lucide="calendar-days" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-widest text-neutral-500">
                            Hari Ini
                        </p>
                        <p class="mt-1 text-sm font-bold text-white">
                            {{ now()->translatedFormat('l, d F Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </section>


        {{-- FILTER SECTION --}}
        <section class="overflow-hidden rounded-2xl border border-[#343434] bg-[#191919]">
            <div class="flex items-center gap-3 border-b border-[#343434] px-5 py-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D4AF37]">
                    <i data-lucide="sliders-horizontal" class="h-5 w-5"></i>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-white">Filter Dashboard</h3>
                    <p class="mt-0.5 text-[11px] text-neutral-500">
                        Sesuaikan data yang ingin ditampilkan
                    </p>
                </div>
            </div>

            <form method="GET" action="{{ route('dashboard') }}"
                  class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 xl:grid-cols-4">

                <div>
                    <label class="mb-2 block text-xs font-semibold text-neutral-400">
                        Dari Tanggal
                    </label>
                    <input
                        type="date"
                        name="start_date"
                        value="{{ $startDate->format('Y-m-d') }}"
                        class="w-full rounded-xl border border-[#414141] bg-[#242424] px-4 py-3 text-sm text-white outline-none transition focus:border-[#C5A45B] focus:ring-2 focus:ring-[#C5A45B]/10"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-neutral-400">
                        Sampai Tanggal
                    </label>
                    <input
                        type="date"
                        name="end_date"
                        value="{{ $endDate->format('Y-m-d') }}"
                        class="w-full rounded-xl border border-[#414141] bg-[#242424] px-4 py-3 text-sm text-white outline-none transition focus:border-[#C5A45B] focus:ring-2 focus:ring-[#C5A45B]/10"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-xs font-semibold text-neutral-400">
                        Filter Kapster
                    </label>
                    <select
                        name="barber_id"
                        class="w-full rounded-xl border border-[#414141] bg-[#242424] px-4 py-3 text-sm text-white outline-none transition focus:border-[#C5A45B] focus:ring-2 focus:ring-[#C5A45B]/10"
                    >
                        <option value="">Semua Kapster</option>
                        @foreach ($barbers as $b)
                            <option value="{{ $b->id }}" @selected($selectedBarberId === $b->id)>
                                {{ $b->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="flex min-h-[46px] flex-1 items-center justify-center gap-2 rounded-xl bg-[#C5A45B] px-4 py-3 text-xs font-extrabold text-[#171717] transition hover:bg-[#D9B96E] active:scale-[0.98]">
                        <i data-lucide="filter" class="h-4 w-4"></i>
                        Terapkan
                    </button>

                    <a href="{{ route('dashboard') }}"
                       class="flex min-h-[46px] items-center justify-center gap-2 rounded-xl border border-[#414141] px-4 py-3 text-xs font-semibold text-neutral-300 transition hover:border-[#C5A45B] hover:text-[#D4AF37]">
                        <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                        Reset
                    </a>
                </div>
            </form>
        </section>


        {{-- STATISTICS --}}
        <section>
            <div class="mb-4 flex items-end justify-between gap-3">
                <div>
                    <p class="mb-1 text-[10px] font-bold uppercase tracking-[0.25em] text-[#C5A45B]">
                        Business Insight
                    </p>
                    <h3 class="text-xl font-extrabold text-white">
                        Statistik Bisnis
                    </h3>
                </div>
                <span class="hidden text-xs text-neutral-500 sm:block">
                    Ringkasan performa bisnis
                </span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                {{-- Pendapatan Hari Ini --}}
                <div class="group relative overflow-hidden rounded-2xl border border-[#66542F] bg-[#211F18] p-5 transition duration-300 hover:-translate-y-1 hover:border-[#C5A45B]">
                    <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-[#C5A45B]/5 transition group-hover:bg-[#C5A45B]/10"></div>

                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold text-neutral-400">
                                Pendapatan Hari Ini
                            </p>
                            <p class="mt-5 text-2xl font-extrabold tracking-tight text-[#D9B96E]">
                                Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#806A3B] bg-[#C5A45B]/10 text-[#D9B96E]">
                            <i data-lucide="wallet" class="h-6 w-6"></i>
                        </div>
                    </div>

                    <div class="mt-5 flex items-center gap-2 border-t border-[#51452C] pt-4 text-[11px] text-neutral-500">
                        <i data-lucide="trending-up" class="h-4 w-4 text-[#D4AF37]"></i>
                        Total pemasukan hari ini
                    </div>
                </div>

                {{-- Transaksi Hari Ini --}}
                <div class="group rounded-2xl border border-[#343434] bg-[#191919] p-5 transition duration-300 hover:-translate-y-1 hover:border-[#806A3B]">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold text-neutral-400">
                                Transaksi Hari Ini
                            </p>
                            <p class="mt-5 text-3xl font-extrabold text-white">
                                {{ number_format($todayTransactions) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D9B96E]">
                            <i data-lucide="receipt" class="h-6 w-6"></i>
                        </div>
                    </div>

                    <div class="mt-5 border-t border-[#343434] pt-4 text-[11px] text-neutral-500">
                        Jumlah transaksi tercatat hari ini
                    </div>
                </div>

                {{-- Pelanggan Hari Ini --}}
                <div class="group rounded-2xl border border-[#343434] bg-[#191919] p-5 transition duration-300 hover:-translate-y-1 hover:border-[#806A3B]">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold text-neutral-400">
                                Pelanggan Hari Ini
                            </p>
                            <p class="mt-5 text-3xl font-extrabold text-white">
                                {{ number_format($todayCustomers) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D9B96E]">
                            <i data-lucide="users-round" class="h-6 w-6"></i>
                        </div>
                    </div>

                    <div class="mt-5 border-t border-[#343434] pt-4 text-[11px] text-neutral-500">
                        Pelanggan yang dilayani hari ini
                    </div>
                </div>

                {{-- Pendapatan Bulan Ini --}}
                <div class="group rounded-2xl border border-[#343434] bg-[#191919] p-5 transition duration-300 hover:-translate-y-1 hover:border-[#806A3B]">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold text-neutral-400">
                                Pendapatan Bulan Ini
                            </p>
                            <p class="mt-5 text-2xl font-extrabold text-white">
                                Rp {{ number_format($monthRevenue, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D9B96E]">
                            <i data-lucide="chart-no-axes-combined" class="h-6 w-6"></i>
                        </div>
                    </div>

                    <div class="mt-5 border-t border-[#343434] pt-4 text-[11px] text-neutral-500">
                        Akumulasi pendapatan bulan ini
                    </div>
                </div>

                {{-- Kapster Aktif --}}
                <div class="group rounded-2xl border border-[#343434] bg-[#191919] p-5 transition duration-300 hover:-translate-y-1 hover:border-[#806A3B]">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold text-neutral-400">
                                Kapster Aktif
                            </p>
                            <p class="mt-5 text-3xl font-extrabold text-white">
                                {{ number_format($activeBarbersCount) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D9B96E]">
                            <i data-lucide="scissors" class="h-6 w-6"></i>
                        </div>
                    </div>

                    <div class="mt-5 border-t border-[#343434] pt-4 text-[11px] text-neutral-500">
                        Jumlah kapster yang aktif
                    </div>
                </div>

                {{-- Total Transaksi --}}
                <div class="group rounded-2xl border border-[#343434] bg-[#191919] p-5 transition duration-300 hover:-translate-y-1 hover:border-[#806A3B]">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold text-neutral-400">
                                Total Transaksi Keseluruhan
                            </p>
                            <p class="mt-5 text-3xl font-extrabold text-white">
                                {{ number_format($allTimeTransactions) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D9B96E]">
                            <i data-lucide="clipboard-list" class="h-6 w-6"></i>
                        </div>
                    </div>

                    <div class="mt-5 border-t border-[#343434] pt-4 text-[11px] text-neutral-500">
                        Total transaksi yang tercatat
                    </div>
                </div>

            </div>
        </section>


        {{-- CHARTS --}}
        <section>
            <div class="mb-4">
                <p class="mb-1 text-[10px] font-bold uppercase tracking-[0.25em] text-[#C5A45B]">
                    Data Visualization
                </p>
                <h3 class="text-xl font-extrabold text-white">
                    Analisis Pendapatan
                </h3>
            </div>

            <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

                <div class="rounded-2xl border border-[#343434] bg-[#191919] p-5 sm:p-6">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <div>
                            <h4 class="text-sm font-bold text-white">
                                Pendapatan & Transaksi Harian
                            </h4>
                            <p class="mt-1 text-[11px] text-neutral-500">
                                Perbandingan pemasukan dan jumlah transaksi
                            </p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D9B96E]">
                            <i data-lucide="chart-column" class="h-5 w-5"></i>
                        </div>
                    </div>

                    <div class="relative h-[280px] w-full">
                        <canvas id="dailyChart"></canvas>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#343434] bg-[#191919] p-5 sm:p-6">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <div>
                            <h4 class="text-sm font-bold text-white">
                                Pendapatan Bulanan
                            </h4>
                            <p class="mt-1 text-[11px] text-neutral-500">
                                Perkembangan pendapatan selama 6 bulan
                            </p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D9B96E]">
                            <i data-lucide="chart-line" class="h-5 w-5"></i>
                        </div>
                    </div>

                    <div class="relative h-[280px] w-full">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>

            </div>
        </section>


        {{-- PERFORMANCE & POPULAR SERVICES --}}
        <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- Performa Kapster --}}
            <div class="overflow-hidden rounded-2xl border border-[#343434] bg-[#191919]">
                <div class="flex items-center gap-3 border-b border-[#343434] p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D9B96E]">
                        <i data-lucide="scissors" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white">Performa Setiap Kapster</h4>
                        <p class="mt-1 text-[11px] text-neutral-500">
                            Ringkasan kinerja kapster
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto p-5">
                    <table class="w-full min-w-[420px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-[#343434] text-neutral-500">
                                <th class="pb-3 font-semibold">Kapster</th>
                                <th class="pb-3 font-semibold">Transaksi</th>
                                <th class="pb-3 text-right font-semibold">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#303030]">
                            @forelse ($barberPerformance as $bp)
                                <tr class="transition hover:bg-white/[0.02]">
                                    <td class="py-4 font-semibold text-neutral-200">
                                        {{ $bp->full_name }}
                                    </td>
                                    <td class="py-4 text-neutral-400">
                                        {{ $bp->trx_count }}
                                    </td>
                                    <td class="py-4 text-right font-bold text-[#D9B96E]">
                                        Rp {{ number_format($bp->total_revenue, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-neutral-500">
                                        Belum ada data performa kapster.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>


            {{-- Layanan Populer --}}
            <div class="overflow-hidden rounded-2xl border border-[#343434] bg-[#191919]">
                <div class="flex items-center gap-3 border-b border-[#343434] p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D9B96E]">
                        <i data-lucide="star" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white">Layanan Paling Populer</h4>
                        <p class="mt-1 text-[11px] text-neutral-500">
                            Layanan berdasarkan data transaksi
                        </p>
                    </div>
                </div>

                <div class="space-y-3 p-5">
                    @forelse ($popularServices as $ps)
                        <div class="flex items-center justify-between gap-4 rounded-xl border border-[#343434] bg-[#222222] p-4 transition hover:border-[#806A3B]">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#C5A45B]/10 text-[#D9B96E]">
                                    <i data-lucide="scissors" class="h-5 w-5"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-neutral-200">
                                        {{ $ps->service_name_snapshot }}
                                    </p>
                                    <p class="mt-1 text-[10px] text-neutral-500">
                                        {{ $ps->total_qty }} kali digunakan
                                    </p>
                                </div>
                            </div>

                            <p class="shrink-0 text-right text-xs font-bold text-[#D9B96E]">
                                Rp {{ number_format($ps->total_revenue, 0, ',', '.') }}
                            </p>
                        </div>
                    @empty
                        <div class="py-10 text-center text-xs text-neutral-500">
                            Belum ada data transaksi pada periode ini.
                        </div>
                    @endforelse
                </div>
            </div>

        </section>


        {{-- RECENT TRANSACTIONS & ACTIVITIES --}}
        <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- Transaksi Terbaru --}}
            <div class="overflow-hidden rounded-2xl border border-[#343434] bg-[#191919]">
                <div class="flex items-center gap-3 border-b border-[#343434] p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D9B96E]">
                        <i data-lucide="receipt-text" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white">Transaksi Terbaru</h4>
                        <p class="mt-1 text-[11px] text-neutral-500">
                            Catatan transaksi terakhir
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto p-5">
                    <table class="w-full min-w-[480px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-[#343434] text-neutral-500">
                                <th class="pb-3 font-semibold">Kode</th>
                                <th class="pb-3 font-semibold">Kapster</th>
                                <th class="pb-3 font-semibold">Pelanggan</th>
                                <th class="pb-3 text-right font-semibold">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#303030]">
                            @forelse ($recentTransactions as $rt)
                                <tr class="transition hover:bg-white/[0.02]">
                                    <td class="py-4 font-semibold text-neutral-200">
                                        {{ $rt->transaction_code }}
                                    </td>
                                    <td class="py-4 text-neutral-400">
                                        {{ $rt->barber?->full_name ?? '-' }}
                                    </td>
                                    <td class="py-4 text-neutral-400">
                                        {{ $rt->customer_display_name }}
                                    </td>
                                    <td class="py-4 text-right font-bold text-[#D9B96E]">
                                        Rp {{ number_format($rt->total, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-neutral-500">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>


            {{-- Aktivitas Terbaru --}}
            <div class="overflow-hidden rounded-2xl border border-[#343434] bg-[#191919]">
                <div class="flex items-center gap-3 border-b border-[#343434] p-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C5A45B]/10 text-[#D9B96E]">
                        <i data-lucide="activity" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white">Aktivitas Terbaru</h4>
                        <p class="mt-1 text-[11px] text-neutral-500">
                            Riwayat aktivitas sistem
                        </p>
                    </div>
                </div>

                <ul class="divide-y divide-[#303030] px-5">
                    @forelse ($recentActivities as $act)
                        <li class="flex items-start justify-between gap-4 py-4">
                            <div class="flex min-w-0 gap-3">
                                <div class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#C5A45B]/10 text-[#D9B96E]">
                                    <i data-lucide="history" class="h-4 w-4"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-medium leading-5 text-neutral-200">
                                        {{ $act->description }}
                                    </p>
                                    <span class="mt-1 block text-[10px] text-neutral-500">
                                        {{ $act->user?->name ?? 'Sistem' }}
                                    </span>
                                </div>
                            </div>

                            <span class="shrink-0 pt-1 text-[10px] text-neutral-500">
                                {{ $act->created_at?->diffForHumans() }}
                            </span>
                        </li>
                    @empty
                        <li class="py-8 text-center text-xs text-neutral-500">
                            Belum ada aktivitas tercatat.
                        </li>
                    @endforelse
                </ul>
            </div>

        </section>

    </div>


    {{-- CHART.JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Chart) return;

            const gold = '#C5A45B';
            const muted = '#929292';
            const gridColor = 'rgba(255,255,255,0.07)';

            Chart.defaults.color = muted;
            Chart.defaults.font.family = 'inherit';

            const dailyCtx = document.getElementById('dailyChart');

            if (dailyCtx) {
                new Chart(dailyCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [
                            {
                                label: 'Pendapatan (Rp)',
                                data: @json($dailyRevenueSeries),
                                backgroundColor: gold,
                                borderRadius: 6,
                                maxBarThickness: 32,
                                yAxisID: 'y',
                            },
                            {
                                label: 'Jumlah Transaksi',
                                data: @json($dailyCountSeries),
                                borderColor: '#EEEEEE',
                                backgroundColor: '#EEEEEE',
                                pointBackgroundColor: gold,
                                pointBorderColor: '#EEEEEE',
                                pointRadius: 3,
                                pointHoverRadius: 5,
                                type: 'line',
                                tension: 0.35,
                                yAxisID: 'y1',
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
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 8,
                                    padding: 20,
                                },
                            },
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                border: { display: false },
                            },
                            y: {
                                beginAtZero: true,
                                position: 'left',
                                grid: { color: gridColor },
                                border: { display: false },
                            },
                            y1: {
                                beginAtZero: true,
                                position: 'right',
                                grid: { drawOnChartArea: false },
                                border: { display: false },
                            },
                        },
                    },
                });
            }

            const monthlyCtx = document.getElementById('monthlyChart');

            if (monthlyCtx) {
                new Chart(monthlyCtx, {
                    type: 'line',
                    data: {
                        labels: @json($monthlyLabels),
                        datasets: [{
                            label: 'Pendapatan Bulanan (Rp)',
                            data: @json($monthlyRevenueSeries),
                            borderColor: gold,
                            backgroundColor: 'rgba(197,164,91,0.12)',
                            pointBackgroundColor: gold,
                            pointBorderColor: '#191919',
                            pointBorderWidth: 3,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            fill: true,
                            tension: 0.4,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 8,
                                    padding: 20,
                                },
                            },
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                border: { display: false },
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: gridColor },
                                border: { display: false },
                            },
                        },
                    },
                });
            }
        });
    </script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.querySelector('.ds-floating-stars');

    if (!container) return;

    // Mencegah partikel dibuat berulang
    if (container.children.length > 0) return;

    const totalDots = 45;

    for (let i = 0; i < totalDots; i++) {
        const dot = document.createElement('span');

        dot.style.left = Math.random() * 100 + '%';
        dot.style.top = Math.random() * 100 + '%';

        dot.style.setProperty(
            '--dot-size',
            (Math.random() * 2.5 + 1.5) + 'px'
        );

        dot.style.setProperty(
            '--duration',
            (Math.random() * 9 + 9) + 's'
        );

        dot.style.setProperty(
            '--delay',
            (Math.random() * -15) + 's'
        );

        container.appendChild(dot);
    }
});
</script>
</x-app-layout>
