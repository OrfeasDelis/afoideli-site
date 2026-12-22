// The one collection template on every material, the catalogue category pages and the strips of related items (D-216), on
// a real WordPress: what the server's HTML holds before any script. Every category and every collection of the nine
// categories in both languages, sparse records, the request's words and the budgets. tests/wp/run.mjs runs it.
import { readFileSync, readdirSync } from "node:fs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const section = (html, id) => (html.match(new RegExp(`<section[^>]*\\bid="${id}"[\\s\\S]*?</section>`)) || [""])[0];
const cards = (html) => [...html.matchAll(/<article class="td-card[^"]*" data-id="([^"]+)"/g)].map((match) => match[1]);
const NOISE = /<b>(?:Warning|Notice|Fatal error|Deprecated)<\/b>/;
const CATEGORIES = ["natural-materials", "parquet", "shading", "accessories", "wall-panels", "radiators", "wellness", "mirrors", "kitchens"];

export default async function catalogueCategory({ ROOT, check, read, write, get, wp, importAll, lastMetric, gzipSync, join, dir, unlinkSync }) {
  const types = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types;
  const all = (folder) => readdirSync(join(dir, folder)).filter((file) => file.endsWith(".json")).map((file) => read(`${folder}/${file}`));
  const collections = all("collections");
  const products = all("products");
  const parent = Object.fromEntries(collections.map((record) => [record.id, record.category]));

  // ---------------------------------------------------------------------------------------- every category
  for (const category of CATEGORIES) {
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
  check("a page without codes opens on the colour its photograph names, with its code and words", /name="colour" value="koren" checked/.test(koren) && /class="tc-summary tc-tone"><span[^>]*>Κωδικός<\/span> <span>83\.10</.test(koren) && /class="tc-about">[^<]/.test(koren));
  const mavel = (await get("/collections/euval-matheria/?col=mavel")).html;
  check("a colour in the address opens on it, and the canonical stays", /name="colour" value="mavel" checked/.test(mavel) && /<link rel="canonical" href="[^"?]*\/collections\/euval-matheria\/"/.test(mavel));
  const wood = read("collections/original-parquet-impregnati.json");
  const oak = (await get("/collections/original-parquet-impregnati/")).html;
  const codes = Object.values(wood.formats).flat().flatMap((row) => Object.values(row.codes || {}).filter(Boolean));
  check(`every article code of the parquet is a radio of its range, once (${codes.length})`, codes.every((code) => oak.split(`name="article" value="${code}"`).length === 2));
  check("its grades are the surfaces", wood.grades.every((grade) => oak.includes(`name="surface" value="${grade.id}"`)));

  // ---------------------------------------------------------------------------------------- a product leads on
  const cubo = (await get("/products/florim-sensiterre-cubo/")).html;
  const strip = cards((cubo.match(/<section class="br"[\s\S]*?<\/section>/) || [""])[0]);
  check("a product shows four others of its collection, never itself", strip.length === 4 && !strip.includes("florim-sensiterre-cubo") && strip.every((id) => products.find((record) => record.id === id)?.collection === "florim-sensiterre"));

  // ---------------------------------------------------------------------------------------- the request's words
  const resolved = wp(["eval", `echo wp_json_encode( array_map( 'afoideli_enquiry_resolve', array( '/collections/euval-matheria?col=koren', '/collections/euval-matheria?col=nothing', '/en/collections/mutina-emisferi?col=brown', '/collections/florim-sensiterre?col=sabbia-naturale', '/products/mutina-emisferi-element?fin=brown', '/products/mutina-emisferi-element?fin=nothing', '/collections/euval-matheria?doc=' . afoideli_family_file_key( afoideli_record( 'collection', 'euval-matheria' )['downloads'][0] ) ) ) );`]);
  const names = resolved.ok ? JSON.parse(resolved.out.trim().split("\n").pop()) : [];
  check("a request names a colour, a finish without a code and a file; an unknown one, or a tile's colour alone, names nothing",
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
    const groups = html.split('<div class="cc-tone">').slice(1).map((part) => ({ brand: /\/brands\/([a-z0-9-]+)/.exec(part)?.[1], set: /\/collections\/([a-z0-9-]+)/.exec(part)?.[1], n: count(part, /<article /g), every: /class="cc-every"/.test(part) }));
    const of = Object.fromEntries(groups.map((group) => [group.set, group]));
    check(`${lang}/categories/natural-materials/: colours stand under their collection, collections under their supplier`,
      groups.length === 3 && new Set(groups.map((group) => group.brand).filter((brand, i, list) => brand !== list[i - 1])).size === groups.filter((group, i) => group.brand !== groups[i - 1]?.brand).length &&
      of["zz-test-natural-other"]?.brand === "mutina" && of["zz-test-natural-other"].n === 2 && of["zz-test-natural-same"]?.brand === "euval" && of["zz-test-natural-same"].n === 12 && of["zz-test-natural-same"].every && !of["zz-test-natural-other"].every, JSON.stringify(groups));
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
