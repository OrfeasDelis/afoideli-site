// The radiator collection page (docs/locks/radiator-collection.md, D-199): what the server's HTML must hold before any
// script, on the pilot (Tubes TERRE) in both languages and on a record that holds little, what the request band names
// for a finish and a file, and the pilot's budgets. tests/wp/run.mjs runs it after 00-engine.mjs, which has imported the
// copy of content/. It adds one test record and retires it again.

const count = (html, pattern) => (html.match(pattern) || []).length;
const section = (html, id) => (html.match(new RegExp(`<section[^>]*id="${id}"[\\s\\S]*?</section>`)) || [""])[0];
const jsonLd = (html) => [...html.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((match) => match[1]).join("\n");
const decode = (html) => html.replace(/&#0?38;|&amp;/g, "&").replace(/&#0?39;|&#8217;/g, "'").replace(/&quot;/g, '"').replace(/&#8211;/g, "–").replace(/\u00a0/g, " ");
const text = (value, lang) => (typeof value === "string" ? value : (value?.[lang] ?? "")).replace(/\u00a0/g, " ");
const escape = (value) => value.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");

export default async function radiatorCollection({ ROOT, check, wp, importAll, read, write, get, lastMetric, gzipSync, join, dir, unlinkSync }) {
  const { readFileSync, readdirSync } = await import("node:fs");
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.collection;
  const pilot = read("collections/tubes-terre.json");
  const glazes = pilot.colours.filter((colour) => colour.status === "documented");
  const products = readdirSync(join(dir, "products")).filter((file) => file.startsWith("tubes-terre-")).map((file) => read(`products/${file}`)).filter((product) => product.collection === "tubes-terre");
  const inBody = new Set(pilot.bodies.flatMap((body) => body.products));
  const others = products.filter((product) => !inBody.has(product.id));
  const types = new Set(others.map((product) => product.type.en));
  const codeOf = (product) => product.keyFacts.find((fact) => text(fact.label, "en") === "Code")?.value;

  // ------------------------------------------------------------------------------------------ the pilot, both languages
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const path = `${prefix}/collections/tubes-terre/`;
    const page = await get(path);
    const html = decode(page.html);
    check(`${lang}: the pilot answers 200, drawn by this family`, page.status === 200 && /<main id="main" class="site-main rc"/.test(html), String(page.status));
    check(`${lang}: one h1, the collection's name, with the maker's link`,
      count(html, /<h1\b/g) === 1 && /<h1 id="collection-title">TERRE<\/h1>/.test(html) && new RegExp(`class="s-maker s-label" href="[^"]*${prefix}/brands/tubes/"`).test(html));
    check(`${lang}: the trail goes to the category`, new RegExp(`<nav class="s-crumb"[\\s\\S]*?href="[^"]*${prefix}/categories/radiators/"`).test(html));
    check(`${lang}: the opener: the hero first and eager, the summary, the facts line, the jump to the finishes`,
      /class="s-gallery"[\s\S]*?tubes-terre-terracotta-trasparente-lr-01\.webp"[^>]*fetchpriority="high"/.test(html) &&
      html.includes(`<p class="s-description">${text(pilot.summary, lang)}</p>`) && html.includes(`<span>${text(pilot.facts[0], lang)}</span>`) && /class="s-jump" href="#range"/.test(html));
    check(`${lang}: four photographs in the opener (hero, card, two portraits), each once`, count(section(`<section id="x">${html.slice(html.indexOf('class="s-gallery"'), html.indexOf('class="s-copy"'))}</section>`, "x"), /<figure>/g) === 4);

    const range = section(html, "range");
    check(`${lang}: the finishes' heading is the record's group`, range.includes(`<h2 id="tr-glaze-heading">${text(glazes[0].group, lang)}</h2>`));
    check(`${lang}: one native radio per finish (${glazes.length}), the first checked, each with its name and printed code`,
      count(range, /<input type="radio" name="tr-glaze"/g) === glazes.length && count(range, / checked>/g) === 1 && range.includes(`value="${glazes[0].id}" checked>`) &&
      glazes.every((glaze) => range.includes(`<span class="tr-name">${glaze.name}</span>`) && range.includes(`<span class="tr-code">${text(glaze.note, lang)}</span>`)));
    check(`${lang}: every finish's view is in the HTML with its name and code, its sample, and its request (?col=)`,
      glazes.every((glaze) => range.includes(`<figure class="tr-scene" id="tr-${glaze.id}" data-glaze="${glaze.id}">`) &&
        range.includes(`<span class="tr-caption-name">${glaze.name} · ${text(glaze.note, lang)}</span>`) && range.includes(glaze.swatch.split("/").pop()) && range.includes(`?col=${glaze.id}#enquiry`)));
    check(`${lang}: «Add to board» on each finish names the product that carries it, in that finish`,
      count(range, /data-action="board" data-product="tubes-terre-electric-h140" data-finish="[a-z0-9-]+"/g) === glazes.length);

    const models = section(html, "models");
    check(`${lang}: the heating bodies: one H3 per body (${pilot.bodies.length}) with its note`,
      count(models, /<h3>/g) === pilot.bodies.length && pilot.bodies.every((body) => models.includes(`<h3>${body.name}</h3>`) && models.includes(`<p>${text(body.note, lang)}</p>`)));
    check(`${lang}: each body links every version's page by name, with its save toggle, and shows the facts its versions share`,
      pilot.bodies.every((body) => body.products.every((id) => {
        const product = products.find((one) => one.id === id);
        return new RegExp(`<a class="rc-link" href="[^"]*${prefix}/products/${product.slug}/">${escape(product.name)}</a><button type="button" class="s-link rc-save"[^>]*data-afd="SaveToggle"`).test(models);
      })) && models.includes(`<dt>${text(products.find((one) => one.id === pilot.bodies[0].products[0]).keyFacts.find((fact) => text(fact.label, "en").startsWith("Dimensions H")).label, lang)}</dt>`));
    check(`${lang}: a towel rail's answer is in the first HTML: the body with the rail says so, and its versions are named by it`,
      models.includes(text(pilot.bodies[1].note, lang)) && /Towel Rail<\/a>/.test(models));

    const extras = section(html, "extras");
    check(`${lang}: the other products (${others.length}) under their printed types (${types.size}), each a plain link`,
      count(extras, /<h3>/g) === types.size && count(extras, /<a class="rc-link"/g) === others.length &&
      others.every((product) => new RegExp(`href="[^"]*${prefix}/products/${product.slug}/">${escape(product.name)}</a>`).test(extras)));
    const refs = section(html, "references");
    const coded = products.filter(codeOf);
    check(`${lang}: every printed code once with its product (${coded.length}); no code invented for a product without one`,
      count(refs, /<div><dt>/g) === coded.length && coded.every((product) => refs.includes(`<dd>${codeOf(product)}</dd>`)) && !/TEB# 1400|TEBG# 1400/.test(refs));
    check(`${lang}: each file of the record is a request by its key (${pilot.downloads.length})`, count(refs, /\?doc=[a-z0-9-]+#enquiry/g) === pilot.downloads.length);
    check(`${lang}: no price, stock or delivery word`, !/€|EUR\b|τιμή|price|in stock|απόθεμα/i.test((html.match(/<main[\s\S]*?<section[^>]*id="enquiry"/) || [""])[0]));

    check(`${lang}: canonical without a query, the two languages and x-default`,
      new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/tubes-terre/"`).test(html) && /hreflang="el"/.test(html) && /hreflang="en"/.test(html) && /hreflang="x-default"/.test(html));
    const ld = jsonLd(page.html);
    check(`${lang}: structured data: a CollectionPage listing the ${products.length} products by name and page, nothing sold`,
      /"CollectionPage"/.test(ld) && /"ItemList"/.test(ld) && count(ld, /\\?\/products\\?\/[a-z0-9-]+\\?\/"/g) === products.length &&
      products.every((product) => ld.replace(/\\\//g, "/").includes(`/products/${product.slug}/`)) && !/"offers"|"price"|"aggregateRating"|"gtin/.test(ld));
    check(`${lang}: the review site is not indexable`, /<meta name=['"]robots['"] content=['"]noindex/.test(html));
    const chosen = await get(`${path}?col=${glazes[2].id}`);
    check(`${lang}: a finish's address answers 200 with the canonical of the page`, chosen.status === 200 && new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/tubes-terre/"`).test(chosen.html));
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
  const whole = resolve("/collections/tubes-terre");
  const glaze = resolve("/en/collections/tubes-terre?col=ocean-blue");
  const file = resolve("/collections/tubes-terre?doc=terre-data-sheet-english");
  check("the band names the page, a finish and a file from the record",
    whole?.label === "Tubes TERRE" && glaze?.label === "Tubes TERRE · Ocean Blue · S758" && glaze?.key === "/collections/tubes-terre?col=ocean-blue" &&
    file?.label === "Tubes TERRE · Τεχνικό φύλλο TERRE (αγγλικά) (PDF)", JSON.stringify({ whole, glaze, file }));
  check("an unknown finish, a stray key and two keys name nothing",
    resolve("/collections/tubes-terre?col=nope") === null && resolve("/collections/tubes-terre?fin=ocean-blue") === null && resolve("/collections/tubes-terre?col=ocean-blue&doc=x") === null);

  // ------------------------------------------------------------------------------------------ a record that holds little
  const sparse = {
    ...pilot,
    id: "zz-test-radiator-sparse",
    slug: "zz-test-radiator-sparse",
    name: "ZZ Radiator",
    sources: pilot.sources.slice(0, 1),
    facts: [],
    colours: [{ id: "solo", name: "Solo", swatch: null, status: "documented", note: { el: "X1", en: "X1" } }],
    downloads: [],
    unknown: [],
  };
  delete sparse.bodies;
  write("collections/zz-test-radiator-sparse.json", sparse);
  check("the import with a sparse radiator collection succeeds", importAll(["--collection=zz-test-radiator-sparse"]).ok);
  for (const prefix of ["", "/en"]) {
    const thin = await get(`${prefix}/collections/zz-test-radiator-sparse/`);
    const html = decode(thin.html);
    check(`${prefix || "/el"}: the sparse record: one h1, its finish's name and code with the pending frame and no board, no bodies, no products, no references, the band`,
      thin.status === 200 && count(html, /<h1\b/g) === 1 && html.includes('<span class="tr-caption-name">Solo · X1</span>') && /ad-media--empty/.test(section(html, "range")) &&
      !/data-action="board"/.test(html) && !/id="models"/.test(html) && !/id="extras"/.test(html) && !/id="references"/.test(html) && /id="enquiry"/.test(html), String(thin.status));
  }
  unlinkSync(join(dir, "collections/zz-test-radiator-sparse.json"));
  importAll();
  wp(["afd", "retire", `--dir=${dir}`]);
  check("after its retirement the sparse record has no page", (await get("/collections/zz-test-radiator-sparse/")).status !== 200);

  // ---------------------------------------------------------------------------------------------- budgets
  for (const path of ["/collections/tubes-terre/", "/en/collections/tubes-terre/"]) {
    const page = await get(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the HTML budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    const metric = lastMetric(path);
    check(`${path}: ${metric?.queries} queries, ${metric?.record_queries} that read a record, within the collection budget`,
      metric !== null && metric.queries <= budgets.queries && metric.record_queries <= budgets.record_queries, JSON.stringify(metric));
  }
}
