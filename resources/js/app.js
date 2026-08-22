import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import ApexCharts from 'apexcharts';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatCurrencyCompact,
  formatCompact,
  formatDate,
  formatDateTime,
  formatDayMonth,
  formatTime,
  formatNumber,
  formatPercent,
  toInputDateTime,
  fromInputDateTime,
} from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (homePage(), lotPage(), …) são funções declaradas
// num <script>, fora do escopo de expressão do Alpine — que é onde o with(scope)
// coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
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
window.ApexCharts = ApexCharts;

// ─── localStorage helpers (espelham o persist do zustand) ───────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // o persist do zustand embrulha o estado em { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state, version = 0) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version }));
  } catch (_) {}
}

const AU = window.AU || {};
const clone = (value) => JSON.parse(JSON.stringify(value ?? null));
const nextId = (rows) => (rows.length ? Math.max(...rows.map((r) => r.id)) + 1 : 1);

// ===========================================================================
// Imagens — porte de auction/react src/data/mock.ts
// Nunca use picsum.photos: a URL é determinística por semente.
// ===========================================================================
const IMG = {
  work: [
    '1497366216548-37526070297c',
    '1497366811353-6870744d04b2',
    '1542744173-8e7e53415bb0',
    '1568992687947-868a62a9f521',
    '1521737711867-e3b97375f902',
    '1504384308090-c894fdcc538d',
    '1560264280-88b68371db39',
    '1486312338219-ce68d2c6f44d',
    '1521791136064-7986c2920216',
    '1560472354-b33ff0c44a43',
    '1516321318423-f06f85e504b3',
    '1600880292203-757bb62b4baf',
  ],
  city: ['1477959858617-67f85cf4f1df', '1496568816309-51d7c20e3b21', '1480714378408-67cf0d13bc1b'],
  people: [
    '1500648767791-00dcc994a43e',
    '1494790108377-be9c29b29330',
    '1507003211169-0a1dd7228f2d',
    '1438761681033-6461ffad8d80',
    '1633332755192-727a05c4013d',
    '1573496359142-b8d87734a5a2',
  ],
};

function imgHash(s) {
  let h = 0;
  for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0;
  return h;
}

function imgCategory(seed) {
  const s = String(seed).toLowerCase();
  if (/avatar|leiloeir|participante|people|person|profile|user/.test(s)) return 'people';
  if (/apartamento|building|casa|cidade|city|galpao|imovel|predio|sala|terreno|urban/.test(s)) return 'city';
  return 'work';
}

function unsplash(id, w, h) {
  return `https://images.unsplash.com/photo-${id}?w=${w}&h=${h}&fit=crop&q=70&auto=format`;
}

/** URL determinística por semente — fotos de lote, capas de pregão e avatares. */
export function auImage(seed, w = 960, h = 640) {
  const ids = IMG[imgCategory(seed)];
  return unsplash(ids[imgHash('au-' + String(seed)) % ids.length], w, h);
}
window.auImage = auImage;

/** Participante que representa o visitante da demonstração. */
const VISITOR_BIDDER_ID = AU.visitorBidderId ?? 1;
window.VISITOR_BIDDER_ID = VISITOR_BIDDER_ID;

// ===========================================================================
// Consultas derivadas — porte 1:1 de auction/react src/data/query.ts
//
// Regra de ouro deste template: **nada de preço atual gravado no lote**. O
// preço vem sempre do maior lance não cancelado, então cancelar um lance
// recalcula preço, "ganhando" e arremate na mesma hora, sem recarregar.
// ===========================================================================
const MS_DAY = 86400000;
const MS_HOUR = 3600000;

