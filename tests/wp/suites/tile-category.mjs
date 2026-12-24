// The tiles category (docs/locks/tile-category.md, D-185, D-211, D-221), on a real WordPress: what the server's HTML holds before
// any script on every page of the family in both languages, the design's references (the notes, "References to try"),
// the GET language of its filters, its workflow when records come, change, move and leave, every list by plain links,
// and its budgets. tests/wp/run.mjs runs it after 00-engine.mjs, which has imported the copy of content/.
import { readFileSync } from "node:fs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const section = (html, id) => (html.match(new RegExp(`<section[^>]*\\bid="${id}"[\\s\\S]*?</section>`)) || [""])[0];
const decode = (text) => text.replace(/&amp;|&#038;/g, "&").replace(/&quot;/g, '"').replace(/&#0?39;/g, "'");
const plain = (html) => decode(html.replace(/<[^>]+>/g, "").replace(/\s+/g, " ").trim());
// The cards of one list, and the plain link to its next page (v2: `.td-page`).
const cardIds = (html, id) => [...section(html, id).matchAll(/<article[^>]*\bdata-id="([^"]+)"/g)].map((match) => match[1]);
const nextOf = (html, id) => {
  const link = section(html, id).match(/<div class="td-page">\s*<a href="([^"]+)"/);
  return link ? decode(link[1]) : null;
};

