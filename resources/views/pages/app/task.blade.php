<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="taskPage({{ $taskId }})">
        <template x-if="!card">
            <div class="flex flex-col items-center justify-center rounded-2xl border border-themed surface-card py-20 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="file-text" :size="26" /></span>
                <h2 class="mt-5 text-lg font-semibold text-heading" x-text="$t('task.notFound')"></h2>
                <a href="{{ route('app.projects') }}" class="mt-5 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('board.backToProjects')"></a>
            </div>
        </template>

        <template x-if="card">
            <div>
                {{-- Header --}}
                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <nav aria-label="Breadcrumb" class="mb-2">
                            <ol class="flex flex-wrap items-center gap-1.5 text-sm">
                                <li class="flex items-center gap-1.5">
                                    <a href="{{ route('app.projects') }}" class="text-muted transition hover:text-brand-600" x-text="$t('appNav.projects')"></a>
                                    <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                                </li>
                                <template x-if="project">
                                    <li class="flex items-center gap-1.5">
                                        <a :href="`/app/quadro/${project.id}`" class="text-muted transition hover:text-brand-600" x-text="project.name"></a>
                                        <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                                    </li>
                                </template>
                                <li><span class="font-medium text-heading" x-text="card.title"></span></li>
                            </ol>
                        </nav>
                        <h1 class="text-2xl font-bold text-heading" x-text="card.title"></h1>
                    </div>
                    <template x-if="project">
                        <a :href="`/app/quadro/${project.id}`" class="flex h-10 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="columns" :size="16" /> <span x-text="$t('task.openBoard')"></span>
                        </a>
                    </template>
                </div>

                <div class="grid gap-6 lg:grid-cols-[1.7fr_1fr]">
                    {{-- Main --}}
                    <div class="surface-card space-y-6 rounded-2xl border p-6">
                        <template x-if="card.labelIds.length">
                            <div class="flex flex-wrap gap-1.5"><template x-for="lid in card.labelIds" :key="lid"><x-pm.label-pill id="lid" /></template></div>
                        </template>

                        <div>
                            <h4 class="mb-2 flex items-center gap-2 text-sm font-semibold text-heading"><x-icon name="file-text" :size="16" /> <span x-text="$t('task.description')"></span></h4>
                            <textarea rows="4" :value="card.description" @blur="$store.pm.updateCard(card.id, { description: $event.target.value })" :placeholder="$t('task.descriptionPlaceholder')" class="focus-ring w-full resize-none rounded-lg border border-themed bg-transparent p-3 text-sm text-body placeholder:text-muted"></textarea>
                        </div>

                        <div>
                            <h4 class="mb-2 flex items-center gap-2 text-sm font-semibold text-heading"><x-icon name="list-checks" :size="16" /> <span x-text="$t('task.checklist')"></span></h4>
                            <div class="mb-2 flex items-center justify-between">
                                <span class="text-xs font-medium text-muted" x-text="`${card.checklist.filter(i => i.done).length}/${card.checklist.length} ${$t('task.checklistDone')}`"></span>
                                <span class="text-xs font-semibold text-heading" x-text="`${$store.pm.checklistPercent(card)}%`"></span>
                            </div>
                            <x-pm.progress-bar value="$store.pm.checklistPercent(card)" color="'#12b76a'" size="sm" />
                            <ul class="mt-3 space-y-1.5">
                                <template x-for="item in card.checklist" :key="item.id">
                                    <li class="group flex items-center gap-2.5 rounded-lg px-1 py-1 hover:bg-gray-50 dark:hover:bg-white/5">
                                        <button type="button" @click="$store.pm.toggleChecklistItem(card.id, item.id)" class="flex h-4 w-4 shrink-0 items-center justify-center rounded border transition" :class="item.done ? 'border-success-500 bg-success-500 text-white' : 'border-themed'">
                                            <template x-if="item.done"><x-icon name="check" :size="11" :strokeWidth="3" /></template>
                                        </button>
                                        <span class="flex-1 text-sm" :class="item.done ? 'text-muted line-through' : 'text-body'" x-text="item.text"></span>
                                        <button type="button" @click="$store.pm.removeChecklistItem(card.id, item.id)" class="text-gray-400 opacity-0 transition hover:text-error-500 group-hover:opacity-100"><x-icon name="x" :size="14" /></button>
                                    </li>
                                </template>
                            </ul>
                            <form class="mt-3 flex gap-2" @submit.prevent="if (checkText.trim()) { $store.pm.addChecklistItem(card.id, checkText.trim()); checkText = '' }">
                                <input x-model="checkText" :placeholder="$t('task.checklistPlaceholder')" class="focus-ring h-9 flex-1 rounded-lg border border-themed bg-transparent px-3 text-sm text-body placeholder:text-muted" />
                                <button type="submit" class="rounded-lg border border-themed px-3 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.add')"></button>
                            </form>
                        </div>

                        <template x-if="card.attachments.length">
                            <div>
                                <h4 class="mb-2 flex items-center gap-2 text-sm font-semibold text-heading"><x-icon name="paperclip" :size="16" /> <span x-text="$t('task.attachments')"></span></h4>
                                <ul class="space-y-2">
                                    <template x-for="a in card.attachments" :key="a.id">
                                        <li class="flex items-center gap-3 rounded-lg border border-themed p-2.5">
                                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                                <template x-if="a.kind === 'image'"><x-icon name="image" :size="16" /></template>
                                                <template x-if="a.kind === 'link'"><x-icon name="link" :size="16" /></template>
                                                <template x-if="a.kind !== 'image' && a.kind !== 'link'"><x-icon name="file-text" :size="16" /></template>
                                            </span>
                                            <div class="flex-1"><p class="text-sm font-medium text-heading" x-text="a.name"></p><p class="text-xs text-muted" x-text="a.size"></p></div>
                                            <x-icon name="download" :size="16" class="text-muted" />
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </template>

                        <div>
                            <h4 class="mb-3 flex items-center gap-2 text-sm font-semibold text-heading"><x-icon name="message-square" :size="16" /> <span x-text="$t('task.comments')"></span></h4>
                            <ul class="space-y-4">
                                <template x-if="card.comments.length === 0"><li class="text-sm text-muted" x-text="$t('task.noComments')"></li></template>
                                <template x-for="cm in card.comments" :key="cm.id">
                                    <li class="flex gap-3">
                                        <x-pm.avatar member="$store.pm.member(cm.authorId)" size="sm" />
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2"><span class="text-sm font-medium text-heading" x-text="$store.pm.memberName(cm.authorId)"></span><span class="text-xs text-muted" x-text="$fromNow(cm.createdAt)"></span></div>
                                            <p class="mt-0.5 text-sm text-body" x-text="cm.body"></p>
                                        </div>
                                    </li>
                                </template>
                            </ul>
                            <form class="mt-4 flex gap-3" @submit.prevent="if (commentText.trim()) { $store.pm.addComment(card.id, commentText.trim()); commentText = '' }">
                                <x-pm.avatar member="$store.pm.member($store.pm.currentMemberId)" size="sm" />
                                <div class="relative flex-1">
                                    <input x-model="commentText" :placeholder="$t('task.commentPlaceholder')" class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent pl-3 pr-10 text-sm text-body placeholder:text-muted" />
                                    <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 text-brand-500 hover:text-brand-600" :aria-label="$t('task.send')"><x-icon name="send" :size="18" /></button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Sidebar --}}
                    <div class="surface-card h-fit space-y-5 rounded-2xl border p-6">
                        <div>
                            <p class="mb-1.5 text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('task.status')"></p>
                            <select :value="card.list" @change="$store.pm.moveCard(card.id, $event.target.value)" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                                <template x-for="l in window.pmHelpers.lists()" :key="l.id"><option :value="l.id" x-text="$t('lists.' + l.nameKey)"></option></template>
                            </select>
                        </div>
                        <div>
                            <p class="mb-1.5 text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('task.priority')"></p>
                            <select :value="card.priority" @change="$store.pm.updateCard(card.id, { priority: $event.target.value })" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                                <template x-for="p in window.pmHelpers.priorities()" :key="p.id"><option :value="p.id" x-text="$t('priorities.' + p.nameKey)"></option></template>
                            </select>
                        </div>
                        <div>
                            <p class="mb-1.5 text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('task.dueDate')"></p>
                            <input type="date" :value="card.dueDate ?? ''" @change="$store.pm.updateCard(card.id, { dueDate: $event.target.value || null })" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body" />
                        </div>
                        <div>
                            <p class="mb-2 text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('task.assignees')"></p>
                            <div class="mb-2 flex flex-wrap gap-1.5">
                                <template x-for="m in $store.pm.membersByIds(card.assigneeIds)" :key="m.id">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 py-0.5 pl-0.5 pr-2 dark:bg-gray-800"><x-pm.avatar member="m" size="xs" /><span class="text-xs text-body" x-text="m.name.split(' ')[0]"></span></span>
                                </template>
                            </div>
                            <select @change="if ($event.target.value) { toggleAssignee(Number($event.target.value)); $event.target.value = '' }" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body">
                                <option value="" x-text="$t('task.toggleAssignee')"></option>
                                <template x-for="m in $store.pm.members" :key="m.id"><option :value="m.id" x-text="(card.assigneeIds.includes(m.id) ? '✓ ' : '') + m.name"></option></template>
                            </select>
                        </div>
                        <div>
                            <p class="mb-2 text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('task.labels')"></p>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="l in window.pmHelpers.labels()" :key="l.id">
                                    <button type="button" @click="toggleLabel(l.id)" class="rounded-full px-2.5 py-1 text-xs font-medium transition" :class="card.labelIds.includes(l.id) ? '' : 'opacity-50 hover:opacity-100'" :style="`background-color: ${l.color}1f; color: ${l.color}`" x-text="$t('labels.' + l.nameKey)"></button>
                                </template>
                            </div>
                        </div>
                        <div class="border-t border-themed pt-4 text-xs text-muted" x-text="$t('task.inList', { list: $t('lists.' + window.pmHelpers.getList(card.list).nameKey) })"></div>
                        <button type="button" @click="remove()" class="flex w-full items-center justify-center gap-2 rounded-lg border border-error-200 py-2 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:border-error-500/30 dark:hover:bg-error-500/10">
                            <x-icon name="trash" :size="15" /> <span x-text="$t('task.delete')"></span>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function taskPage(taskId) {
                return {
                    taskId, checkText: '', commentText: '',
                    get card() { return $store.pm.card(this.taskId); },
                    get project() { return this.card ? $store.pm.projectByBoard(this.card.boardId) : null; },
                    toggleLabel(id) {
                        const c = this.card; if (!c) return;
                        const has = c.labelIds.includes(id);
                        $store.pm.updateCard(c.id, { labelIds: has ? c.labelIds.filter(l => l !== id) : [...c.labelIds, id] });
                    },
                    toggleAssignee(id) {
                        const c = this.card; if (!c) return;
                        const has = c.assigneeIds.includes(id);
                        $store.pm.updateCard(c.id, { assigneeIds: has ? c.assigneeIds.filter(a => a !== id) : [...c.assigneeIds, id] });
                    },
                    remove() {
                        const proj = this.project;
                        $store.pm.removeCard(this.taskId);
                        window.location.href = proj ? `/app/quadro/${proj.id}` : '{{ route('app.projects') }}';
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