const AUQ = {
  MS_DAY,
  MS_HOUR,

  // ---- Buscas ----
  auctionById: (list, id) => list.find((a) => a.id === id),
  auctionBySlug: (list, slug) => list.find((a) => a.slug === slug),
  lotById: (list, id) => list.find((l) => l.id === id),
  lotBySlug: (list, slug) => list.find((l) => l.slug === slug),
  bidderById: (list, id) => list.find((b) => b.id === id),
  categoryById: (list, id) => list.find((c) => c.id === id),
  categoryBySlug: (list, slug) => list.find((c) => c.slug === slug),
  auctioneerById: (list, id) => list.find((a) => a.id === id),
  awardOfLot: (list, lotId) => list.find((a) => a.lotId === lotId),

  // ---- Lances ----
  /** Lances válidos do lote, do mais recente para o mais antigo. */
  bidsOfLot(bids, lotId) {
    return bids
      .filter((b) => b.lotId === lotId && !b.canceled)
      .sort((a, b) => b.amount - a.amount || String(b.at).localeCompare(String(a.at)));
  },
  /** Histórico completo do lote, inclusive cancelados (área do leiloeiro). */
  allBidsOfLot(bids, lotId) {
    return bids.filter((b) => b.lotId === lotId).sort((a, b) => String(b.at).localeCompare(String(a.at)));
  },
  /** Maior lance não cancelado — a origem de todo preço exibido. */
  topBid(bids, lotId) {
    return AUQ.bidsOfLot(bids, lotId)[0];
  },
  /** Preço atual: derivado do maior lance válido, nunca gravado no lote. */
  currentPrice(lot, bids) {
    const top = AUQ.topBid(bids, lot.id);
    return top ? top.amount : lot.startPrice;
  },
  /** Mínimo aceito no próximo lance. */
  minimumBid(lot, bids) {
    const top = AUQ.topBid(bids, lot.id);
    return top ? top.amount + lot.increment : lot.startPrice;
  },
  bidCount(bids, lotId) {
    return bids.filter((b) => b.lotId === lotId && !b.canceled).length;
  },
  /** Quantos participantes distintos deram lance no lote. */
  bidderCount(bids, lotId) {
    return new Set(bids.filter((b) => b.lotId === lotId && !b.canceled).map((b) => b.bidderId)).size;
  },
  isWinning(bids, lotId, bidderId) {
    const top = AUQ.topBid(bids, lotId);
    return Boolean(top) && top.bidderId === bidderId;
  },
  /** O maior lance alcança o preço de reserva? Lote sem reserva sempre alcança. */
  reserveMet(lot, bids) {
    if (lot.reservePrice === null || lot.reservePrice === undefined) return true;
    const top = AUQ.topBid(bids, lot.id);
    return top ? top.amount >= lot.reservePrice : false;
  },
  /**
   * Lote encerrado sem venda porque a reserva não foi atingida — a página avisa
   * o participante sem nunca revelar o valor da reserva.
   */
  reserveUnmet(lot, bids) {
    return lot.status === 'sem-lance' && lot.reservePrice !== null && AUQ.bidCount(bids, lot.id) > 0;
  },
  /** Comissão do leiloeiro sobre o valor arrematado, arredondada em centavos. */
  commissionOf(amount, commissionPercent) {
    return Math.round(amount * commissionPercent) / 100;
  },
  /** "Marina Duarte" vira "M***a D***e" na vitrine pública. */
  maskName(name) {
    return String(name || '')
      .split(' ')
      .map((part) => (part.length <= 2 ? part : `${part[0]}***${part[part.length - 1]}`))
      .join(' ');
  },

  // ---- Lotes ----
  lotsOfAuction(lots, auctionId) {
    return lots.filter((l) => l.auctionId === auctionId).sort((a, b) => a.number - b.number);
  },
  lotsOfCategory(lots, categoryId) {
    return lots.filter((l) => l.categoryId === categoryId);
  },
  /** Lotes de pregões abertos que ainda aceitam lance. */
  liveLots(lots, auctions) {
    const open = new Set(auctions.filter((a) => a.status === 'aberto').map((a) => a.id));
    return lots.filter((l) => l.status === 'aberto' && open.has(l.auctionId));
  },
  /** Lotes ao vivo que encerram dentro das próximas `hours` horas. */
  closingWithin(lots, auctions, hours, now = Date.now()) {
    const limit = now + hours * MS_HOUR;
    return AUQ.liveLots(lots, auctions)
      .filter((l) => {
        const t = new Date(l.closesAt).getTime();
        return t > now && t <= limit;
      })
      .sort((a, b) => String(a.closesAt).localeCompare(String(b.closesAt)));
  },
  /** Lotes ao vivo ordenados por quem encerra primeiro. */
  closingSoon(lots, auctions, limit = 6, now = Date.now()) {
    return AUQ.liveLots(lots, auctions)
      .filter((l) => new Date(l.closesAt).getTime() > now)
      .sort((a, b) => String(a.closesAt).localeCompare(String(b.closesAt)))
      .slice(0, limit);
  },
  /** Lotes parecidos: mesma categoria, fora o próprio lote. */
  similarLots(lots, lot, limit = 4) {
    const same = lots.filter((l) => l.id !== lot.id && l.categoryId === lot.categoryId);
    const rest = lots.filter(
      (l) => l.id !== lot.id && l.categoryId !== lot.categoryId && l.auctionId === lot.auctionId
    );
    return [...same, ...rest].slice(0, limit);
  },
  sortLots(lots, bids, sort) {
    const copy = [...lots];
    switch (sort) {
      case 'price-asc':
        return copy.sort((a, b) => AUQ.currentPrice(a, bids) - AUQ.currentPrice(b, bids));
      case 'price-desc':
        return copy.sort((a, b) => AUQ.currentPrice(b, bids) - AUQ.currentPrice(a, bids));
      case 'bids':
        return copy.sort((a, b) => AUQ.bidCount(bids, b.id) - AUQ.bidCount(bids, a.id));
      case 'closing':
        return copy.sort((a, b) => String(a.closesAt).localeCompare(String(b.closesAt)));
      default:
        return copy.sort((a, b) => a.number - b.number);
    }
  },
  /** Busca simples por título, descrição e número do lote. */
  searchLots(lots, term) {
    const q = String(term || '').trim().toLowerCase();
    if (!q) return lots;
    return lots.filter(
      (l) =>
        l.title.toLowerCase().includes(q) || l.description.toLowerCase().includes(q) || String(l.number) === q
    );
  },

  // ---- Pregões ----
  auctionsByStatus(auctions, status) {
    return auctions.filter((a) => a.status === status);
  },
  /** Pregão em destaque na home: o aberto que encerra primeiro. */
  featuredAuction(auctions) {
    return AUQ.auctionsByStatus(auctions, 'aberto').sort((a, b) =>
      String(a.closesAt).localeCompare(String(b.closesAt))
    )[0];
  },
  /** Soma dos preços atuais dos lotes de um pregão. */
  auctionVolume(lots, bids, auctionId) {
    return AUQ.lotsOfAuction(lots, auctionId).reduce((sum, lot) => sum + AUQ.currentPrice(lot, bids), 0);
  },

  // ---- Arremates ----
  /** Arremates enriquecidos com lote, pregão, comprador e total. */
  awardRows(awards, lots, auctions, bidders) {
    return awards
      .map((award) => {
        const lot = AUQ.lotById(lots, award.lotId);
        if (!lot) return null;
        const auction = AUQ.auctionById(auctions, lot.auctionId);
        if (!auction) return null;
        return {
          award,
          lot,
          auction,
          bidder: AUQ.bidderById(bidders, award.bidderId),
          total: award.amount + award.commission,
        };
      })
      .filter(Boolean)
      .sort((a, b) => String(b.award.at).localeCompare(String(a.award.at)));
  },
  latestAwards(awards, lots, auctions, bidders, limit = 4) {
    return AUQ.awardRows(awards, lots, auctions, bidders).slice(0, limit);
  },

  // ---- Meus lances ----
  /**
   * Classifica os lotes em que o participante deu lance comparando o lance dele
   * com o maior lance de cada lote: ganhando, coberto ou arrematado.
   */
  myLots(lots, bids, bidderId) {
    const lotIds = [...new Set(bids.filter((b) => b.bidderId === bidderId && !b.canceled).map((b) => b.lotId))];
    return lotIds
      .map((lotId) => {
        const lot = AUQ.lotById(lots, lotId);
        const leading = AUQ.topBid(bids, lotId);
        const myBid = AUQ.bidsOfLot(bids, lotId).find((b) => b.bidderId === bidderId);
        if (!lot || !leading || !myBid) return null;
        const winning = leading.bidderId === bidderId;
        const group = lot.status === 'arrematado' && winning ? 'arrematado' : winning ? 'ganhando' : 'coberto';
        return { lot, group, myBid, leading };
      })
      .filter(Boolean)
      .sort((a, b) => String(a.lot.closesAt).localeCompare(String(b.lot.closesAt)));
  },
  myLotsByGroup(rows, group) {
    return rows.filter((r) => r.group === group);
  },

  // ---- Indicadores da área do leiloeiro ----
  openLotCount(lots, auctions) {
    return AUQ.liveLots(lots, auctions).length;
  },
  bidsToday(bids, now = Date.now()) {
    const start = new Date(now);
    start.setHours(0, 0, 0, 0);
    const from = start.getTime();
    return bids.filter((b) => !b.canceled && new Date(b.at).getTime() >= from).length;
  },
  /** Valor em disputa: soma do preço atual dos lotes ainda abertos. */
  valueInDispute(lots, auctions, bids) {
    return AUQ.liveLots(lots, auctions).reduce((sum, lot) => sum + AUQ.currentPrice(lot, bids), 0);
  },
  /** Taxa de arremate entre os lotes já encerrados (0..1). */
  sellThroughRate(lots) {
    const finished = lots.filter((l) => l.status === 'arrematado' || l.status === 'sem-lance');
    if (!finished.length) return 0;
    return finished.filter((l) => l.status === 'arrematado').length / finished.length;
  },
  /** Série de lances por dia nos últimos `days` dias. */
  bidsByDay(bids, days = 14, now = Date.now()) {
    const out = [];
    for (let i = days - 1; i >= 0; i--) {
      const day = new Date(now - i * MS_DAY);
      day.setHours(0, 0, 0, 0);
      const from = day.getTime();
      const to = from + MS_DAY;
      const value = bids.filter((b) => {
        if (b.canceled) return false;
        const t = new Date(b.at).getTime();
        return t >= from && t < to;
      }).length;
      out.push({ label: day.toISOString().slice(0, 10), value });
    }
    return out;
  },
  /** Lotes com mais lances, para o ranking do painel. */
  hottestLots(lots, bids, limit = 5) {
    return [...lots].sort((a, b) => AUQ.bidCount(bids, b.id) - AUQ.bidCount(bids, a.id)).slice(0, limit);
  },
  /** Lances mais recentes de todos os lotes. */
  recentBids(bids, limit = 8) {
    return bids
      .filter((b) => !b.canceled)
      .sort((a, b) => String(b.at).localeCompare(String(a.at)))
      .slice(0, limit);
  },

  // ---- Cronômetro ----
  /** Tempo restante até `iso`, calculado a partir do relógio da página. */
  timeLeft(iso, now) {
    const total = Math.max(0, new Date(iso).getTime() - (now || Date.now()));
    const seconds = Math.floor(total / 1000) % 60;
    const minutes = Math.floor(total / 60000) % 60;
    const hours = Math.floor(total / MS_HOUR) % 24;
    const days = Math.floor(total / MS_DAY);
    return { total, days, hours, minutes, seconds, urgent: total > 0 && total < MS_HOUR, expired: total === 0 };
  },

  /** Slug simples, usado ao criar pregões e lotes na área do leiloeiro. */
  slugify(value) {
    return String(value)
      .normalize('NFD')
      .replace(/[̀-ͯ]/g, '')
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/(^-|-$)/g, '');
  },
};

