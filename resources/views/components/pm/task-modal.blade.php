{{-- Task detail modal. Opens on the `open-task` window event with { id }. --}}
<div x-data="taskModal()" x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-start justify-center overflow-y-auto p-4 py-10"
    @open-task.window="show($event.detail.id)" @keydown.escape.window="close()">
    <div class="absolute inset-0 bg-gray-900/50" @click="close()"></div>
    <template x-if="card">
        <div class="surface-card relative w-full max-w-4xl rounded-2xl border p-6 shadow-theme-xl" x-transition>
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-heading" x-text="card.title"></h3>
                    <p class="mt-0.5 text-sm text-muted" x-text="$t('lists.' + window.pmHelpers.getList(card.list).nameKey)"></p>
                </div>
                <button type="button" @click="close()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
            </div>

            <div class="grid gap-6 md:grid-cols-[1.6fr_1fr]">
                {{-- Main column --}}
                <div class="space-y-6">
                    <template x-if="card.labelIds.length">
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="lid in card.labelIds" :key="lid"><x-pm.label-pill id="lid" /></template>
                        </div>
                    </template>

                    <div>
                        <h4 class="mb-2 flex items-center gap-2 text-sm font-semibold text-heading"><x-icon name="file-text" :size="16" /> <span x-text="$t('task.description')"></span></h4>
                        <textarea rows="3" :value="card.description" @blur="$store.pm.updateCard(card.id, { description: $event.target.value })"
                            :placeholder="$t('task.descriptionPlaceholder')"
                            class="focus-ring w-full resize-none rounded-lg border border-themed bg-transparent p-3 text-sm text-body placeholder:text-muted"></textarea>
                    </div>

                    {{-- Checklist --}}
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
                                    <button type="button" @click="$store.pm.toggleChecklistItem(card.id, item.id)"
                                        class="flex h-4 w-4 shrink-0 items-center justify-center rounded border transition"
                                        :class="item.done ? 'border-success-500 bg-success-500 text-white' : 'border-themed'">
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

                    {{-- Attachments --}}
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

                    {{-- Comments --}}
                    <div>
                        <h4 class="mb-3 flex items-center gap-2 text-sm font-semibold text-heading"><x-icon name="message-square" :size="16" /> <span x-text="$t('task.comments')"></span></h4>
                        <ul class="space-y-4">
                            <template x-if="card.comments.length === 0"><li class="text-sm text-muted" x-text="$t('task.noComments')"></li></template>
                            <template x-for="cm in card.comments" :key="cm.id">
                                <li class="flex gap-3">
                                    <x-pm.avatar member="$store.pm.member(cm.authorId)" size="sm" />
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-medium text-heading" x-text="$store.pm.memberName(cm.authorId)"></span>
                                            <span class="text-xs text-muted" x-text="$fromNow(cm.createdAt)"></span>
                                        </div>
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
                <div class="space-y-5">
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
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 py-0.5 pl-0.5 pr-2 dark:bg-gray-800">
                                    <x-pm.avatar member="m" size="xs" />
                                    <span class="text-xs text-body" x-text="m.name.split(' ')[0]"></span>
                                </span>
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
                                <button type="button" @click="toggleLabel(l.id)"
                                    class="rounded-full px-2.5 py-1 text-xs font-medium transition"
                                    :class="card.labelIds.includes(l.id) ? '' : 'opacity-50 hover:opacity-100'"
                                    :style="`background-color: ${l.color}1f; color: ${l.color}`"
                                    x-text="$t('labels.' + l.nameKey)"></button>
                            </template>
                        </div>
                    </div>
                    <button type="button" @click="$store.pm.removeCard(card.id); close()"
                        class="flex w-full items-center justify-center gap-2 rounded-lg border border-error-200 py-2 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:border-error-500/30 dark:hover:bg-error-500/10">
                        <x-icon name="trash" :size="15" /> <span x-text="$t('task.delete')"></span>
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>

@once
    @push('scripts')
        <script>
            function taskModal() {
                return {
                    open: false, cardId: null, checkText: '', commentText: '',
                    get card() { return this.cardId == null ? null : $store.pm.card(this.cardId); },
                    show(id) { this.cardId = id; this.open = true; this.checkText = ''; this.commentText = ''; },
                    close() { this.open = false; this.cardId = null; },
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
                };
            }
        </script>
    @endpush
@endonce
