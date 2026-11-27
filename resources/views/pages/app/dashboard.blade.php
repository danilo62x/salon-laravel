<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="dashboardPage()">
        <x-app.page-header title="dashboard.title" subtitle="dashboard.subtitle">
            <x-slot:action>
                <a href="{{ route('app.agenda') }}" class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="calendar" :size="18" />
                    <span x-text="$t('appNav.agenda')"></span>
                </a>
            </x-slot:action>
        </x-app.page-header>

        {{-- KPIs --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-sl.kpi-card labelKey="dashboard.kpis.appointments" value="$number(metrics.todayAppointments)" icon="calendar" tone="brand" />
            <x-sl.kpi-card labelKey="dashboard.kpis.revenue" value="$currency(metrics.revenue)" icon="banknote" tone="success" />
            <x-sl.kpi-card labelKey="dashboard.kpis.avgTicket" value="$currency(metrics.avgTicket)" icon="receipt" tone="info" />
            <x-sl.kpi-card labelKey="dashboard.kpis.occupancy" value="metrics.occupancy + '%'" icon="activity" tone="warning" />
        </div>

        {{-- Charts --}}
        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 lg:col-span-2">
                <h3 class="mb-4 font-semibold text-heading" x-text="$t('dashboard.revenueChart')"></h3>
                <div x-ref="areaChart"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="mb-4 font-semibold text-heading" x-text="$t('dashboard.topServices')"></h3>
                <div x-ref="donutChart"></div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            {{-- Today's agenda --}}
            <div class="surface-card rounded-2xl border p-5">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="font-semibold text-heading" x-text="$t('dashboard.todayAgenda')"></h3>
                    <a href="{{ route('app.agenda') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('dashboard.viewAgenda')"></a>
                </div>
                <template x-if="todayAgenda.length === 0">
                    <p class="py-8 text-center text-sm text-muted" x-text="$t('dashboard.noAppointmentsToday')"></p>
                </template>
                <div class="divide-y divide-themed">
                    <template x-for="a in todayAgenda" :key="a.id">
                        <div class="flex items-center gap-3 py-3">
                            <span class="flex h-12 w-14 shrink-0 flex-col items-center justify-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/15">
                                <span class="text-sm font-bold" x-text="$time(a.datetime)"></span>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="serviceName(a.serviceId)"></p>
                                <p class="truncate text-xs text-muted" x-text="clientName(a.clientId) + ' · ' + proName(a.professionalId)"></p>
                            </div>
                            <x-sl.status-pill status="a.status" />
                        </div>
                    </template>
                </div>
            </div>

            {{-- Open commands --}}
            <div class="surface-card rounded-2xl border p-5">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="font-semibold text-heading" x-text="$t('dashboard.openCommands')"></h3>
                    <a href="{{ route('app.commands') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('dashboard.viewCommands')"></a>
                </div>
                <template x-if="openCommands.length === 0">
                    <p class="py-8 text-center text-sm text-muted" x-text="$t('dashboard.noOpenCommands')"></p>
                </template>
                <div class="divide-y divide-themed">
                    <template x-for="c in openCommands" :key="c.id">
                        <div class="flex items-center gap-3 py-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-warning-50 text-warning-500 dark:bg-warning-500/15"><x-icon name="receipt" :size="18" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="c.code + ' · ' + clientName(c.clientId)"></p>
                                <p class="text-xs text-muted" x-text="proName(c.professionalId) + ' · ' + c.items.length + ' itens'"></p>
                            </div>
                            <span class="text-sm font-semibold text-heading" x-text="$currency(c.total)"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function dashboardPage() {
                return {
                    areaC: null, donutC: null,
                    get metrics() {
                        return window.slHelpers.computeMetrics($store.salon.appointments, $store.salon.commands, $store.salon.professionals);
                    },
                    get todayAgenda() {
                        const key = window.slHelpers.ymd(new Date());
                        return window.slHelpers.appointmentsForDay($store.salon.appointments, key).slice(0, 6);
                    },
                    get openCommands() {
                        return $store.salon.commands.filter((c) => c.status === 'aberta');
                    },
                    serviceName(id) { return $store.salon.serviceById(id)?.name ?? '—'; },
                    clientName(id) { return $store.salon.clientById(id)?.name ?? '—'; },
                    proName(id) { return $store.salon.professionalById(id)?.name ?? '—'; },
                    chartBase() {
                        const dark = $store.ui.darkMode;
                        const fg = dark ? '#98a2b3' : '#667085';
                        const grid = dark ? '#1f2937' : '#e4e7ec';
                        return {
                            chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                            grid: { borderColor: grid, strokeDashArray: 4 },
                            tooltip: { theme: dark ? 'dark' : 'light' },
                            dataLabels: { enabled: false },
                            stroke: { curve: 'smooth', width: 2 },
                        };
                    },
                    init() {
                        const series = window.slHelpers.revenueSeries($store.salon.commands, 14);
                        const top = window.slHelpers.topServices($store.salon.appointments, $store.salon.services, 5);
                        const base = this.chartBase();

                        this.areaC = new ApexCharts(this.$refs.areaChart, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 300 },
                            colors: ['#465fff'],
                            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } },
                            xaxis: { categories: series.map((p) => p.date.slice(5)), labels: { rotate: 0, hideOverlappingLabels: true }, tooltip: { enabled: false } },
                            yaxis: { labels: { formatter: (v) => window.slHelpers.formatCurrency(v) } },
                            tooltip: { ...base.tooltip, y: { formatter: (v) => window.slHelpers.formatCurrency(v) } },
                            series: [{ name: $t('dashboard.kpis.revenue'), data: series.map((p) => p.total) }],
                        });
                        this.areaC.render();

                        this.donutC = new ApexCharts(this.$refs.donutChart, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 300 },
                            colors: ['#465fff', '#12b76a', '#f79009', '#7592ff', '#ee46bc'],
                            labels: top.map((s) => s.name),
                            legend: { position: 'bottom' },
                            plotOptions: { pie: { donut: { size: '62%' } } },
                            stroke: { width: 0 },
                            series: top.map((s) => s.count),
                        });
                        this.donutC.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
