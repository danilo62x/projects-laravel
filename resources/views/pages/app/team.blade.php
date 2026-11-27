<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="teamPage()">
        <x-app.page-header title="team.title" subtitle="team.subtitle">
            <x-slot:action>
                <button type="button" @click="openModal()" class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('team.invite')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('team.columns.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('team.columns.role')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('team.columns.projects')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="m in $store.pm.members" :key="m.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <x-pm.avatar member="m" size="sm" />
                                        <div><p class="font-medium text-heading" x-text="m.name"></p><p class="text-xs text-muted" x-text="m.email"></p></div>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="roleBadge(m.role)" x-text="$t('roles.' + m.role)"></span>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$t('team.projectsCount', { count: m.projects.length })"></td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" class="text-gray-400 hover:text-brand-500"><x-icon name="dots-vertical" :size="18" /></button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Invite modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('team.inviteTitle')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <form class="space-y-4" @submit.prevent="submit()">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('team.fields.name')"></label>
                        <input x-model="form.name" placeholder="Maria Silva" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.name ? 'border-error-500' : 'border-themed'" />
                        <p x-show="errors.name" x-cloak class="text-xs text-error-500" x-text="errors.name"></p>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('team.fields.email')"></label>
                        <input type="email" x-model="form.email" placeholder="maria@empresa.com" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.email ? 'border-error-500' : 'border-themed'" />
                        <p x-show="errors.email" x-cloak class="text-xs text-error-500" x-text="errors.email"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('team.fields.role')"></label>
                            <select x-model="form.role" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <template x-for="r in ['admin','manager','member','viewer']" :key="r"><option :value="r" x-text="$t('roles.' + r)"></option></template>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('team.fields.project')"></label>
                            <select x-model="form.project" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <template x-for="p in $store.pm.projects" :key="p.id"><option :value="p.id" x-text="p.name"></option></template>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('team.sendInvite')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function teamPage() {
                const BADGE = {
                    admin: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
                    manager: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
                    member: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                    viewer: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
                };
                return {
                    modalOpen: false,
                    form: { name: '', email: '', role: 'member', project: '' },
                    errors: {},
                    roleBadge(r) { return BADGE[r] || BADGE.member; },
                    openModal() {
                        this.form = { name: '', email: '', role: 'member', project: String($store.pm.projects[0]?.id ?? '') };
                        this.errors = {}; this.modalOpen = true;
                    },
                    submit() {
                        const e = {};
                        if (!this.form.name.trim()) e.name = $t('team.errors.name');
                        if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.form.email)) e.email = $t('team.errors.email');
                        this.errors = e;
                        if (Object.keys(e).length) return;
                        $store.pm.addMember({
                            name: this.form.name, email: this.form.email, role: this.form.role,
                            projects: this.form.project ? [Number(this.form.project)] : [],
                        });
                        $store.ui.notifySuccess($t('team.invited'));
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
