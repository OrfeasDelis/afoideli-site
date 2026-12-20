// Optional local walkthrough for the proposal. The stock preview serves snapshots, but cannot answer GET forms.
// Run with node docs/design/proposals/tile-category/review.js. No build, plug-in or WordPress changes.
import { createServer } from 'node:http';
import { readFileSync } from 'node:fs';
import { pathToFileURL } from 'node:url';
import { handle } from '../../../../scripts/preview.mjs';
import { catalogue } from './records.js';

const read = file => readFileSync(new URL(file, import.meta.url), 'utf8');
const frames = { el: read('index.html'), en: read('en.html') };
const assist = JSON.parse(read('../../../../content/site/settings.json')).assist;
const store = JSON.parse(read('../../../../web/wp-content/themes/afoideli/data/manifest.json')).mediaBase;
const batch = 24, pageSize = 48;
const fields = ['maker', 'colour', 'surface', 'size'];
const esc = s => String(s ?? '').replaceAll('&', '&amp;').replaceAll('"', '&quot;').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
const key = s => String(s ?? '').trim().toLowerCase().replace(/\s+/gu, ' ');
const fold = s => key(s).normalize('NFD').replace(/\p{M}/gu, '').replaceAll('ς', 'σ');
const svg = path => `<svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="${path}"/></svg>`;
const next = svg('M4 12h16m-7-7 7 7-7 7');
const go = svg('M5 19 19 5M6 5h13v13');
const close = svg('m5 5 14 14m0-14L5 19');
const down = svg('m5 9 7 7 7-7');
const tune = svg('M2 7h5m5 0h10M2 17h10m5 0h5M7 4h5v6H7zm5 10h5v6h-5z');
const grid = svg('M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z');
const dense = svg('M2 2h4v4H2zm8 0h4v4h-4zm8 0h4v4h-4zM2 10h4v4H2zm8 0h4v4h-4zm8 0h4v4h-4zM2 18h4v4H2zm8 0h4v4h-4zm8 0h4v4h-4z');
const board = svg('M3 3h12v12H3zm6 12v6h12V9h-6');

// The same drawing is re-laid with the selected look's own chart. Names identify real samples.
// No colour value is painted in. First available samples cover a changed or newly added look.
const samples = {
  stone: ['florim-stone-life', 'Shell', 'Graphit', 'Haze'],
  marble: ['florim-i-marmi', 'Étoile Illusion', 'Brèche Capraia', 'Statuario'],
  terracotta: ['florim-sensiterre', 'Mattone', 'Amaranto', 'Cotone'],
  wood: ['kronos-wood-side', 'Oak', 'Nut'],
  concrete: ['florim-industrial', 'Steel', 'Plomb', 'Sage'],
  metal: ['florim-flowtech', 'Burnished', 'Russet', 'Aged Bronze'],
  terrazzo: ['florim-sensivenezia', 'Fenice', 'Arsenale', 'Rialto'],
  decorative: ['florim-araldica', 'Base Blu', 'Base Corallo', 'Base Azzurro'],
  patterned: ['florim-tesori', 'Broccato Grigio', 'Anelli Grigio', 'Anelli Bianco'],
  artistic: ['florim-archeologie', 'Archeologie Grigio', 'Archeologie Bianco'],
  bricklane: ['kronos-kore', 'Canyon', 'Forest', 'Umber']
};
const derivative = (src, width) => store + src.replace(/(\.\w+)$/, '.w' + width + '$1');
function image(m, priority, sizes) {
  // Landscape rooms lose both sides in a portrait slot. Keep sufficient pixels for the crop.
  const minimum = m.imageMode === 'context' && m.width / m.height > 1.15 && m.width > 800 ? 640 : 320;
  const sources = [320,640,960,1280].filter(w => w >= minimum && w <= m.width * .8).map(w => derivative(m.src,w) + ' ' + w + 'w');
  sources.push(store + m.src + ' ' + m.width + 'w');
  return `<img src="${esc(store + m.src)}" width="${m.width}" height="${m.height}" alt="${esc(m.alt)}"
          srcset="${esc(sources.join(', '))}" sizes="${priority ? '' : 'auto, '}${sizes}" decoding="async" ${priority ? 'fetchpriority="high"' : 'loading="lazy"'}>`;
}
const chip = path => path ? `<img src="${esc(derivative(path,320))}" width="320" height="320" alt="" loading="lazy" decoding="async">` : '';
const hidden = params => [...params].map(([k,v]) => `<input type="hidden" name="${esc(k)}" value="${esc(v)}">`).join('');
const url = (base, params, anchor = '') => esc(base + (params.size ? '?' + params : '') + anchor);
const distinct = values => [...new Set(values.filter(Boolean))];