window.AUQ = AUQ;

/** Formatadores expostos para as fábricas de página (fora do escopo do Alpine). */
window.auFormat = {
  currency: (v) => formatCurrency(v ?? 0, i18n.lang),
  compact: (v) => formatCompact(v ?? 0, i18n.lang),
  currencyCompact: (v) => formatCurrencyCompact(v ?? 0, i18n.lang),
  number: (v) => formatNumber(v ?? 0, i18n.lang),
  percent: (v) => formatPercent(v ?? 0, i18n.lang),
  date: (iso) => (iso ? formatDate(iso, i18n.lang) : '—'),
  datetime: (iso) => (iso ? formatDateTime(iso, i18n.lang) : '—'),
  dayMonth: (iso) => (iso ? formatDayMonth(iso, i18n.lang) : '—'),
  toInputDateTime,
  fromInputDateTime,
};

// ─── Magics de i18n e formatação ────────────────────────────────────────────
// Cada magic toca o `ui.lang` reativo para que x-text/x-bind rodem de novo
// quando o idioma muda (deixa a interface inteira reativa à troca de idioma).
const touchLang = () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
};

Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('tArray', () => (key) => {
  touchLang();
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});
/** Moeda com centavos — lances, preços e comissões. */
Alpine.magic('money', () => (value) => {
  touchLang();
  return formatCurrency(value ?? 0, i18n.lang);
});
Alpine.magic('currency', () => (value) => {
  touchLang();
  return formatCurrency(value ?? 0, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  touchLang();
  return formatCompact(value ?? 0, i18n.lang);
});
Alpine.magic('moneyCompact', () => (value) => {
  touchLang();
  return formatCurrencyCompact(value ?? 0, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  touchLang();
  return formatNumber(value ?? 0, i18n.lang);
});
Alpine.magic('percent', () => (value) => {
  touchLang();
  return formatPercent(value ?? 0, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  touchLang();
  return iso ? formatDate(iso, i18n.lang) : '—';
});
Alpine.magic('datetime', () => (iso) => {
  touchLang();
  return iso ? formatDateTime(iso, i18n.lang) : '—';
});
Alpine.magic('time', () => (iso) => {
  touchLang();
  return iso ? formatTime(iso, i18n.lang) : '—';
});
Alpine.magic('dayMonth', () => (iso) => {
  touchLang();
  return iso ? formatDayMonth(iso, i18n.lang) : '—';
});
/** Consultas derivadas, disponíveis em qualquer expressão do Alpine. */
Alpine.magic('q', () => AUQ);
/** Imagem determinística por semente. */
Alpine.magic('img', () => (seed, w, h) => auImage(seed, w, h));

/**
 * Cronômetro pronto para o Blade — porte de components/au/Countdown.tsx.
 *
 * Lê `$store.clock.now`, então **um único** temporizador de 1 s move todos os
 * relógios da página; um `setInterval` por card travaria a lista.
 */
const pad = (n) => String(n).padStart(2, '0');
Alpine.magic('clock', () => (target, mode = 'closes') => {
  touchLang();
  const now = Alpine.store('clock') ? Alpine.store('clock').now : Date.now();
  const left = AUQ.timeLeft(target, now);
  const title = target ? new Date(target).toLocaleString() : '';

  if (left.expired) {
    return { ...left, icon: 'clock', tone: 'font-medium text-muted', label: '', text: i18n.t('countdown.ended'), title };
  }

  const tone =
    mode === 'opens'
      ? 'font-semibold text-brand-600 dark:text-brand-400'
      : left.urgent
        ? 'font-semibold text-error-500'
        : 'font-semibold text-heading';

  const text =
    left.days > 0
      ? `${left.days}${i18n.t('countdown.day')} ${pad(left.hours)}${i18n.t('countdown.hour')} ${pad(left.minutes)}${i18n.t('countdown.minute')}`
      : `${pad(left.hours)}:${pad(left.minutes)}:${pad(left.seconds)}`;

  return {
    ...left,
    icon: left.urgent ? 'timer' : 'clock',
    tone,
    label: mode === 'opens' ? i18n.t('countdown.opensIn') : i18n.t('countdown.endsIn'),
    text,
    title,
  };
});

// ===========================================================================
// Relógio global — chave do template
//
// É este único temporizador de 1 segundo (o `useNow()` do React) que move todos
// os cronômetros da página e encerra o lote vencido — o papel do `<LotSettler>`
// — sem ninguém recarregar nada.
// ===========================================================================
Alpine.store('clock', {
  now: Date.now(),
  init() {
    setInterval(() => {
      this.now = Date.now();
      const store = Alpine.store('auction');
      if (store) store.settleDue(this.now);
    }, 1000);
  },
});

// ─── UI store — chave: au-ui ────────────────────────────────────────────────
let toastId = 0;
const savedUi = load('au-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  /** Grade ou lista na vitrine de lotes — persistido. */
  lotView: savedUi.lotView ?? 'grid',
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.sidebarCollapsed;
      this.cookiesAccepted;
      this.lotView;
      this.applyTheme();
      save('au-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
        lotView: this.lotView,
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
  setLotView(view) {
    this.lotView = view;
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

// ─── Auth store — chave: au-auth (demo leiloeiro@martelo.com / demo123) ─────
Alpine.store('auth', {
  user: load('au-auth', { user: null }).user ?? null,

  init() {
    // A sessão do Laravel é a fonte da verdade: entrou pelo /login, o store
    // acompanha; saiu, o store esvazia.
    this.user = AU.user ?? null;
    Alpine.effect(() => {
      this.user;
      save('au-auth', { user: this.user });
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
  get initials() {
    if (!this.user) return '?';
    return this.user.name
      .split(' ')
      .slice(0, 2)
      .map((w) => (w[0] || '').toUpperCase())
      .join('');
  },
});

// ===========================================================================
// Auction store — chave: au-data
//
// Espelha auction/react src/stores/auction.ts: pregões, lotes, lances, tetos
// automáticos, participantes e arremates, com as mesmas ações (dar lance,
// cancelar lance, encerrar lote, robô de lance automático, CRUD).
// ===========================================================================
function seedAuction() {
  return {
    categories: clone(AU.categories || []),
    auctioneers: clone(AU.auctioneers || []),
    auctions: clone(AU.auctions || []),
    lots: clone(AU.lots || []),
    bids: clone(AU.bids || []),
    autoBids: clone(AU.autoBids || []),
    bidders: clone(AU.bidders || []),
    awards: clone(AU.awards || []),
    seededAt: AU.seededAt || Date.now(),
  };
}

/**
 * A semente é criada com datas relativas a "agora". Se a demonstração ficar
 * guardada no navegador por muito tempo, todos os lotes já estariam vencidos —
 * por isso a base é refeita depois de algumas horas.
 */
const SEED_TTL_MS = AU.seedTtlMs || 4 * MS_HOUR;
const savedAuction = load('au-data', null);
const freshEnough =
  savedAuction && Array.isArray(savedAuction.lots) && Date.now() - (savedAuction.seededAt || 0) <= SEED_TTL_MS;

/**
 * Robô de lance automático: enquanto houver um teto de outro participante acima
 * do lance atual, ele cobre pelo incremento mínimo.
 */
function runAutoBids(lot, bids, autoBids) {
  const created = [];
  let list = bids;
  let id = nextId(list);

  for (let guard = 0; guard < 12; guard++) {
    const top = AUQ.topBid(list, lot.id);
    if (!top) break;

    const candidate = autoBids
      .filter(
        (a) => a.lotId === lot.id && a.bidderId !== top.bidderId && a.maxAmount >= top.amount + lot.increment
      )
      .sort((a, b) => b.maxAmount - a.maxAmount)[0];
    if (!candidate) break;

    const amount = Math.min(candidate.maxAmount, top.amount + lot.increment);
    const bid = {
      id: id++,
      lotId: lot.id,
      bidderId: candidate.bidderId,
      amount,
      at: new Date(Date.now() + (created.length + 1) * 1000).toISOString(),
      auto: true,
      canceled: false,
    };
    list = [...list, bid];
    created.push(bid);
  }

  return { bids: list, created };
}

/** Resultado do encerramento de um lote a partir dos lances válidos. */
function settleLot(lot, bids, auction, at) {
  const top = AUQ.topBid(bids, lot.id);

  // Sem lance, ou reserva não atingida: o lote encerra sem venda. O valor da
  // reserva nunca é revelado ao participante.
  if (!top || (lot.reservePrice !== null && lot.reservePrice !== undefined && top.amount < lot.reservePrice)) {
    return { lot: { ...lot, status: 'sem-lance' }, award: null };
  }

  return {
    lot: { ...lot, status: 'arrematado' },
    award: {
      lotId: lot.id,
      bidderId: top.bidderId,
      amount: top.amount,
      at,
      commission: AUQ.commissionOf(top.amount, auction.commissionPercent),
      payment: 'pendente',
      paidAt: null,
    },
  };
}

Alpine.store('auction', {
  ...(freshEnough ? savedAuction : seedAuction()),

  init() {
    Alpine.effect(() => {
      // Toca cada coleção para o efeito reagir a qualquer alteração.
      this.auctions.length;
      this.lots.length;
      this.bids.length;
      this.autoBids.length;
      this.bidders.length;
      this.awards.length;
      this.seededAt;
      save(
        'au-data',
        {
          categories: this.categories,
          auctioneers: this.auctioneers,
          auctions: this.auctions,
          lots: this.lots,
          bids: this.bids,
          autoBids: this.autoBids,
          bidders: this.bidders,
          awards: this.awards,
          seededAt: this.seededAt,
        },
        1
      );
    });
    // Encerra na entrada tudo que já venceu enquanto a aba estava fechada.
    this.settleDue(Date.now());
  },

  // ---- Pregões ------------------------------------------------------------
  saveAuction(patch) {
    const list = this.auctions;
    if (patch.id) {
      const updated = list.map((a) => (a.id === patch.id ? { ...a, ...patch } : a));
      this.auctions = updated;
      return updated.find((a) => a.id === patch.id);
    }
    const title = patch.title ?? 'Novo pregão';
    const id = nextId(list);
    const created = {
      id,
      slug: patch.slug || AUQ.slugify(title) || `pregao-${id}`,
      title,
      description: patch.description ?? '',
      notice: patch.notice ?? [],
      status: patch.status ?? 'agendado',
      opensAt: patch.opensAt ?? new Date().toISOString(),
      closesAt: patch.closesAt ?? new Date(Date.now() + 7 * MS_DAY).toISOString(),
      commissionPercent: patch.commissionPercent ?? 5,
      auctioneerId: patch.auctioneerId ?? this.auctioneers[0]?.id ?? 1,
      categoryIds: patch.categoryIds ?? [],
      paymentTerms: patch.paymentTerms ?? [],
      location: patch.location ?? '',
      coverSeed: patch.coverSeed || `pregao-${AUQ.slugify(title)}`,
    };
    this.auctions = [...list, created];
    return created;
  },

  removeAuction(id) {
    const lotIds = this.lots.filter((l) => l.auctionId === id).map((l) => l.id);
    this.auctions = this.auctions.filter((a) => a.id !== id);
    this.lots = this.lots.filter((l) => l.auctionId !== id);
    this.bids = this.bids.filter((b) => !lotIds.includes(b.lotId));
    this.autoBids = this.autoBids.filter((a) => !lotIds.includes(a.lotId));
    this.awards = this.awards.filter((a) => !lotIds.includes(a.lotId));
  },

  // ---- Lotes --------------------------------------------------------------
  saveLot(patch) {
    const list = this.lots;
    if (patch.id) {
      const updated = list.map((l) => (l.id === patch.id ? { ...l, ...patch } : l));
      this.lots = updated;
      return updated.find((l) => l.id === patch.id);
    }
    const title = patch.title ?? 'Novo lote';
    const auctionId = patch.auctionId ?? this.auctions[0]?.id ?? 1;
    const siblings = list.filter((l) => l.auctionId === auctionId);
    const id = nextId(list);
    const created = {
      id,
      slug: patch.slug || AUQ.slugify(title) || `lote-${id}`,
      auctionId,
      number: patch.number ?? siblings.length + 1,
      title,
      description: patch.description ?? '',
      report: patch.report ?? '',
      categoryId: patch.categoryId ?? this.categories[0]?.id ?? 1,
      seeds: patch.seeds ?? [`lote-${AUQ.slugify(title)}`],
      startPrice: patch.startPrice ?? 1000,
      increment: patch.increment ?? 100,
      reservePrice: patch.reservePrice ?? null,
      closesAt:
        patch.closesAt ??
        this.auctions.find((a) => a.id === auctionId)?.closesAt ??
        new Date(Date.now() + 7 * MS_DAY).toISOString(),
      status: patch.status ?? 'aberto',
      views: patch.views ?? 0,
      watchers: patch.watchers ?? 0,
    };
    this.lots = [...list, created];
    return created;
  },

  removeLot(id) {
    this.lots = this.lots.filter((l) => l.id !== id);
    this.bids = this.bids.filter((b) => b.lotId !== id);
    this.autoBids = this.autoBids.filter((a) => a.lotId !== id);
    this.awards = this.awards.filter((a) => a.lotId !== id);
  },

  // ---- Lances -------------------------------------------------------------
  /**
   * Dar lance. A regra central deste template: o valor precisa alcançar o lance
   * atual + incremento (ou o preço inicial, quando o lote ainda não recebeu
   * lance). O erro devolve o mínimo exato para a mensagem dizer o valor.
   */
  placeBid({ lotId, bidderId, amount, maxAmount = null }) {
    const lot = this.lots.find((l) => l.id === lotId);
    if (!lot) return { ok: false, error: 'closed' };

    const auction = this.auctions.find((a) => a.id === lot.auctionId);
    if (!auction) return { ok: false, error: 'closed' };

    const closed =
      lot.status !== 'aberto' || auction.status !== 'aberto' || new Date(lot.closesAt).getTime() <= Date.now();
    if (closed) return { ok: false, error: 'closed' };

    const bidder = this.bidders.find((b) => b.id === bidderId);
    if (bidder && bidder.blocked) return { ok: false, error: 'blocked' };
    if (bidder && !bidder.auctionIds.includes(auction.id)) return { ok: false, error: 'not-enabled' };

    const minimum = AUQ.minimumBid(lot, this.bids);
    if (amount < minimum) return { ok: false, error: 'below-minimum', minimum };

    if (bidder && bidder.limit != null && amount > bidder.limit) {
      return { ok: false, error: 'over-limit', limit: bidder.limit };
    }

    const bid = {
      id: nextId(this.bids),
      lotId,
      bidderId,
      amount,
      at: new Date().toISOString(),
      auto: false,
      canceled: false,
    };

    let autoBids = this.autoBids;
    if (maxAmount != null && maxAmount >= amount) {
      const existing = autoBids.find((a) => a.lotId === lotId && a.bidderId === bidderId);
      autoBids = existing
        ? autoBids.map((a) => (a === existing ? { ...a, maxAmount } : a))
        : [...autoBids, { id: nextId(autoBids), lotId, bidderId, maxAmount, createdAt: new Date().toISOString() }];
    }

    const { bids, created } = runAutoBids(lot, [...this.bids, bid], autoBids);
    this.bids = bids;
    this.autoBids = autoBids;
    return { ok: true, bid, autoBids: created };
  },

  /**
   * Cancelar um lance recalcula o preço atual e, se o lote já estava
   * arrematado, também o arremate e o "ganhando".
   */
  cancelBid(bidId) {
    const target = this.bids.find((b) => b.id === bidId);
    if (!target || target.canceled) return;

    const bids = this.bids.map((b) => (b.id === bidId ? { ...b, canceled: true } : b));
    const lot = this.lots.find((l) => l.id === target.lotId);
    if (!lot) {
      this.bids = bids;
      return;
    }

    if (lot.status !== 'arrematado') {
      this.bids = bids;
      return;
    }

    const auction = this.auctions.find((a) => a.id === lot.auctionId);
    const settled = settleLot(lot, bids, auction, lot.closesAt);
    const previous = this.awards.find((a) => a.lotId === lot.id);

    this.bids = bids;
    this.lots = this.lots.map((l) => (l.id === lot.id ? settled.lot : l));
    this.awards = settled.award
      ? this.awards.some((a) => a.lotId === lot.id)
        ? this.awards.map((a) =>
            a.lotId === lot.id
              ? { ...settled.award, payment: previous?.payment ?? 'pendente', paidAt: previous?.paidAt ?? null }
              : a
          )
        : [...this.awards, settled.award]
      : this.awards.filter((a) => a.lotId !== lot.id);
  },

  setAutoBid(lotId, bidderId, maxAmount) {
    const list = this.autoBids;
    if (maxAmount === null) {
      this.autoBids = list.filter((a) => !(a.lotId === lotId && a.bidderId === bidderId));
      return;
    }
    const existing = list.find((a) => a.lotId === lotId && a.bidderId === bidderId);
    this.autoBids = existing
      ? list.map((a) => (a === existing ? { ...a, maxAmount } : a))
      : [...list, { id: nextId(list), lotId, bidderId, maxAmount, createdAt: new Date().toISOString() }];
  },

  autoBidOf(lotId, bidderId) {
    return this.autoBids.find((a) => a.lotId === lotId && a.bidderId === bidderId);
  },

  // ---- Encerramento -------------------------------------------------------
  closeLot(lotId) {
    const lot = this.lots.find((l) => l.id === lotId);
    if (!lot || lot.status !== 'aberto') return;
    const auction = this.auctions.find((a) => a.id === lot.auctionId);
    const settled = settleLot(lot, this.bids, auction, new Date().toISOString());
    this.lots = this.lots.map((l) => (l.id === lotId ? settled.lot : l));
    if (settled.award) this.awards = [...this.awards.filter((a) => a.lotId !== lotId), settled.award];
  },

  /** Encerra tudo que já venceu; devolve os ids dos lotes encerrados agora. */
  settleDue(now) {
    const closed = [];
    const at = new Date(now).toISOString();

    // 1) Pregões agendados que chegaram na hora de abrir.
    let auctions = this.auctions.map((a) =>
      a.status === 'agendado' && new Date(a.opensAt).getTime() <= now ? { ...a, status: 'aberto' } : a
    );

    // 2) Lotes vencidos de pregões abertos.
    const openAuctions = new Set(auctions.filter((a) => a.status === 'aberto').map((a) => a.id));
    let lots = this.lots;
    let awards = this.awards;

    for (const lot of this.lots) {
      if (lot.status !== 'aberto') continue;
      if (!openAuctions.has(lot.auctionId)) continue;
      if (new Date(lot.closesAt).getTime() > now) continue;

      const auction = auctions.find((a) => a.id === lot.auctionId);
      const settled = settleLot(lot, this.bids, auction, at);
      lots = lots.map((l) => (l.id === lot.id ? settled.lot : l));
      if (settled.award) awards = [...awards.filter((a) => a.lotId !== lot.id), settled.award];
      closed.push(lot.id);
    }

    // 3) Pregão cujo prazo terminou e não tem mais lote aberto.
    auctions = auctions.map((a) => {
      if (a.status !== 'aberto') return a;
      const stillOpen = lots.some((l) => l.auctionId === a.id && l.status === 'aberto');
      const finished = new Date(a.closesAt).getTime() <= now;
      return !stillOpen && finished ? { ...a, status: 'encerrado' } : a;
    });

    const auctionsChanged = auctions.some((a, i) => a.status !== this.auctions[i]?.status);
    if (!closed.length && !auctionsChanged) return [];

    this.lots = lots;
    this.awards = awards;
    this.auctions = auctions;
    return closed;
  },

  // ---- Participantes e arremates ------------------------------------------
  saveBidder(patch) {
    const list = this.bidders;
    if (patch.id) {
      const updated = list.map((b) => (b.id === patch.id ? { ...b, ...patch } : b));
      this.bidders = updated;
      return updated.find((b) => b.id === patch.id);
    }
    const created = {
      id: nextId(list),
      name: patch.name ?? 'Novo participante',
      email: patch.email ?? '',
      avatar: patch.avatar ?? '',
      document: patch.document ?? '',
      joinedAt: patch.joinedAt ?? new Date().toISOString(),
      limit: patch.limit ?? null,
      blocked: patch.blocked ?? false,
      auctionIds: patch.auctionIds ?? [],
    };
    this.bidders = [...list, created];
    return created;
  },

  toggleBlocked(id) {
    this.bidders = this.bidders.map((b) => (b.id === id ? { ...b, blocked: !b.blocked } : b));
  },

  toggleEnrollment(bidderId, auctionId) {
    this.bidders = this.bidders.map((b) =>
      b.id === bidderId
        ? {
            ...b,
            auctionIds: b.auctionIds.includes(auctionId)
              ? b.auctionIds.filter((id) => id !== auctionId)
              : [...b.auctionIds, auctionId].sort((x, y) => x - y),
          }
        : b
    );
  },

  setPayment(lotId, payment) {
    this.awards = this.awards.map((a) =>
      a.lotId === lotId
        ? { ...a, payment, paidAt: payment === 'pago' ? (a.paidAt ?? new Date().toISOString()) : null }
        : a
    );
  },

  reset() {
    Object.assign(this, seedAuction());
  },
});

// ─── Watch store — chave: au-watch ──────────────────────────────────────────
// Lotes que o visitante acompanha e os lances que ele deu nesta sessão.
const savedWatch = load('au-watch', null);

Alpine.store('watch', {
  watched: savedWatch?.watched ?? [3, 10, 16],
  myBidIds: savedWatch?.myBidIds ?? [],

  init() {
    Alpine.effect(() => {
      this.watched.length;
      this.myBidIds.length;
      save('au-watch', { watched: this.watched, myBidIds: this.myBidIds });
    });
  },
  toggleWatch(lotId) {
    const i = this.watched.indexOf(lotId);
    if (i === -1) this.watched.push(lotId);
    else this.watched.splice(i, 1);
  },
  isWatched(lotId) {
    return this.watched.includes(lotId);
  },
  rememberBid(bidId) {
    if (this.myBidIds.includes(bidId)) return;
    this.myBidIds.push(bidId);
  },
  isMine(bidId) {
    return this.myBidIds.includes(bidId);
  },
  clear() {
    this.watched = [];
    this.myBidIds = [];
  },
});

Alpine.start();