export default async function tileCategory({ ROOT, base, check, wp, importAll, read, write, get, api, tabCounts, lastMetric, manifest, budgets, gzipSync, join, unlinkSync, dir }) {
  const taxonomy = JSON.parse(readFileSync(join(dir, "taxonomy/categories.json"), "utf8"));
  const tiles = (Array.isArray(taxonomy) ? taxonomy : taxonomy.categories ?? Object.values(taxonomy)).find?.((entry) => entry.id === "tiles") ?? taxonomy.tiles;
  const before = manifest("tiles");
  const brands = new Map(before.collection.map((id) => read(`collections/${id}.json`)).map((record) => [record.brand, read(`brands/${record.brand}.json`).name]));
  const crawl = async (path, id) => {
    const found = [];
    const seen = new Set();
    let url = path;
    while (url && !seen.has(url)) {
      seen.add(url);
      const page = await get(url);
      if (page.status !== 200) return { found, pages: seen.size, broken: `${url}: ${page.status}` };
      found.push(...cardIds(page.html, id));
      const next = nextOf(page.html, id);
      url = next ? new URL(next, base).pathname + new URL(next, base).search : null;
    }
    return { found, pages: seen.size, broken: null };
  };

  // ---------------------------------------------------- 0. D-125, kept from v1: the pages the cards lead to, both languages
  for (const prefix of ["", "/en"]) {
    const slug = "ceramica-sant-agostino-lunaris";
    const page = await get(`${prefix}/collections/${slug}/`);
    const islands = JSON.parse(page.html.match(/id="afoideli-islands">([\s\S]*?)<\/script>/)?.[1] ?? "{}");
    const models = (islands.SaveToggle ?? []).map(({ item }) => item);
    check(`${prefix}/Lunaris: save the mosaic and decor, never a trim or whole collection`, models.every(({ kind }) => kind === "model") && ["mosaico", "lunaris-deco"].every((suffix) => models.some(({ id }) => id === slug + "-" + suffix)) && !/gradone|battiscopa/i.test(page.html));
    for (const [piece, parent] of [[slug + "-ang-gradone-120-dx", slug], ["florim-sensiterre-step", "florim-sensiterre"]]) {
      const response = await fetch(`${base}${prefix}/products/${piece}/`, { redirect: "manual" });
      const target = new URL(response.headers.get("location") ?? "/", base).pathname;
      check(`${prefix}/${piece}: a retired piece redirects to the matching collection`, response.status === 301 && target === `${prefix}/collections/${parent}/`, `${response.status} ${target}`);
      await response.body?.cancel();
    }
  }

  // The rooms a page may open on, by the records (D-221): a cleared, wide hero with words in both languages.
  const isRoom = (record) => { const hero = record.media?.hero; return hero?.rights === "cleared" && hero.width >= 1200 && hero.width > hero.height && Boolean(hero.alt?.el && hero.alt?.en); };
  const roomIds = new Set(before.collection.filter((id) => isRoom(read(`collections/${id}.json`))));
  const deckOf = (html) => JSON.parse((html.match(/<section class="tl-opener"[\s\S]*?<script type="application\/json">([\s\S]*?)<\/script>/) || ["", "[]"])[1]);

  // ------------------------------------------------------------------------- 1. the first HTML of every page, no script
  const populated = [];
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const all = await get(`${prefix}/categories/tiles/`);
    const html = all.html;
    check(`${lang}: All answers 200`, all.status === 200, String(all.status));
    check(`${lang}: one h1, the category`, count(html, /<h1\b/g) === 1 && new RegExp(`<h1[^>]*>${tiles.label[lang]}</h1>`).test(html));
    const totals = plain((html.match(/<p class="td-totals ad-sr">([\s\S]*?)<\/p>/) || ["", ""])[1]);
    const expected = lang === "en" ? `${before.collection.length} collections from ${brands.size} brands.` : `${before.collection.length} συλλογές από ${brands.size} εργοστάσια.`;
    check(`${lang}: the unfiltered scope is a sentence for screen readers in the first HTML («${totals}»)`, totals === expected, `${totals} vs ${expected}`);
    check(`${lang}: the list carries its count for paging`, JSON.stringify(tabCounts(html)) === JSON.stringify([before.collection.length]), String(tabCounts(html)));
    const deck = deckOf(html);
    check(`${lang}: the opener offers 12 different rooms of cleared, wide photographs (of ${roomIds.size}), each with its maker, words and collection`, deck.length === Math.min(12, roomIds.size) && new Set(deck.map((room) => room.id)).size === deck.length
      && deck.every((room) => { const record = read(`collections/${room.id}.json`); return roomIds.has(room.id) && room.name === record.name && room.maker === brands.get(record.brand) && room.alt === record.media.hero.alt[lang] && room.href.endsWith(`${prefix}/collections/${record.slug}/`) && room.srcset.includes(" 640w"); }), deck.map((room) => room.id).join(","));
    const openerHtml = section(html.replace('<section class="tl-opener"', '<section class="tl-opener" id="opener"'), "opener");
    check(`${lang}: the opener follows the transparent header, its one h1 first, its fallback room for a page without script only`, /header--over/.test(html) && /<h1 class="tl-title">/.test(openerHtml) && !/<img/.test(openerHtml.replace(/<noscript>[\s\S]*?<\/noscript>/, "")) && count(openerHtml, /<a class="tl-room"/g) === 1);
    check(`${lang}: no other picture is asked for before the room's`, !/<link[^>]*rel=['"]preload['"][^>]*fetchpriority/.test(html) && !/fetchpriority="high"/.test(section(html, "collections")));
    check(`${lang}: no form for a name or a code and no density buttons (D-221)`, !/name="q"/.test(html.match(/<main[\s\S]*<\/main>/)[0]) && !/td-density|td-query/.test(html));
    const looks = (html.match(/<nav class="tl-looks"[\s\S]*?<\/nav>/) || [""])[0];
    const links = [...looks.matchAll(/<a href="([^"]+)" data-look="([^"]+)"/g)].map((match) => match[2]);
    const subs = tiles.subs.map((sub) => sub.id);
    const inOrder = links.slice(1).every((id, at, list) => at === 0 || subs.indexOf(list[at - 1]) < subs.indexOf(id));
    check(`${lang}: the looks are plain text links in the taxonomy's order, All first and current, no picture`, links[0] === "all" && inOrder && links.length >= 2 && !/<img|<picture|background-image/.test(looks) && /data-look="all" aria-current="page"/.test(looks), links.join(","));
    check(`${lang}: each look link names its collections for screen readers`, count(looks, /<span class="ad-sr">, \d+ (?:συλλογ|collection)/g) === links.length);
    check(`${lang}: no look without a collection (Wallpaper)`, !links.includes("wallpaper"));
    populated.push(...links.slice(1).map((look) => [lang, look]));
    check(`${lang}: one list: no products, no save and no board (D-211)`, !/data-kind=|id="products"|td-save|td-board|id="boards"/.test(html));
    const views = [...(html.match(/<nav class="tl-views"[\s\S]*?<\/nav>/) || [""])[0].matchAll(/data-view="(\w+)" href="([^"]+)"( aria-current="true")?/g)].map((match) => [match[1], new URL(match[2]).search, Boolean(match[3])]);
    check(`${lang}: the two views are links, the rooms current`, JSON.stringify(views) === JSON.stringify([["spaces", "", true], ["materials", "?view=materials", false]]), JSON.stringify(views));
    const materials = await get(`${prefix}/categories/tiles/?view=materials`);
    const bands = [...section(materials.html, "collections").matchAll(/<article[^>]*data-id="([^"]+)">\s*(?:<div class="tl-bands">([\s\S]*?)<\/div>)?/g)].map((match) => [match[1], [...(match[2] ?? "").matchAll(/href="([^"]+)"/g)].map((link) => new URL(link[1]))]);
    const swatches = (record) => new Set((record.colours ?? []).filter((colour) => colour.swatch && colour.status !== "unavailable").map((colour) => colour.id));
    check(`${lang}: «Υφές» shows the same 24 as bands of their own swatches, at most 10, each a link to its colour`, JSON.stringify(bands.map(([id]) => id)) === JSON.stringify(cardIds(html, "collections"))
      && bands.every(([id, links]) => { const record = read(`collections/${id}.json`); const own = swatches(record); return links.length <= 10 && (links.length > 0) === (own.size > 0) && links.every((url) => url.pathname === `${prefix}/collections/${record.slug}/` && own.has(url.searchParams.get("col"))); }));
    check(`${lang}: the view stays in the looks, the next page and the other language, never in the canonical`, count((materials.html.match(/<nav class="tl-looks"[\s\S]*?<\/nav>/) || [""])[0], /\?view=materials#browse"/g) === links.length && /\/page\/2\/\?view=materials$/.test(nextOf(materials.html, "collections")) && new RegExp(`class="fh-lang"[^>]*href="[^"]*${lang === "en" ? "" : "/en"}/categories/tiles/\\?view=materials#browse"`).test(materials.html) && !/<link rel="(?:canonical|alternate)"[^>]*view=/.test(materials.html));
    check(`${lang}: no chooser and no choice in the first HTML`, /<div id="filters"><\/div>/.test(html) && !/type="checkbox"/.test(html));
    const collections = section(html, "collections");
    check(`${lang}: 24 collection cards and a plain link to the next 24`, cardIds(html, "collections").length === 24 && /\/categories\/tiles\/page\/2\//.test(nextOf(html, "collections") ?? ""));
    check(`${lang}: no colour, size or product count line on a collection card`, !/ad-facts|χρώματα<|διαστάσεις<|colours<|sizes</.test(collections));
    check(`${lang}: each collection card links its maker's profile and its collection, apart`, count(collections, /<div class="td-owner type-brand-label" id="owner-[^"]+"><a href="[^"]*\/brands\/[a-z0-9-]+\/">/g) === 24 && count(collections, /<h3 class="type-h3"><a href="[^"]*\/collections\/[a-z0-9-]+\/"/g) === 24);
    check(`${lang}: no Save plus on a collection`, !/td-save|savebtn/.test(collections));
    const makers = section(html, "makers");
    check(`${lang}: the maker directory links every maker of the scope`, count(makers, /<a href="[^"]*\/brands\/[a-z0-9-]+\/">/g) === brands.size && /<h2[^>]*>(?:Εργοστάσια|Brands)<\/h2>/.test(makers));
    check(`${lang}: the band follows`, /class="ad-assist"/.test(html));
    check(`${lang}: canonical without a query, the two languages and x-default`, new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/categories/tiles/"`).test(html) && /hreflang="el"/.test(html) && /hreflang="en"/.test(html) && /hreflang="x-default"/.test(html));
    const ld = JSON.parse(html.match(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/)[1]);
    const page = ld["@graph"].find((node) => node["@type"] === "CollectionPage");
    check(`${lang}: the structured data lists the visible collections and the whole length, nothing sold`, page.mainEntity.itemListElement.length === 24 && page.mainEntity.numberOfItems === before.collection.length && !/"Product"|"offers"|"price"|"aggregateRating"|"gtin/.test(JSON.stringify(ld)));
    check(`${lang}: the review site is not indexable`, /<meta name=['"]robots['"] content=['"][^'"]*noindex/.test(html));
  }
  for (const [lang, look] of populated) {
    const prefix = lang === "en" ? "/en" : "";
    const page = await get(`${prefix}/categories/tiles/${look}/`);
    const sub = tiles.subs.find((entry) => entry.id === look);
    const members = before.collection.filter((id) => read(`collections/${id}.json`).sub === look);
    check(`${lang} ${look}: one h1 with the look, its own canonical, its link current, its collections`,
      page.status === 200 && count(page.html, /<h1\b/g) === 1 && page.html.includes(`<span>${sub.label[lang]}</span></h1>`)
      && deckOf(page.html).length === Math.min(12, members.filter((id) => roomIds.has(id)).length) && deckOf(page.html).every((room) => members.includes(room.id))
      && new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/categories/tiles/${look}/"`).test(page.html)
      && new RegExp(`data-look="${look}" aria-current="page"`).test(page.html) && tabCounts(page.html)[0] === members.length, `${page.status} ${tabCounts(page.html)} vs ${members.length}`);
  }
  for (const [from, to] of [["/categories/tiles/products/", "/categories/tiles/"], ["/en/categories/tiles/marble/products/page/2/", "/en/categories/tiles/marble/"]]) {
    const old = await fetch(base + from, { redirect: "manual" });
    check(`${from}: the former products list leads to the collections (301)`, old.status === 301 && new URL(old.headers.get("location") ?? "/", base).pathname === to, `${old.status} ${old.headers.get("location")}`);
    await old.body?.cancel();
  }
  check("an empty look (Wallpaper) is Not found in both languages", (await get("/categories/tiles/wallpaper/")).status === 404 && (await get("/en/categories/tiles/wallpaper/")).status === 404);

  // --------------------------------------------------------------------------------- 2. the design's references, GET
  const mattone = await get(`/categories/tiles/terracotta/?maker=Florim&colour=${encodeURIComponent("Τερακότα")}`);
  check("Terracotta → Florim → the terracotta colour: one collection", JSON.stringify(cardIds(mattone.html, "collections")) === JSON.stringify(["florim-sensiterre"]), String(cardIds(mattone.html, "collections")));
  check("the applied choices can each be removed, and Clear all keeps the look", /class="tl-applied">/.test(mattone.html) && count(mattone.html, /aria-label="Αφαίρεση · (?:Florim|Τερακότα)"/g) === 2 && /href="[^"]*\/categories\/tiles\/terracotta\/#browse">Καθαρισμός/.test(mattone.html));
  check("the filtered page's canonical is the look's own address", /<link rel="canonical" href="http:\/\/localhost:\d+\/categories\/tiles\/terracotta\/"/.test(mattone.html));
  check("the scope sentence stays unfiltered", /<p class="td-totals ad-sr">4 συλλογές από 3 εργοστάσια\.<\/p>/.test(mattone.html));
  const code = await get("/en/categories/tiles/?q=781549");
  check("781549 opens the SensiTerre format row", JSON.stringify(cardIds(code.html, "collections")) === JSON.stringify(["florim-sensiterre"]) && decode(code.html).includes("/en/collections/florim-sensiterre/?col=sabbia-grana&sur=smart-in-out-r11-ptv&cod=781549#sizes") && /<p class="td-code">[^<]*781549<\/p>/.test(code.html));
  const onda = await get("/categories/tiles/?q=787177");
  check("787177, the code of a decor, finds its collection", JSON.stringify(cardIds(onda.html, "collections")) === JSON.stringify(["florim-sensiterre"]), cardIds(onda.html, "collections").join(","));
  const shared = await get("/categories/tiles/?q=BL001");
  check("BL001 keeps both collections", ["kronos-block", "kronos-carriere-du-kronos"].every((id) => cardIds(shared.html, "collections").includes(id)));
  check("a search opens on its result: no room, the heading and the paper header", !/tl-opener|header--over/.test(code.html) && /<h1 class="type-h1">/.test(code.html));
  const partial = await get("/categories/tiles/?q=78154");
  check("part of a code is never a code", !/<p class="td-code">/.test(partial.html));
  const name = await get("/categories/tiles/?q=sensiterre");
  check("a name finds the collection", cardIds(name.html, "collections").includes("florim-sensiterre"));
  check("a piece's name finds its collection", cardIds((await get("/categories/tiles/?q=onda+5")).html, "collections").includes("florim-sensiterre"));
  const none = await get("/categories/tiles/?q=zzzz-nothing");
  check("an empty result says so and offers Clear all", /class="td-empty"/.test(none.html) && /Καθαρισμός/.test(section(none.html, "collections")));
  // The filters: every group at once, each choice with the number of collections it would show, by the server's own list.
  const boxesOf = (html) => [...html.matchAll(/<input type="checkbox" name="(\w+)" value="([^"]+)"( checked| disabled)?>[\s\S]*?<small>(\d+)<\/small>/g)].map((match) => ({ group: match[1], value: decode(match[2]), state: (match[3] ?? "").trim(), n: Number(match[4]) }));
  const chooser = await get("/categories/tiles/?choose=colour&maker=Kronos&view=materials");
  const boxes = boxesOf(chooser.html);
  const by = (group) => boxes.filter((box) => box.group === group);
  check(`the requested filters are one HTML form with every group: ${["maker", "colour", "surface", "size"].map((group) => by(group).length).join(", ")} choices`, /<form class="tl-panel"[^>]*method="get"/.test(chooser.html) && count(chooser.html, /<fieldset/g) === 4 && by("maker").length === brands.size && by("colour").length > 1 && by("colour").length <= 13 && by("surface").length <= 5 && by("size").length <= 5 && count(chooser.html, /class="ad-dot"[^>]*style="--dot:#/g) >= by("colour").length);
  check("the form keeps the view, the chosen maker is ticked, and the button counts the selection", /<input type="hidden" name="view" value="materials">/.test(chooser.html) && by("maker").find((box) => box.value === "Kronos").state === "checked" && chooser.html.includes(`<output>(${before.collection.filter((id) => read(`collections/${id}.json`).brand === "kronos").length})</output>`));
  let wrong = 0;
  for (const box of [...by("colour").slice(0, 4), ...by("surface"), ...by("size")]) {
    const answer = await get(`/categories/tiles/?maker=Kronos&${box.group}=${encodeURIComponent(box.value)}`);
    if (Number(section(answer.html, "collections").match(/data-count="(\d+)"/)?.[1]) !== box.n || (box.n === 0) !== (box.state === "disabled")) wrong++;
  }
  check("each number is what choosing it shows; a choice that shows nothing cannot be ticked", wrong === 0, String(wrong));
  check("so few choices need no search and no second page", !/name="find"|Επόμενες επιλογές/.test(chooser.html));
  const english = chooser.html.match(/class="fh-lang"[^>]*href="([^"]+)"/)[1];
  const red = await get(`/categories/tiles/?colour=${encodeURIComponent("Κόκκινο")}`);
  check("the other language keeps the choices in its own words", decode(english).endsWith("/en/categories/tiles/?maker=Kronos&view=materials#browse") && /class="fh-lang"[^>]*href="[^"]*\/en\/categories\/tiles\/\?colour=Red#browse"/.test(red.html), english);
  const later = await get("/categories/tiles/terracotta/page/2/?maker=Florim");
  check("a later page past the filtered list is Not found", later.status === 404, String(later.status));
  const filteredWalk = await crawl("/categories/tiles/?maker=Florim", "collections");
  const florim = before.collection.filter((id) => read(`collections/${id}.json`).brand === "florim");
  check(`a filtered list keeps its choice on every later page (${florim.length} Florim collections)`, filteredWalk.broken === null && filteredWalk.found.length === florim.length && new Set(filteredWalk.found).size === florim.length, `${filteredWalk.broken ?? ""} ${filteredWalk.found.length}`);

  const untouched = await api("tile-category", { lang: "el", sub: "wood", views: "collection", limit: 24 });

  // ---------------------------------------------------------------------------- 3. an unseen maker, collection, product
  const brand = read("brands/florim.json");
  write("brands/zz-test-maker.json", { ...brand, id: "zz-test-maker", slug: "zz-test-maker", name: "ZZ Test Maker" });
  const collection = read("collections/florim-sensiterre.json");
  write("collections/zz-test-maker-prova.json", { ...collection, id: "zz-test-maker-prova", slug: "zz-test-maker-prova", name: "Prova Nuova", brand: "zz-test-maker", sub: "terracotta" });
  const product = read("products/florim-sensiterre-onda-5.json");
  write("products/zz-test-maker-prova-uno.json", { ...product, id: "zz-test-maker-prova-uno", slug: "zz-test-maker-prova-uno", name: "Uno Prova", brand: "zz-test-maker", collection: "zz-test-maker-prova" });
  const added = importAll();
  check("the three new records are created and no other record is written again", /Success: 3 created, 0 updated/.test(added.out), added.out.slice(-300));
  check("the import publishes a new tiles build by itself", /tile-category: build \d+ published/.test(added.out), added.out.slice(-400));
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const page = await get(`${prefix}/categories/tiles/`);
    check(`${lang}: the count rises by one collection, with no purge by hand`, JSON.stringify(tabCounts(page.html)) === JSON.stringify([before.collection.length + 1]), String(tabCounts(page.html)));
    check(`${lang}: the description and the maker directory name the new maker`, /<meta name="description" content="[^"]*ZZ Test Maker/.test(page.html) && /\/brands\/zz-test-maker\/">ZZ Test Maker/.test(section(page.html, "makers")));
    const look = await get(`${prefix}/categories/tiles/terracotta/`);
    check(`${lang}: the collection is on its look's page, with a plain link`, new RegExp(`data-id="zz-test-maker-prova"[\\s\\S]*?href="[^"]*/collections/zz-test-maker-prova[^"]*"`).test(look.html));
    const filtered = await get(`${prefix}/categories/tiles/terracotta/?maker=ZZ+Test+Maker`);
    check(`${lang}: choosing the maker by its words gives its one collection`, cardIds(filtered.html, "collections").length === 1, String(cardIds(filtered.html, "collections")));
    const search = await get(`${prefix}/categories/tiles/?q=prova+nuova`);
    check(`${lang}: its name is found by search, wherever it stands in the list`, cardIds(search.html, "collections").includes("zz-test-maker-prova"));
  }
  const still = await api("tile-category", { lang: "el", sub: "wood", views: "collection", limit: 24 });
  check("the cards of an untouched look are byte for byte as before", JSON.stringify(still.views) === JSON.stringify(untouched.views));

  // ------------------------------------------------------------------------------------ 4. a product changes
  const changed = read("products/zz-test-maker-prova-uno.json");
  changed.name = "Nome Cambiato";
  write("products/zz-test-maker-prova-uno.json", changed);
  const third = importAll();
  check("a changed product is the one record updated", /Success: 0 created, 1 updated/.test(third.out), third.out.slice(-300));
  check("its collection is found by the new name", cardIds((await get("/en/categories/tiles/terracotta/?q=nome+cambiato")).html, "collections").includes("zz-test-maker-prova"));
  check("and no longer by the old one", cardIds((await get("/en/categories/tiles/terracotta/?q=uno+prova")).html, "collections").length === 0);

  // ------------------------------------------------------------------------------------------ 5. the collection moves
  const moved = read("collections/zz-test-maker-prova.json");
  moved.sub = "stone";
  write("collections/zz-test-maker-prova.json", moved);
  importAll();
  check("after the move the collection is on the new look, still found by its product", cardIds((await get("/categories/tiles/stone/?q=nome+cambiato")).html, "collections").includes("zz-test-maker-prova"));
  check("and no longer on the old one", cardIds((await get("/categories/tiles/terracotta/?q=prova")).html, "collections").length === 0);

  // A look whose one collection has no wide photograph opens on its heading, with its list (D-221).
  const plainHero = read("collections/zz-test-maker-prova.json");
  plainHero.sub = "wallpaper";
  plainHero.media.hero = { ...plainHero.media.hero, width: 900, height: 1200 };
  write("collections/zz-test-maker-prova.json", plainHero);
  importAll();
  const bareLook = await get("/categories/tiles/wallpaper/");
  check("a look with no room: no opener, the paper header, the heading and the list", bareLook.status === 200 && !/tl-opener|header--over/.test(bareLook.html) && /<h1 class="type-h1">/.test(bareLook.html) && JSON.stringify(cardIds(bareLook.html, "collections")) === JSON.stringify(["zz-test-maker-prova"]) && /<img[^>]*fetchpriority="high"/.test(section(bareLook.html, "collections")));
  write("collections/zz-test-maker-prova.json", moved);
  importAll();

  // ---------------------------------------------------------------------- 6. many variants
  const many = read("products/zz-test-maker-prova-uno.json");
  many.id = many.slug = "zz-test-maker-prova-many";
  many.name = "Many Prova";
  many.finishes = Array.from({ length: 400 }, (_, n) => ({ ...many.finishes[0], id: `tone-${n}`, name: `Tone ${String(n).padStart(3, "0")}`, image: undefined }));
  many.formats = Array.from({ length: 6 }, (_, n) => ({ format: `${10 + n}x${20 + n} cm`, thickness: 9, codes: Object.fromEntries(many.finishes.map((finish, at) => [finish.id, `Z${n}${at}`])) }));
  write("products/zz-test-maker-prova-many.json", JSON.parse(JSON.stringify(many)));
  const fourth = importAll();
  check("a product with 400 finishes in 6 sizes imports", /Success: 1 created/.test(fourth.out), fourth.out.slice(-300));
  check("one of its 2,400 codes finds its collection", cardIds((await get("/categories/tiles/stone/?q=Z5399")).html, "collections").includes("zz-test-maker-prova"));

  // ------------------------------------------------------------- 7. every sequence, by plain links, without script
  const now = manifest("tiles");
  for (const lang of ["el", "en"]) {
    for (const [panel, kind] of [["collections", "collection"]]) {
      const start = `${lang === "en" ? "/en" : ""}/categories/tiles/`;
      const first = await get(start);
      const next = nextOf(first.html, panel);
      const rest = next ? await crawl(new URL(next, base).pathname, panel) : { found: [], pages: 0, broken: null };
      const walked = { found: [...cardIds(first.html, panel), ...rest.found], pages: rest.pages + 1, broken: rest.broken };
      const unique = new Set(walked.found);
      const missing = now[kind].filter((id) => !unique.has(id));
      check(`${lang} ${panel}: ${walked.pages} pages by plain links hold each of ${now[kind].length} records once`, walked.broken === null && unique.size === walked.found.length && missing.length === 0 && unique.size === now[kind].length, `${walked.broken ?? ""} ${walked.found.length} found, ${unique.size} unique, missing ${missing.slice(0, 3)}`);
    }
  }
  check("a page past the end of a sequence is Not found", (await get("/categories/tiles/page/999/")).status === 404);
  check("the first page has one address", (await get("/categories/tiles/page/1/")).status === 404);
  const two = await get("/categories/tiles/page/2/");
  check("a later page opens on its heading and list, with no room", !/tl-opener|header--over/.test(two.html) && /<h1 class="type-h1">/.test(two.html));
  check("a later page is its own canonical page, with its list", /<link rel="canonical" href="[^"]*\/categories\/tiles\/page\/2\/">/.test(two.html) && /hreflang="en" href="[^"]*\/en\/categories\/tiles\/page\/2\/"/.test(two.html) && cardIds(two.html, "collections").length === 24);
  check("staging stays out of search engines", /<meta name=['"]robots['"] content=['"][^'"]*noindex/.test(two.html));

  // ---------------------------------------------------------------------------------------------------- 8. budgets
  for (const path of ["/categories/tiles/", "/en/categories/tiles/", "/categories/tiles/stone/", "/categories/tiles/page/3/", "/categories/tiles/?choose=colour", "/categories/tiles/?view=materials", "/categories/tiles/?maker=Florim&choose=colour&view=materials", "/categories/tiles/?q=781549"]) {
    const page = await get(path);
    const metric = lastMetric(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    check(`${path}: no query reads a whole record, ${metric?.queries} queries in all`, metric !== null && metric.record_queries <= budgets.record_queries && metric.queries <= budgets.queries, JSON.stringify(metric));
    check(`${path}: at most one batch`, cardIds(page.html, "collections").length <= budgets.batch);
  }

  // ---------------------------------------------------------------------------------------------- 9. retirement
  for (const file of ["products/zz-test-maker-prova-uno.json", "products/zz-test-maker-prova-many.json"]) unlinkSync(join(dir, file));
  const fifth = importAll();
  check("an import alone retires nothing", /no longer in content/.test(fifth.out) && (await api("tile-category", { lang: "el", views: "collection", q: "many prova" })).totals.collection === 1);
  const retired = wp(["afd", "retire", `--dir=${dir}`]);
  check("wp afd retire retires the two and builds the listings", retired.ok && /2 record\(s\) retired/.test(retired.out) && /tile-category: build \d+ published/.test(retired.out), retired.out.slice(-400));
  check("a retired product no longer finds its collection", cardIds((await get("/en/categories/tiles/?q=many+prova")).html, "collections").length === 0);
  check("its address is redirected", (await get("/products/zz-test-maker-prova-uno/")).status === 301);
  check("wp afd verify passes after the retirement", wp(["afd", "verify", `--dir=${dir}`]).ok);

  // The test's maker and collection leave too: the site ends as it began.
  unlinkSync(join(dir, "collections/zz-test-maker-prova.json"));
  unlinkSync(join(dir, "brands/zz-test-maker.json"));
  importAll();
  wp(["afd", "retire", `--dir=${dir}`]);
  check("with the test's records retired the tiles page counts what it counted at the start", JSON.stringify(tabCounts((await get("/categories/tiles/")).html)) === JSON.stringify([before.collection.length]));
}