// Only the local reviewer has this index. The browser receives a page of cards or a page of choices.
// Store ordered row references per facet and exact code so cross-facet intersections cannot mix finishes.
function indexPage(lang, look) {
  const { looks, collections, products } = catalogue(lang, look);
  const hits = new Map(), choices = new Map(), names = new Map(), codes = new Map();
  const makers = new Map(), swatches = new Map();
  for (const card of [...collections, ...products]) {
    const name = fold([card.maker, card.collection, card.name].filter(Boolean).join(' '));
    names.set(card, name);
    makers.set(card.brand, card.maker);
    for (const row of card.rows) {
      hits.set(row,card);
      if (row.code) {
        const code = key(row.code);
        if (!codes.has(code)) codes.set(code, new Set());
        codes.get(code).add(row);
      }
      for (const field of fields) {
        const label = field === 'maker' ? card.maker : row[field];
        if (!label) continue;
        if (!choices.has(field)) choices.set(field,new Map());
        const map = choices.get(field), k = key(label);
        if (!map.has(k)) map.set(k, {label, rows:new Set()});
        map.get(k).rows.add(row);
        if (field === 'colour' && card.swatches[label] && !swatches.has(k)) swatches.set(k,card.swatches[label]);
      }
    }
  }
  const offered = fields.filter(f => choices.get(f)?.size > 1);
  function match(q, selected, omit) {
    const exact = codes.get(key(q));
    const filters = offered.filter(f => f !== omit && selected[f].length)
      .map(f => selected[f].map(value => choices.get(f).get(key(value))?.rows).filter(Boolean));
    const rows = new Map();
    for (const row of exact || hits.keys()) {
      if (!filters.every(group => group.some(set => set.has(row)))) continue;
      const card = hits.get(row);
      if (q && !exact && !names.get(card).includes(fold(q))) continue;
      if (!rows.has(card)) rows.set(card,[]);
      rows.get(card).push(row);
    }
    return rows;
  }
  const compare = new Intl.Collator(lang, {numeric:true}).compare;
  const catalogues = [...makers].sort((a,b) => compare(a[1],b[1]));
  const pictures = Object.fromEntries(looks.map(({id}) => {
    const sets = catalogue(lang,id).collections;
    const [uid,...names] = samples[id] ?? [];
    const source = sets.find(c => c.id === uid);
    const chosen = names.map(name => source?.swatches[name]).filter(Boolean);
    const available = chosen.length ? chosen : sets.flatMap(c => Object.values(c.swatches)).slice(0,3);
    return [id, {count:sets.length, swatches:available.map(path => derivative(path,320))}];
  }));
  return {looks,collections,products,codes,match,offered,choices,catalogues,pictures,swatches,compare};
}
const pages = new Map();
for (const lang of ['el','en']) {
  for (const look of ['', ...catalogue(lang).looks.map(s => s.id)]) pages.set(lang + '/' + look, indexPage(lang,look));
}

