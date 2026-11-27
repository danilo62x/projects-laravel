import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES, formatDate, fromNow } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const PM = window.PM || {};
const LISTS = () => PM.lists || [];
const getList = (id) => LISTS().find((l) => l.id === id) || LISTS()[0] || null;

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('fromNow', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return fromNow(iso, i18n.lang);
});
Alpine.magic('tArray', () => (key) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: pm-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('pm-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('pm-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    // Surface the cookie banner on first visit (no choice persisted yet).
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: pm-auth ───────────────────────────────────────────────
Alpine.store('auth', {
  user: load('pm-auth', { user: null }).user ?? null,

  init() {
    // Sync from server session (set on the page) on first load if present.
    if (PM.user && !this.user) {
      this.user = PM.user;
    }
    Alpine.effect(() => {
      this.user;
      save('pm-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── PM data store — key: pm-data ────────────────────────────────────────────
// Mirrors projects/react stores/pm.ts: members / projects / cards / activity
// with the same add/update/remove/move/toggle logic and id sequence (seq=5000).
let seq = 5000;
const nextId = () => ++seq;
const PEOPLE = ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'];
function imgHash(s) { s = String(s); let h = 0; for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; }
function unsplash(id, w, h) { return `https://images.unsplash.com/photo-${id}?w=${w}&h=${h}&fit=crop&q=70&auto=format`; }
const av = (id) => unsplash(PEOPLE[imgHash('person-' + id) % PEOPLE.length], 96, 96);
const today = () => new Date().toISOString().slice(0, 10);

/** Cards of a board+list sorted by current order. */
function listCards(cards, boardId, list) {
  return cards
    .filter((c) => c.boardId === boardId && c.list === list)
    .sort((a, b) => a.order - b.order);
}

const savedData = load('pm-data', {});
Alpine.store('pm', {
  members: savedData.members ?? (PM.members || []),
  projects: savedData.projects ?? (PM.projects || []),
  cards: savedData.cards ?? (PM.cards || []),
  activity: savedData.activity ?? (PM.activity || []),
  currentMemberId: savedData.currentMemberId ?? (PM.currentMemberId ?? 1),

  init() {
    Alpine.effect(() => {
      this.members.length;
      this.projects.length;
      this.cards.length;
      this.activity.length;
      // Touch a few card fields so edits (move/checklist/comments) persist too.
      this.cards.forEach((c) => { c.list; c.order; c.checklist.length; c.comments.length; });
      save('pm-data', {
        members: this.members,
        projects: this.projects,
        cards: this.cards,
        activity: this.activity,
        currentMemberId: this.currentMemberId,
      });
    });
  },

  // ── Projects ──
  addProject(p) {
    const id = nextId();
    const project = { ...p, id, boardId: id, createdAt: today() };
    this.projects.unshift(project);
    return project;
  },
  updateProject(id, patch) {
    const p = this.projects.find((x) => x.id === id);
    if (p) Object.assign(p, patch);
  },
  removeProject(id) {
    const project = this.projects.find((p) => p.id === id);
    const i = this.projects.findIndex((p) => p.id === id);
    if (i !== -1) this.projects.splice(i, 1);
    if (project) this.cards = this.cards.filter((c) => c.boardId !== project.boardId);
  },

  // ── Cards ──
  addCard(boardId, list, data) {
    const id = nextId();
    const order = listCards(this.cards, boardId, list).length;
    const card = {
      id,
      boardId,
      list,
      order,
      title: data.title,
      description: data.description ?? '',
      labelIds: data.labelIds ?? [],
      assigneeIds: data.assigneeIds ?? [],
      priority: data.priority ?? 'medium',
      dueDate: data.dueDate ?? null,
      checklist: data.checklist ?? [],
      comments: data.comments ?? [],
      attachments: data.attachments ?? [],
      createdAt: new Date().toISOString(),
    };
    this.cards.push(card);
    const project = this.projects.find((p) => p.boardId === boardId);
    this.activity.unshift({
      id: nextId(), kind: 'created', memberId: this.currentMemberId,
      cardTitle: card.title, projectId: project?.id ?? 0, createdAt: new Date().toISOString(),
    });
    return card;
  },
  updateCard(id, patch) {
    const c = this.cards.find((x) => x.id === id);
    if (c) Object.assign(c, patch);
  },
  removeCard(id) {
    const i = this.cards.findIndex((c) => c.id === id);
    if (i !== -1) this.cards.splice(i, 1);
  },

  /**
   * Kanban move: relocate a card to `toList` at index `toIndex` (append when
   * undefined), re-sequencing `order` on both source and target lists so
   * reordering within a column AND moving across columns both work.
   */
  moveCard(cardId, toList, toIndex) {
    const card = this.cards.find((c) => c.id === cardId);
    if (!card) return;
    const boardId = card.boardId;
    const fromList = card.list;

    const target = listCards(this.cards, boardId, toList).filter((c) => c.id !== cardId);
    const index = toIndex == null || toIndex > target.length ? target.length : Math.max(0, toIndex);
    const newTarget = [...target.slice(0, index), card, ...target.slice(index)];

    const orderMap = new Map();
    newTarget.forEach((c, i) => orderMap.set(c.id, { list: toList, order: i }));
    if (fromList !== toList) {
      listCards(this.cards, boardId, fromList)
        .filter((c) => c.id !== cardId)
        .forEach((c, i) => orderMap.set(c.id, { list: fromList, order: i }));
    }

    const moved = fromList !== toList;
    this.cards.forEach((c) => {
      const o = orderMap.get(c.id);
      if (o) { c.list = o.list; c.order = o.order; }
    });

    if (moved) {
      const project = this.projects.find((p) => p.boardId === boardId);
      this.activity.unshift({
        id: nextId(), kind: toList === 'done' ? 'completed' : 'moved',
        memberId: this.currentMemberId, cardTitle: card.title,
        projectId: project?.id ?? 0, createdAt: new Date().toISOString(), meta: toList,
      });
    }
  },

  // ── Checklist ──
  toggleChecklistItem(cardId, itemId) {
    const c = this.cards.find((x) => x.id === cardId);
    if (!c) return;
    const item = c.checklist.find((i) => i.id === itemId);
    if (item) item.done = !item.done;
  },
  addChecklistItem(cardId, text) {
    const c = this.cards.find((x) => x.id === cardId);
    if (c) c.checklist.push({ id: nextId(), text, done: false });
  },
  removeChecklistItem(cardId, itemId) {
    const c = this.cards.find((x) => x.id === cardId);
    if (!c) return;
    const i = c.checklist.findIndex((it) => it.id === itemId);
    if (i !== -1) c.checklist.splice(i, 1);
  },

  // ── Comments ──
  addComment(cardId, body) {
    const c = this.cards.find((x) => x.id === cardId);
    if (c) c.comments.push({ id: nextId(), authorId: this.currentMemberId, body, createdAt: new Date().toISOString() });
  },

  // ── Members ──
  addMember(m) {
    const id = nextId();
    const member = { ...m, id, avatar: av(id) };
    this.members.push(member);
    return member;
  },

  // ── Lookups / derived ──
  memberName(id) {
    if (id == null) return '—';
    return this.members.find((m) => m.id === id)?.name ?? '—';
  },
  membersByIds(ids) {
    return ids.map((id) => this.members.find((m) => m.id === id)).filter(Boolean);
  },
  member(id) {
    return this.members.find((m) => m.id === id) || null;
  },
  project(id) {
    return this.projects.find((p) => p.id === id) || null;
  },
  projectByBoard(boardId) {
    return this.projects.find((p) => p.boardId === boardId) || null;
  },
  card(id) {
    return this.cards.find((c) => c.id === id) || null;
  },
  /** Cards of a board grouped by list id, each sorted by `order`, optionally filtered. */
  cardsByList(boardId, filters = {}) {
    const out = {};
    for (const l of LISTS()) out[l.id] = [];
    let cards = this.cards.filter((c) => c.boardId === boardId);
    if (filters.assigneeId != null) cards = cards.filter((c) => c.assigneeIds.includes(filters.assigneeId));
    if (filters.labelId) cards = cards.filter((c) => c.labelIds.includes(filters.labelId));
    for (const card of cards) (out[card.list] ??= []).push(card);
    for (const l of LISTS()) out[l.id].sort((a, b) => a.order - b.order);
    return out;
  },
  checklistPercent(card) {
    if (!card.checklist.length) return 0;
    const done = card.checklist.filter((i) => i.done).length;
    return Math.round((done / card.checklist.length) * 100);
  },
  projectProgress(project) {
    const list = this.cards.filter((c) => c.boardId === project.boardId);
    if (!list.length) return 0;
    const done = list.filter((c) => c.list === 'done').length;
    return Math.round((done / list.length) * 100);
  },
  projectCardCount(project) {
    return this.cards.filter((c) => c.boardId === project.boardId).length;
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
function isOverdue(iso) {
  if (!iso) return false;
  const due = new Date(iso);
  const now = new Date();
  now.setHours(0, 0, 0, 0);
  return due < now;
}
function isToday(iso) {
  if (!iso) return false;
  return new Date(iso).toDateString() === new Date().toDateString();
}
function sameDay(a, b) {
  return a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate();
}

window.pmHelpers = {
  lists: LISTS,
  getList,
  priorities: () => PM.priorities || [],
  getPriority: (id) => (PM.priorities || []).find((p) => p.id === id) || (PM.priorities || [])[0] || null,
  labels: () => PM.labels || [],
  getLabel: (id) => (PM.labels || []).find((l) => l.id === id) || null,
  weekActivity: () => PM.weekActivity || { categories: [], created: [], completed: [] },
  burndown: () => PM.burndown || { categories: [], ideal: [], actual: [] },
  isOverdue,
  isToday,
  sameDay,
  formatDate: (iso) => formatDate(iso, i18n.lang),
  fromNow: (iso) => fromNow(iso, i18n.lang),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
