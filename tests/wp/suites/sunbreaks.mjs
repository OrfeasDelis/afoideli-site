// Sunbreaks (D-228) on a real WordPress: the category as a grid of collections, a collection filed under Tiles listed there
// too, the filters by one variant, later pages, the collection by model, and a record that arrives, lacks its media and is
// withdrawn. tests/wp/run.mjs runs it.
import { readFileSync, readdirSync, unlinkSync } from "node:fs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const cards = (html) => [...html.matchAll(/<article class="td-card[^"]*" data-id="([^"]+)"/g)].map((match) => match[1]);
const link = (html, id) => new RegExp(`data-id="${id}"[\\s\\S]*?<h3[^>]*><a href="([^"]+)"`).exec(html)?.[1].replace(/&(?:amp|#038);/g, "&") ?? "";
const search = (address) => (address ? new URL(address).search : "");
const NOISE = /<b>(?:Warning|Notice|Fatal error|Deprecated)<\/b>/;

export default async function sunbreaks({ ROOT, check, read, write, get, wp, importAll, lastMetric, gzipSync, join, dir }) {
  const budget = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types;
  const all = readdirSync(join(dir, "collections")).filter((file) => file.endsWith(".json")).map((file) => read(`collections/${file}`));
  const held = all.filter((record) => record.category === "shading" || (record.alsoIn ?? []).includes("shading"));

  for (const root of ["", "/en"]) {
    const path = `${root}/categories/shading/`;
    const { status, html } = await get(path);
    check(`${path}: every collection of the category and every one it lists too, once, under one h1`, status === 200 && !NOISE.test(html) && count(html, /<h1\b/g) === 1 && cards(html).length === held.length && held.every((record) => cards(html).includes(record.id)));
    check(`${path}: no opener, makers' section, products or save button`, !/tl-opener|td-makers|id="products"|class="[^"]*\btc-save|cc-filters/.test(html));
    check(`${path}: its own canonical and the other language's, no choice in the first HTML`, /<link rel="canonical" href="[^"?]*\/categories\/shading\/"/.test(html) && count(html, /hreflang="(?:el|en)"/g) >= 2 && !/type="checkbox"/.test(html.slice(html.indexOf("<main"), html.indexOf("</main>"))));
    check(`${path}: the structured data lists the collections by their own addresses`, held.every((record) => html.includes(`/collections/${record.slug}/"`)) && !/ld\+json[\s\S]*?from=shading[\s\S]*?<\/script>/.test(html.slice(0, html.indexOf("</head>"))));
    const metric = lastMetric("/categories/shading/");
    check(`${path}: no whole record is read, ${metric?.queries} queries`, metric !== null && metric.record_queries <= budget.list.record_queries && metric.queries <= budget.list.queries, JSON.stringify(metric));
    check(`${path}: ${Buffer.byteLength(html)} B within the budget`, Buffer.byteLength(html) <= budget.list.html_bytes && gzipSync(html).length <= budget.list.html_gzip_bytes);

    const found = (await get(`${path}?colour=cotto&size=6x20x10`)).html;
    check(`${path}: Cotto in 6 × 20 × 10 cm is Icon, opened on 133255`, cards(found).join() === "wow-design-icon" && search(link(found, "wow-design-icon")) === "?from=shading&cod=133255");
    check(`${path}: a selection is kept from search engines, its canonical the path`, /<meta name=.robots.[^>]*noindex/.test(found) && /<link rel="canonical" href="[^"?]*\/categories\/shading\/"/.test(found));
    const none = (await get(`${path}?colour=beige&size=6x20x10`)).html;
    check(`${path}: a colour and a size of no one variant leave nothing, with a way back`, cards(none).length === 0 && /class="td-empty"/.test(none));
    check(`${path}: words it does not hold are ignored`, cards((await get(`${path}?colour=nothing&size=1`)).html).length === held.length);
    const models = (await get(`${path}?view=models`)).html;
    check(`${path}: the models keep the order, each a whole module`, cards(models).join() === cards(html).join() && count(models, /sb-piece/g) === held.length);

    const icon = await get(`${root}/collections/wow-design-icon/?from=shading&cod=133255`);
    check(`${root || "/el"} Icon from Sunbreaks: leads back there, one canonical`, icon.status === 200 && /class="pk-crumb"[\s\S]*?\/categories\/shading\/[\s\S]*?<\/nav>/.test(icon.html) && /<link rel="canonical" href="[^"?]*\/collections\/wow-design-icon\/"/.test(icon.html));
    check(`${root || "/el"} Icon by itself: Tiles`, /class="pk-crumb"[\s\S]*?\/categories\/tiles\/[\s\S]*?<\/nav>/.test((await get(`${root}/collections/wow-design-icon/`)).html) && /class="pk-crumb"[\s\S]*?\/categories\/tiles\/[\s\S]*?<\/nav>/.test((await get(`${root}/collections/wow-design-icon/?from=parquet`)).html));
    check(`${root || "/el"} Icon: every variant is in the page before any script`, ["132080", "133254", "132081", "133255"].every((code) => count(icon.html, new RegExp(`class="pk-chip"[^>]*data-code="${code}"`, "g")) === 1));
    check(`${root || "/el"} Tiles still list Icon and Reef`, ["wow-design-icon", "wow-design-reef"].every((id) => all.find((record) => record.id === id).category === "tiles"));
  }
  check("later pages past the end and a product list are Not found", (await get("/categories/shading/page/2/")).status === 404 && (await get("/categories/shading/products/page/2/")).status === 404);
  const reef = (await get("/collections/wow-design-reef/?cod=136498")).html;
  check("Reef Narrow opens on its own photograph, and only its edition of the standard shows", /class="pk-img" src="[^"]*136498\.webp"/.test(reef) && /<dl class="pk-specs pk-tests" data-column="1">[\s\S]*?10545-3:1997/.test(reef) && /data-column="0" hidden/.test(reef));
  const led = await get("/products/wow-design-icon-upn-inout/?cod=133255", { redirect: "manual" });
  check("a product's address leads to its variant, once", [301, 302].includes(led.status) ? true : /class="pk-chip"[^>]*data-code="133255"[^>]*aria-current/.test(led.html));
  const words = wp(["eval", `echo wp_json_encode( array_map( 'afoideli_enquiry_resolve', array( '/collections/wow-design-icon?cod=133255', '/collections/mutina-emisferi?dec=mutina-emisferi-element&fin=brown', '/collections/mutina-emisferi?dec=mutina-emisferi-element&fin=nothing' ) ) );`]);
  const names = words.ok ? JSON.parse(words.out.trim().split("\n").pop()) : [];
  check("a request names the exact model, finish, size and code, and nothing it does not hold", /UPN INOUT · Cotto.*133255/.test(names[0]?.label ?? "") && /Brown.*33.×.33.×.10/.test(names[1]?.label ?? "") && names[2] === null, words.out.slice(-600));

  // ---------------------------------------------------------------- a record arrives without media, fills pages, and goes
  const pilot = read("collections/mutina-emisferi.json"), module_ = read("products/mutina-emisferi-element.json");
  const bare = { src: null, width: null, height: null, alt: { el: "", en: "" }, rights: "unknown" };
  const made = Array.from({ length: 25 }, (_, i) => `zz-test-screen-${String(i).padStart(2, "0")}`);
  for (const id of made) {
    write(`collections/${id}.json`, { ...pilot, id, slug: id, name: id, media: { card: bare }, finishSettings: undefined, technical: undefined, downloads: [] });
    write(`products/${id}-m.json`, { ...module_, id: `${id}-m`, slug: `${id}-m`, collection: id, gallery: [], media: { card: bare }, finishes: module_.finishes.map(({ image, ...finish }) => ({ ...finish, swatch: null })) });
  }
  check("collections without media import", / 0 failed/.test(importAll().out));
  const seen = [];
  let next = "/categories/shading/";
  while (next) {
    const { html } = await get(next);
    seen.push(...cards(html));
    const more = /class="td-page"><a href="([^"]+)"/.exec(html)?.[1];
    next = more ? new URL(more).pathname : "";
  }
  check(`every collection is reached once by plain links (${seen.length})`, seen.length === held.length + made.length && new Set(seen).size === seen.length);
  const empty = await get(`/collections/${made[0]}/`);
  check("a collection without media says so, keeps its choices and invents no code", empty.status === 200 && !NOISE.test(empty.html) && /pk-pending/.test(empty.html) && count(empty.html, /class="pk-chip"/g) === 3 && !/class="pk-article">[^<]/.test(empty.html));
  for (const id of made) { unlinkSync(join(dir, `collections/${id}.json`)); unlinkSync(join(dir, `products/${id}-m.json`)); }
  check("withdrawn, they leave the category", wp(["afd", "retire", "--max=60", `--dir=${dir}`]).ok && importAll().ok && cards((await get("/categories/shading/")).html).length === held.length && (await get(`/collections/${made[0]}/`)).status !== 200);
}
