// The one collection template on every material, the catalogue category pages and the strips of related items (D-216), on
// a real WordPress: what the server's HTML holds before any script. Every category and every collection of the nine
// categories in both languages, sparse records, the request's words and the budgets. tests/wp/run.mjs runs it.
import { readFileSync, readdirSync } from "node:fs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const section = (html, id) => (html.match(new RegExp(`<section[^>]*\\bid="${id}"[\\s\\S]*?</section>`)) || [""])[0];
const cards = (html) => [...html.matchAll(/<article class="td-card[^"]*" data-id="([^"]+)"/g)].map((match) => match[1]);
// The categories that open on a photograph and go straight to a choice, and the one that opens on its uses (D-223).
const SURFACES = ["natural-materials", "parquet", "wall-panels"];
const ids = (html, name) => [...html.matchAll(new RegExp(`<a class="${name}"[^>]*data-id="([^"]+)"`, "g"))].map((match) => match[1]);
const NOISE = /<b>(?:Warning|Notice|Fatal error|Deprecated)<\/b>/;
const PICKED = ["natural-materials", "parquet", "shading"]; // the collections on the tiles' picker (D-226, D-227, D-228)
/** Listed by collection and by model under kinds of its own (D-233): tests/wp/suites/mirrors.mjs. */
const KINDS = "mirrors";
const USES = "accessories"; // browsed by the use of a piece, on the tiles' page: its suite is accessories.mjs (D-229)
const MODELS = "shading"; // chosen by model and finish: its page has a suite of its own, sunbreaks.mjs (D-228)
// The kitchens' page has a suite of its own, kitchen-category.mjs (D-231).
const CATEGORIES = ["natural-materials", "parquet", "shading", "accessories", "wall-panels", "radiators", "wellness", "mirrors"];

export default async function catalogueCategory({ ROOT, check, read, write, get, wp, importAll, lastMetric, gzipSync, join, dir, unlinkSync }) {
  const types = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types;
  const all = (folder) => readdirSync(join(dir, folder)).filter((file) => file.endsWith(".json")).map((file) => read(`${folder}/${file}`));
  const collections = all("collections");
  const products = all("products");
  const parent = Object.fromEntries(collections.map((record) => [record.id, record.category]));

  // ---------------------------------------------------------------------------------------- every category
  for (const category of CATEGORIES.filter((id) => !SURFACES.includes(id) && id !== "wellness" && id !== MODELS && id !== USES && id !== KINDS)) {
    const sets = collections.filter((record) => record.category === category);
    const own = products.filter((record) => (record.category || parent[record.collection]) === category);
    for (const lang of ["el", "en"]) {
      const path = `${lang === "en" ? "/en" : ""}/categories/${category}/`;
      const page = await get(path);
      check(`${path} answers with one h1 and lists its ${sets.length} collection(s)`,
        page.status === 200 && count(page.html, /<h1\b/g) === 1 && !NOISE.test(page.html) && cards(section(page.html, "collections")).length === sets.length);
      const seen = cards(section(page.html, "products"));
      let next = /class="td-page"><a href="([^"]+)"/.exec(page.html)?.[1];
      while (next) {
        const more = await get(new URL(next.replace(/&(?:amp|#038);/g, "&")).pathname);
        seen.push(...cards(section(more.html, "products")));
        next = /class="td-page"><a href="([^"]+)"/.exec(more.html)?.[1];
      }
      check(`${path} lists each of its ${own.length} product(s) once, by plain links`, seen.length === own.length && new Set(seen).size === own.length, `${seen.length}`);
      check(`${path} shows its colours only where it has few products`, (section(page.html, "colours") !== "") === (own.length <= 3 && sets.some((set) => (set.colours || []).some((colour) => colour.swatch))));
    }
    const metric = lastMetric(`/categories/${category}/`);
    check(`/categories/${category}/: no whole record is read, ${metric?.queries} queries`, metric !== null && metric.record_queries <= types.list.record_queries && metric.queries <= types.list.queries, JSON.stringify(metric));
  }
  for (const path of ["/categories/mirrors/", "/en/categories/mirrors/"]) {
    const { status, html } = await get(path);
    check(`${path}: one h1, and a link to each collection filed there (D-233)`, status === 200 && count(html, /<h1\b/g) === 1 && !NOISE.test(html) && collections.filter((record) => record.category === KINDS).every((record) => html.includes(`/collections/${record.slug}/"`)));
  }
  // ---------------------------------------------------------------------------------------- the surfaces (D-223)
  for (const lang of ["el", "en"]) {
    const root = lang === "en" ? "/en" : "";
    for (const category of SURFACES) {
      const path = `${root}/categories/${category}/`;
      const { status, html } = await get(path);
      check(`${path}: one h1 over an opening photograph, under the transparent header`, status === 200 && !NOISE.test(html) && count(html, /<h1\b/g) === 1 && /<section class="tl-opener"/.test(html) && html.includes("header--over"));
      const metric = lastMetric(`/categories/${category}/`);
      check(`${path}: no whole record is read, ${metric?.queries} queries`, metric !== null && metric.record_queries <= types.list.record_queries && metric.queries <= types.list.queries, JSON.stringify(metric));
    }
    const floor = read("collections/original-parquet-impregnati.json");
    const listed = new Set();
    let sizes = 0;
    const forms = (await get(`${root}/categories/parquet/?view=formats`)).html;
    for (const [, size] of (/<select name="size">([\s\S]*?)<\/select>/.exec(forms)?.[1] ?? "").matchAll(/value="([^"]+)"/g)) {
      sizes++;
      for (const grade of floor.grades) {
        const { html } = await get(`${root}/categories/parquet/?view=formats&size=${size}&grade=${grade.id}`);
        for (const [, code] of html.matchAll(/\?cod=([^#"]+)#range/g)) listed.add(decodeURIComponent(code));
      }
    }
    const printed = Object.values(floor.formats).flat().flatMap((row) => Object.values(row.codes).filter(Boolean));
    check(`${root}: the formats show every code of the maker, and no other (${printed.length})`, sizes === 7 && listed.size === new Set(printed).size && printed.every((code) => listed.has(code)), `${sizes} formats, ${listed.size} codes`);

    const panels = await get(`${root}/categories/wall-panels/`);
    const sets = collections.filter((record) => record.category === "wall-panels");
    check(`${root}: each panel collection is one card`, JSON.stringify(ids(panels.html, "cs-relief").sort()) === JSON.stringify(sets.map((record) => record.id).sort()));
    const own = products.filter((record) => (record.category || parent[record.collection]) === "wall-panels");
    let page = await get(`${root}/categories/wall-panels/?view=designs`);
    const seen = ids(page.html, "cs-design");
    check(`${root}: the designs come 24 at a time`, seen.length === 24);
    for (let next; (next = /class="td-page"><a href="([^"]+)"/.exec(page.html)?.[1]); ) {
      page = await get(new URL(next.replace(/&(?:amp|#038);/g, "&")).pathname);
      seen.push(...ids(page.html, "cs-design"));
    }
    check(`${root}: every design once by plain links (${own.length})`, seen.length === own.length && new Set(seen).size === own.length, `${seen.length}`);
    for (const set of sets) {
      const { html } = await get(`${root}/categories/wall-panels/?set=${encodeURIComponent(set.name)}`);
      const n = own.filter((record) => record.collection === set.id).length;
      check(`${root}: ${set.name} has its ${n} designs`, ids(html, "cs-design").length === Math.min(24, n) && new RegExp(`role="status">\\d+ \\S+ ${n} `).test(html));
    }
    const exact = await get(`${root}/categories/wall-panels/?view=designs&set=Arch&q=${encodeURIComponent("S6P10 SP")}`);
    check(`${root}: S6P10 SP in Arch is one design, and the canonical is the category's`, ids(exact.html, "cs-design").join() === "4design-arch-s6p10-sp" && new RegExp(`<link rel="canonical" href="[^"?]*${root}/categories/wall-panels/"`).test(exact.html));
    check(`${root}: a name no design has says so, with a way out`, /cs-found" role="status">(?:Δεν βρέθηκε|No designs)/.test((await get(`${root}/categories/wall-panels/?view=designs&q=zzzz`)).html));

    // -------------------------------------------------------------------------------------- wellness and its uses
    const well = await get(`${root}/categories/wellness/`);
    const uses = (html) => [...html.matchAll(/<a class="cu-card[^"]*" data-use="([^"]+)" href="([^"]+)"/g)].map((match) => [match[1], new URL(match[2]).pathname.replace(/\/$/, "")]);
    const four = ["hammams", "saunas", "outdoor-spa", "hydromassage-bathtubs"].map((id) => [id, `${root}/categories/wellness/${id}`]);
    check(`${root}: wellness opens on its four uses, before its models`, JSON.stringify(uses(well.html)) === JSON.stringify(four) && well.html.indexOf("cu-grid") < well.html.indexOf('id="products"') && cards(section(well.html, "products")).length === 4);
    for (const [use, models] of [["hammams", ["h", "sh", "spa"]], ["saunas", ["s", "sh", "spa"]]]) {
      const { status, html } = await get(`${root}/categories/wellness/${use}/`);
      check(`${root}: ${use}: the collection first, then its models, then the other three uses`, status === 200 && count(html, /<h1\b/g) === 1 && ids(html, "cu-set").join() === "effe-yoku" && html.includes(`?use=${use}#products"`) &&
        html.indexOf('id="collections"') < html.indexOf('id="products"') && JSON.stringify(cards(section(html, "products"))) === JSON.stringify(models.map((id) => `effe-yoku-${id}`)) && uses(html).length === 3 && !uses(html).some(([id]) => id === use));
      const set = await get(`${root}/collections/effe-yoku/?use=${use}`);
      const open = [...section(set.html, "products").matchAll(/<article [^>]*data-uses="([^"]*)"( hidden)?/g)];
      check(`${root}: Yoku opens on its ${use}, without script, at its one canonical address`, open.length === 4 && open.every(([, held, hidden]) => held.split(" ").includes(use) === !hidden) && new RegExp(`<link rel="canonical" href="[^"?]*${root}/collections/effe-yoku/"`).test(set.html));
    }
    for (const use of ["outdoor-spa", "hydromassage-bathtubs"]) {
      const { status, html } = await get(`${root}/categories/wellness/${use}/`);
      check(`${root}: ${use}, which holds nothing, asks about itself, lists nothing and is kept from search engines`, status === 200 && html.includes(`category=wellness/${use}#enquiry`) && !/<article /.test(html.slice(html.indexOf("<main"), html.indexOf("</main>"))) && !html.includes("ItemList") && /noindex/.test(html) && uses(html).length === 3);
    }
    check(`${root}: a use the taxonomy does not hold is Not found`, (await get(`${root}/categories/wellness/nothing/`)).status === 404);
  }
  check("an unknown use is ignored", !/data-uses="[^"]*" hidden/.test((await get("/collections/effe-yoku/?use=nothing")).html));

  check("a later page past the end is Not found", (await get("/categories/wall-panels/products/page/9/")).status === 404);

  // ---------------------------------------------------------------------------------------- a filter, without script
  const heaters = products.filter((record) => (record.category || parent[record.collection]) === "radiators");
  const shelves = await get(`/categories/radiators/?line=${encodeURIComponent("Ράφια")}`);
  check("a filter leaves its products and every collection, is marked, and keeps the canonical",
    cards(section(shelves.html, "products")).length === heaters.filter((record) => /shelf/i.test(record.type?.en ?? "") && !/radiator/i.test(record.type.en)).length &&
    cards(section(shelves.html, "collections")).length === collections.filter((record) => record.category === "radiators").length && /aria-current="true">Ράφια</.test(shelves.html) && /<link rel="canonical" href="[^"?]*\/categories\/radiators\/"/.test(shelves.html));
  check("a word the page does not hold is ignored", cards(section((await get("/categories/radiators/?line=nothing")).html, "products")).length === Math.min(24, heaters.length));

  // ---------------------------------------------------------------------------------------- every collection
  const drawn = ["natural-materials", "parquet", "shading", "accessories", "wall-panels", "furniture", "wellness", "mirrors", "radiators"];
  for (const record of collections.filter((entry) => drawn.includes(entry.category))) {
    for (const lang of ["el", "en"]) {
      const path = `${lang === "en" ? "/en" : ""}/collections/${record.slug}/`;
      const { status, html } = await get(path);
      const own = products.filter((entry) => entry.collection === record.id).length;
      // A finish of a model is a choice of that model, not a colour of the collection.
      const samples = record.category === MODELS && own ? 0 : record.category === "natural-materials" ? (record.colours || []).length : (record.colours || []).filter((colour) => colour.swatch).length;
      check(`${path}: the collection template, one h1, ${own} product(s), its colours, and collections to look at next`,
        status === 200 && !NOISE.test(html) && (PICKED.includes(record.category) ? /<main[^>]*class="[^"]*\bpk\b/ : /<main[^>]*class="[^"]*\btc\b/).test(html) && count(html, /<h1\b/g) === 1 &&
        // A sunbreak's products are its models, chosen on the picker: no cards, a link to the product (D-228).
        (record.category === MODELS ? count(html, /<article [^>]*data-product/g) === 0 && (!own || /href="[^"]*\/products\//.test(html)) : count(section(html, "products"), /<article /g) === own) && count(html, PICKED.includes(record.category) ? /class="pk-swatch"/g : /name="colour"/g) === (samples ? record.colours.length : 0) && count(html, /<section class="br"/g) === 1);
    }
    const metric = lastMetric(`/collections/${record.slug}/`);
    check(`/collections/${record.slug}/: ${metric?.record_queries} records read, ${metric?.queries} queries`, metric !== null && metric.queries <= types.collection.queries, JSON.stringify(metric));
  }

  // ---------------------------------------------------------------------------------------- the materials' own parts
  const koren = (await get("/collections/euval-matheria/")).html;
  check("a natural material's colours stand on the picker as links, with the comparison and the request in plain links (D-226)", ["nurek", "takai"].every((id) => koren.includes(`class="pk-swatch" data-tone="${id}"`)) &&
    /class="pk-compare" href="[^"]*natural-terrazzo\/?\?view=compare(?:&amp;|&#038;)of=euval-matheria(?:&amp;|&#038;)a=koren#browse"/.test(koren) && /class="pk-solid pk-request"/.test(koren));
  check("a page without codes opens on the colour its photograph names, with its code and words", /class="pk-tone">KOREN</.test(koren) && /class="pk-mix">83\.10 · /.test(koren) && /data-open="room"/.test(koren));
  const mavel = (await get("/collections/euval-matheria/?col=mavel")).html;
  check("a colour in the address opens on it, and the canonical stays", /class="pk-tone">MAVEL</.test(mavel) && /data-open="item"/.test(mavel) && /<link rel="canonical" href="[^"?]*\/collections\/euval-matheria\/"/.test(mavel));
  const wood = read("collections/original-parquet-impregnati.json");
  const oak = (await get("/collections/original-parquet-impregnati/")).html;
  const codes = Object.values(wood.formats).flat().flatMap((row) => Object.values(row.codes || {}).filter(Boolean));
  check(`every article code of the parquet is a link of its page, once (${codes.length})`, codes.length === 121 && codes.every((code) => oak.split(`data-code="${code}"`).length === 2));
  check("its grades are its surfaces, its papers are asked for, its maker is its trail", wood.grades.every((grade) => oak.includes(`data-sur="${grade.id}"`)) && count(oak, /class="pk-askone"/g) === wood.downloads.length && /href="[^"]*\/categories\/parquet\/original-parquet\/?"/.test(oak));
  const rooms = wood.colours.filter((colour) => colour.setting).length;
  check(`it opens in the room of its first colour; its rooms are its colours' own (${rooms})`, /data-open="room"/.test(oak) && count(section(oak, "gallery"), /<figure>/g) === rooms);
  check("a colour in the address opens on its grain, and in its room where asked", /data-open="item"/.test((await get("/collections/original-parquet-impregnati/?col=noce-miele")).html) && /data-open="room"/.test((await get("/collections/original-parquet-impregnati/?col=noce-miele&mode=settings")).html) && /data-open="item"/.test((await get("/collections/original-parquet-impregnati/?cod=nothing&col=cognac&mode=settings")).html) === !wood.colours[0].setting);

  // ---------------------------------------------------------------------------------------- a maker's floors (D-227)
  for (const root of ["", "/en"]) {
    const path = `${root}/categories/parquet/original-parquet/`;
    const { status, html } = await get(path);
    const metric = lastMetric("/categories/parquet/original-parquet/");
    check(`${path}: the maker's one collection, one h1, its own address and the other language's`, status === 200 && !NOISE.test(html) && count(html, /<h1\b/g) === 1 && /<h1>Original Parquet</.test(html) && count(html, /class="cm-one"/g) === 1 && /<link rel="canonical" href="[^"?]*\/categories\/parquet\/original-parquet\/"/.test(html) && count(html, /hreflang="(?:el|en)"/g) >= 2);
    check(`${path}: no whole record is read, ${metric?.queries} queries`, metric !== null && metric.record_queries <= types.list.record_queries && metric.queries <= types.list.queries, JSON.stringify(metric));
    const shades = (await get(`${path}?view=colours`)).html;
    check(`${path}: every colour, to its grain`, wood.colours.every((colour) => shades.includes(`?col=${colour.id}#range`)));
    const settled = (await get(`${path}?view=settings`)).html;
    check(`${path}: every colour that has a room, to its room, and no other`, count(settled, /class="cs-shade"/g) === rooms && count(settled, /mode=settings#range/g) === rooms);
  }
  check("a maker without a floor has no page", (await get("/categories/parquet/euval/")).status === 404 && (await get("/categories/parquet/original-parquet/page/2/")).status === 404);

  // ---------------------------------------------------------------------------------------- a product leads on
  const rail = (await get("/products/tubes-terre-electric-h140/")).html;
  const strip = cards((rail.match(/<section class="br"[\s\S]*?<\/section>/) || [""])[0]);
  check("a product shows four others of its collection, never itself", strip.length === 4 && !strip.includes("tubes-terre-electric-h140") && strip.every((id) => products.find((record) => record.id === id)?.collection === "tubes-terre"));

  // ---------------------------------------------------------------------------------------- the request's words
  const resolved = wp(["eval", `echo wp_json_encode( array_map( 'afoideli_enquiry_resolve', array( '/collections/euval-matheria?col=koren', '/collections/euval-matheria?col=nothing', '/en/collections/mutina-emisferi?col=brown', '/collections/florim-sensiterre?col=sabbia-naturale', '/products/mutina-emisferi-element?fin=brown', '/products/mutina-emisferi-element?fin=nothing', '/collections/euval-matheria?doc=' . afoideli_family_file_key( afoideli_record( 'collection', 'euval-matheria' )['downloads'][0] ), '/collections/euval-matheria?doc=technical' ) ) );`]);
  const names = resolved.ok ? JSON.parse(resolved.out.trim().split("\n").pop()) : [];
  check("a request names a colour, a finish without a code and a file; an unknown one, or an unknown colour of a tile, names nothing",
    names[0]?.label === "Euval Matheria · 83.10 KOREN" && names[1] === null && names[2]?.href === "/en/collections/mutina-emisferi?col=brown" && names[3] === null &&
    names[4]?.label.startsWith("Mutina Emisferi · Brown") && names[5] === null && /\(PDF\)$/.test(names[6]?.label ?? "") && names[7]?.label === "Euval Matheria · Τεχνικό φυλλάδιο του χρώματος", resolved.out.slice(-500));

  // ---------------------------------------------------------------------------------------- sparse records
  const pilot = read("collections/euval-matheria.json");
  const sparse = (id, category, extra = {}) => ({ ...pilot, id, slug: id, name: "Bare Prova", category, sub: undefined, facts: [], keyFacts: [], applications: [], colours: [], technical: undefined, downloads: [], media: { card: pilot.media.card }, ...extra });
  const records = [sparse("zz-test-natural-sparse", "natural-materials"), sparse("zz-test-shading-bare", "shading", { colours: [{ id: "one", name: "One", swatch: null, status: "documented" }] })];
  for (const record of records) write(`collections/${record.id}.json`, record);
  check("the sparse records import", / 0 failed/.test(importAll().out));
  const bare = await get("/collections/zz-test-natural-sparse/");
  check("a collection with a photograph alone answers without colours, products or documents", bare.status === 200 && !NOISE.test(bare.html) && !/class="pk-swatch"|id="(?:products|documents)"/.test(bare.html) && /id="enquiry"/.test(bare.html));
  const named = await get("/collections/zz-test-shading-bare/");
  check("a finish without a sample is a word to choose, not an empty circle", named.status === 200 && !NOISE.test(named.html) && /pk-swatches--words/.test(named.html) && /class="pk-name">One</.test(named.html));
  // Supplier, collection, colours (D-217), a range of several collections and what a record may lack (D-224).
  await mixes({ check, read, write, get, wp, importAll, lastMetric, gzipSync, records, sparse, pilot, dir, join, types, readdirSync });
  for (const record of records) unlinkSync(join(dir, `collections/${record.id}.json`));
  check("and retire", wp(["afd", "retire", `--dir=${dir}`]).ok && importAll().ok);

  // ---------------------------------------------------------------------------------------- size
  for (const [path, type] of [["/categories/wall-panels/", "list"], ["/collections/original-parquet-impregnati/", "collection"], ["/collections/inda-testadura/", "collection"]]) {
    const { html } = await get(path);
    const gzip = gzipSync(html).length;
    check(`${path}: ${Buffer.byteLength(html)} B, ${gzip} B gzip, within the budget`, Buffer.byteLength(html) <= types[type].html_bytes && gzip <= types[type].html_gzip_bytes);
  }
}

/**
 * Natural materials (D-224): the master's cards, the range by colour, two mixes of any two collections, a colour
 * without a picture, the request of one or two, the search. Five invented collections stand beside the published ones:
 * one longer than a card once held, one of two colours without a picture that repeats a published colour's id and whose
 * table lists its columns the other way, one whose standard is another, one without a table, one without a colour.
 */
async function mixes({ check, read, write, get, wp, importAll, lastMetric, gzipSync, records, sparse, pilot, dir, join, types, readdirSync }) {
  const tones = (n, from = 0) => Array.from({ length: n }, (_, i) => ({ ...pilot.colours[i % 9], id: `t${from + i}`, name: `Tone ${from + i}`, note: { el: `10.${10 + from + i}`, en: `10.${10 + from + i}` } }));
  const mix = (id, name, code, extra = {}) => ({ id, name, swatch: null, status: "documented", note: { el: code, en: code }, desc: { el: `Λόγια για ${name}.`, en: `Words on ${name}.` }, ...extra });
  const label = (i) => pilot.technical.rows[i].label;
  const table = (columns, rows) => ({ columns, source: pilot.technical.source, rows });
  const terrazzo = { sub: "natural-terrazzo", media: { card: { ...pilot.media.card, src: null, width: null, height: null, caption: undefined, rights: "unknown", rightsSource: undefined } } };
  const made = [
    sparse("zz-test-mix-long", "natural-materials", { ...terrazzo, name: "Long", brand: "euval", order: 900, colours: tones(28), coverColours: ["t5", "t0", "t27"], lead: { el: "Μια γραμμή.", en: "One line." } }),
    sparse("zz-test-mix-pair", "natural-materials", { ...terrazzo, name: "Pair", brand: "euval", order: 901, colours: [mix("koren", "KOREN", "99.10"), mix("zzkreos", "ZZKREOS", "99.90")],
      technical: table(["99.90 ZZKREOS", pilot.technical.columns[0], "99.10 KOREN"], [
        { label: label(2), norm: "EN 13748-1", values: ["3,3 %", "≤ 8 %", "9,9 %"] },
        { label: label(0), norm: "EN 13748-1", values: ["8,0 N/mm²", "≥ 5 N/mm²", "1,1 N/mm²"] },
        { label: label(1), norm: "EN 13748-1", values: ["17,3 cm³/ 50 cm²", "≤ 30 cm³/ 50 cm²", ""] },
        { label: label(3), norm: "DIN 51130", values: ["R9 - R10 - R11", "", "R9 - R10 - R11"] },
        { label: label(5), norm: "", values: ["2.600 kg/m³", "", "2.600 kg/m³"] },
      ]) }),
    sparse("zz-test-mix-other", "natural-materials", { ...terrazzo, name: "Other", brand: "mutina", order: 902, colours: [mix("solo", "ZZSOLO", "77.10")], technical: table(["77.10 ZZSOLO"], [{ label: label(0), norm: "EN 999", values: ["8,0 N/mm²"] }]) }),
    sparse("zz-test-mix-mute", "natural-materials", { ...terrazzo, name: "Mute", brand: "mutina", order: 903, colours: [mix("mute", "ZZMUTE", "77.20", { desc: undefined }), mix("solo", "ZZSOLO", "77.30")] }),
  ];
  for (const record of made) write(`collections/${record.id}.json`, record);
  records.push(...made);
  check("the range's records import", / 0 failed/.test(importAll().out));

  const master = "/categories/natural-materials/", child = `${master}natural-terrazzo/`;
  const amp = (href) => href.replace(/&(?:amp|#0?38);/g, "&");
  const sets = readdirSync(join(dir, "collections")).map((file) => read(`collections/${file}`)).filter((record) => record.category === "natural-materials" && record.sub === "natural-terrazzo");
  const order = [...sets].sort((a, b) => (a.order ?? 1e9) - (b.order ?? 1e9) || a.name.localeCompare(b.name));
  const total = sets.reduce((n, set) => n + set.colours.length, 0);
  const spaced = (text) => text.replace(/\u00a0/g, " ");
  const main = (html) => html.slice(html.indexOf("<main"), html.indexOf("</main>"));
  const browse = (html) => main(html).split('id="browse"')[1]?.split('class="cs-also"')[0] ?? "";
  const ids2 = (html) => [...html.matchAll(/<article class="td-card" data-id="([^"]+)"/g)].map((match) => match[1]);
  const sides = (html) => [...html.matchAll(/<a class="cs-side" href="([^"]+)"/g)].map((match) => new URL(amp(match[1])).pathname.split("/").filter(Boolean).pop() + new URL(amp(match[1])).search);
  const rowsOf = (html) => [...(/<table class="cs-table"[\s\S]*?<\/table>/.exec(html)?.[0] ?? "").matchAll(/<tr><th scope="row">([^<]*)[\s\S]*?<\/tr>/g)].map((row) => [amp(row[1]).trim(), ...[...row[0].matchAll(/<td[^>]*>([\s\S]*?)<\/td>/g)].map((cell) => spaced(cell[1].replace(/<[^>]*>/g, "").trim()))]);

  for (const lang of ["el", "en"]) {
    const root = lang === "en" ? "/en" : "";
    const word = (value) => (typeof value === "string" ? value : value?.[lang] ?? "");
    const home = await get(root + master);
    const card = /<a class="cu-card[^>]*data-id="natural-terrazzo" href="([^"]+)">([\s\S]*?)<\/a>/.exec(home.html);
    const said = [lang === "en" ? `${sets.length} collections` : `${sets.length} συλλογές`, lang === "en" ? `${total} colours` : `${total} χρώματα`];
    check(`${root}${master}: one h1, and Terrazzo as one whole-card link to its page with the records' counts (D-226)`, home.status === 200 && !NOISE.test(home.html) && count(home.html, /<h1\b/g) === 1 &&
      count(home.html, /class="cu-card/g) === 1 && new URL(card[1]).pathname.replace(/\/$/, "") === `${root}${child}`.replace(/\/$/, "") && /<h2>Terrazzo<\/h2>/.test(card[2]) && said.every((words) => spaced(card[2]).includes(words)) && !/<a |<button/.test(card[2]), card?.[0]);
    check(`${root}${master}: of the collections, only the one no sub-category holds stands here`, ids2(browse(home.html)).join() === "zz-test-natural-sparse", ids2(browse(home.html)).join());
    const deck = JSON.parse(/<section class="tl-opener"[\s\S]*?<script type="application\/json">([\s\S]*?)<\/script>/.exec(home.html)?.[1] ?? "[]");
    check(`${root}${master}: the opener turns through the collections, each by its name and maker to its page, without the photograph of the card under it`, deck.length > 1 && deck.every((room) => room.maker === "Euval" || room.maker === "Mutina") && deck.every((room) => new URL(room.href).pathname.replace(/\/$/, "").endsWith(`/collections/${room.id}`) && !new URL(room.href).search) && !deck.some((room) => card[2].includes(room.src)) && !/KOREN/.test(JSON.stringify(deck.map((room) => [room.name, room.maker]))), JSON.stringify(deck.map((room) => room.id)));

    const front = await get(root + child);
    check(`${root}${child}: H1 Terrazzo and every collection of it once, in their order, on the tiles' card, each to its page; no colour list`, front.status === 200 && !NOISE.test(front.html) && /<h1[^>]*>\s*Terrazzo\s*<\/h1>/.test(front.html) && count(front.html, /<h1\b/g) === 1 &&
      ids2(browse(front.html)).join() === order.map((set) => set.id).join() && order.every((set) => new RegExp(`href="[^"]*${root}/collections/${set.slug}/?"`).test(front.html)) && !/class="cs-shade"/.test(front.html), ids2(browse(front.html)).join());
    const strip = (id) => [...(new RegExp(`data-id="${id}"[\\s\\S]*?</article>`).exec(front.html)?.[0].split('class="tl-strip"')[1] ?? "").matchAll(/<img[^>]* ?src="([^"]+)"/g)].map((match) => match[1]);
    const cover = made[0].coverColours.map((id) => made[0].colours.find((colour) => colour.id === id).swatch);
    check(`${root}${child}: a card's small strip is the record's choice, in its order; colours without a picture give none`, strip("zz-test-mix-long").length === 3 && strip("zz-test-mix-long").every((src, i) => src.endsWith(cover[i])) && strip("zz-test-mix-pair").length === 0);
    const range = await get(`${root}${child}?view=colours`);
    const shades = [...range.html.matchAll(/<a class="cs-shade"[^>]*href="([^"]+)"/g)].map((match) => new URL(amp(match[1])));
    check(`${root}${child}?view=colours: H1 Terrazzo, an h2 for each collection, every colour of the range once, with its name, code and words`,
      range.status === 200 && !NOISE.test(range.html) && /<h1[^>]*>\s*Terrazzo\s*<\/h1>/.test(range.html) && count(range.html, /<h1\b/g) === 1 && order.every((set) => new RegExp(`<h2[^>]*>(?:<a[^>]*>)?${set.name}<`).test(range.html)) &&
      shades.length === total && new Set(shades.map(String)).size === total && order.every((set) => set.colours.every((colour) => shades.some((url) => url.pathname.replace(/\/$/, "").endsWith(`/${set.slug}`) && url.searchParams.get("col") === colour.id && url.hash === "#range") && range.html.includes(word(colour.note)))) &&
      range.html.includes(lang === "en" ? "Words on ZZKREOS." : "Λόγια για ZZKREOS.") && range.html.includes(made[0].lead[lang]), `${shades.length} of ${total}`);
    const alone = await get(`${root}${child}?of=zz-test-mix-pair`);
    check(`${root}${child}?of=: that collection alone, marked in the line of collections; one the page does not hold is ignored`, count(alone.html, /class="cs-shade"/g) === 2 && /aria-current="true"[^>]*>Pair/.test(alone.html) && ids2(browse((await get(`${root}${child}?of=nothing`)).html)).length === order.length);
    const title = (html) => /<title>([^<]*)<\/title>/.exec(html)?.[1], description = (html) => /<meta name="description" content="([^"]*)"/.exec(html)?.[1];
    check(`${root}: master and child have a title and a description of their own, and state their one address and the other language's`, title(home.html) !== title(range.html) && description(home.html) !== description(range.html) && title(range.html).startsWith("Terrazzo · ") &&
      [[home.html, master], [range.html, child], [alone.html, child]].every(([html, path]) => new RegExp(`<link rel="canonical" href="[^"?]*${root}${path}"`).test(html) && new RegExp(`hreflang="${lang === "en" ? "el" : "en"}" href="[^"?]*${lang === "en" ? "" : "/en"}${path}"`).test(html)), `${title(home.html)} | ${title(range.html)}`);
    const graph = [...range.html.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((match) => JSON.parse(match[1])).find((one) => JSON.stringify(one).includes("CollectionPage"));
    const nodes = graph["@graph"] ?? [graph];
    const listed = nodes.find((node) => node["@type"] === "CollectionPage")?.mainEntity;
    check(`${root}${child}: the structured data lists the collections the page shows, and sells nothing`, listed?.numberOfItems === sets.length && listed.itemListElement.length === sets.length && !/"(?:offers|price|aggregateRating|availability)"/.test(JSON.stringify(graph)));

    // Two mixes
    const compare = async (query, path = child) => (await get(`${root}${path}?view=compare${query}`)).html;
    const head = pilot.technical.columns.map(word);
    let wrong = 0;
    for (const [i, one] of pilot.colours.entries()) for (const two of pilot.colours) {
      if (one === two || (i + pilot.colours.indexOf(two)) % 4) continue; // A quarter here; the mapping's own test holds them all.
      const rows = rowsOf(await compare(`&of=euval-matheria&a=${one.id}&b=${two.id}`));
      const col = (colour) => head.indexOf(`${colour.note.en} ${colour.name}`);
      if (JSON.stringify(rows) !== JSON.stringify(pilot.technical.rows.map((row) => [word(row.label), spaced(word(row.values[col(one)])), spaced(word(row.values[col(two)]))]))) wrong++;
    }
    check(`${root}: two mixes of one collection keep its six rows, each with its own values`, wrong === 0, `${wrong} pairs differ`);
    const old = await compare("&a=mavel&b=takai", master);
    check(`${root}: an address without a collection, as before D-224, still opens on its pair`, sides(old).join() === "euval-matheria?col=mavel,euval-matheria?col=takai", sides(old).join());
    const cross = await compare("&of=zz-test-mix-pair&a=zzkreos&with=euval-matheria&b=koren");
    check(`${root}: two mixes of two collections, in their order, by the measured rows both print under one standard and unit`, sides(cross).join() === "zz-test-mix-pair?col=zzkreos,euval-matheria?col=koren" &&
      JSON.stringify(rowsOf(cross)) === JSON.stringify([[word(label(2)), "3,3 %", "3,7 %"], [word(label(0)), "8,0 N/mm²", "7,7 N/mm²"], [word(label(1)), "17,3 cm³/ 50 cm²", "16,3 cm³/ 50 cm²"]]), JSON.stringify(rowsOf(cross)));
    const turned = await compare("&of=euval-matheria&a=koren&with=zz-test-mix-pair&b=zzkreos");
    check(`${root}: turned round, the values go with their mix`, JSON.stringify(rowsOf(turned)[0]) === JSON.stringify([word(label(0)), "7,7 N/mm²", "8,0 N/mm²"]));
    check(`${root}: one colour id in two collections is two mixes`, sides(await compare("&of=zz-test-mix-pair&a=koren&with=euval-matheria&b=koren")).join() === "zz-test-mix-pair?col=koren,euval-matheria?col=koren");
    check(`${root}: a value one table leaves empty is not compared across, and is «–» within its own`, rowsOf(await compare("&of=zz-test-mix-pair&a=koren&with=euval-matheria&b=koren")).length === 2 && rowsOf(await compare("&of=zz-test-mix-pair&a=koren&b=zzkreos")).some((row) => /^–/.test(row[1])));
    check(`${root}: the table is in a closed native disclosure, the selects and the request outside it`, /<details class="cm-technical">\s*<summary>[^<]*(?:Τεχνικά χαρακτηριστικά|Technical characteristics)/.test(cross) && !/<details class="cm-technical"[^>]*open/.test(cross) &&
      !/<select|type=samples/.test(/<details class="cm-technical">[\s\S]*?<\/details>/.exec(cross)[0]) && amp(cross).includes(`${root}/contact/?type=samples&items=zz-test-mix-pair.zzkreos,euval-matheria.koren#enquiry`), (amp(cross).match(/[^"]*type=samples[^"]*/) || [])[0]);
    for (const [what, query] of [["the same mix twice", "&of=euval-matheria&a=koren&b=koren"], ["the same mix twice, named twice", "&of=euval-matheria&a=koren&with=euval-matheria&b=koren"], ["a colour of another collection", "&of=euval-matheria&a=zzkreos&b=koren"], ["words that name nothing", "&of=x&a=%3Cb%3E&with=y&b=z"], ["nothing", ""]]) {
      const pair = sides(await compare(query));
      check(`${root}: ${what} is answered with two mixes that exist`, pair.length === 2 && pair[0] !== pair[1] && pair.every((side) => { const [slug, col] = side.split("?col="); return sets.find((set) => set.slug === slug)?.colours.some((colour) => colour.id === col); }), pair.join());
    }
    const none = await compare("&of=zz-test-mix-other&a=solo&with=euval-matheria&b=koren");
    const mute = await compare("&of=zz-test-mix-mute&a=mute&b=solo");
    check(`${root}: another standard, or no table, leaves no disclosure: the two mixes, and a question about both`, [none, mute].every((html) => !/<details class="cm-technical"|<table/.test(browse(html)) && sides(html).length === 2) && amp(none).includes("type=info&items=zz-test-mix-other.solo,euval-matheria.koren#enquiry"));
    const form = await compare("&a=zz-test-mix-pair.zzkreos&b=euval-matheria.koren");
    check(`${root}: the form sent without script names each side whole`, sides(form).join() === "zz-test-mix-pair?col=zzkreos,euval-matheria?col=koren");
    const other = amp(/class="fh-lang"[^>]*href="([^"]+)"/.exec(cross)?.[1] ?? /href="([^"]+)"[^>]*class="fh-lang"/.exec(cross)?.[1] ?? "");
    check(`${root}: the language link keeps the pair and its order`, new URL(other, "http://x").search === "?view=compare&of=zz-test-mix-pair&a=zzkreos&with=euval-matheria&b=koren", other);

    // The request, the search
    const contact = (await get(`${root}/contact/?type=samples&items=zz-test-mix-pair.zzkreos,euval-matheria.koren,euval-matheria.nothing,x`)).html;
    const config = JSON.parse(/<script[^>]*id="afoideli-config"[^>]*>([\s\S]*?)<\/script>/.exec(contact)[1]);
    check(`${root}: Contact is given the two mixes by the records' names, and nothing the records do not hold`, JSON.stringify(config.items) === JSON.stringify([
      { href: `${root}/collections/zz-test-mix-pair?col=zzkreos`, label: "Euval Pair · 99.90 ZZKREOS" }, { href: `${root}/collections/euval-matheria?col=koren`, label: "Euval Matheria · 83.10 KOREN" }]), JSON.stringify(config.items));
    const ask = async (q) => JSON.parse((await get(`/wp-json/afd/v1/search?${new URLSearchParams({ lang, q })}`)).html).entries.filter((entry) => entry.kind === "collection");
    const found = await ask("99.90");
    check(`${root}: a printed code opens that colour, never as an article`, found.length === 1 && found[0].href === `${root}/collections/zz-test-mix-pair?col=zzkreos#range` && found[0].choices?.[0].name === "99.90 ZZKREOS", JSON.stringify(found));
    check(`${root}: a name of one colour opens it, in small letters too`, (await ask("zzkreos"))[0]?.href.endsWith("?col=zzkreos#range") && (await ask("medas"))[0]?.href === `${root}/collections/euval-matheria?col=medas#range`);
    const twice = await ask("koren");
    check(`${root}: a name two collections hold offers both`, twice.length === 2 && twice.every((entry) => entry.href.endsWith("?col=koren#range")));
    check(`${root}: a name several colours of one collection share offers each, and leads to none by itself`, (await ask("tone 1")).find((entry) => entry.href.includes("mix-long"))?.href === `${root}/collections/zz-test-mix-long?col=t1#range` && (await ask("euval terrazzo")).every((entry) => !entry.href.includes("?")));
    const results = amp((await get(`${root}/search/?q=99.90`)).html);
    check(`${root}: the results page leads to the colour too, its picture pending`, results.includes(`${root}/collections/zz-test-mix-pair/?col=zzkreos#range`) || results.includes(`${root}/collections/zz-test-mix-pair?col=zzkreos#range`));

    // A colour without a picture on its collection's page
    const page = (await get(`${root}/collections/zz-test-mix-pair/?col=zzkreos`)).html;
    check(`${root}: a collection whose colours have no picture still offers each: name, code, words, request`, !NOISE.test(page) && /class="pk-tone">ZZKREOS</.test(page) && page.includes("99.90 · ") && count(page, /class="pk-swatch"/g) === 2 && /pk-pending">(?:Εικόνα σε αναμονή|Image pending)/.test(page) && /class="pk-solid pk-request"/.test(page));
    // The one picker, and two papers at most, never one for each colour (D-226)
    const collection = (await get(`${root}/collections/euval-matheria/?col=koren`)).html;
    const papers = [...collection.matchAll(/name="doc" value="([^"]+)"/g)].map((match) => match[1]);
    check(`${root}: a natural material's collection is on the tiles' picker, with two papers to ask for and no technical table`, /tile-picker\.js/.test(collection) && !/tile-collection\.js/.test(collection) && papers.length === 2 && papers[0] === "technical" && /specification/.test(papers[1]) && !/<table/.test(main(collection)) && !pilot.technical.rows.some((row) => main(collection).includes(word(row.label))), papers.join());
  }
  for (const path of [master, child, `${child}?view=colours`]) {
    const { html } = await get(path);
    const metric = lastMetric(path);
    check(`${path}: ${Buffer.byteLength(html)} B, ${gzipSync(html).length} B gzip, ${metric?.queries} queries, no record read`, Buffer.byteLength(html) <= types.list.html_bytes && gzipSync(html).length <= types.list.html_gzip_bytes && metric?.record_queries <= types.list.record_queries && metric.queries <= types.list.queries, JSON.stringify(metric));
  }
}
