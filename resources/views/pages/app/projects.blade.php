<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="projectsPage()">
        <x-app.page-header title="projects.title" subtitle="projects.subtitle">
            <x-slot:action>
                <button type="button" @click="openModal()"
                    class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('projects.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
            <template x-for="p in $store.pm.projects" :key="p.id">
                <a :href="`/app/quadro/${p.id}`" class="surface-card group flex flex-col rounded-2xl border p-5 transition hover:shadow-theme-md">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl text-sm font-bold text-white" :style="`background-color: ${p.color}`" x-text="p.key"></span>
                            <div>
                                <h3 class="text-base font-semibold text-heading group-hover:text-brand-600" x-text="p.name"></h3>
                                <p class="text-xs text-muted" x-text="$t('projects.tasksCount', { count: $store.pm.projectCardCount(p) })"></p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                            :class="statusBadge(p.status)" x-text="$t('projects.statuses.' + p.status)"></span>
                    </div>
                    <p class="mt-4 line-clamp-2 flex-1 text-sm text-muted" x-text="p.description"></p>
                    <div class="mt-4">
                        <div class="mb-1.5 flex items-center justify-between text-xs">
                            <span class="font-medium text-muted" x-text="$t('projects.progress')"></span>
                            <span class="font-semibold text-heading" x-text="`${$store.pm.projectProgress(p)}%`"></span>
                        </div>
                        <x-pm.progress-bar value="$store.pm.projectProgress(p)" color="p.color" size="sm" />
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
                        <x-pm.avatar-group members="$store.pm.membersByIds(p.memberIds)" :max="4" size="xs" />
                        <span class="flex items-center gap-1 text-xs text-muted"><x-icon name="calendar" :size="13" /> <span x-text="$date(p.dueDate)"></span></span>
                    </div>
                </a>
            </template>
        </div>

        {{-- New project modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('projects.newTitle')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <form class="space-y-4" @submit.prevent="submit()">
                    <div class="grid grid-cols-[1fr_120px] gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('projects.fields.name')"></label>
                            <input x-model="form.name" :placeholder="$t('projects.namePlaceholder')" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.name ? 'border-error-500' : 'border-themed'" />
                            <p x-show="errors.name" x-cloak class="text-xs text-error-500" x-text="errors.name"></p>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('projects.fields.key')"></label>
                            <input x-model="form.key" maxlength="5" placeholder="WEB" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm uppercase text-body" :class="errors.key ? 'border-error-500' : 'border-themed'" />
                            <p x-show="errors.key" x-cloak class="text-xs text-error-500" x-text="errors.key"></p>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('projects.fields.description')"></label>
                        <textarea x-model="form.description" rows="3" :placeholder="$t('projects.descPlaceholder')" class="focus-ring w-full resize-none rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('projects.create')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function projectsPage() {
                const COLORS = ['#465fff', '#12b76a', '#f79009', '#7592ff', '#ee46bc', '#0ba5ec', '#f04438'];
                const BADGE = {
                    active: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
                    planning: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
                    paused: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
                    completed: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                };
                return {
                    modalOpen: false,
                    form: { name: '', key: '', description: '' },
                    errors: {},
                    statusBadge(s) { return BADGE[s] || BADGE.planning; },
                    openModal() { this.form = { name: '', key: '', description: '' }; this.errors = {}; this.modalOpen = true; },
                    submit() {
                        const e = {};
                        if (!this.form.name.trim()) e.name = $t('projects.errors.name');
                        if (!this.form.key.trim() || this.form.key.length > 5) e.key = $t('projects.errors.key');
                        this.errors = e;
                        if (Object.keys(e).length) return;
                        const color = COLORS[Math.floor(Math.random() * COLORS.length)];
                        const project = $store.pm.addProject({
                            name: this.form.name, key: this.form.key.toUpperCase(), description: this.form.description,
                            color, memberIds: [1], dueDate: new Date(Date.now() + 60 * 86400000).toISOString().slice(0, 10), status: 'planning',
                        });
                        $store.ui.notifySuccess($t('projects.created'));
                        this.modalOpen = false;
                        window.location.href = `/app/quadro/${project.id}`;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
