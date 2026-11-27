<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="calendarPage()">
        <x-app.page-header title="calendar.title" subtitle="calendar.subtitle">
            <x-slot:action>
                <div class="flex items-center gap-2">
                    <button type="button" @click="prevMonth()" class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted hover:bg-gray-50 dark:hover:bg-gray-800"><x-icon name="chevron-right" :size="16" class="rotate-180" /></button>
                    <span class="min-w-[150px] text-center text-sm font-semibold capitalize text-heading" x-text="monthLabel"></span>
                    <button type="button" @click="nextMonth()" class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-muted hover:bg-gray-50 dark:hover:bg-gray-800"><x-icon name="chevron-right" :size="16" /></button>
                    <button type="button" @click="goToday()" class="ml-1 rounded-lg border border-themed px-3 py-1.5 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('calendar.today')"></button>
                </div>
            </x-slot:action>
        </x-app.page-header>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="grid grid-cols-7 border-b border-themed">
                <template x-for="d in weekdays" :key="d">
                    <div class="px-2 py-2.5 text-center text-xs font-semibold uppercase text-muted" x-text="d"></div>
                </template>
            </div>
            <div class="grid grid-cols-7">
                <template x-for="(date, i) in grid" :key="i">
                    <div class="min-h-[104px] border-b border-r border-themed p-1.5 [&:nth-child(7n)]:border-r-0"
                        :class="date.getMonth() !== cursorMonth ? 'bg-gray-50/50 dark:bg-white/[0.02]' : ''">
                        <div class="mb-1 flex justify-end">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-medium"
                                :class="isToday(date) ? 'bg-brand-500 text-white' : (date.getMonth() === cursorMonth ? 'text-heading' : 'text-gray-400')"
                                x-text="date.getDate()"></span>
                        </div>
                        <div class="space-y-1">
                            <template x-for="c in cardsOn(date).slice(0, 3)" :key="c.id">
                                <a href="#" @click.prevent="$dispatch('open-task', { id: c.id })" class="block truncate rounded px-1.5 py-0.5 text-[11px] font-medium text-white"
                                    :style="`background-color: ${window.pmHelpers.getList(c.list).color}`" :title="c.title" x-text="c.title"></a>
                            </template>
                            <template x-if="cardsOn(date).length > 3"><p class="px-1 text-[11px] text-muted" x-text="`+${cardsOn(date).length - 3}`"></p></template>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <x-pm.task-modal />

    @push('scripts')
        <script>
            function calendarPage() {
                const now = new Date();
                return {
                    cursor: new Date(now.getFullYear(), now.getMonth(), 1),
                    get cursorMonth() { return this.cursor.getMonth(); },
                    get locale() { const l = $store.ui.lang; return l === 'pt-BR' ? 'pt-BR' : l === 'es' ? 'es-ES' : 'en-US'; },
                    get weekdays() {
                        const fmt = new Intl.DateTimeFormat(this.locale, { weekday: 'short' });
                        return Array.from({ length: 7 }, (_, i) => fmt.format(new Date(2023, 0, 1 + i)));
                    },
                    get monthLabel() { return new Intl.DateTimeFormat(this.locale, { month: 'long', year: 'numeric' }).format(this.cursor); },
                    get grid() {
                        const y = this.cursor.getFullYear(), m = this.cursor.getMonth();
                        const startOffset = new Date(y, m, 1).getDay();
                        const start = new Date(y, m, 1 - startOffset);
                        return Array.from({ length: 42 }, (_, i) => { const d = new Date(start); d.setDate(start.getDate() + i); return d; });
                    },
                    isToday(date) { return window.pmHelpers.sameDay(date, new Date()); },
                    cardsOn(date) {
                        return $store.pm.cards.filter(c => c.dueDate && window.pmHelpers.sameDay(new Date(c.dueDate), date));
                    },
                    prevMonth() { this.cursor = new Date(this.cursor.getFullYear(), this.cursor.getMonth() - 1, 1); },
                    nextMonth() { this.cursor = new Date(this.cursor.getFullYear(), this.cursor.getMonth() + 1, 1); },
                    goToday() { const t = new Date(); this.cursor = new Date(t.getFullYear(), t.getMonth(), 1); },
                };
            }
        </script>
    @endpush
</x-layout.app>
