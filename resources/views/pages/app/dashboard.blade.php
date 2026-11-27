<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="dashboardPage()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })"></p>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stats-card titleKey="dashboard.kpis.openTasks" value="metrics.openTasks" icon="check-circle" accent="brand" trend="up" trendValue="8%" />
            <x-ui.stats-card titleKey="dashboard.kpis.completed" value="metrics.completedThisWeek" icon="check" accent="success" trend="up" trendValue="14%" />
            <x-ui.stats-card titleKey="dashboard.kpis.overdue" value="metrics.overdue" icon="clock" accent="error" />
            <x-ui.stats-card titleKey="dashboard.kpis.projects" value="metrics.activeProjects" icon="folder" accent="info" />
        </div>

        {{-- Charts row 1: status donut + week activity --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.statusTitle')"></h3>
                <div class="mt-4" x-data="statusChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.weekTitle')"></h3>
                <div class="mt-4" x-data="weekChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        {{-- Charts row 2: burndown + my today --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.burndownTitle')"></h3>
                <div class="mt-4" x-data="burndownChart()" x-init="render()" x-ref="el"></div>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.myToday')"></h3>
                    <a href="{{ route('app.my-tasks') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="myToday.length === 0"><p class="mt-6 text-center text-sm text-muted" x-text="$t('dashboard.noTasks')"></p></template>
                <ul class="mt-4 divide-y divide-themed" x-show="myToday.length > 0">
                    <template x-for="c in myToday" :key="c.id">
                        <li>
                            <a href="#" @click.prevent="$dispatch('open-task', { id: c.id })" class="flex items-center gap-3 py-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full"
                                    :style="`background-color: ${window.pmHelpers.getList(c.list).color}1f; color: ${window.pmHelpers.getList(c.list).color}`">
                                    <x-icon name="check-circle" :size="15" />
                                </span>
                                <p class="flex-1 truncate text-sm text-body" x-text="c.title"></p>
                                <x-pm.priority-pill priority="c.priority" size="sm" :iconOnly="true" />
                                <template x-if="c.dueDate"><span class="text-xs" :class="window.pmHelpers.isOverdue(c.dueDate) ? 'text-error-500' : 'text-muted'" x-text="$date(c.dueDate)"></span></template>
                            </a>
                        </li>
                    </template>
                </ul>
            </div>
        </div>

        {{-- Featured projects + recent activity --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.featuredProjects')"></h3>
                    <a href="{{ route('app.projects') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="mt-4 space-y-4">
                    <template x-for="p in featured" :key="p.id">
                        <a :href="`/app/quadro/${p.id}`" class="block rounded-xl border border-themed p-4 transition hover:shadow-theme-md">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg text-xs font-bold text-white" :style="`background-color: ${p.color}`" x-text="p.key"></span>
                                    <span class="text-sm font-semibold text-heading" x-text="p.name"></span>
                                </div>
                                <span class="text-xs font-medium text-muted" x-text="`${$store.pm.projectProgress(p)}%`"></span>
                            </div>
                            <div class="mt-3"><x-pm.progress-bar value="$store.pm.projectProgress(p)" color="p.color" size="sm" /></div>
                        </a>
                    </template>
                </div>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentActivity')"></h3>
                <ul class="mt-4 space-y-4">
                    <template x-for="a in $store.pm.activity.slice(0, 6)" :key="a.id">
                        <li class="flex gap-3">
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <template x-if="a.kind === 'created'"><x-icon name="plus" :size="13" /></template>
                                <template x-if="a.kind === 'moved'"><x-icon name="arrow-right" :size="13" /></template>
                                <template x-if="a.kind === 'commented'"><x-icon name="message-square" :size="13" /></template>
                                <template x-if="a.kind === 'completed'"><x-icon name="check-circle" :size="13" /></template>
                                <template x-if="a.kind === 'assigned'"><x-icon name="user" :size="13" /></template>
                                <template x-if="a.kind === 'due'"><x-icon name="clock" :size="13" /></template>
                            </span>
                            <div class="flex-1">
                                <p class="text-sm text-body" x-text="activityText(a)"></p>
                                <p class="text-xs text-muted" x-text="$fromNow(a.createdAt)"></p>
                            </div>
                            <x-pm.avatar member="$store.pm.member(a.memberId)" size="xs" />
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>

    <x-pm.task-modal />

    @push('scripts')
        <script>
            function dashboardPage() {
                return {
                    get metrics() {
                        const cards = $store.pm.cards;
                        const projects = $store.pm.projects;
                        const open = cards.filter(c => c.list !== 'done');
                        const done = cards.filter(c => c.list === 'done');
                        return {
                            openTasks: open.length,
                            completedThisWeek: done.length,
                            overdue: open.filter(c => window.pmHelpers.isOverdue(c.dueDate)).length,
                            activeProjects: projects.filter(p => p.status === 'active' || p.status === 'planning').length,
                        };
                    },
                    get myToday() {
                        const id = $store.pm.currentMemberId;
                        return $store.pm.cards
                            .filter(c => c.assigneeIds.includes(id) && c.list !== 'done' && (window.pmHelpers.isToday(c.dueDate) || window.pmHelpers.isOverdue(c.dueDate)))
                            .slice(0, 5);
                    },
                    get featured() {
                        return $store.pm.projects.filter(p => p.status === 'active' || p.status === 'planning').slice(0, 3);
                    },
                    activityText(a) {
                        const name = $store.pm.memberName(a.memberId);
                        if (a.kind === 'moved' || a.kind === 'completed') {
                            const list = a.meta ? $t('lists.' + window.pmHelpers.getList(a.meta).nameKey) : '';
                            return $t('activity.' + a.kind, { name, card: a.cardTitle, list });
                        }
                        return $t('activity.' + a.kind, { name, card: a.cardTitle });
                    },
                };
            }

            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                    dataLabels: { enabled: false },
                };
            }

            function statusChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const lists = window.pmHelpers.lists();
                        const cards = Alpine.store('pm').cards;
                        const byList = lists.map(l => ({ list: l, count: cards.filter(c => c.list === l.id).length }));
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 300 },
                            labels: byList.map(b => $t('lists.' + b.list.nameKey)),
                            colors: byList.map(b => b.list.color),
                            legend: { ...base.legend, position: 'bottom' },
                            plotOptions: { pie: { donut: { size: '68%' } } },
                            stroke: { width: 0 },
                            series: byList.map(b => b.count),
                        });
                        this.chart.render();
                    },
                };
            }

            function weekChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const w = window.pmHelpers.weekActivity();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'bar', height: 300, stacked: false },
                            plotOptions: { bar: { columnWidth: '45%', borderRadius: 3 } },
                            xaxis: { categories: w.categories },
                            legend: { ...base.legend, show: true, position: 'top' },
                            colors: ['#465fff', '#12b76a'],
                            series: [
                                { name: $t('dashboard.weekLegend.created'), data: w.created },
                                { name: $t('dashboard.weekLegend.completed'), data: w.completed },
                            ],
                        });
                        this.chart.render();
                    },
                };
            }

            function burndownChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const b = window.pmHelpers.burndown();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'line', height: 280 },
                            xaxis: { categories: b.categories },
                            stroke: { curve: 'smooth', width: [2, 3], dashArray: [5, 0] },
                            legend: { ...base.legend, show: true, position: 'top' },
                            colors: ['#98a2b3', '#465fff'],
                            series: [
                                { name: $t('dashboard.burndownLegend.ideal'), data: b.ideal },
                                { name: $t('dashboard.burndownLegend.actual'), data: b.actual },
                            ],
                        });
                        this.chart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
