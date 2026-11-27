<x-layout.app :pageTitle="$pageTitle ?? null">
    @if (!$project)
        {{-- Project not found --}}
        <div class="flex flex-col items-center justify-center rounded-2xl border border-themed surface-card py-20 text-center" x-data>
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                <x-icon name="folder" :size="26" />
            </span>
            <h2 class="mt-5 text-lg font-semibold text-heading" x-text="$t('board.notFound')"></h2>
            <a href="{{ route('app.projects') }}" class="mt-5 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('board.backToProjects')"></a>
        </div>
    @else
        <div class="flex h-[calc(100vh-9rem)] flex-col"
            x-data="boardPage({{ $project['id'] }}, {{ $project['boardId'] }})">

            {{-- Header --}}
            <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <nav aria-label="Breadcrumb" class="mb-2">
                        <ol class="flex flex-wrap items-center gap-1.5 text-sm">
                            <li class="flex items-center gap-1.5">
                                <a href="{{ route('app.projects') }}" class="inline-flex items-center gap-1.5 text-muted transition hover:text-brand-600" x-text="$t('appNav.projects')"></a>
                                <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                            </li>
                            <li><span class="font-medium text-heading">{{ $project['name'] }}</span></li>
                        </ol>
                    </nav>
                    <h1 class="text-2xl font-bold text-heading">{{ $project['name'] }}</h1>
                </div>
                <div class="hidden items-center gap-3 sm:flex">
                    <div class="w-32"><x-pm.progress-bar value="progress" color="'{{ $project['color'] }}'" size="sm" :showLabel="true" /></div>
                    <x-pm.avatar-group members="projMembers" :max="4" size="sm" />
                </div>
            </div>

            {{-- Filter bar --}}
            <div class="mb-4 flex flex-wrap items-center gap-2">
                <span class="flex items-center gap-1.5 text-sm text-muted">
                    <x-icon name="filter" :size="15" /> <span x-text="$t('board.filter')"></span>
                </span>
                <select x-model="assigneeId" class="focus-ring h-9 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                    <option value="" x-text="$t('board.allAssignees')"></option>
                    <template x-for="m in projMembers" :key="m.id"><option :value="m.id" x-text="m.name"></option></template>
                </select>
                <select x-model="labelId" class="focus-ring h-9 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                    <option value="" x-text="$t('board.allLabels')"></option>
                    <template x-for="l in labels" :key="l.id"><option :value="l.id" x-text="$t('labels.' + l.nameKey)"></option></template>
                </select>
                <template x-if="assigneeId || labelId">
                    <button type="button" @click="assigneeId = ''; labelId = ''"
                        class="inline-flex h-9 items-center gap-1 rounded-lg px-2 text-sm font-medium text-muted hover:text-error-500">
                        <x-icon name="x" :size="14" /> <span x-text="$t('board.clearFilters')"></span>
                    </button>
                </template>
            </div>

            {{-- Kanban columns --}}
            <div class="flex flex-1 gap-4 overflow-x-auto overflow-y-hidden pb-4">
                <template x-for="list in lists" :key="list.id">
                    <div
                        @dragover.prevent="$event.dataTransfer.dropEffect = 'move'; overList = list.id"
                        @dragleave="if (!$event.currentTarget.contains($event.relatedTarget)) { if (overList === list.id) overList = null }"
                        @drop.prevent="onDrop(list.id, overIndex)"
                        class="flex max-h-full w-72 shrink-0 flex-col rounded-2xl border p-3 transition"
                        :class="overList === list.id ? 'border-brand-400 bg-brand-50/60 dark:bg-brand-500/10' : 'border-themed surface-card'">
                        <div class="mb-3 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full" :style="`background-color: ${list.color}`"></span>
                                <span class="text-sm font-semibold text-heading" x-text="$t('lists.' + list.nameKey)"></span>
                                <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-muted dark:bg-gray-800" x-text="grouped[list.id].length"></span>
                            </div>
                            <button type="button" @click="startAdd(list.id)" class="text-muted transition hover:text-brand-500" :aria-label="$t('board.addCard')">
                                <x-icon name="plus" :size="16" />
                            </button>
                        </div>

                        <div class="flex flex-1 flex-col gap-2.5 overflow-y-auto no-scrollbar" style="min-height: 60px">
                            <template x-for="(card, i) in grouped[list.id]" :key="card.id">
                                <div @dragover.prevent.stop="overList = list.id; overIndex = ($event.clientY - $event.currentTarget.getBoundingClientRect().top > $event.currentTarget.getBoundingClientRect().height / 2) ? i + 1 : i">
                                    <div x-show="overIndex === i && overList === list.id && dragId !== null" class="my-1 h-0.5 rounded-full bg-brand-500"></div>

                                    {{-- Task card --}}
                                    <div draggable="true"
                                        @dragstart="onDragStart($event, card.id)"
                                        @dragend="onDragEnd()"
                                        @click="openCard(card.id)"
                                        class="surface-card cursor-grab rounded-xl border p-3 shadow-theme-xs transition active:cursor-grabbing hover:shadow-theme-md"
                                        :class="dragId === card.id ? 'opacity-40' : ''">
                                        <template x-if="card.labelIds.length">
                                            <div class="mb-2 flex flex-wrap gap-1">
                                                <template x-for="lid in card.labelIds" :key="lid"><x-pm.label-pill id="lid" size="sm" /></template>
                                            </div>
                                        </template>
                                        <p class="text-sm font-medium text-heading" x-text="card.title"></p>
                                        <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-muted">
                                            <x-pm.priority-pill priority="card.priority" size="sm" />
                                            <template x-if="card.dueDate">
                                                <span class="inline-flex items-center gap-1" :class="window.pmHelpers.isOverdue(card.dueDate) && card.list !== 'done' ? 'text-error-500' : ''">
                                                    <x-icon name="calendar" :size="13" /> <span x-text="$date(card.dueDate)"></span>
                                                </span>
                                            </template>
                                            <template x-if="card.checklist.length">
                                                <span class="inline-flex items-center gap-1"><x-icon name="list-checks" :size="13" /> <span x-text="`${card.checklist.filter(i => i.done).length}/${card.checklist.length}`"></span></span>
                                            </template>
                                            <template x-if="card.comments.length">
                                                <span class="inline-flex items-center gap-1"><x-icon name="message-square" :size="13" /> <span x-text="card.comments.length"></span></span>
                                            </template>
                                            <template x-if="card.attachments.length">
                                                <span class="inline-flex items-center gap-1"><x-icon name="paperclip" :size="13" /> <span x-text="card.attachments.length"></span></span>
                                            </template>
                                        </div>
                                        <template x-if="card.checklist.length && $store.pm.checklistPercent(card) > 0">
                                            <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                                <div class="h-1.5 rounded-full bg-success-500" :style="`width: ${$store.pm.checklistPercent(card)}%`"></div>
                                            </div>
                                        </template>
                                        <template x-if="card.assigneeIds.length">
                                            <div class="mt-3 flex items-center justify-end border-t border-themed pt-2.5">
                                                <x-pm.avatar-group members="$store.pm.membersByIds(card.assigneeIds)" :max="3" size="xs" />
                                            </div>
                                        </template>
                                    </div>

                                    <div x-show="overIndex === i + 1 && i === grouped[list.id].length - 1 && overList === list.id && dragId !== null" class="my-1 h-0.5 rounded-full bg-brand-500"></div>
                                </div>
                            </template>

                            <template x-if="grouped[list.id].length === 0">
                                <div class="flex flex-1 items-center justify-center rounded-xl border border-dashed border-themed py-6 text-xs text-muted" x-text="$t('board.dropHere')"></div>
                            </template>

                            {{-- Inline add card --}}
                            <template x-if="addingList === list.id">
                                <div class="surface-card rounded-xl border p-2">
                                    <textarea x-ref="addInput" x-model="newTitle" rows="2"
                                        @keydown.enter.prevent="submitAdd(list.id)"
                                        @keydown.escape="addingList = null"
                                        :placeholder="$t('board.cardTitlePlaceholder')"
                                        class="focus-ring w-full resize-none rounded-lg border border-themed bg-transparent p-2 text-sm text-body placeholder:text-muted"></textarea>
                                    <div class="mt-2 flex gap-2">
                                        <button type="button" @click="submitAdd(list.id)" class="rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-medium text-white hover:bg-brand-600" x-text="$t('board.addCard')"></button>
                                        <button type="button" @click="addingList = null" class="rounded-lg px-3 py-1.5 text-xs font-medium text-muted hover:text-body" x-text="$t('common.cancel')"></button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <button type="button" x-show="addingList !== list.id" @click="startAdd(list.id)"
                            class="mt-2.5 flex items-center gap-2 rounded-lg px-2 py-2 text-sm font-medium text-muted transition hover:bg-gray-50 hover:text-brand-500 dark:hover:bg-white/5">
                            <x-icon name="plus" :size="15" /> <span x-text="$t('board.addCard')"></span>
                        </button>
                    </div>
                </template>

                {{-- Add column placeholder (lists are fixed) --}}
                <div class="flex w-72 shrink-0 items-start">
                    <button type="button" disabled :title="$t('board.fixedListsHint')"
                        class="flex w-full items-center justify-center gap-2 rounded-2xl border border-dashed border-themed py-3 text-sm font-medium text-muted opacity-60">
                        <x-icon name="plus" :size="16" /> <span x-text="$t('board.addColumn')"></span>
                    </button>
                </div>
            </div>

            {{-- Task modal --}}
            <x-pm.task-modal />
        </div>

        @push('scripts')
            <script>
                function boardPage(projectId, boardId) {
                    return {
                        projectId, boardId,
                        lists: window.pmHelpers.lists(),
                        labels: window.pmHelpers.labels(),
                        assigneeId: '', labelId: '',
                        dragId: null, overList: null, overIndex: null,
                        addingList: null, newTitle: '',
                        openCardId: null,

                        get project() { return $store.pm.project(this.projectId); },
                        get projMembers() { return this.project ? $store.pm.membersByIds(this.project.memberIds) : []; },
                        get progress() { return this.project ? $store.pm.projectProgress(this.project) : 0; },
                        get grouped() {
                            return $store.pm.cardsByList(this.boardId, {
                                assigneeId: this.assigneeId ? Number(this.assigneeId) : null,
                                labelId: this.labelId || null,
                            });
                        },

                        onDragStart(e, cardId) {
                            this.dragId = cardId;
                            e.dataTransfer.effectAllowed = 'move';
                            e.dataTransfer.setData('text/plain', String(cardId));
                        },
                        onDragEnd() { this.dragId = null; this.overList = null; this.overIndex = null; },
                        onDrop(list, index) {
                            if (this.dragId != null) {
                                const card = $store.pm.card(this.dragId);
                                const changedList = card && card.list !== list;
                                $store.pm.moveCard(this.dragId, list, index == null ? undefined : index);
                                if (changedList) {
                                    const l = window.pmHelpers.getList(list);
                                    $store.ui.notifySuccess($t('board.moved', { list: $t('lists.' + l.nameKey) }));
                                }
                            }
                            this.dragId = null; this.overList = null; this.overIndex = null;
                        },
                        startAdd(list) {
                            this.addingList = list; this.newTitle = '';
                            this.$nextTick(() => this.$refs.addInput && this.$refs.addInput.focus());
                        },
                        submitAdd(list) {
                            const title = this.newTitle.trim();
                            if (title) {
                                $store.pm.addCard(this.boardId, list, { title });
                                $store.ui.notifySuccess($t('board.cardAdded'));
                            }
                            this.newTitle = ''; this.addingList = null;
                        },
                        openCard(id) { this.openCardId = id; this.$dispatch('open-task', { id }); },
                    };
                }
            </script>
        @endpush
    @endif
</x-layout.app>
