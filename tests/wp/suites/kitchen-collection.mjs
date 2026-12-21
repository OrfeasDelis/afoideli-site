// The kitchen collection page (docs/locks/kitchen-collection.md, D-196, D-197), on a real WordPress: what the server's
// HTML must hold before any script, on the pilot (Scavolini Poetica) in both languages and on a record that holds
// little, what the request band names for the page, a composition and a file, the listing tables it reads, and the
// pilot's budgets. tests/wp/run.mjs runs it after 00-engine.mjs, which has imported the copy of content/. It adds one
// test collection with one composition and retires them again.

const count = (html, pattern) => (html.match(pattern) || []).length;
const section = (html, cls) => (html.match(new RegExp(`<section[^>]*class="[^"]*${cls}[^"]*"[\\s\\S]*?</section>`)) || [""])[0];
const jsonLd = (html) => [...html.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((match) => match[1]).join("\n");
const decode = (html) => html.replace(/&#0?38;|&amp;/g, "&").replace(/&#0?39;/g, "'").replace(/&quot;/g, '"').replace(/\u00a0/g, " ");
const text = (value, lang) => (typeof value === "string" ? value : (value?.[lang] ?? "")).replace(/\u00a0/g, " ");
const escape = (value) => value.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");

export default async function kitchenCollection({ ROOT, check, wp, importAll, read, write, get, lastMetric, gzipSync, join, dir, unlinkSync }) {
  const { readFileSync } = await import("node:fs");
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.collection;
  const pilot = read("collections/scavolini-poetica.json");
  // The compositions in the page's order: island 1, 6; linear 2, 4, 4.1; corner 3, 3.1, 5; U-shaped 7.
  const order = ["1", "6", "2", "4", "4-1", "3", "3-1", "5", "7"].map((id) => `scavolini-poetica-${id}`);
  const products = Object.fromEntries(order.map((id) => [id, read(`products/${id}.json`)]));
  const fact = (product, label, lang) => text(product.keyFacts.find((entry) => entry.label.en === label)?.value ?? "", lang);

  // ------------------------------------------------------------------------------------------ the pilot, both languages
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const path = `${prefix}/collections/scavolini-poetica/`;
    const page = await get(path);
    const html = decode(page.html);
    check(`${lang}: the pilot answers 200, drawn by this family`, page.status === 200 && /<main id="main" class="site-main kc"/.test(html), String(page.status));
    check(`${lang}: one h1, the collection's name, with the maker's link`,
      count(html, /<h1\b/g) === 1 && /<h1 id="collection-title">Poetica<\/h1>/.test(html) && new RegExp(`class="s-maker s-label" href="[^"]*${prefix}/brands/scavolini/"`).test(html));
    check(`${lang}: the trail goes to the category`, new RegExp(`<nav class="s-crumb"[\\s\\S]*?href="[^"]*${prefix}/categories/kitchens/"`).test(html));
    check(`${lang}: the opener: the first photograph eager, the summary, the counts, the jump to the compositions`,
      /class="s-gallery"[\s\S]*?<img [^>]*fetchpriority="high"/.test(html) && html.includes(`<p class="s-description">${text(pilot.summary, lang)}</p>`) &&
      html.includes(lang === "en" ? "<span>9 compositions</span><span>4 layouts</span>" : "<span>9 συνθέσεις</span><span>4 διατάξεις</span>") && /class="s-jump" href="#range"/.test(html));
    const range = section(html, "po-range");
    const heads = [...range.matchAll(/<h3 id="po-([a-z0-9-]+)">([^<]*)<\/h3>/g)].map((match) => match[1]);
    check(`${lang}: the nine compositions in the layout order, each an H3 linking to its own page`,
      JSON.stringify(heads) === JSON.stringify(order) && order.every((id) => new RegExp(`href="[^"]*${prefix}/products/${id}/"`).test(range)), heads.join(","));
    check(`${lang}: each composition's layout and its doors (data-colours) for the filter`,
      /id="scavolini-poetica-1" data-layout="island" data-colours="pecan-ash-scav-1029-anta-telaio-legno-sp-2-3-cm space-black/.test(range) &&
      /id="scavolini-poetica-7" data-layout="u"/.test(range) && /id="scavolini-poetica-3-1" data-layout="corner"/.test(range));
    check(`${lang}: each composition's doors and worktop as its legend prints them`,
      order.every((id) => range.includes(fact(products[id], "Door material", lang))) && range.includes(fact(products["scavolini-poetica-2"], "Worktop", lang)));
    check(`${lang}: the rest of the legend in each disclosure, the breakfast bench included`,
      count(range, /<details class="po-specific">/g) === 9 && range.includes(fact(products["scavolini-poetica-1"], "Carcass", lang)) && range.includes(lang === "en" ? "Oval breakfast bench" : "Οβάλ πάγκος πρωινού"));
    check(`${lang}: the layout group (4 layouts and All), the island first; the door choices are in the group, hidden`,
      /<div class="po-layout" role="radiogroup"[^>]*hidden>/.test(range) && /value="island" checked/.test(range) && count(range, /name="po-choice" value="(island|linear|corner|u|all)"/g) === 5 && count(range, /<label hidden data-door>/g) === 4);
    check(`${lang}: an appointment link per composition, to the band, naming the composition's page; a save per composition`,
      count(range, /data-action="appointment" data-href="\/products\/scavolini-poetica-[0-9-]+"/g) === 9 && count(range, /data-afd="SaveToggle"/g) === 9);
    check(`${lang}: no price, stock or board action`, !/data-action="board"|€|price/i.test(range));
    const materials = section(html, "po-materials");
    const doors = [...materials.matchAll(/<div class="po-door" id="door-([a-z-]+)">/g)].map((match) => match[1]);
    check(`${lang}: the four doors close up, each with the maker's words and the pending frame (no close-up in the store)`,
      JSON.stringify(doors) === JSON.stringify(["pecan-ash", "ribbed-glass", "rice-ash", "iron-grey-ash"]) && count(materials, /ad-media--empty/g) === 4 &&
      pilot.doorDetails.every((door) => materials.includes(text(door.text, lang))));
    const uses = (id) => [...((materials.match(new RegExp(`id="door-${id}"[\\s\\S]*?</ul>`)) || [""])[0]).matchAll(/href="#(scavolini-poetica-[0-9-]+)"/g)].map((match) => match[1]);
    check(`${lang}: each door links the compositions it is shown in, a glazed door apart from its solid twin`,
      JSON.stringify(uses("pecan-ash")) === JSON.stringify(["scavolini-poetica-4-1", "scavolini-poetica-1", "scavolini-poetica-7"].sort((a, b) => order.indexOf(a) - order.indexOf(b))) &&
      JSON.stringify(uses("ribbed-glass")) === JSON.stringify(["scavolini-poetica-2", "scavolini-poetica-5"]) && uses("rice-ash").length === 5 && uses("iron-grey-ash").length === 2 &&
      /data-door-filter="door:ribbed-glass" aria-label="[^"]*\(2\)"/.test(materials));
    const documented = pilot.colours.filter((colour) => colour.status === "documented");
    check(`${lang}: the finishes by group, every documented name (${documented.length})`,
      count(materials, /<li><span>[^<]*<\/span><span>[^<]*<\/span><\/li>/g) === documented.length && materials.includes(text(documented[0].group, lang)));
    check(`${lang}: the example cabinets: six rows, the base «—» where none is given, the note`,
      count(materials, /<tr><th scope="row">/g) === 6 && materials.includes("<td>2200</td><td>563</td><td>600 / 750</td><td>80 / 100</td>") && materials.includes(text(pilot.moduleExamples.note, lang)) && /<td>—<\/td><\/tr>/.test(materials));
    check(`${lang}: the two documents are requested by their keys`, count(materials, /\?doc=[a-z0-9-]+#enquiry/g) === 2 && !/\.pdf"/.test(materials));
    check(`${lang}: canonical without a query, the two languages and x-default`,
      new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/scavolini-poetica/"`).test(html) && /hreflang="el"/.test(html) && /hreflang="en"/.test(html) && /hreflang="x-default"/.test(html));
    const ld = jsonLd(page.html);
    check(`${lang}: structured data: a CollectionPage with the nine compositions as an ItemList, nothing sold`,
      /"CollectionPage"/.test(ld) && /"ItemList"/.test(ld) && /"numberOfItems":9/.test(ld) && !/"offers"|"price"|"aggregateRating"|"gtin|"@type":"Product"|SCAV/.test(ld), ld.slice(0, 300));
    check(`${lang}: the review site is not indexable`, /<meta name=['"]robots['"] content=['"]noindex/.test(html));
    check(`${lang}: a later page past the end and the first page's second address are Not found`,
      (await get(`${path}page/2/`)).status === 404 && (await get(`${path}page/1/`)).status === 404);
  }

  // ------------------------------------------------------------------------------------------ what a request names
  const resolve = (path) => {
    const run = wp(["eval", `echo wp_json_encode( afoideli_enquiry_resolve( ${JSON.stringify(path)} ) );`]);
    try {
      return JSON.parse(run.out.trim().split("\n").pop());
    } catch {
      return { error: run.out.slice(-300) };
    }
  };
  const named = resolve("/collections/scavolini-poetica");
  const file = resolve("/en/collections/scavolini-poetica?doc=download-the-complete-colour-chart");
  const room = resolve("/products/scavolini-poetica-2");
  check("the band names the page, a file and a composition",
    named?.label === "Scavolini Poetica" && file?.key === "/collections/scavolini-poetica?doc=download-the-complete-colour-chart" && /^Scavolini Poetica · .+ \(PDF\)$/.test(file?.label ?? "") && room?.label === "Scavolini Poetica 2",
    JSON.stringify({ named, file, room }));
  check("an unknown file and a stray key name nothing", resolve("/collections/scavolini-poetica?doc=nope") === null && resolve("/collections/scavolini-poetica?col=x") === null);

  // ------------------------------------------------------------------------------------------ a record that holds little
  const sparse = {
    ...pilot,
    id: "zz-test-kitchen-sparse",
    slug: "zz-test-kitchen-sparse",
    name: "ZZ Kitchen",
    sources: pilot.sources.slice(0, 1),
    colours: [],
    downloads: [],
    unknown: [],
  };
  delete sparse.doorDetails;
  delete sparse.moduleExamples;
  delete sparse.editorial;
  sparse.media = { card: { ...pilot.media.card, src: null, rights: "pending" } };
  delete sparse.media.card.rightsSource;
  const one = { ...products["scavolini-poetica-3"], id: "zz-test-kitchen-sparse-1", slug: "zz-test-kitchen-sparse-1", name: "ZZ 1", collection: "zz-test-kitchen-sparse", keyFacts: [], sources: products["scavolini-poetica-3"].sources.slice(0, 1), unknown: [] };
  delete one.doors;
  delete one.features;
  write("collections/zz-test-kitchen-sparse.json", sparse);
  write("products/zz-test-kitchen-sparse-1.json", one);
  check("the import with a sparse kitchen collection succeeds", importAll(["--collection=zz-test-kitchen-sparse"]).ok);
  for (const prefix of ["", "/en"]) {
    const thin = await get(`${prefix}/collections/zz-test-kitchen-sparse/`);
    const html = decode(thin.html);
    check(`${prefix || "/el"}: the sparse record: one h1, the pending frame, its one composition with no filter, no legend and no disclosure, no doors, finishes, cabinets or documents, the band`,
      thin.status === 200 && count(html, /<h1\b/g) === 1 && /class="s-view ad-media--empty"/.test(html) && /<h3 id="po-zz-test-kitchen-sparse-1">ZZ 1<\/h3>/.test(html) &&
      !/class="po-layout"/.test(html) && !/class="po-key"/.test(html) && !/po-specific/.test(html) && !/po-materials/.test(html) && /id="enquiry"/.test(html), String(thin.status));
  }
  unlinkSync(join(dir, "collections/zz-test-kitchen-sparse.json"));
  unlinkSync(join(dir, "products/zz-test-kitchen-sparse-1.json"));
  importAll();
  wp(["afd", "retire", `--dir=${dir}`]);
  check("after its retirement the sparse record has no page", (await get("/collections/zz-test-kitchen-sparse/")).status !== 200);

  // ---------------------------------------------------------------------------------------------- budgets
  for (const path of ["/collections/scavolini-poetica/", "/en/collections/scavolini-poetica/"]) {
    const page = await get(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the HTML budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    const metric = lastMetric(path);
    check(`${path}: ${metric?.queries} queries, ${metric?.record_queries} that read a record, within the collection budget`,
      metric !== null && metric.queries <= budgets.queries && metric.record_queries <= budgets.record_queries, JSON.stringify(metric));
  }
}
