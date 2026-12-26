// Bathroom accessories on the tiles' page (D-229), on a real WordPress: what the server's HTML holds before any script. The
// two views, every product by plain links, the groups against the records, the menu, earlier addresses, what an address may
// not do, the head, a new type, a piece withdrawn in one language, and the budgets. tests/wp/run.mjs runs it.
import { readFileSync, readdirSync, unlinkSync } from "node:fs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const main = (html) => html.slice(html.indexOf("<main"), html.indexOf("</main>"));
const cards = (html) => [...main(html).matchAll(/<article class="td-card[^"]*" data-id="([^"]+)"/g)].map((match) => match[1]);
const same = (a, b) => JSON.stringify([...a].sort()) === JSON.stringify([...b].sort());
const plain = (url) => url.replace(/&(?:amp|#038);/g, "&");
const shows = (html, view) => new RegExp(`<section id="${view}"`).test(html);
const NOISE = /<b>(?:Warning|Notice|Fatal error|Deprecated)<\/b>/;
// The brief's fixtures (26 December 2026): the merged catalogue's own, and the English words of the maker's types behind them.
const GROUPS = { basin: 5, towels: 5, hooks: 2, wc: 9, storage: 4, handles: 2, wastes: 2 };
const WORDS = {
  el: ["Όλα", "Νιπτήρας", "Πετσετοθήκες", "Άγκιστρα", "WC", "Οργάνωση", "Χειρολαβές ντους", "Βαλβίδες και σιφώνια"],
  en: ["All", "Basin", "Towel holders", "Hooks", "WC", "Storage", "Shower handles", "Wastes and traps"],
};

export default async function accessories({ ROOT, check, read, write, get, wp, importAll, lastMetric, gzipSync, join, dir, base }) {
  const budget = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.list;
  const all = (folder) => readdirSync(join(dir, folder)).filter((file) => file.endsWith(".json")).map((file) => read(`${folder}/${file}`));
  const own = all("products").filter((record) => record.category === "accessories");
  const sets = all("collections").filter((record) => record.category === "accessories");
  const ids = (test) => own.filter(test).map((record) => record.id);

  for (const lang of ["el", "en"]) {
    const root = `${lang === "en" ? "/en" : ""}/categories/accessories/`;
    const line = (html) => [...(/<nav class="tl-looks"[\s\S]*?<\/nav>/.exec(html)?.[0] ?? "").matchAll(/data-look="([^"]+)"[^>]*>([^<]+)</g)].map((match) => [match[1], match[2]]);
    const page = await get(root);
    const metric = lastMetric("/categories/accessories/");
    check(`${root}: opens on its ${sets.length} collections, one h1 over CRYSTAL, no product and no choice in the HTML`, page.status === 200 && !NOISE.test(page.html) && count(page.html, /<h1\b/g) === 1 &&
      same(cards(page.html), sets.map((record) => record.id)) && shows(page.html, "collections") && /<noscript><a class="tl-room"[^>]*decor-walther-crystal/.test(page.html) && !/type="checkbox"/.test(main(page.html)) && /<h2 id="collections-title"/.test(page.html));
    const deck = JSON.parse(/<script type="application\/json">(\[[\s\S]*?\])<\/script>/.exec(main(page.html))[1]);
    check(`${root}: CRYSTAL, STONE, BROWNIE, each to its collection, described`, deck.map((room) => room.name).join() === "CRYSTAL,STONE,BROWNIE" && deck.every((room) => room.alt && /\/collections\/decor-walther-/.test(room.href)));
    check(`${root}: the line's words and order`, JSON.stringify(line(page.html)) === JSON.stringify(["all", ...Object.keys(GROUPS)].map((key, i) => [key, WORDS[lang][i]])));
    const fold = [...page.html.matchAll(/<a href="([^"]+)" data-line="([^"]+)"[^>]*>([^<]+)</g)];
    check(`${root}: the menu's fold is the same list, to the same addresses`, JSON.stringify(fold.map((m) => [m[2], m[3]])) === JSON.stringify(line(page.html).slice(1)) && fold.every((m) => plain(m[1]).endsWith(`${root}?line=${m[2]}&view=products#browse`)) && count(page.html, /class="fm-cat"/g) === 14);
    check(`${root}: ${metric?.queries} queries, no record`, metric !== null && metric.record_queries === 0 && metric.queries <= budget.queries, JSON.stringify(metric));

    // Every product by plain links, 24 and then the rest, each once.
    const next = (html) => /class="td-page"><a href="([^"]+)"/.exec(html)?.[1];
    let list = await get(new URL(plain(/id="products"><a data-swap data-view="products" href="([^"]+)"/.exec(page.html)[1])).pathname + "?view=products");
    const seen = cards(list.html);
    check(`${root}: the first products are 24, over plain links to the next`, seen.length === 24 && /\/products\/page\/2\/?$/.test(next(list.html)));
    for (let to; (to = next(list.html)); ) {
      list = await get(new URL(plain(to)).pathname);
      seen.push(...cards(list.html));
    }
    check(`${root}: every one of the ${own.length} products once`, seen.length === own.length && same(seen, own.map((record) => record.id)));
    check(`${root}: a later page has one h1, its own canonical and a trail`, count(list.html, /<h1\b/g) === 1 && new RegExp(`<link rel="canonical" href="[^"?]*${root}products/page/2/"`).test(list.html) && /class="td-trail/.test(list.html) && !/tl-opener/.test(list.html));

    for (const [key, n] of Object.entries(GROUPS)) {
      const { html } = await get(`${root}?line=${key}&view=products`);
      check(`${root}: ${key} holds ${n}`, cards(html).length === n && new RegExp(`data-look="${key}"[^>]*aria-current="page"`).test(html) && new RegExp(`data-line="${key}" aria-current="page"`).test(html));
    }
    const picked = async (query) => cards((await get(`${root}?${query}`)).html);
    check(`${root}: a choice leads to the products: Zucchetti's 19, all without a collection`, same(await picked("maker=zucchetti"), ids((record) => record.brand === "zucchetti")) && (await picked("maker=Zucchetti")).length === 19 && own.filter((record) => !record.collection).length === 19);
    check(`${root}: any of a group, every group at once: hooks or towel holders, in gold`, same(await picked("kind=hooks&kind=rails&finish=gold"), ids((record) => record.brand === "zucchetti" && /hook|towel/i.test(record.type.en))));
    check(`${root}: KR TAB's 36 combinations and STONE HTE's 16 articles are one model each`, (await picked("finish=gold&finish=chrome&finish=amber&set=decor-walther-crystal")).filter((id) => /kr-tab$/.test(id)).length === 1 && same(await picked("line=towels&finish=chrome"), ["decor-walther-accessories-stone-hte"]));
    const range = await get(`${root}?finish=amber&view=collections`);
    check(`${root}: «Collections» then shows the ranges that hold a match`, shows(range.html, "collections") && same(cards(range.html), ["decor-walther-crystal"]));
    const alone = await get(`${root}?line=hooks&view=collections`);
    check(`${root}: where every match stands alone the products stay, and «Collections» leads to all of them`, shows(alone.html, "products") && cards(alone.html).length === 2 && new RegExp(`data-view="collections" href="[^"?]*${root}#browse"`).test(alone.html));

    // Earlier addresses, and what is not understood.
    const hooks = lang === "el" ? "Άγκιστρα" : "Hooks";
    check(`${root}: ?line=${hooks} is its two hooks`, same(await picked(`line=${encodeURIComponent(hooks)}`), ids((record) => record.type.en === "Hook")));
    for (const old of ["Χαρτοθήκες", "Paper holders", "paper"]) {
      const { html } = await get(`${root}?line=${encodeURIComponent(old)}`);
      check(`${root}: ?line=${old} is the four roll holders of WC`, cards(html).length === 4 && /data-look="wc"[^>]*aria-current/.test(html));
    }
    check(`${root}: ?set=STONE and ?line=towels are understood`, (await picked("set=STONE")).length === 3 && (await picked(`line=${encodeURIComponent(lang === "el" ? "Πετσέτες" : "Towels")}`)).length === 5);
    const odd = await get(`${root}?line=nothing&finish=%3Cscript%3E&view=x&foo[]=1&set=&kind=%00`);
    check(`${root}: what the page does not hold is ignored`, odd.status === 200 && !NOISE.test(odd.html) && cards(odd.html).length === 3 && !odd.html.includes("<script>x") && !main(odd.html).includes("%3Cscript"));
    const none = await get(`${root}?line=hooks&set=decor-walther-stone`);
    check(`${root}: a choice nothing has says so, is removable and has a way out`, none.status === 200 && cards(none.html).length === 0 && /class="td-empty"/.test(none.html) && /data-chip/.test(none.html));

    // The head.
    const title = /<title>([^<]*)<\/title>/.exec(page.html)?.[1];
    check(`${root}: its title, its counts and its makers`, title === (lang === "el" ? "Αξεσουάρ μπάνιου · Αφοί Δελή" : "Bathroom accessories · Afoi Deli") && (lang === "el" ? /content="Αξεσουάρ μπάνιου: 3 συλλογές και 29 προϊόντα\. Decor Walther και Zucchetti\."/ : /content="Bathroom accessories: 3 collections and 29 products\. Decor Walther and Zucchetti\."/).test(page.html), title);
    const chosen = await get(`${root}?finish=gold&line=hooks&view=products`);
    const ld = (html) => JSON.parse(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/.exec(html)[1])["@graph"].find((node) => node["@type"] === "CollectionPage");
    check(`${root}: a choice keeps the clean canonical and the other language's link, with the choice`, new RegExp(`<link rel="canonical" href="[^"?]*${root}"`).test(chosen.html) && count(chosen.html, /<link rel="alternate" hreflang="(?:el|en|x-default)" href="[^"?]*"/g) === 3 &&
      new RegExp(`hreflang="${lang === "el" ? "en" : "el"}"[^>]*href="[^"]*\\?line=hooks&(?:amp|#038);finish=gold&(?:amp|#038);view=products`).test(chosen.html));
    check(`${root}: its structured data lists what it shows`, ld(page.html).mainEntity.numberOfItems === 3 && ld(chosen.html).mainEntity.itemListElement.length === 2 && !/"(?:Offer|price|availability|aggregateRating)"/.test(page.html) && !/\?cod=/.test(JSON.stringify(ld(chosen.html))));
    check(`${root}: a finish opens the article it names`, /href="[^"]*\/products\/zucchetti-zaf150[^"]*\?cod=ZAF150\.XP31#sheet"/.test(chosen.html) && /zaf150-xp31\.webp/.test(chosen.html) && /PVD Brushed British Gold/.test(main(chosen.html)));
  }

  // The panel: what the other groups leave, over the whole catalogue.
  const panel = await get("/categories/accessories/?choose=filters");
  const n = (html, name) => Object.fromEntries([...html.matchAll(new RegExp(`name="${name}" value="([^"]+)"[\\s\\S]*?<small>(\\d+)</small>`, "g"))].map((match) => [match[1], Number(match[2])]));
  const metric = lastMetric("/categories/accessories/?choose=filters") ?? lastMetric("/categories/accessories/");
  check("the types and the finishes count products, not articles", JSON.stringify(n(panel.html, "kind")) === JSON.stringify({ dispensers: 2, dishes: 1, cups: 2, rails: 5, hooks: 2, paper: 4, brushes: 3, plates: 2, trays: 1, containers: 2, bins: 1, handles: 2, wastes: 1, traps: 1 }) &&
    JSON.stringify(n(panel.html, "finish")) === JSON.stringify({ chrome: 4, steel: 20, nickel: 3, gold: 20, copper: 19, brown: 19, black: 27, white: 7, beige: 4, grey: 3, clear: 3, blue: 3, green: 5, pink: 3, purple: 3, red: 3, amber: 3 }), JSON.stringify(n(panel.html, "finish")));
  check(`the panel: ${metric?.queries} queries, no record`, metric !== null && metric.record_queries === 0 && metric.queries <= budget.queries, JSON.stringify(metric));
  const narrow = await get("/categories/accessories/?line=hooks&choose=filters&view=products");
  check("a group with one choice in the line is left out", /name="finish"/.test(narrow.html) && !/type="checkbox" name="(?:kind|set|maker)"/.test(narrow.html) && /type="hidden" name="line" value="hooks"/.test(narrow.html));
  for (const path of ["/categories/accessories/", "/categories/accessories/?view=products", "/categories/accessories/?view=products&choose=filters"]) {
    const { html } = await get(path);
    check(`${path}: ${Buffer.byteLength(html)} B, ${gzipSync(html).length} B gzip, within the budget`, Buffer.byteLength(html) <= budget.html_bytes && gzipSync(html).length <= budget.html_gzip_bytes);
  }
  const moved = await fetch(`${base}/collections/decor-walther-accessories/`, { redirect: "manual" });
  check("the earlier collection's address still leads here", moved.status === 301 && /\/categories\/accessories\/$/.test(moved.headers.get("location") ?? ""), `${moved.status} ${moved.headers.get("location")}`);
  check("a later page past the end is Not found, in either sequence", (await get("/categories/accessories/products/page/3/")).status === 404 && (await get("/categories/accessories/page/2/")).status === 404 && (await get("/categories/accessories/products/page/2/?line=hooks")).status === 404);

  // A product in a new type stays under «All» and is named for review; a withdrawn group leaves the line and the menu.
  const pilot = read("products/zucchetti-zaf150.json");
  write("products/zz-test-mirror.json", { ...pilot, id: "zz-test-mirror", slug: "zz-test-mirror", name: "ZZ900", type: { el: "Μεγεθυντικός καθρέπτης", en: "Magnifying mirror" } });
  const run = importAll();
  check("a type no group knows is named by the import for editorial review", /for editorial review, 1 in no group: zz-test-mirror \(Magnifying mirror\)/.test(run.out), run.out.slice(-600));
  const wide = await get("/categories/accessories/products/page/2/");
  check("and it stands under «All»", cards((await get("/categories/accessories/?view=products")).html).concat(cards(wide.html)).includes("zz-test-mirror") && cards(wide.html).length === 6);
  unlinkSync(join(dir, "products/zz-test-mirror.json"));
  const kept = ["zucchetti-r97778", "zucchetti-z95030"].map((id) => read(`products/${id}.json`));
  for (const record of kept) unlinkSync(join(dir, `products/${record.id}.json`));
  check("they retire", wp(["afd", "retire", `--dir=${dir}`]).ok && importAll().ok);
  const less = (await get("/categories/accessories/")).html;
  check("a group that holds nothing leaves the line and the menu", !/data-look="wastes"/.test(less) && !/data-line="wastes"/.test(less) && /data-look="handles"/.test(less) && cards((await get("/categories/accessories/?line=wastes")).html).length === 3);
  for (const record of kept) write(`products/${record.id}.json`, record);
  check("and comes back", importAll().ok && /data-line="wastes"/.test((await get("/categories/accessories/")).html));
}
