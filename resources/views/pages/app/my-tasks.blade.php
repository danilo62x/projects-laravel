<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="myTasksPage()">
        <x-app.page-header title="myTasks.title" subtitle="myTasks.subtitle">
            <x-slot:action>
                <div class="inline-flex rounded-lg border border-themed p-0.5">
                    <template x-for="g in ['status', 'due']" :key="g">
                        <button type="button" @click="groupBy = g"
                            class="rounded-md px-3 py-1.5 text-sm font-medium transition"
                            :class="groupBy === g ? 'bg-brand-500 text-white' : 'text-muted hover:text-body'"
                            x-text="$t('myTasks.groupBy.' + g)"></button>
                    </template>
                </div>
            </x-slot:action>
        </x-app.page-header>

        <template x-if="mine.length === 0">
            <div class="flex flex-col items-center justify-center rounded-2xl border border-themed surface-card py-20 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="check-circle" :size="26" /></span>
                <h2 class="mt-5 text-lg font-semibold text-heading" x-text="$t('myTasks.empty')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('myTasks.emptyDesc')"></p>
            </div>
        </template>

        <div class="space-y-5" x-show="mine.length > 0">
            <template x-for="section in sections" :key="section.titleKey">
                <template x-if="section.items.length > 0">
                    <div class="surface-card overflow-hidden rounded-2xl border">
                        <div class="flex items-center gap-2 border-b border-themed px-4 py-3">
                            <span class="h-2.5 w-2.5 rounded-full" :style="`background-color: ${section.color}`"></span>
                            <h3 class="text-sm font-semibold text-heading" x-text="$t(section.titleKey)"></h3>
                            <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-muted dark:bg-gray-800" x-text="section.items.length"></span>
                        </div>
                        <div>
                            <template x-for="card in section.items" :key="card.id">
                                <a href="#" @click.prevent="$dispatch('open-task', { id: card.id })" class="flex items-center gap-3 border-b border-themed px-4 py-3 transition last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full" :style="`background-color: ${window.pmHelpers.getList(card.list).color}`"></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-heading" x-text="card.title"></p>
                                        <div class="mt-0.5 flex flex-wrap items-center gap-2 text-xs text-muted">
                                            <template x-if="$store.pm.projectByBoard(card.boardId)">
                                                <span class="inline-flex items-center gap-1">
                                                    <span class="h-2 w-2 rounded-full" :style="`background-color: ${$store.pm.projectByBoard(card.boardId).color}`"></span>
                                                    <span x-text="$store.pm.projectByBoard(card.boardId).name"></span>
                                                </span>
                                            </template>
                                            <template x-for="lid in card.labelIds.slice(0, 2)" :key="lid"><x-pm.label-pill id="lid" size="sm" /></template>
                                            <template x-if="card.checklist.length">
                                                <span class="inline-flex items-center gap-1"><x-icon name="list-checks" :size="12" /> <span x-text="`${$store.pm.checklistPercent(card)}%`"></span></span>
                                            </template>
                                        </div>
                                    </div>
                                    <x-pm.priority-pill priority="card.priority" size="sm" />
                                    <template x-if="card.dueDate">
                                        <span class="hidden shrink-0 text-xs sm:block" :class="window.pmHelpers.isOverdue(card.dueDate) && card.list !== 'done' ? 'text-error-500' : 'text-muted'" x-text="$date(card.dueDate)"></span>
                                    </template>
                                </a>
                            </template>
                        </div>
                    </div>
                </template>
            </template>
        </div>
    </div>

    <x-pm.task-modal />

    @push('scripts')
        <script>
            function myTasksPage() {
                return {
                    groupBy: 'status',
                    get mine() {
                        const id = $store.pm.currentMemberId;
                        return $store.pm.cards.filter(c => c.assigneeIds.includes(id));
                    },
                    get sections() {
                        const mine = this.mine;
                        if (this.groupBy === 'status') {
                            return window.pmHelpers.lists().map(l => ({
                                titleKey: 'lists.' + l.nameKey, color: l.color,
                                items: mine.filter(c => c.list === l.id).sort((a, b) => a.order - b.order),
                            }));
                        }
                        const overdue = mine.filter(c => c.list !== 'done' && window.pmHelpers.isOverdue(c.dueDate));
                        const now = Date.now();
                        const soon = mine.filter(c => {
                            if (c.list === 'done' || !c.dueDate || window.pmHelpers.isOverdue(c.dueDate)) return false;
                            return (new Date(c.dueDate).getTime() - now) / 86400000 <= 7;
                        });
                        const later = mine.filter(c => c.list !== 'done' && !overdue.includes(c) && !soon.includes(c));
                        const done = mine.filter(c => c.list === 'done');
                        return [
                            { titleKey: 'myTasks.due.overdue', color: '#f04438', items: overdue },
                            { titleKey: 'myTasks.due.soon', color: '#f79009', items: soon },
                            { titleKey: 'myTasks.due.later', color: '#465fff', items: later },
                            { titleKey: 'myTasks.due.done', color: '#12b76a', items: done },
                        ];
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
