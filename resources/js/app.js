import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES, formatCurrency, formatCompact, formatDate, formatDateTime, formatTime, formatNumber } from './i18n.js';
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

const round = (n) => Math.round(n * 100) / 100;
const SL = window.SL || {};

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('datetime', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDateTime(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatTime(iso, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatNumber(value, i18n.lang);
});
Alpine.magic('tArray', () => (key) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});
// Convenience: call any window.slHelpers fn reactively to the language.
Alpine.magic('slH', () => (name, ...args) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  const fn = window.slHelpers && window.slHelpers[name];
  return typeof fn === 'function' ? fn(...args) : undefined;
});

// ─── UI store — key: sl-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('sl-ui', {});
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
      save('sl-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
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

// ─── Auth store — key: sl-auth (demo recepcao@salao.com / demo123) ───────────
Alpine.store('auth', {
  user: load('sl-auth', { user: null }).user ?? null,

  init() {
    if (SL.user && !this.user) {
      this.user = SL.user;
    }
    Alpine.effect(() => {
      this.user;
      save('sl-auth', { user: this.user });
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

// ─── Booking wizard store — key: sl-booking ──────────────────────────────────
// Mirrors salon/react stores/booking.ts: 0 service → 1 professional → 2
// date+time → 3 details → 4 confirmation, persisted so a half-finished booking
// survives a refresh.
const EMPTY_CONTACT = { name: '', email: '', phone: '', notes: '' };
const savedBooking = load('sl-booking', {});
Alpine.store('booking', {
  step: savedBooking.step ?? 0,
  serviceId: savedBooking.serviceId ?? null,
  professionalId: savedBooking.professionalId ?? null,
  date: savedBooking.date ?? null,
  time: savedBooking.time ?? null,
  contact: savedBooking.contact ?? { ...EMPTY_CONTACT },

  init() {
    Alpine.effect(() => {
      this.step;
      this.serviceId;
      this.professionalId;
      this.date;
      this.time;
      this.contact.name;
      save('sl-booking', {
        step: this.step,
        serviceId: this.serviceId,
        professionalId: this.professionalId,
        date: this.date,
        time: this.time,
        contact: this.contact,
      });
    });
  },

  setStep(step) {
    this.step = step;
  },
  next() {
    this.step = Math.min(this.step + 1, 4);
  },
  back() {
    this.step = Math.max(this.step - 1, 0);
  },
  setService(id) {
    const changed = this.serviceId !== id;
    this.serviceId = id;
    if (changed) {
      this.professionalId = null;
      this.time = null;
    }
  },
  setProfessional(id) {
    this.professionalId = id;
    this.time = null;
  },
  setDate(date) {
    this.date = date;
    this.time = null;
  },
  setTime(time) {
    this.time = time;
  },
  setContact(patch) {
    this.contact = { ...this.contact, ...patch };
  },
  reset() {
    this.step = 0;
    this.serviceId = null;
    this.professionalId = null;
    this.date = null;
    this.time = null;
    this.contact = { ...EMPTY_CONTACT };
  },
});

// ─── Salon data store — key: sl-salon ────────────────────────────────────────
// Mirrors salon/react stores/salon.ts: services / professionals / products /
// appointments / commands / clients, with identical actions (bookAppointment,
// setAppointmentStatus, openCommand, addCommandItem, closeCommand, addService,
// addClient, …).
let idSeq = 6000;
const nextId = () => ++idSeq;
let cmdSeq = 9100;
let lineSeq = 7000;

function slugify(name) {
  return (name || '')
    .toLowerCase()
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '');
}

function recompute(items, discount) {
  const sub = items.reduce((s, i) => s + i.price * i.qty, 0);
  return Math.max(0, round(sub - discount));
}

const savedSalon = load('sl-salon', {});
Alpine.store('salon', {
  services: savedSalon.services ?? (SL.services || []),
  professionals: savedSalon.professionals ?? (SL.professionals || []),
  products: savedSalon.products ?? (SL.products || []),
  appointments: savedSalon.appointments ?? (SL.appointments || []),
  commands: savedSalon.commands ?? (SL.commands || []),
  clients: savedSalon.clients ?? (SL.clients || []),

  init() {
    Alpine.effect(() => {
      this.services.length;
      this.professionals.length;
      this.products.length;
      this.appointments.length;
      this.commands.length;
      this.clients.length;
      save('sl-salon', {
        services: this.services,
        professionals: this.professionals,
        products: this.products,
        appointments: this.appointments,
        commands: this.commands,
        clients: this.clients,
      });
    });
  },

  // ── Services ──
  addService(s) {
    const id = nextId();
    const service = {
      ...s,
      id,
      slug: `${slugify(s.name)}-${id}`,
      photo: s.photo ?? `https://images.unsplash.com/photo-${'1521590832167-7bcbfaa6381f,1562322140-8baeececf3df,1503951914875-452162b0f3f1,1604654894610-df63bc536371,1522337360788-8b13dee7a37e,1596755389378-c31d21fd1273,1470259078422-826894b933aa,1600948836101-f9ffda59d250,1516975080664-ed2fc6a32937,1571290274554-6a2eaa771e5f,1522338242992-e1a54906a8da,1633681926022-84c23e8cb2d6'.split(',')[id % 12]}?w=800&h=600&fit=crop&q=70&auto=format`,
    };
    this.services.unshift(service);
    return service;
  },
  updateService(id, patch) {
    const s = this.services.find((x) => x.id === id);
    if (s) Object.assign(s, patch);
  },
  toggleServiceActive(id) {
    const s = this.services.find((x) => x.id === id);
    if (s) s.active = !s.active;
  },

  // ── Professionals ──
  addProfessional(p) {
    const id = nextId();
    const pro = { ...p, id, slug: `${slugify(p.name)}-${id}` };
    this.professionals.unshift(pro);
    return pro;
  },
  updateProfessional(id, patch) {
    const p = this.professionals.find((x) => x.id === id);
    if (p) Object.assign(p, patch);
  },

  // ── Clients ──
  addClient(c) {
    const id = nextId();
    const client = {
      ...c,
      id,
      avatar: c.avatar ?? `https://images.unsplash.com/photo-${'1500648767791-00dcc994a43e,1494790108377-be9c29b29330,1507003211169-0a1dd7228f2d,1438761681033-6461ffad8d80,1633332755192-727a05c4013d,1573496359142-b8d87734a5a2'.split(',')[id % 6]}?w=120&h=120&fit=crop&q=70&auto=format`,
      since: new Date().toISOString().slice(0, 10),
      points: 0,
    };
    this.clients.unshift(client);
    return client;
  },
  updateClient(id, patch) {
    const c = this.clients.find((x) => x.id === id);
    if (c) Object.assign(c, patch);
  },

  // ── Appointments ──
  bookAppointment(a) {
    const id = nextId();
    const appointment = { commandId: null, ...a, id };
    this.appointments.unshift(appointment);
    return appointment;
  },
  updateAppointment(id, patch) {
    const a = this.appointments.find((x) => x.id === id);
    if (a) Object.assign(a, patch);
  },
  setAppointmentStatus(id, status) {
    const a = this.appointments.find((x) => x.id === id);
    if (a) a.status = status;
  },
  removeAppointment(id) {
    const i = this.appointments.findIndex((x) => x.id === id);
    if (i !== -1) this.appointments.splice(i, 1);
  },

  // ── Commands (comandas) ──
  openCommand(clientId, professionalId, appointmentId = null) {
    const id = ++cmdSeq;
    const command = {
      id,
      code: `C-${String(id).padStart(6, '0')}`,
      clientId,
      professionalId,
      items: [],
      status: 'aberta',
      discount: 0,
      total: 0,
      payment: null,
      appointmentId,
      openedAt: new Date().toISOString(),
      closedAt: null,
    };
    this.commands.unshift(command);
    if (appointmentId) {
      const a = this.appointments.find((x) => x.id === appointmentId);
      if (a) {
        a.commandId = id;
        a.status = 'em_atendimento';
      }
    }
    return command;
  },

  addCommandItem(commandId, kind, refId, qty = 1) {
    const cmd = this.commands.find((c) => c.id === commandId);
    if (!cmd) return;
    let name = '';
    let price = 0;
    let professionalId = null;
    if (kind === 'servico') {
      const svc = this.services.find((s) => s.id === refId);
      if (!svc) return;
      name = svc.name;
      price = svc.price;
      professionalId = cmd.professionalId ?? null;
    } else {
      const p = this.products.find((pr) => pr.id === refId);
      if (!p) return;
      name = p.name;
      price = p.price;
    }
    const existing = cmd.items.find((i) => i.kind === kind && i.refId === refId);
    if (existing) {
      existing.qty += qty;
    } else {
      cmd.items.push({ id: ++lineSeq, kind, refId, name, price, qty, professionalId });
    }
    cmd.total = recompute(cmd.items, cmd.discount);
  },
  removeCommandItem(commandId, itemId) {
    const cmd = this.commands.find((c) => c.id === commandId);
    if (!cmd) return;
    const i = cmd.items.findIndex((x) => x.id === itemId);
    if (i !== -1) cmd.items.splice(i, 1);
    cmd.total = recompute(cmd.items, cmd.discount);
  },
  setCommandItemQty(commandId, itemId, qty) {
    const cmd = this.commands.find((c) => c.id === commandId);
    if (!cmd) return;
    const item = cmd.items.find((x) => x.id === itemId);
    if (item) item.qty = Math.max(1, qty);
    cmd.total = recompute(cmd.items, cmd.discount);
  },
  setCommandDiscount(commandId, discount) {
    const cmd = this.commands.find((c) => c.id === commandId);
    if (!cmd) return;
    const sub = cmd.items.reduce((s, i) => s + i.price * i.qty, 0);
    cmd.discount = Math.max(0, Math.min(sub, round(discount)));
    cmd.total = recompute(cmd.items, cmd.discount);
  },

  closeCommand(commandId, payment) {
    const cmd = this.commands.find((c) => c.id === commandId);
    if (!cmd || cmd.status === 'fechada') return cmd;
    cmd.status = 'fechada';
    cmd.payment = payment;
    cmd.closedAt = new Date().toISOString();
    // decrement stock for products
    cmd.items.forEach((line) => {
      if (line.kind === 'produto') {
        const p = this.products.find((x) => x.id === line.refId);
        if (p) p.stock = Math.max(0, p.stock - line.qty);
      }
    });
    // complete the linked appointment
    if (cmd.appointmentId) {
      const a = this.appointments.find((x) => x.id === cmd.appointmentId);
      if (a) a.status = 'concluido';
    }
    // award loyalty points (1 pt per R$10 spent)
    const earned = Math.floor(cmd.total / 10);
    const client = this.clients.find((c) => c.id === cmd.clientId);
    if (client) client.points += earned;
    return cmd;
  },

  // ── Lookups ──
  serviceById(id) {
    return this.services.find((s) => s.id === id) ?? null;
  },
  professionalById(id) {
    return this.professionals.find((p) => p.id === id) ?? null;
  },
  clientById(id) {
    return this.clients.find((c) => c.id === id) ?? null;
  },
  productById(id) {
    return this.products.find((p) => p.id === id) ?? null;
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
// Ported from salon/react src/data/query.ts + lib/format.ts.
const CATEGORIES = ['corte', 'barba', 'coloracao', 'manicure', 'escova'];

function ymd(d) {
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
}
function dateFromYmd(key) {
  const [y, m, d] = key.split('-').map(Number);
  return new Date(y, m - 1, d);
}
function minutesToLabel(mins) {
  const h = Math.floor(mins / 60);
  const m = mins % 60;
  return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
}

function professionalsForService(pros, serviceId) {
  return pros.filter((p) => p.active && p.serviceIds.includes(serviceId));
}

function searchServices(list, query) {
  const q = (query || '').trim().toLowerCase();
  if (!q) return list;
  return list.filter(
    (s) => s.name.toLowerCase().includes(q) || s.description.toLowerCase().includes(q)
  );
}

function servicesByCategory(list) {
  const out = {};
  for (const c of CATEGORIES) out[c] = [];
  for (const s of list) {
    (out[s.category] ??= []).push(s);
  }
  return out;
}

/**
 * Generate the bookable time slots for a professional on a given day.
 * A slot is produced every `step` minutes. It is available when the service
 * fits inside the work window and does not overlap a non-cancelled booking.
 */
function generateSlots(professional, service, dayKey, appointments, step = 30) {
  const date = dateFromYmd(dayKey);
  const weekday = date.getDay();
  const window = professional.schedule[weekday];
  if (!window) return [];

  const [startH, endH] = window;
  const open = startH * 60;
  const close = endH * 60;

  const busy = appointments
    .filter(
      (a) =>
        a.professionalId === professional.id &&
        a.status !== 'cancelado' &&
        ymd(new Date(a.datetime)) === dayKey
    )
    .map((a) => {
      const d = new Date(a.datetime);
      const s = d.getHours() * 60 + d.getMinutes();
      return [s, s + a.duration];
    });

  const now = new Date();
  const isTodayKey = dayKey === ymd(now);
  const nowMins = now.getHours() * 60 + now.getMinutes();

  const slots = [];
  for (let t = open; t + service.duration <= close; t += step) {
    const overlaps = busy.some(([bs, be]) => t < be && t + service.duration > bs);
    const past = isTodayKey && t <= nowMins;
    slots.push({ label: minutesToLabel(t), start: t, available: !overlaps && !past });
  }
  return slots;
}

function appointmentsForDay(list, dayKey) {
  return list
    .filter((a) => ymd(new Date(a.datetime)) === dayKey)
    .sort((a, b) => +new Date(a.datetime) - +new Date(b.datetime));
}

function appointmentsByProfessional(list, dayKey) {
  const out = {};
  for (const a of appointmentsForDay(list, dayKey)) {
    (out[a.professionalId] ??= []).push(a);
  }
  return out;
}

function appointmentsForClient(list, clientId) {
  return list
    .filter((a) => a.clientId === clientId)
    .sort((a, b) => +new Date(b.datetime) - +new Date(a.datetime));
}

function filterAppointments(list, services, clients, f) {
  let out = list;
  if (f.query) {
    const q = f.query.trim().toLowerCase();
    out = out.filter((a) => {
      const svc = services.find((s) => s.id === a.serviceId);
      const cli = clients.find((c) => c.id === a.clientId);
      return (
        (svc?.name.toLowerCase().includes(q) ?? false) ||
        (cli?.name.toLowerCase().includes(q) ?? false)
      );
    });
  }
  if (f.professionalId != null) out = out.filter((a) => a.professionalId === f.professionalId);
  if (f.status) out = out.filter((a) => a.status === f.status);
  return out;
}

function paginate(list, page, pageSize) {
  const start = (page - 1) * pageSize;
  return list.slice(start, start + pageSize);
}

function occupancy(appointments, professionals) {
  const todayKey = ymd(new Date());
  const weekday = new Date().getDay();
  return professionals
    .filter((p) => p.active)
    .map((p) => {
      const window = p.schedule[weekday];
      const available = window ? (window[1] - window[0]) * 60 : 0;
      const booked = appointments
        .filter(
          (a) =>
            a.professionalId === p.id &&
            a.status !== 'cancelado' &&
            ymd(new Date(a.datetime)) === todayKey
        )
        .reduce((s, a) => s + a.duration, 0);
      return {
        professionalId: p.id,
        name: p.name,
        booked,
        available,
        rate: available > 0 ? Math.round((booked / available) * 100) : 0,
      };
    });
}

function computeMetrics(appointments, commands, professionals) {
  const todayKey = ymd(new Date());

  const todayAppointments = appointments.filter(
    (a) => ymd(new Date(a.datetime)) === todayKey && a.status !== 'cancelado'
  ).length;

  const closedToday = commands.filter(
    (c) => c.status === 'fechada' && c.closedAt && ymd(new Date(c.closedAt)) === todayKey
  );
  const revenue = closedToday.reduce((s, c) => s + c.total, 0);
  const avgTicket = closedToday.length ? revenue / closedToday.length : 0;

  const occ = occupancy(appointments, professionals);
  const totalBooked = occ.reduce((s, o) => s + o.booked, 0);
  const totalAvail = occ.reduce((s, o) => s + o.available, 0);
  const occupancyRate = totalAvail > 0 ? Math.round((totalBooked / totalAvail) * 100) : 0;

  return {
    todayAppointments,
    revenue: round(revenue),
    avgTicket: round(avgTicket),
    occupancy: occupancyRate,
  };
}

function topServices(appointments, services, limit = 5) {
  const map = new Map();
  for (const a of appointments) {
    if (a.status === 'cancelado') continue;
    const svc = services.find((s) => s.id === a.serviceId);
    if (!svc) continue;
    const cur = map.get(a.serviceId) ?? { serviceId: a.serviceId, name: svc.name, count: 0, revenue: 0 };
    cur.count += 1;
    cur.revenue += a.price;
    map.set(a.serviceId, cur);
  }
  return [...map.values()].sort((a, b) => b.count - a.count).slice(0, limit);
}

function revenueSeries(commands, days = 14) {
  const points = [];
  const now = new Date();
  for (let i = days - 1; i >= 0; i--) {
    const d = new Date(now);
    d.setDate(d.getDate() - i);
    const dayStr = ymd(d);
    const onDay = commands.filter(
      (c) => c.status === 'fechada' && c.closedAt && ymd(new Date(c.closedAt)) === dayStr
    );
    points.push({
      date: dayStr,
      total: round(onDay.reduce((s, c) => s + c.total, 0)),
      count: onDay.length,
    });
  }
  return points;
}

function commissions(commands, professionals) {
  const revenueByPro = new Map();
  for (const c of commands) {
    if (c.status !== 'fechada') continue;
    for (const it of c.items) {
      if (it.kind !== 'servico' || it.professionalId == null) continue;
      revenueByPro.set(it.professionalId, (revenueByPro.get(it.professionalId) ?? 0) + it.price * it.qty);
    }
  }
  return professionals
    .map((p) => {
      const revenue = round(revenueByPro.get(p.id) ?? 0);
      return {
        professionalId: p.id,
        name: p.name,
        revenue,
        percent: p.commission,
        amount: round(revenue * (p.commission / 100)),
      };
    })
    .filter((r) => r.revenue > 0)
    .sort((a, b) => b.amount - a.amount);
}

function filterClients(list, query) {
  const q = (query || '').trim().toLowerCase();
  if (!q) return list;
  return list.filter(
    (c) =>
      c.name.toLowerCase().includes(q) ||
      c.email.toLowerCase().includes(q) ||
      c.phone.includes(q)
  );
}

function formatDuration(mins) {
  const h = Math.floor(mins / 60);
  const m = mins % 60;
  if (h === 0) return `${m}min`;
  if (m === 0) return `${h}h`;
  return `${h}h${String(m).padStart(2, '0')}`;
}

window.slHelpers = {
  CATEGORIES,
  ymd,
  dateFromYmd,
  professionalsForService,
  searchServices,
  servicesByCategory,
  generateSlots,
  appointmentsForDay,
  appointmentsByProfessional,
  appointmentsForClient,
  filterAppointments,
  paginate,
  occupancy,
  computeMetrics,
  topServices,
  revenueSeries,
  commissions,
  filterClients,
  formatDuration,
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatNumber: (v) => formatNumber(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatDateTime: (iso) => formatDateTime(iso, i18n.lang),
  formatTime: (iso) => formatTime(iso, i18n.lang),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
