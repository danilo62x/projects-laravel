<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="timelinePage()">
        <x-app.page-header title="timeline.title" subtitle="timeline.subtitle" />

        <div class="surface-card overflow-x-auto rounded-2xl border p-5">
            <div class="min-w-[760px]">
                {{-- Month header --}}
                <div class="flex border-b border-themed pb-2 pl-48">
                    <template x-for="(m, i) in months" :key="i">
                        <div class="flex-1 text-center text-xs font-medium capitalize text-muted" x-text="monthFmt(m)"></div>
                    </template>
                </div>

                {{-- Project rows --}}
                <div class="mt-3 space-y-3">
                    <template x-for="p in $store.pm.projects" :key="p.id">
                        <div class="flex items-center">
                            <div class="w-48 shrink-0 pr-3">
                                <a :href="`/app/quadro/${p.id}`" class="flex items-center gap-2">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[10px] font-bold text-white" :style="`background-color: ${p.color}`" x-text="p.key"></span>
                                    <span class="truncate text-sm font-medium text-heading" x-text="p.name"></span>
                                </a>
                            </div>
                            <div class="relative h-9 flex-1">
                                <div class="absolute inset-0 flex">
                                    <template x-for="(m, i) in months" :key="i"><div class="flex-1 border-l border-themed/60 first:border-l-0"></div></template>
                                </div>
                                <div class="absolute top-1.5 flex h-6 items-center overflow-hidden rounded-md"
                                    :style="`left: ${pct(p.createdAt)}%; width: ${Math.max(2, pct(p.dueDate) - pct(p.createdAt))}%; background-color: ${p.color}33`"
                                    :title="`${$date(p.createdAt)} → ${$date(p.dueDate)}`">
                                    <div class="h-full rounded-md" :style="`width: ${$store.pm.projectProgress(p)}%; background-color: ${p.color}`"></div>
                                    <span class="absolute left-2 text-[11px] font-medium text-heading" x-text="`${$store.pm.projectProgress(p)}%`"></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function timelinePage() {
                return {
                    range: { min: 0, span: 1, months: [] },
                    init() {
                        const projects = $store.pm.projects;
                        const starts = projects.map(p => new Date(p.createdAt).getTime());
                        const ends = projects.map(p => new Date(p.dueDate).getTime());
                        const minD = new Date(Math.min(...starts));
                        const start = new Date(minD.getFullYear(), minD.getMonth(), 1);
                        const maxD = new Date(Math.max(...ends));
                        const end = new Date(maxD.getFullYear(), maxD.getMonth() + 1, 1);
                        const months = [];
                        const cur = new Date(start);
                        while (cur < end) { months.push(new Date(cur)); cur.setMonth(cur.getMonth() + 1); }
                        this.range = { min: start.getTime(), span: end.getTime() - start.getTime(), months };
                    },
                    get months() { return this.range.months; },
                    get locale() { const l = $store.ui.lang; return l === 'pt-BR' ? 'pt-BR' : l === 'es' ? 'es-ES' : 'en-US'; },
                    monthFmt(m) { return new Intl.DateTimeFormat(this.locale, { month: 'short' }).format(m); },
                    pct(iso) { return ((new Date(iso).getTime() - this.range.min) / this.range.span) * 100; },
                };
            }
        </script>
    @endpush
</x-layout.app>
