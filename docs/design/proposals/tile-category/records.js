// Node-only review fixture. Prepare both languages once, never ship these tables to a browser.
// The WordPress build uses the shared listing tables and its tile-category mapping instead.
import { readFileSync, readdirSync } from 'node:fs';

const root = new URL('../../../../content/', import.meta.url);
const read = file => JSON.parse(readFileSync(new URL(file, root), 'utf8'));
const records = dir => readdirSync(new URL(dir, root)).filter(f => f.endsWith('.json')).sort().map(f => read(dir + '/' + f));
const makers = new Map(records('brands').map(b => [b.id, b.name]));
const taxonomy = read('taxonomy/categories.json').find(c => c.id === 'tiles');
const sets = records('collections').filter(c => c.category === 'tiles' && c.slug);
const parents = new Map(sets.map(c => [c.id, c]));
// D-125 exclusions are applied at source. Only surviving product sheets count, never format rows.
const pieces = records('products').filter(p => p.slug && parents.has(p.collection) && (p.category ?? 'tiles') === 'tiles');
const bySet = Object.groupBy(pieces, p => p.collection);
const text = (value, lang) => String(value?.[lang] ?? value?.el ?? value ?? '').trim();
const key = value => text(value, 'en').toLowerCase().replace(/\s+/gu, ' ');
const facts = r => new Map((r.keyFacts ?? []).map(f => [key(f.label), f.value]).reverse());
const unique = list => [...new Set(list.filter(Boolean))];

// D-094. Reuse the most frequent Greek label supplied for each English surface.
const greek = new Map();
for (const p of pieces) {
  const f = facts(p);
  for (const v of [f.get('surface'), f.get('finish'), ...(p.finishes ?? []).map(x => x.group)]) {
    if (!v?.en || !v.el) continue;
    if (!greek.has(key(v))) greek.set(key(v), new Map());
    const names = greek.get(key(v));
    names.set(v.el, (names.get(v.el) ?? 0) + 1);
  }
}
function surface(v, lang) {
  const en = text(v, 'en');
  if (en.length > 40) return '';
  if (lang === 'en') return en;
  const group = { matte: 'matt', glossy: 'gloss' }[key(v)] ?? key(v);
  return [...(greek.get(group) ?? [])].sort((a, b) => b[1] - a[1])[0]?.[0] ?? v?.el ?? en;
}

// D-123. Normalize only complete metric formats in the index. Leave tolerances and ambiguous sizes intact.
const axis = '[0-9]+(?:[.,][0-9]+)?';
const cm = axis + '(?: *cm)?';
const inch = axis + '(?: [0-9]+/[0-9]+|[¼½¾])? *["”″]';
const dimensions = unit => unit + '(?: *[xχ×·] *' + unit + '){1,2}';
const inches = dimensions(inch);
const metric = new RegExp(String.raw`^(?:\p{L}[\p{L}0-9 -]*: *)?(${dimensions(cm)})(?: *(?:[-–—/] */? *${inches}|\( *${inches} *\)))?(?: (?:grip|honed|spakko|konfort|heritage|vintage|block)){0,2}$`, 'u');
function size(value, lang) {
  const axes = metric.exec(key(value))?.[1];
  if (!axes) return text(value, lang);
  const label = axes.match(new RegExp(axis, 'g')).map(n => n.replace(',', '.').replace(/(\.\d*?)0+$/, '$1').replace(/\.$/, '')).join('x');
  return (lang === 'el' ? label.replaceAll('.', ',') : label) + '\u00a0cm';
}

