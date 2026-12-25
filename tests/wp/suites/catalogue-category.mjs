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
const CATEGORIES = ["natural-materials", "parquet", "shading", "accessories", "wall-panels", "radiators", "wellness", "mirrors", "kitchens"];

export default async function catalogueCategory({ ROOT, check, read, write, get, wp, importAll, lastMetric, gzipSync, join, dir, unlinkSync }) {
  const types = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types;
  const all = (folder) => readdirSync(join(dir, folder)).filter((file) => file.endsWith(".json")).map((file) => read(`${folder}/${file}`));
  const collections = all("collections");
  const products = all("products");
  const parent = Object.fromEntries(collections.map((record) => [record.id, record.category]));

  // ---------------------------------------------------------------------------------------- every category
  for (const category of CATEGORIES.filter((id) => !SURFACES.includes(id) && id !== "wellness")) {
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
    const stones = await get(`${root}/categories/natural-materials/`);
    const koren = read("collections/euval-matheria.json");
    check(`${root}: each terrazzo colour is one link to itself`, koren.colours.every((colour) => stones.html.split(`?col=${colour.id}#range"`).length === 2) && count(stones.html, /class="cs-shade"/g) === koren.colours.length);
    const head = koren.technical.columns.map((column) => (typeof column === "string" ? column : column[lang]));
    const text = (value) => (typeof value === "string" ? value : value[lang]);
    let wrong = 0;
    for (const [i, one] of koren.colours.entries()) for (const two of koren.colours.slice(i + 1)) {
      if ((i + koren.colours.indexOf(two)) % 4) continue; // A quarter of the pairs here; the mapping's own test holds them all.
      const { html } = await get(`${root}/categories/natural-materials/?view=compare&a=${one.id}&b=${two.id}`);
      const rows = [...html.matchAll(/<tr><th scope="row">[\s\S]*?<\/tr>/g)].map((row) => [...row[0].matchAll(/<td[^>]*>([^<]*)<\/td>/g)].map((cell) => cell[1].replace(/&amp;/g, "&")));
      const col = (colour) => head.indexOf(`${colour.note.en} ${colour.name}`);
      if (JSON.stringify(rows) !== JSON.stringify(koren.technical.rows.map((row) => [text(row.values[0]), text(row.values[col(one)]), text(row.values[col(two)])]))) wrong++;
    }
    check(`${root}: two mixes stand side by side with their own values, the requirement first`, wrong === 0, `${wrong} pairs differ`);
    check(`${root}: the same mix twice is two mixes`, /<option value="koren" selected>[\s\S]*<option value="takai" selected>/.test((await get(`${root}/categories/natural-materials/?view=compare&a=koren&b=koren`)).html));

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

  check("a sub-category that a collection names has its page", (await get("/categories/natural-materials/natural-terrazzo/")).status === 200);
  check("a later page past the end is Not found", (await get("/categories/wall-panels/products/page/9/")).status === 404);

  // ---------------------------------------------------------------------------------------- a filter, without script
  const hooks = await get(`/categories/accessories/?line=${encodeURIComponent("Άγκιστρα")}`);
  check("a filter leaves its products and every collection, is marked, and keeps the canonical",
    cards(section(hooks.html, "products")).length === products.filter((record) => record.category === "accessories" && /hook/i.test(record.type?.en ?? "")).length &&
    cards(section(hooks.html, "collections")).length === 3 && /aria-current="true">Άγκιστρα</.test(hooks.html) && /<link rel="canonical" href="[^"?]*\/categories\/accessories\/"/.test(hooks.html));
  check("a word the page does not hold is ignored", cards(section((await get("/categories/accessories/?line=nothing")).html, "products")).length === 24);

  // ---------------------------------------------------------------------------------------- every collection
  const drawn = ["natural-materials", "parquet", "shading", "accessories", "wall-panels", "furniture", "wellness", "mirrors", "radiators"];
  for (const record of collections.filter((entry) => drawn.includes(entry.category))) {
    for (const lang of ["el", "en"]) {
      const path = `${lang === "en" ? "/en" : ""}/collections/${record.slug}/`;
      const { status, html } = await get(path);
      const own = products.filter((entry) => entry.collection === record.id).length;
      const samples = (record.colours || []).filter((colour) => colour.swatch).length;
      check(`${path}: the collection template, one h1, ${own} product(s), its colours, and collections to look at next`,
        status === 200 && !NOISE.test(html) && /<main[^>]*class="[^"]*\btc\b/.test(html) && count(html, /<h1\b/g) === 1 &&
        count(section(html, "products"), /<article /g) === own && count(html, /name="colour"/g) === (samples ? record.colours.length : 0) && count(html, /<section class="br"/g) === 1);
    }
    const metric = lastMetric(`/collections/${record.slug}/`);
    check(`/collections/${record.slug}/: ${metric?.record_queries} records read, ${metric?.queries} queries`, metric !== null && metric.queries <= types.collection.queries, JSON.stringify(metric));
  }

  // ---------------------------------------------------------------------------------------- the materials' own parts
  const koren = (await get("/collections/euval-matheria/")).html;
  check("a page without codes opens on the colour its photograph names, with its code and words", /id="tone-title">KOREN</.test(koren) && /class="tc-about[^"]*">83\.10 · /.test(koren));
  const mavel = (await get("/collections/euval-matheria/?col=mavel")).html;
  check("a colour in the address opens on it, and the canonical stays", /id="tone-title">MAVEL</.test(mavel) && /<link rel="canonical" href="[^"?]*\/collections\/euval-matheria\/"/.test(mavel));
  const wood = read("collections/original-parquet-impregnati.json");
  const oak = (await get("/collections/original-parquet-impregnati/")).html;
  const codes = Object.values(wood.formats).flat().flatMap((row) => Object.values(row.codes || {}).filter(Boolean));
  check(`every article code of the parquet is a radio of its range, once (${codes.length})`, codes.every((code) => oak.split(`name="article" value="${code}"`).length === 2));
  check("its grades are the surfaces", wood.grades.every((grade) => oak.includes(`name="surface" value="${grade.id}"`)));

  // ---------------------------------------------------------------------------------------- a product leads on
  const rail = (await get("/products/tubes-terre-electric-h140/")).html;
  const strip = cards((rail.match(/<section class="br"[\s\S]*?<\/section>/) || [""])[0]);
  check("a product shows four others of its collection, never itself", strip.length === 4 && !strip.includes("tubes-terre-electric-h140") && strip.every((id) => products.find((record) => record.id === id)?.collection === "tubes-terre"));

  // ---------------------------------------------------------------------------------------- the request's words
  const resolved = wp(["eval", `echo wp_json_encode( array_map( 'afoideli_enquiry_resolve', array( '/collections/euval-matheria?col=koren', '/collections/euval-matheria?col=nothing', '/en/collections/mutina-emisferi?col=brown', '/collections/florim-sensiterre?col=sabbia-naturale', '/products/mutina-emisferi-element?fin=brown', '/products/mutina-emisferi-element?fin=nothing', '/collections/euval-matheria?doc=' . afoideli_family_file_key( afoideli_record( 'collection', 'euval-matheria' )['downloads'][0] ) ) ) );`]);
  const names = resolved.ok ? JSON.parse(resolved.out.trim().split("\n").pop()) : [];
  check("a request names a colour, a finish without a code and a file; an unknown one, or an unknown colour of a tile, names nothing",
    names[0]?.label === "Euval Matheria · 83.10 KOREN" && names[1] === null && names[2]?.href === "/en/collections/mutina-emisferi?col=brown" && names[3] === null &&
    names[4]?.label.startsWith("Mutina Emisferi · Brown") && names[5] === null && /\(PDF\)$/.test(names[6]?.label ?? ""), resolved.out.slice(-500));

  // ---------------------------------------------------------------------------------------- sparse records
  const pilot = read("collections/euval-matheria.json");
  const sparse = (id, category, extra = {}) => ({ ...pilot, id, slug: id, name: "Bare Prova", category, sub: undefined, facts: [], keyFacts: [], applications: [], colours: [], technical: undefined, downloads: [], media: { card: pilot.media.card }, ...extra });
  const records = [sparse("zz-test-natural-sparse", "natural-materials"), sparse("zz-test-shading-bare", "shading", { colours: [{ id: "one", name: "One", swatch: null, status: "documented" }] })];
  for (const record of records) write(`collections/${record.id}.json`, record);
  check("the sparse records import", / 0 failed/.test(importAll().out));
  const bare = await get("/collections/zz-test-natural-sparse/");
  check("a collection with a photograph alone answers without a range, products or documents", bare.status === 200 && !NOISE.test(bare.html) && !/id="(?:range|products|documents)"/.test(bare.html) && /id="enquiry"/.test(bare.html));
  const named = await get("/collections/zz-test-shading-bare/");
  check("a finish without a sample is a word under a fold, not a palette", named.status === 200 && !/id="range"/.test(named.html) && /<ul class="tc-namelist">\s*<li>One<\/li>/.test(named.html));
  // Supplier, collection, colours (D-217): two of one supplier with another's between them in the order of the files.
  const tones = (n) => Array.from({ length: n }, (_, i) => ({ ...pilot.colours[i % 9], id: `t${i}`, name: `Tone ${i}` }));
  const suppliers = [sparse("zz-test-natural-other", "natural-materials", { name: "Aaa Prova", brand: "mutina", order: 1, colours: tones(2) }), sparse("zz-test-natural-same", "natural-materials", { name: "Zzz Prova", brand: "euval", order: 9999, colours: tones(14) })];
  for (const record of suppliers) write(`collections/${record.id}.json`, record);
  records.push(...suppliers);
  check("the collections of two suppliers import", / 0 failed/.test(importAll().out));
  for (const lang of ["", "/en"]) {
    const html = section((await get(`${lang}/categories/natural-materials/`)).html, "colours");
    const groups = html.split('<div class="cc-tone">').slice(1).map((part) => ({ brand: /\/brands\/([a-z0-9-]+)/.exec(part)?.[1], set: /\/collections\/([a-z0-9-]+)/.exec(part)?.[1], n: count(part, /class="cs-shade"/g), every: /class="cc-every"[^>]*>[^<]*\((\d+)\)/.exec(part)?.[1] }));
    const of = Object.fromEntries(groups.map((group) => [group.set, group]));
    check(`${lang}/categories/natural-materials/: colours stand under their collection, collections under their supplier`,
      groups.length === 3 && new Set(groups.map((group) => group.brand).filter((brand, i, list) => brand !== list[i - 1])).size === groups.filter((group, i) => group.brand !== groups[i - 1]?.brand).length &&
      of["zz-test-natural-other"]?.brand === "mutina" && of["zz-test-natural-other"].n === 2 && of["zz-test-natural-same"]?.brand === "euval" && of["zz-test-natural-same"].n === 12 && of["zz-test-natural-same"].every === "14", JSON.stringify(groups));
  }
  for (const record of records) unlinkSync(join(dir, `collections/${record.id}.json`));
  check("and retire", wp(["afd", "retire", `--dir=${dir}`]).ok && importAll().ok);

  // ---------------------------------------------------------------------------------------- size
  for (const [path, type] of [["/categories/wall-panels/", "list"], ["/collections/original-parquet-impregnati/", "collection"], ["/collections/inda-testadura/", "collection"]]) {
    const { html } = await get(path);
    const gzip = gzipSync(html).length;
    check(`${path}: ${Buffer.byteLength(html)} B, ${gzip} B gzip, within the budget`, Buffer.byteLength(html) <= types[type].html_bytes && gzip <= types[type].html_gzip_bytes);
  }
}