export function preview(address, fragment = '') {
  const request = new URL(address, 'http://localhost');
  const route = /^(\/en)?\/categories\/tiles\/(?:([a-z-]+)\/)?(?:(products\/)?page\/([1-9]\d*)\/)?$/.exec(request.pathname);
  if (!route) return null;
  let [,en,look = '',productPage,n] = route;
  if (look === 'products' && n && !productPage) { look = ''; productPage = true; }
  const lang = en ? 'en' : 'el', tr = (el,english) => en ? english : el;
  const data = pages.get(lang + '/' + look);
  if (!data || n === '1') return null;
  const {looks,collections,products,codes,match,offered,choices,catalogues,pictures,swatches,compare} = data;
  const root = (en || '') + '/categories/tiles/', base = root + (look ? look + '/' : '');
  const lookName = looks.find(s => s.id === look)?.label;
  const page = Number(n) || 1, start = (page - 1) * batch;
  const params = request.searchParams;
  const q = (params.get('q') || '').trim().slice(0,120), exact = codes.has(key(q));
  const selected = Object.fromEntries(fields.map(f => [f, offered.includes(f) ? distinct(params.getAll(f)) : []]));
  const applied = Object.values(selected).flat().length + Number(!!q);
  const rows = applied ? match(q,selected) : null;
  const results = list => rows ? list.filter(c => rows.has(c)) : list;
  const lists = {collections:results(collections), products:results(products)};
  const active = n ? (productPage ? 'products' : 'collections') :
    products.length && ((params.get('view') === 'products' && (!q || lists.products.length)) || (!lists.collections.length && lists.products.length)) ? 'products' : 'collections';
  if (n && start >= lists[active].length) return null;
  const state = new URLSearchParams();
  if (active === 'products') state.set('view',active);
  if (q) state.set('q',q);
  for (const f of fields) for (const value of selected[f]) state.append(f,value);
  const activeField = offered.includes(params.get('choose')) ? params.get('choose') : '';
  const label = { maker:tr('Εργοστάσιο','Brand'), colour:tr('Χρώμα','Colour'), surface:tr('Επιφάνεια','Surface'), size:tr('Διάσταση','Size'),
    collections:tr('Συλλογές','Collections'), products:tr('Προϊόντα','Products') };
  const noun = (count,el,els,one,many) => count + ' ' + (count === 1 ? tr(el,one) : tr(els,many));
  const sets = i => noun(i,'συλλογή','συλλογές','collection','collections');
  const pieces = i => noun(i,'προϊόν','προϊόντα','product','products');
  const manufacturers = noun(catalogues.length,'εργοστάσιο','εργοστάσια','brand','brands');
  const all = tr('Όλα','All'), category = tr('Πλακάκια','Tiles'), filters = tr('Φίλτρα','Filters');
  const empty = tr('Δεν βρέθηκαν αποτελέσματα για αυτές τις επιλογές.','No results for this selection.');
  const clear = tr('Καθαρισμός','Clear all'), dismiss = tr('Κλείσιμο','Close');
  const pending = tr('Εικόνα σε αναμονή','Image pending');
  const search = tr('Όνομα ή κωδικός','Name or code');
  const boardLabel = tr('Προσθήκη σε πίνακα','Add to board');
  const filterLink = f => {
    const target = new URLSearchParams(state);
    target.set('choose',f);
    return url(base,target,'#filters');
  };
  const remove = (f,v) => {
    const target = new URLSearchParams(state);
    target.delete(f,v);
    return `<a href="${url(base,target,'#results')}" aria-label="${tr('Αφαίρεση','Remove')} · ${esc(v)}">${esc(v)} ${close}</a>`;
  };
  const clean = base + (active === 'products' ? '?view=products' : '') + '#results';
  const filterStatus = `${sets(lists.collections.length)}${products.length ? ' · ' + pieces(lists.products.length) : ''}`;

  function picker(field) {
    if (!field) return '';
    const find = (params.get('find') || '').slice(0,80), offset = Math.max(0,parseInt(params.get('offset')) || 0);
    const candidates = match(q,selected,field);
    const possible = new Map();
    for (const [card,evidence] of candidates) for (const row of evidence) {
      const k = key(field === 'maker' ? card.maker : row[field]);
      if (!k) continue;
      if (!possible.has(k)) possible.set(k,new Set());
      possible.get(k).add(card);
    }
    const selectedKeys = selected[field].map(key);
    const words = [...choices.get(field)].filter(([k]) => (possible.has(k) || selectedKeys.includes(k)) && fold(k).includes(fold(find)))
      .sort((a,b) => compare(a[1].label,b[1].label));
    const visible = words.slice(offset,offset+pageSize);
    const kept = new URLSearchParams(state), searchParams = new URLSearchParams(state);
    for (const [k] of visible) for (const v of selected[field]) if (key(v) === k) kept.delete(field,v);
    searchParams.set('choose',field);
    const searchOptions = tr('Αναζήτηση στις επιλογές','Search options');
    const pageLink = (skip,text) => {
      const more = new URLSearchParams(searchParams);
      if (find) more.set('find',find);
      more.set('offset',skip);
      return `<a data-options href="${url(base,more,'#filters')}">${text}</a>`;
    };
    return `<section class="td-chooser" aria-labelledby="filter-name">
      <div class="td-head"><h2 class="type-h3" id="filter-name">${filters}</h2>
      <a data-dismiss aria-label="${dismiss}" href="${url(base,state,'#results')}">${close}</a></div>
      <nav class="td-groups" aria-label="${filters}">${offered.map(f => `<a data-options href="${filterLink(f)}"${field===f ? ' aria-current="true"' : ''}>${label[f]}${selected[f].length ? ' ('+selected[f].length+')' : ''}</a>`).join('')}</nav>
      ${field !== 'maker' ? `<form class="td-find" method="get" action="${base}#filters">${hidden(searchParams)}
        <label><span>${searchOptions}</span><input name="find" type="search" autocomplete="off" value="${esc(find)}" maxlength="80"></label>
        <button aria-label="${searchOptions}">${next}</button></form>` : ''}
      <form class="td-options" action="${base}#results" method="get">
        ${hidden(kept)}<fieldset><legend class="ad-sr">${label[field]}</legend>
        <div class="td-checks">${visible.map(([k,{label:name}]) => `<label class="type-body-sm">
          <input type="checkbox" name="${field}" value="${esc(name)}"${selectedKeys.includes(k) ? ' checked' : ''}>
          ${field === 'colour' ? chip(swatches.get(k)) : ''}<span>${esc(name)}</span>
          <span class="type-caption">${possible.get(k)?.size ?? 0}</span></label>`).join('\n') || tr('Δεν βρέθηκαν επιλογές.','No options found.')}</div></fieldset>
        <div class="td-boundary type-body-sm">${offset ? pageLink(offset-pageSize,tr('Προηγούμενες','Previous')) : ''}${offset+pageSize < words.length ? pageLink(offset+pageSize,tr('Επόμενες επιλογές','More options')) : ''}</div>
        <div class="td-confirm"><a href="${clean}">${clear}</a><output class="type-body-sm" aria-live="polite">${filterStatus}</output><button type="submit">${tr('Εμφάνιση','Show results')} ${next}</button></div>
      </form></section>`;
  }

  function card(c,first) {
    const product = !!c.parent;
    const matching = rows?.get(c) || c.rows;
    const focus = exact || selected.colour.length === 1;
    const variant = focus && (product || exact) ? matching[0] : null;
    const code = variant?.code && matching.every(r => r.code === variant.code) ? variant.code : '';
    const imageData = product && variant ? variant.media ?? (c.rows.some(r => r.media) ? null : c.media) : c.media;
    const query = new URLSearchParams();
    if (code && !product) {
      if (variant.col) query.set('col',variant.col);
      if (variant.sur) query.set('sur',variant.sur);
    }
    if (code) query.set('cod',code);
    const dest = url((en || '') + (product ? '/products/' : '/collections/') + c.slug + '/',query,code ? (product ? '#sheet' : '#sizes') : '');
    const facts = [c.colours ? noun(c.colours,'χρώμα','χρώματα','colour','colours') : '',
      c.sizes ? noun(c.sizes,'διάσταση','διαστάσεις','size','sizes') : c.products ? pieces(c.products) : ''].filter(Boolean).join(' · ');
    const picked = variant ? [variant.colour,variant.surface,code && !product ? variant.size : '',code].filter(Boolean).join(' · ') : '';
    const description = code && product ? [c.type, variant.size || c.dimensions, variant.thickness || c.thickness].filter(Boolean).join(' · ') : c.line;
    const identity = product ? `${esc(c.maker)} · ${esc(c.collection)}` : `<a href="${en||''}/brands/${c.brand}/">${esc(c.maker)}</a>`;
    const finish = product && imageData ? variant || c.rows.find(r => r.media?.src === imageData.src) : null;
    const alt = product && variant && imageData ? [c.name,variant.colour,variant.surface].filter(Boolean).join(' · ') : imageData?.alt;
    const widths = '(max-width: 459px) calc(50vw - 26px), (max-width: 760px) calc(45.65vw - 6px), (max-width: 1050px) calc(30.43vw - 11px), (max-width: 1560px) calc(22.825vw - 15px), 341px';
    return `<article class="td-card${product ? ' td-product' : ''}" data-id="${c.id}"${product ? ` data-parent="${c.parent}" data-collection="${esc(c.collection)}" data-maker="${esc(c.maker)}" data-finish="${esc(finish?.col)}" data-tone="${esc(finish?.colour)}"` : ''}>
      <div class="td-picture${imageData?.imageMode === 'isolated' ? ' td-cutout' : ''}${imageData?.position ? ' td-position' : ''}${!imageData ? ' ad-media--empty' : ''}">
        ${imageData ? image({...imageData,alt},first,widths) : ''}<span class="ad-media__msg"${imageData ? ' hidden' : ''}>${pending}</span>
      </div>
      <div class="td-owner type-brand-label" id="owner-${c.id}">${identity}</div>
      <h3 class="type-h3"><a href="${dest}" aria-describedby="owner-${c.id} facts-${c.id}">${esc(c.name)}${go}</a></h3>
      <div class="td-info type-body-sm" id="facts-${c.id}">${picked ? `<p class="td-code">${esc(picked)}</p>` : ''}
        ${!product && c.line ? `<p class="td-note">${esc(c.line)}</p>` : ''}
        ${esc(product ? description : !picked ? facts : '')}</div>
      ${product ? `<button hidden class="td-save" type="button" aria-label="${tr('Προσθήκη στη λίστα επιλογών','Add to shortlist')} · ${esc(c.name)}" aria-pressed="false">${svg('M12 3v18M3 12h18')}</button>
      ${finish?.media ? `<button hidden type="button" class="td-board type-body-sm" aria-haspopup="dialog" aria-controls="boards">${board}${boardLabel}</button>` : ''}` : ''}
    </article>`;
  }
  function section(kind) {
    if (n && active !== kind || kind === 'products' && !products.length) return '';
    const list = lists[kind], slice = list.slice(start,start+batch), end = start+slice.length;
    const other = kind === 'products' ? 'collections' : 'products';
    const more = kind === 'products' ? tr('Περισσότερα προϊόντα','More products') : tr('Περισσότερες συλλογές','More collections');
    const path = base + (kind === 'products' ? 'products/' : '') + 'page/' + (page + 1) + '/';
    const later = new URLSearchParams(state);
    later.delete('view');
    return `<section id="${kind}" class="td-set" aria-labelledby="${kind}-title" data-count="${list.length}">
      <h2 id="${kind}-title" class="type-h3">${label[kind]}</h2>
      ${list.length ? `<div class="td-grid">${slice.map((c,i) => card(c, !i && active === kind)).join('\n')}</div>` :
        `<p class="td-empty">${empty} ${lists[other].length ? `<a href="#${other}">${label[other]} (${lists[other].length})</a>` : `<a href="${base}">${clear}</a>`}</p>`}
      <div class="td-page">${end < list.length ? `<a href="${url(path,later)}">${more} ${svg('M12 3v18m-7-7 7 7 7-7')}</a>` : ''}
        ${list.length > batch ? `<span class="type-body-sm">${end} ${tr('από','of')} ${list.length}</span>` : ''}</div>
    </section>`;
  }
  const title = [lookName,category,n && label[active]+' '+tr('σελίδα','page')+' '+page,tr('Αφοί Δελή','Afoi Deli')].filter(Boolean).join(' · ');
  const tools = new URLSearchParams(state);
  tools.delete('q');
  const summary = sets(collections.length) + tr(' και ',' and ') + pieces(products.length);
  // The drawing is decorative. All navigation, including script-free use, is through named links.
  // The last number, where present, picks the local swatch for that face of the courtyard.
  const layout = [
    ['sky','artistic'], ['sea','marble'], ['sun','bricklane'], ['wall','terracotta',0],
    ['vault','metal'], ['opening','patterned'], ['tower','wood'], ['edge','decorative',1],
    ['ground','terrazzo',2], ['return','concrete',1], ['steps','stone']
  ];
  const fallback = Object.values(pictures).flatMap(p => p.swatches)[0];
  const links = [{id:'',short:all}, ...looks].map(({id,short}) => {
    const count = id ? pictures[id].count : catalogue(lang,'').collections.length;
    return `<a href="${root}${id ? id + '/' : ''}"${id === look ? ' aria-current="page"' : ''}
        data-palette="${esc(pictures[id]?.swatches.join(' '))}">
        <span>${esc(short)}</span><sup class="type-caption" aria-hidden="true">${count}</sup><span class="ad-sr">, ${sets(count)}</span></a>`;
  }).join('\n        ');
  const mural = !fallback ? '' : layout.map(([plane,id,slot]) => {
    const base = pictures[id]?.swatches[0] || fallback;
    const source = pictures[look]?.swatches[slot] || base;
    const target = slot == null ? '' : ` data-slot="${slot}" data-original="${esc(base)}"`;
    return `<span class="td-${plane}"${target}><img width="320" height="320" loading="lazy" decoding="async" alt="" src="${esc(source)}"></span>`;
  }).join('\n        ');
  if (fragment === '#totals') return `<span id="totals">${filterStatus}</span>`;
  if (fragment === '#filters') return `<div id="filters">${picker(activeField)}</div>`;
  if (n && fragment === '#' + active) return section(active);
  const main = `<main id="main" class="site-main td" data-view="${active}" data-afd="EnquirySiteProvider" data-afd-i="0">
  <div class="td-in">
    <div class="td-top"><nav class="td-trail type-body-sm" aria-label="${tr('Διαδρομή πλοήγησης','Breadcrumb')}">
      <a href="${en||''}/">${tr('Αρχική','Home')}</a> <span aria-hidden="true">/</span>
      ${look ? `<a href="${root}">${category}</a> <span aria-hidden="true">/</span>` : ''}<span aria-current="page">${lookName || category}</span>
    </nav>
    </div>
    <div class="td-intro">
      <h1 class="type-h1">${category}${look ? ` <span>${esc(lookName)}</span>` : ''}</h1>
      <p class="td-totals">${summary} ${tr('από','from')} <a href="#makers">${manufacturers} ${svg('M12 3v18m-7-7 7 7 7-7')}</a></p>
      ${products.length && !look ? `<p id="td-help" class="ad-sr">${tr('Δείτε τα πλακάκια σε χώρους στις Συλλογές. Στα Προϊόντα θα βρείτε ντεκόρ, ψηφίδες και μεμονωμένα τεμάχια.','Browse Collections to see tiles in rooms. Open Products for decors, mosaics and individual pieces.')}</p>` : ''}
      <form class="td-query" action="${base}#results" method="get" role="search" aria-label="${category}">
        <label>${svg('M20 20l-5-5M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0')}<span>${search}</span><input type="search" name="q" maxlength="120" value="${esc(q)}" placeholder=" " autocomplete="off"></label>
        ${hidden(tools)}<button aria-label="${tr('Αναζήτηση','Search')}">${next}</button>
      </form>
    </div>
    <nav class="td-looks" id="looks" aria-label="${tr('Πλακάκια ανά όψη','Tiles by look')}">
      ${mural ? `<div class="td-mural" aria-hidden="true">\n        ${mural}\n      </div>` : ''}
      <div class="td-index">
        ${links}
      </div>
    </nav>
    <div class="td-results" id="results">
      <div class="td-bar">
        <nav class="td-views"${products.length && !look ? ' aria-describedby="td-help"' : ''} aria-label="${tr('Προβολή καταλόγου','Catalogue view')}">
          ${['collections','products'].filter(kind => kind === 'collections' || products.length).map(kind => {
            const to = new URLSearchParams(state);
            to.set('view',kind);
            return `<a data-kind="${kind}" href="${n ? url(base,to,'#results') : '#'+kind}">${label[kind]}</a>`;
          }).join('')}
        </nav>
        ${offered.length ? `<nav class="td-tools" aria-label="${filters}">
          ${offered.map(f => `<a data-options class="td-short" href="${filterLink(f)}">${label[f]} ${down}</a>`).join('')}
          <a data-options class="td-filter" href="${filterLink(offered[0])}">${tune}${filters}${applied ? ' ('+applied+')' : ''}</a>
        </nav>` : ''}
        <div class="td-density" hidden><button type="button" aria-label="${tr('Μεγαλύτερες κάρτες','Larger cards')}">${grid}</button><button type="button" aria-label="${tr('Μικρότερες κάρτες','Smaller cards')}">${dense}</button></div>
      </div>
      <div id="filters">${picker(activeField)}</div>
      ${applied ? `<div class="td-tags type-body-sm">
        <span role="status">${filterStatus}</span>
        ${[q ? remove('q',q) : '',...fields.flatMap(f => selected[f].map(v => remove(f,v)))].join('')}
        <a href="${clean}">${clear}</a></div>` : ''}
      <p role="status" class="ad-sr" id="announce"></p>
      <p class="td-error" role="alert" hidden>${tr('Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.','Could not load results. Please try again.')}</p>
      ${section('collections')}
      ${section('products')}
    </div>
    <section class="td-makers" id="makers">
      <h2 class="type-h3">${tr('Εργοστάσια','Brands')}</h2>
      <div>${catalogues.map(([id,maker]) => `<a href="${en||''}/brands/${id}/">${esc(maker)} ${go}</a>`).join('\n        ')}</div>
    </section>
  </div>
  <div class="ad-wrap"><aside class="ad-assist">
    <div class="ad-stack"><h2 class="ad-h3">${assist.title[lang]}</h2><p class="ad-body-sm ad-measure">${assist.body[lang]}</p></div>
    <div class="ad-btnrow"><a class="ad-btn ad-btn--secondary" href="${en||''}/contact/?type=showroom#enquiry">
      <svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 4.75h14v12.5H3zM3 8.25h14M6.75 2.5v4M13.25 2.5v4"></path></svg>
      <span>${tr('Κλείστε ραντεβού','Book a visit')}</span></a></div>
  </aside></div>
  ${products.length ? `<dialog id="boards" aria-modal="true" aria-labelledby="board-title">
    <div class="td-head"><h2 class="type-h3" id="board-title">${boardLabel}</h2><form method="dialog"><button aria-label="${dismiss}">${close}</button></form></div>
    <figure><figcaption></figcaption></figure>
    <div class="td-pair"><button data-board="0">${tr('Πίνακας Α','Board A')}</button><button data-board="1">${tr('Πίνακας Β','Board B')}</button></div>
    <p role="status" class="type-body-sm"></p><a href="${en||''}/moodboards/">Moodboards ${go}</a>
  </dialog>` : ''}
</main>`;
  return frames[lang].replace(/<main [\s\S]*?<\/main>/,() => main)
    .replace(/<title>.*?<\/title>(?:\s*<link rel="canonical"[^>]+>)?/,() => `<title>${esc(title)}</title>\n<link rel="canonical" href="${request.pathname}">`)
    .replace(/href="[^"]+" hreflang="(el|en)"/g,(_,code) => `href="${code === 'en' ? '/en' : ''}${request.pathname.replace(/^\/en\//,'/')}" hreflang="${code}"`)
    .replace(/[ \t]+$/gm,'');
}

// Same frame, styles, data and static assets as npm run preview. Only this proposal's routes differ.
if (process.argv[1] && pathToFileURL(process.argv[1]).href === import.meta.url) {
  createServer((req,res) => {
    const { pathname } = new URL(req.url, 'http://localhost');
    if (/^\/(en\/)?collections\/florim-sensiterre\/$/.test(pathname)) {
      const file = pathname.startsWith('/en/') ? 'en.html' : 'index.html';
      const page = read('../tile-collection/' + file).replace('<head>','<head><base href="/proposals/tile-collection/">');
      res.writeHead(200, {'Content-Type':'text/html; charset=utf-8','X-Robots-Tag':'noindex'});
      return res.end(page);
    }
    if (!/^\/(en\/)?categories\/tiles\//.test(pathname)) return handle(req,res);
    const body = preview(req.url,req.headers['x-tile-preview']);
    res.writeHead(body ? 200 : 404, {'Content-Type':'text/html; charset=utf-8','Cache-Control':'no-store','X-Robots-Tag':'noindex'});
    res.end(body ?? '404');
  }).listen(3215,'127.0.0.1',() => console.log('http://127.0.0.1:3215/categories/tiles/'));
}