function prepare(lang) {
  const local = v => text(v, lang);
  const photo = (m, imageMode) => m?.src ? {
    src: m.src, width: m.width, height: m.height, alt: local(m.alt), position: m.position ?? '', imageMode
  } : undefined;
  const card = r => ({
    id: r.id, name: r.name, slug: r.slug, brand: r.brand, maker: makers.get(r.brand), rows: [],
    media: photo(r.media?.card, r.imageMode ?? (r.collection ? 'isolated' : 'context'))
  });
  const bases = new Map();
  function collection(c) {
    const item = card(c);
    const swatches = Object.create(null);
    const colours = new Map();
    for (const v of c.colours ?? []) {
      const colour = local(v.base ?? v.name);
      colours.set(v.id, colour);
      if (v.swatch && v.status !== 'unavailable') swatches[colour] ??= v.swatch;
    }
    const surfaces = new Map((c.surfaces ?? []).map(v => [v.id, surface(v.name, lang)]));
    for (const [sur, formats] of Object.entries(c.formats ?? {})) {
      for (const f of formats) {
        const row = { sur, surface: surfaces.get(sur) ?? '', size: size(f.format, lang) };
        if (!Object.keys(f.codes).length) item.rows.push(row);
        for (const [col, code] of Object.entries(f.codes)) item.rows.push({ ...row, col, code, colour: colours.get(col) });
      }
    }
    // A loose colour, surface or size must not imply a combination.
    if (!item.rows.length) {
      const fact = [...facts(c)].find(([name]) => /\bsizes?\b/.test(name));
      if (fact) for (const s of local(fact[1]).split(/,\s+|\s+·\s+/)) item.rows.push({size: size(s, lang)});
    }
    for (const [col, colour] of colours) if (!item.rows.some(r => r.col === col)) item.rows.push({col, colour});
    for (const [sur, label] of surfaces) if (!item.rows.some(r => r.sur === sur)) item.rows.push({sur, surface: label});
    if (!item.rows.length) item.rows.push({});
    bases.set(c.id, swatches);
    return { ...item, sub: c.sub ?? '', line: local(c.summary), swatches, colours: unique([...colours.values()].map(key)).length,
      sizes: unique(item.rows.map(row => key(row.size))).length, products: bySet[c.id]?.length ?? 0 };
  }

  function product(p) {
    const item = card(p), parent = parents.get(p.collection), f = facts(p);
    const finishes = new Map((p.finishes ?? []).filter(v => !v.separate).map(v => [v.id, v]));
    const fallback = f.get('surface') ?? f.get('finish');
    const mm = n => typeof n === 'number' ? (lang === 'el' ? String(n).replace('.', ',') : n) + '\u00a0mm' : local(n);
    const add = (value, col, code, thickness) => {
      const finish = finishes.get(col);
      item.rows.push({ size: size(value, lang), col, code, thickness:mm(thickness), colour: local(finish?.name), surface: surface(finish?.group ?? fallback, lang),
        media: photo(p.gallery?.[finish?.image], p.imageMode ?? 'isolated') });
    };
    const formats = p.formats ?? [];
    const named = formats.filter(row => Object.keys(row.codes).some(id => finishes.has(id)));
    for (const row of formats) {
      if (!named.includes(row)) add(row.format);
      for (const [col, code] of Object.entries(row.codes)) if (finishes.has(col)) add(row.format, col, code, row.thickness);
    }
    const fact = ['nominal size', 'size', 'sizes', 'dimensions', 'real size'].find(k => f.has(k));
    const sizes = fact === 'sizes' ? local(f.get(fact)).split(/\s+·\s+/) : [f.get(fact)];
    for (const col of finishes.keys()) {
      if (!item.rows.some(row => row.col === col)) for (const v of formats.length ? [''] : sizes) add(v, col);
    }
    if (!item.rows.length) for (const v of sizes) add(v);
    const short = v => local(v).length <= 40 ? local(v) : '';
    const table = named.length ? named : formats;
    const dimension = row => {
      const printed = local(row.format);
      return metric.test(key(printed)) && !/cm/i.test(printed)
        ? printed.replace(/^(\d[\d.,x×χ· ]*\d)(?= *[-–—/]|$)/, '$1\u00a0cm') : printed;
    };
    const dims = table.length ? unique(table.map(dimension)).join(' / ') : short(f.get('nominal size') ?? f.get('size') ?? f.get('sizes'));
    const thickness = table.length ? unique(table.map(row => mm(row.thickness))).join(' / ') : short(f.get('thickness'));
    return { ...item, sub: parent.sub ?? '', parent: parent.id, collection: parent.name, swatches: bases.get(parent.id),
      type:local(p.type), dimensions:dims, thickness, line: [local(p.type), dims, thickness].filter(Boolean).join(' · ') };
  }

  // D-096. Rotate makers for collections and parent collections for products, missing pictures last.
  const compare = new Intl.Collator(lang, {numeric: true}).compare;
  const compareType = new Intl.Collator('en', {numeric: true}).compare;
  const byName = (a, b) => compare(a.name, b.name) || compare(a.id, b.id);
  const order = (a, b) => (a.order ?? Infinity) - (b.order ?? Infinity);
  const pictured = (a, b) => Number(!!b.media?.card?.src) - Number(!!a.media?.card?.src);
  const rotate = groups => Array.from({length: Math.max(0, ...groups.map(g => g.length))}, (_, i) => groups.map(g => g[i]).filter(Boolean)).flat();
  const cards = new Map(sets.map(c => [c.id, collection(c)]));
  const grouped = new Map(sets.map(c => {
    const group = bySet[c.id] ?? [];
    const type = p => text(p.type, 'en');
    const types = Object.groupBy(group, type);
    const sorted = [...group].sort((a, b) => types[type(b)].length - types[type(a)].length ||
      compareType(type(a), type(b)) || order(a, b) || byName(a, b));
    return [c.id, sorted];
  }));
  const items = new Map(pieces.map(p => [p.id, product(p)]));
  const looks = taxonomy.subs.filter(s => sets.some(c => c.sub === s.id))
    .map(s => ({id: s.id, label: local(s.label), short: local(s.short ?? s.label)}));

  // Rank each populated look independently before any filters apply.
  const pages = new Map();
  for (const id of ['', ...looks.map(look => look.id)]) {
    const members = id ? sets.filter(c => c.sub === id) : sets;
    const brands = Object.groupBy(members.filter(c => c.order == null), c => c.brand);
    const groups = Object.keys(brands).sort((a, b) => compare(makers.get(a), makers.get(b))).map(id => brands[id].sort(byName));
    const sorted = [...members.filter(c => c.order != null).sort(order), ...rotate(groups)].sort(pictured);
    const collections = sorted.map(c => cards.get(c.id));
    const products = rotate(sorted.map(c => grouped.get(c.id))).sort(pictured).map(p => items.get(p.id));
    pages.set(id, { looks, collections, products });
  }
  return pages;
}

const languages = { el: prepare('el'), en: prepare('en') };
export const catalogue = (lang, look = '') => languages[lang].get(look);
