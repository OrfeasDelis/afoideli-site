// The tiles category, v2 (docs/locks/tile-category.md, D-185), on a real WordPress: what the server's HTML holds before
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

  // ------------------------------------------------------------------------- 1. the first HTML of every page, no script
  const populated = [];
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const all = await get(`${prefix}/categories/tiles/`);
    const html = all.html;
    check(`${lang}: All answers 200`, all.status === 200, String(all.status));
    check(`${lang}: one h1, the category`, count(html, /<h1\b/g) === 1 && new RegExp(`<h1[^>]*>${tiles.label[lang]}</h1>`).test(html));
    const totals = plain((html.match(/<p class="td-totals ad-sr">([\s\S]*?)<\/p>/) || ["", ""])[1]);
    const expected = lang === "en" ? `${before.collection.length} collections and ${before.product.length} products from ${brands.size} brands.` : `${before.collection.length} συλλογές και ${before.product.length} προϊόντα από ${brands.size} εργοστάσια.`;
    check(`${lang}: the unfiltered scope is a sentence for screen readers in the first HTML («${totals}»)`, totals === expected, `${totals} vs ${expected}`);
    check(`${lang}: the panels carry the counts for paging`, JSON.stringify(tabCounts(html)) === JSON.stringify([before.collection.length, before.product.length]), String(tabCounts(html)));
    check(`${lang}: the name or code form follows the heading directly`, /<\/h1>\s*<p class="td-totals ad-sr">[\s\S]*?<\/p>\s*(?:<p id="td-help" class="ad-sr">[\s\S]*?<\/p>\s*)?<form class="td-query"[^>]*method="get"[^>]*role="search"/.test(html) && /<input type="search" name="q"/.test(html));
    const looks = (html.match(/<nav class="td-looks"[\s\S]*?<\/nav>/) || [""])[0];
    const links = [...looks.matchAll(/<a href="([^"]+)" data-look="([^"]+)"/g)].map((match) => match[2]);
    const subs = tiles.subs.map((sub) => sub.id);
    const inOrder = links.slice(1).every((id, at, list) => at === 0 || subs.indexOf(list[at - 1]) < subs.indexOf(id));
    check(`${lang}: the looks are plain text links in the taxonomy's order, All first and current, no picture`, links[0] === "all" && inOrder && links.length >= 2 && !/<img|<picture|background-image/.test(looks) && /data-look="all" aria-current="page"/.test(looks), links.join(","));
    check(`${lang}: each look link names its collections for screen readers`, count(looks, /<span class="ad-sr">, \d+ (?:συλλογ|collection)/g) === links.length);
    check(`${lang}: no look without a collection (Wallpaper)`, !links.includes("wallpaper"));
    populated.push(...links.slice(1).map((look) => [lang, look]));
    const views = (html.match(/<nav class="td-views"[\s\S]*?<\/nav>/) || [""])[0];
    check(`${lang}: the views are two links without counts`, count(views, /<a data-kind="(?:collections|products)"/g) === 2 && !/\d/.test(plain(views)));
    check(`${lang}: no chooser and no choice in the first HTML`, /<div id="filters"><\/div>/.test(html) && !/type="checkbox"/.test(html));
    const collections = section(html, "collections");
    check(`${lang}: 24 collection cards and a plain link to the next 24`, cardIds(html, "collections").length === 24 && /\/categories\/tiles\/page\/2\//.test(nextOf(html, "collections") ?? ""));
    check(`${lang}: no colour, size or product count line on a collection card`, !/ad-facts|χρώματα<|διαστάσεις<|colours<|sizes</.test(collections));
    check(`${lang}: each collection card links its maker's profile and its collection, apart`, count(collections, /<div class="td-owner type-brand-label" id="owner-[^"]+"><a href="[^"]*\/brands\/[a-z0-9-]+\/">/g) === 24 && count(collections, /<h3 class="type-h3"><a href="[^"]*\/collections\/[a-z0-9-]+\/"/g) === 24);
    check(`${lang}: no Save plus on a collection`, !/td-save|savebtn/.test(collections));
    const products = section(html, "products");
    check(`${lang}: 24 product cards, each with its Save plus`, cardIds(html, "products").length === 24 && count(products, /class="td-save"/g) === 24);
    const makers = section(html, "makers");
    check(`${lang}: the maker directory links every maker of the scope`, count(makers, /<a href="[^"]*\/brands\/[a-z0-9-]+\/">/g) === brands.size && /<h2[^>]*>(?:Εργοστάσια|Brands)<\/h2>/.test(makers));
    check(`${lang}: the band and the closed board dialog follow`, /class="ad-assist"/.test(html) && /<dialog id="boards"/.test(html));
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
      && new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/categories/tiles/${look}/"`).test(page.html)
      && new RegExp(`data-look="${look}" aria-current="page"`).test(page.html) && tabCounts(page.html)[0] === members.length, `${page.status} ${tabCounts(page.html)} vs ${members.length}`);
  }
  check("Bricklane has no Products view or list", !/data-kind="products"/.test((await get("/categories/tiles/bricklane/")).html) && !/id="products"/.test((await get("/en/categories/tiles/bricklane/")).html));
  check("an empty look (Wallpaper) is Not found in both languages", (await get("/categories/tiles/wallpaper/")).status === 404 && (await get("/en/categories/tiles/wallpaper/")).status === 404);

  // --------------------------------------------------------------------------------- 2. the design's references, GET
  const mattone = await get("/categories/tiles/terracotta/?maker=Florim&colour=Mattone");
  check("Terracotta → Florim → Mattone: one collection and five pieces", JSON.stringify(cardIds(mattone.html, "collections")) === JSON.stringify(["florim-sensiterre"]) && cardIds(mattone.html, "products").length === 5, `${cardIds(mattone.html, "collections")} ${cardIds(mattone.html, "products").length}`);
  check("the applied choices can each be removed, and Clear all keeps the look", /class="td-tags/.test(mattone.html) && count(mattone.html, /aria-label="Αφαίρεση · (?:Florim|Mattone)"/g) === 2 && /href="[^"]*\/categories\/tiles\/terracotta\/#results">Καθαρισμός/.test(mattone.html));
  check("the filtered page's canonical is the look's own address", /<link rel="canonical" href="http:\/\/localhost:\d+\/categories\/tiles\/terracotta\/"/.test(mattone.html));
  check("the scope sentence stays unfiltered", /<p class="td-totals ad-sr">4 συλλογές και 13 προϊόντα από 3 εργοστάσια\.<\/p>/.test(mattone.html));
  const code = await get("/en/categories/tiles/?q=781549");
  check("781549 opens the SensiTerre format row", JSON.stringify(cardIds(code.html, "collections")) === JSON.stringify(["florim-sensiterre"]) && decode(code.html).includes("/en/collections/florim-sensiterre/?col=sabbia-grana&sur=smart-in-out-r11-ptv&cod=781549#sizes") && /<p class="td-code">[^<]*781549<\/p>/.test(code.html));
  const onda = await get("/categories/tiles/?q=787177");
  check("787177 opens Onda 5 in Mattone, with its article", cardIds(onda.html, "products").includes("florim-sensiterre-onda-5") && decode(onda.html).includes("/products/florim-sensiterre-onda-5/?cod=787177#sheet") && /<p class="td-code">Mattone[^<]*787177<\/p>/.test(onda.html), cardIds(onda.html, "products").join(","));
  check("787177's card offers Save and Add to board", /data-id="florim-sensiterre-onda-5"[\s\S]*?class="td-save"[\s\S]*?class="td-board/.test(section(onda.html, "products")));
  const shared = await get("/categories/tiles/?q=BL001");
  check("BL001 keeps both collections", ["kronos-block", "kronos-carriere-du-kronos"].every((id) => cardIds(shared.html, "collections").includes(id)));
  const both = await get("/en/categories/tiles/?q=128206");
  check("128206 is in both lists: a collection hit hides no product hit", cardIds(both.html, "collections").includes("wow-design-roots") && cardIds(both.html, "products").includes("wow-design-abbey-stone-roots-s"));
  const partial = await get("/categories/tiles/?q=78154");
  check("part of a code is never a code", !/<p class="td-code">/.test(partial.html));
  const name = await get("/categories/tiles/?q=sensiterre");
  check("a name finds the collection and its pieces", cardIds(name.html, "collections").includes("florim-sensiterre") && cardIds(name.html, "products").length > 0);
  const none = await get("/categories/tiles/?q=zzzz-nothing");
  check("an empty result says so and offers Clear all", /class="td-empty"/.test(none.html) && /Καθαρισμός/.test(section(none.html, "collections")));
  const marble = await get("/en/categories/tiles/marble/?view=products");
  check("?view=products opens Products on the look", /data-view="products"/.test(marble.html));
  const chooser = await get("/categories/tiles/?choose=colour");
  const boxes = count(chooser.html, /type="checkbox" name="colour"/g);
  check(`a requested chooser is HTML: h2, group links, option search, ${boxes} choices at most 48, totals, Show`, /<section class="td-chooser"/.test(chooser.html) && /<h2 class="type-h3" id="filter-name">Φίλτρα<\/h2>/.test(chooser.html) && boxes > 0 && boxes <= 48 && /name="find"/.test(chooser.html) && /<output/.test(chooser.html) && /Επόμενες επιλογές/.test(chooser.html));
  const found = await get("/categories/tiles/?choose=colour&find=mattone");
  check("the option search narrows the choices", /value="Mattone"/.test(found.html) && count(found.html, /type="checkbox" name="colour"/g) < boxes);
  const makersOnly = await get("/categories/tiles/?choose=maker");
  check("the makers' chooser has no option search", /<section class="td-chooser"/.test(makersOnly.html) && !/name="find"/.test(makersOnly.html));
  const later = await get("/categories/tiles/terracotta/products/page/2/?maker=Florim");
  check("a later page past the filtered list is Not found", later.status === 404, String(later.status));
  const filteredWalk = await crawl("/categories/tiles/?maker=Florim", "collections");
  const florim = before.collection.filter((id) => read(`collections/${id}.json`).brand === "florim");
  check(`a filtered list keeps its choice on every later page (${florim.length} Florim collections)`, filteredWalk.broken === null && filteredWalk.found.length === florim.length && new Set(filteredWalk.found).size === florim.length, `${filteredWalk.broken ?? ""} ${filteredWalk.found.length}`);

  const untouched = await api("tile-category", { lang: "el", sub: "wood", views: "collection,product", limit: 24 });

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
    check(`${lang}: the counts rise by one collection and one product, with no purge by hand`, JSON.stringify(tabCounts(page.html)) === JSON.stringify([before.collection.length + 1, before.product.length + 1]), String(tabCounts(page.html)));
    check(`${lang}: the description and the maker directory name the new maker`, /<meta name="description" content="[^"]*ZZ Test Maker/.test(page.html) && /\/brands\/zz-test-maker\/">ZZ Test Maker/.test(section(page.html, "makers")));
    const look = await get(`${prefix}/categories/tiles/terracotta/`);
    check(`${lang}: the collection is on its look's page, with a plain link`, new RegExp(`data-id="zz-test-maker-prova"[\\s\\S]*?href="[^"]*/collections/zz-test-maker-prova[^"]*"`).test(look.html));
    const filtered = await get(`${prefix}/categories/tiles/terracotta/?maker=ZZ+Test+Maker`);
    check(`${lang}: choosing the maker by its words gives its one collection and one product`, cardIds(filtered.html, "collections").length === 1 && cardIds(filtered.html, "products").length === 1, `${cardIds(filtered.html, "collections")} ${cardIds(filtered.html, "products")}`);
    const search = await get(`${prefix}/categories/tiles/?q=prova+nuova`);
    check(`${lang}: its name is found by search, wherever it stands in the list`, cardIds(search.html, "collections").includes("zz-test-maker-prova"));
  }
  const still = await api("tile-category", { lang: "el", sub: "wood", views: "collection,product", limit: 24 });
  check("the cards of an untouched look are byte for byte as before", JSON.stringify(still.views) === JSON.stringify(untouched.views));

  // ------------------------------------------------------------------------------------ 4. a finish and a picture change
  const changed = read("products/zz-test-maker-prova-uno.json");
  changed.finishes[0].name = "Verde Prova";
  changed.media.card.src = "/media/zz-test/uno-verde.webp";
  write("products/zz-test-maker-prova-uno.json", changed);
  const third = importAll();
  check("a changed product is the one record updated", /Success: 0 created, 1 updated/.test(third.out), third.out.slice(-300));
  const byColour = await get("/en/categories/tiles/terracotta/?colour=Verde+Prova&view=products");
  check("the new finish is a colour of the filter and finds the product", cardIds(byColour.html, "products").includes("zz-test-maker-prova-uno"), cardIds(byColour.html, "products").join(","));
  const byName = await get("/en/categories/tiles/terracotta/?q=uno+prova&view=products");
  check("its card shows the new picture", /zz-test\/uno-verde\.webp/.test(section(byName.html, "products")));

  // ------------------------------------------------------------------------------------------ 5. the collection moves
  const moved = read("collections/zz-test-maker-prova.json");
  moved.sub = "stone";
  write("collections/zz-test-maker-prova.json", moved);
  importAll();
  check("after the move the collection and its product are on the new look", /zz-test-maker-prova"/.test((await get("/categories/tiles/stone/")).html) && cardIds((await get("/categories/tiles/stone/?q=uno+prova")).html, "products").length === 1);
  check("and no longer on the old one", cardIds((await get("/categories/tiles/terracotta/?q=prova")).html, "collections").length === 0);

  // ---------------------------------------------------------------------- 6. many variants, and a missing picture
  const many = read("products/zz-test-maker-prova-uno.json");
  many.id = many.slug = "zz-test-maker-prova-many";
  many.name = "Many Prova";
  many.finishes = Array.from({ length: 400 }, (_, n) => ({ ...many.finishes[0], id: `tone-${n}`, name: `Tone ${String(n).padStart(3, "0")}`, image: undefined }));
  many.formats = Array.from({ length: 6 }, (_, n) => ({ format: `${10 + n}x${20 + n} cm`, thickness: 9, codes: Object.fromEntries(many.finishes.map((finish, at) => [finish.id, `Z${n}${at}`])) }));
  write("products/zz-test-maker-prova-many.json", JSON.parse(JSON.stringify(many)));
  const bare = read("products/zz-test-maker-prova-uno.json");
  bare.id = bare.slug = "zz-test-maker-prova-bare";
  bare.name = "Bare Prova";
  delete bare.media.card;
  bare.gallery = [];
  write("products/zz-test-maker-prova-bare.json", bare);
  const fourth = importAll();
  check("a product with 400 finishes in 6 sizes imports", /Success: 2 created/.test(fourth.out), fourth.out.slice(-300));
  const big = await get("/categories/tiles/stone/?q=many+prova&view=products");
  const bigCard = (section(big.html, "products").match(/<article[\s\S]*?<\/article>/) || [""])[0];
  check("its card is one card, and holds none of its 2,400 combinations", cardIds(big.html, "products").length === 1 && bigCard.length < 3000, String(bigCard.length));
  const exact = await get("/categories/tiles/stone/?q=Z5399");
  check("one of its 2,400 codes finds it, with that article", cardIds(exact.html, "products").includes("zz-test-maker-prova-many") && decode(exact.html).includes("?cod=Z5399#sheet"));
  const tones = await get("/categories/tiles/stone/?choose=colour&find=tone+39");
  check("its finishes are found in the chooser, a bounded page at a time", count(tones.html, /type="checkbox" name="colour" value="Tone 39/g) === 10, String(count(tones.html, /value="Tone 39/g)));
  const noPicture = await get("/categories/tiles/stone/?q=bare+prova&view=products");
  const bareCard = (section(noPicture.html, "products").match(/<article[\s\S]*?<\/article>/) || [""])[0];
  check("a product without a picture shows the approved placeholder and no board action", /ad-media--empty/.test(bareCard) && !/<img/.test(bareCard) && !/td-board/.test(bareCard));
  const stone = await crawl("/categories/tiles/stone/products/page/2/", "products").then(async (rest) => ({ found: [...cardIds((await get("/categories/tiles/stone/")).html, "products"), ...rest.found] })).catch(() => ({ found: [] }));
  check("and stands after the pictured products of its list", stone.found.indexOf("zz-test-maker-prova-bare") > stone.found.indexOf("zz-test-maker-prova-many") && stone.found.includes("zz-test-maker-prova-many"), `${stone.found.indexOf("zz-test-maker-prova-bare")} of ${stone.found.length}`);

  // ------------------------------------------------------------- 7. every sequence, by plain links, without script
  const now = manifest("tiles");
  for (const lang of ["el", "en"]) {
    for (const [panel, kind] of [["collections", "collection"], ["products", "product"]]) {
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
  const two = await get("/categories/tiles/products/page/2/");
  check("a later page is its own canonical page, with only its own list", /<link rel="canonical" href="[^"]*\/categories\/tiles\/products\/page\/2\/">/.test(two.html) && /hreflang="en" href="[^"]*\/en\/categories\/tiles\/products\/page\/2\/"/.test(two.html) && !/id="collections"/.test(two.html) && cardIds(two.html, "products").length === 24);
  check("staging stays out of search engines", /<meta name=['"]robots['"] content=['"][^'"]*noindex/.test(two.html));

  // ---------------------------------------------------------------------------------------------------- 8. budgets
  for (const path of ["/categories/tiles/", "/en/categories/tiles/", "/categories/tiles/stone/", "/categories/tiles/products/page/3/", "/categories/tiles/?choose=colour", "/categories/tiles/?q=781549"]) {
    const page = await get(path);
    const metric = lastMetric(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    check(`${path}: no query reads a whole record, ${metric?.queries} queries in all`, metric !== null && metric.record_queries <= budgets.record_queries && metric.queries <= budgets.queries, JSON.stringify(metric));
    check(`${path}: at most one batch of each list`, cardIds(page.html, "collections").length <= budgets.batch && cardIds(page.html, "products").length <= budgets.batch);
  }

  // ---------------------------------------------------------------------------------------------- 9. retirement
  for (const file of ["products/zz-test-maker-prova-uno.json", "products/zz-test-maker-prova-many.json", "products/zz-test-maker-prova-bare.json"]) unlinkSync(join(dir, file));
  const fifth = importAll();
  check("an import alone retires nothing", /no longer in content/.test(fifth.out) && (await api("tile-category", { lang: "el", views: "product", q: "uno prova" })).totals.product === 1);
  const retired = wp(["afd", "retire", `--dir=${dir}`]);
  check("wp afd retire retires the three and builds the listings", retired.ok && /3 record\(s\) retired/.test(retired.out) && /tile-category: build \d+ published/.test(retired.out), retired.out.slice(-400));
  check("the retired product is gone from the lists, the counts and the search", cardIds((await get("/en/categories/tiles/?q=prova&view=products")).html, "products").length === 0 && tabCounts((await get("/categories/tiles/")).html)[1] === before.product.length);
  check("its address is redirected", (await get("/products/zz-test-maker-prova-uno/")).status === 301);
  check("wp afd verify passes after the retirement", wp(["afd", "verify", `--dir=${dir}`]).ok);

  // The test's maker and collection leave too: the site ends as it began.
  unlinkSync(join(dir, "collections/zz-test-maker-prova.json"));
  unlinkSync(join(dir, "brands/zz-test-maker.json"));
  importAll();
  wp(["afd", "retire", `--dir=${dir}`]);
  check("with the test's records retired the tiles page counts what it counted at the start", JSON.stringify(tabCounts((await get("/categories/tiles/")).html)) === JSON.stringify([before.collection.length, before.product.length]));
}
