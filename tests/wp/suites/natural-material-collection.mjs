// The natural material collection page (docs/locks/natural-material-collection.md, D-187), on a real WordPress: what the
// server's HTML must hold before any script, on the pilot (Euval Matheria) in both languages and on a record that holds
// little, what the request band names for a colour and a sheet, and the pilot's budgets. tests/wp/run.mjs runs it after
// 00-engine.mjs, which has imported the copy of content/. It adds one test record and retires it again.

const count = (html, pattern) => (html.match(pattern) || []).length;
const section = (html, id) => (html.match(new RegExp(`<section[^>]*id="${id}"[\\s\\S]*?</section>`)) || [""])[0];
const jsonLd = (html) => [...html.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((match) => match[1]).join("\n");
const decode = (html) => html.replace(/&#0?38;|&amp;/g, "&").replace(/&#0?39;/g, "'").replace(/&quot;/g, '"').replace(/\u00a0/g, " ");
const text = (value, lang) => (typeof value === "string" ? value : (value?.[lang] ?? "")).replace(/\u00a0/g, " ");

export default async function naturalMaterialCollection({ ROOT, check, wp, importAll, read, write, get, lastMetric, gzipSync, join, dir, unlinkSync }) {
  const { readFileSync } = await import("node:fs");
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.collection;
  const pilot = read("collections/euval-matheria.json");
  const colours = pilot.colours.filter((colour) => colour.status === "documented");

  // ------------------------------------------------------------------------------------------ the pilot, both languages
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const path = `${prefix}/collections/euval-matheria/`;
    const page = await get(path);
    const html = decode(page.html);
    check(`${lang}: the pilot answers 200, drawn by this family`, page.status === 200 && /<main id="main" class="site-main nm"/.test(html), String(page.status));
    check(`${lang}: one h1, the collection's name, with the maker's link`,
      count(html, /<h1\b/g) === 1 && /<h1 id="collection-title">Matheria<\/h1>/.test(html) && new RegExp(`class="s-maker s-label" href="[^"]*${prefix}/brands/euval/"`).test(html));
    check(`${lang}: the trail goes to the category`, new RegExp(`<nav class="s-crumb"[\\s\\S]*?href="[^"]*${prefix}/categories/natural-materials/"`).test(html));
    check(`${lang}: the opener: the card's still life first and eager, the summary, the facts line, the jump to the colours`,
      /class="s-gallery"[\s\S]*?83-10-koren-still\.webp"[^>]*fetchpriority="high"/.test(html) &&
      html.includes(`<p class="s-description">${text(pilot.summary, lang)}</p>`) && html.includes(text(pilot.facts[0], lang)) && /class="s-jump" href="#range"/.test(html));
    const range = section(html, "range");
    check(`${lang}: the colours' heading is the record's group`, range.includes(`<h2 id="mt-choices">${text(colours[0].group, lang)}</h2>`));
    check(`${lang}: one sample per colour, each a plain link to its view (${colours.length}); the script makes them one radio group`,
      count(range, /<a href="#mt-[a-z0-9-]+" class="mt-chip"/g) === colours.length && /class="mt-grid"/.test(range) && colours.every((colour) => range.includes(`href="#mt-${colour.id}"`)));
    check(`${lang}: every colour's view is in the HTML with its code and name as an H3, and its description`,
      colours.every((colour) => range.includes(`<figure id="mt-${colour.id}"`) && range.includes(`<h3><span>${text(colour.note, lang)}</span> ${colour.name}</h3>`) && (!colour.desc || range.includes(`<p>${text(colour.desc, lang)}</p>`))));
    check(`${lang}: KOREN opens first (the card's caption names it)`, /<section id="range"[^>]*data-first="koren"/.test(html));
    check(`${lang}: each view requests a sample of its colour (?col=) and offers the board`,
      colours.every((colour) => range.includes(`?col=${colour.id}#enquiry`)) && count(range, /data-action="board"/g) === colours.length);
    check(`${lang}: a comparison is offered (two colours or more)`, /class="s-link mt-compare"/.test(range));
    const specs = section(html, "mt-specs");
    const table = (specs.match(/<table class="mt-table">[\s\S]*?<\/table>/) || [""])[0];
    const values = pilot.technical.rows.reduce((n, row) => n + row.values.slice(1).filter((value) => text(value, lang) !== "").length, 0);
    check(`${lang}: the whole table: a column per colour with data-mix, and the record's values (${values})`,
      colours.every((colour) => table.includes(`<th scope="col" data-mix="${colour.id}">`)) && count(table, /<td data-mix="[a-z0-9-]+">(?!–)/g) === values);
    check(`${lang}: the required value is printed last under its heading`, table.includes(`<th scope="col">${text(pilot.technical.columns[0], lang)}</th>`));
    check(`${lang}: each colour has its sheet's request, by the file's key`, colours.every((colour) => new RegExp(`data-mix="${colour.id}"[\\s\\S]*?\\?doc=technical-data-sheet-${colour.note.en.replace(".", "\\.")}-${colour.id}#enquiry`).test(specs)));
    const files = (specs.match(/<details class="mt-files"[\s\S]*?<\/details>/) || [""])[0];
    check(`${lang}: the documents no colour claims are under the maker's documents (2)`, count(files, /\?doc=/g) === 2);
    check(`${lang}: canonical without a query, the two languages and x-default`,
      new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/euval-matheria/"`).test(html) && /hreflang="el"/.test(html) && /hreflang="en"/.test(html) && /hreflang="x-default"/.test(html));
    const ld = jsonLd(page.html);
    check(`${lang}: structured data: a CollectionPage, nothing sold, no colour code`, /"CollectionPage"/.test(ld) && !/"offers"|"price"|"aggregateRating"|"gtin|"Product"|83\.10/.test(ld));
    check(`${lang}: the review site is not indexable`, /<meta name=['"]robots['"] content=['"]noindex/.test(html));
    const chosen = await get(`${path}?col=koren`);
    check(`${lang}: a request address answers 200 with the canonical of the page`, chosen.status === 200 && new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/euval-matheria/"`).test(chosen.html));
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
  const page = resolve("/collections/euval-matheria");
  const colour = resolve("/en/collections/euval-matheria?col=koren");
  const sheet = resolve("/collections/euval-matheria?doc=technical-data-sheet-83.10-koren");
  check("the band names the page, a colour and a sheet from the record",
    page?.label === "Euval Matheria" && colour?.label === "Euval Matheria · 83.10 KOREN" && colour?.key === "/collections/euval-matheria?col=koren" &&
    sheet?.label === "Euval Matheria · Τεχνικό φυλλάδιο 83.10 KOREN (PDF)", JSON.stringify({ page, colour, sheet }));
  check("an unknown colour, a stray key and two keys name nothing",
    resolve("/collections/euval-matheria?col=nope") === null && resolve("/collections/euval-matheria?fin=koren") === null && resolve("/collections/euval-matheria?col=koren&doc=x") === null);

  // ------------------------------------------------------------------------------------------ a record that holds little
  const sparse = {
    ...pilot,
    id: "zz-test-natural-sparse",
    slug: "zz-test-natural-sparse",
    name: "ZZ Sparse",
    sources: pilot.sources.slice(0, 1),
    facts: [],
    colours: [{ id: "solo", name: "SOLO", swatch: null, status: "documented", note: { el: "01.00", en: "01.00" } }],
    downloads: [],
    unknown: [],
  };
  delete sparse.technical;
  write("collections/zz-test-natural-sparse.json", sparse);
  check("the import with a sparse natural material collection succeeds", importAll(["--collection=zz-test-natural-sparse"]).ok);
  for (const prefix of ["", "/en"]) {
    const thin = await get(`${prefix}/collections/zz-test-natural-sparse/`);
    const html = decode(thin.html);
    check(`${prefix || "/el"}: the sparse record: one h1, its colour's code and name with the pending frame, no comparison, no slabs or data, no documents, the band`,
      thin.status === 200 && count(html, /<h1\b/g) === 1 && html.includes("<h3><span>01.00</span> SOLO</h3>") && /ad-media--empty/.test(section(html, "range")) &&
      !/mt-compare/.test(html) && !/id="mt-specs"/.test(html) && !/class="mt-files"/.test(html) && /id="enquiry"/.test(html) && !/data-action="board"/.test(html), String(thin.status));
  }
  unlinkSync(join(dir, "collections/zz-test-natural-sparse.json"));
  importAll();
  wp(["afd", "retire", `--dir=${dir}`]);
  check("after its retirement the sparse record has no page", (await get("/collections/zz-test-natural-sparse/")).status !== 200);

  // ---------------------------------------------------------------------------------------------- budgets
  for (const path of ["/collections/euval-matheria/", "/en/collections/euval-matheria/"]) {
    const page = await get(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the HTML budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    const metric = lastMetric(path);
    check(`${path}: ${metric?.queries} queries, ${metric?.record_queries} that read a record, within the collection budget`,
      metric !== null && metric.queries <= budgets.queries && metric.record_queries <= budgets.record_queries, JSON.stringify(metric));
  }
}
