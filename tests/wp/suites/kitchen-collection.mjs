// The kitchen collection page (docs/locks/kitchen-collection.md, D-196, D-230), on a real WordPress: what the server's HTML
// must hold before any script, on the pilot (Scavolini Poetica) in both languages, on a record that holds little and on one
// longer than a page; that a kitchen is never shown by the maker's number, on any page that names one; what the request
// band and the saved list are told; and the pilot's budgets. tests/wp/run.mjs runs it after 00-engine.mjs, which has
// imported the copy of content/. It adds two test collections and retires them again.

const count = (html, pattern) => (html.match(pattern) || []).length;
const part = (html, id) => (html.match(new RegExp(`<section[^>]*id="${id}"[\\s\\S]*?</section>`)) || [""])[0];
const jsonLd = (html) => [...html.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((match) => JSON.parse(match[1]));
const decode = (html) => html.replace(/&#0?38;|&amp;/g, "&").replace(/&#0?39;/g, "'").replace(/&#8217;/g, "’").replace(/&quot;/g, '"').replace(/\u00a0/g, " ");

/** The nine kitchens as the owner's matrix lists them (his brief of 26 December 2026): layout and finish pair. */
export const MATRIX = [
  ["1", "island", "Pecan Ash · Space Black"], ["2", "linear", "Rice Ash · Breccia Medicea"], ["3", "corner", "Rice Ash · Perlage"],
  ["3-1", "corner", "Dust · Pietra Avorio Abitum"], ["4", "linear", "Iron Grey Ash · Diamond Cream"], ["4-1", "linear", "Rice Ash · Pecan Ash"],
  ["5", "corner", "Iron Grey Ash · Pietra Beige"], ["6", "island", "Steel Stopsol · Fusion White"], ["7", "u", "Pecan Ash · Pearl Gold"],
];
export const LAYOUTS = { el: { island: "Με νησίδα", linear: "Γραμμική", corner: "Γωνιακή", u: "Σε σχήμα Π" }, en: { island: "Island", linear: "Linear", corner: "Corner", u: "U-shaped" } };
export const HIGHLIGHTS = { el: ["Pecan Ash", "Ριγέ σατινέ γυαλί", "Rice Ash", "Iron Grey Ash"], en: ["Pecan Ash", "Ribbed satin glass", "Rice Ash", "Iron Grey Ash"] };
/** A kitchen by the maker's number, or a finish by its code: never in what a visitor or a machine reads. */
export const NUMBERED = /Poetica[\s\u00a0]+\d|SCAV[\s\u00a0]?\d/i;
export const materials = (html) => [...part(html, "materials").matchAll(/<li><img [^>]*alt=""[^>]*><h3>([^<]*)<\/h3><\/li>/g)].map((match) => match[1]);

export default async function kitchenCollection({ ROOT, check, wp, importAll, read, write, get, lastMetric, gzipSync, join, dir, unlinkSync, base }) {
  const { readFileSync } = await import("node:fs");
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.collection;
  const pilot = read("collections/scavolini-poetica.json");

  // ------------------------------------------------------------------------------------------ the pilot, both languages
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const path = `${prefix}/collections/scavolini-poetica/`;
    const page = await get(path);
    const html = decode(page.html);
    check(`${lang}: the pilot answers 200, drawn by this family`, page.status === 200 && /<main id="main" class="site-main k-page" data-page="model"/.test(html), String(page.status));
    check(`${lang}: one h1, the model's name, its maker linked, the introduction, the designer and the jump to the materials`,
      count(html, /<h1\b/g) === 1 && /<h1>Poetica<\/h1>/.test(html) && new RegExp(`class="k-brand k-label" href="[^"]*${prefix}/brands/scavolini/"`).test(html) &&
      html.includes(pilot.kitchen.intro[lang]) && html.includes("<span>Design Vuesse</span>") && html.includes('<a href="#materials">'));
    check(`${lang}: the trail goes to the category`, new RegExp(`<nav class="k-trail"[\\s\\S]*?href="[^"]*${prefix}/categories/kitchens/"`).test(html));
    const range = part(html, "rooms");
    const cards = [...range.matchAll(/<article class="k-card" id="([^"]*)" data-plan="([^"]*)">([\s\S]*?)<\/article>/g)].map(([, id, plan, body]) => ({ id, plan, body }));
    check(`${lang}: the nine variations of the owner's matrix, in order: layout, finishes, photograph and page`,
      JSON.stringify(cards.map((card) => card.id)) === JSON.stringify(MATRIX.map(([id]) => `scavolini-poetica-${id}`)) &&
      cards.every(({ id, plan, body }, i) => plan === MATRIX[i][1] && body.includes(`<h3>Poetica</h3><span>${LAYOUTS[lang][plan]}</span>`) && body.includes(`<p>${MATRIX[i][2]}</p>`) &&
        body.includes(`/media/scavolini/${id}/room.webp`) && new RegExp(`<a href="[^"]*${prefix}/products/${id}/"`).test(body)), cards.map((card) => `${card.id}:${card.plan}`).join(" "));
    check(`${lang}: 9 in all, 2 with an island, 3 linear, 3 corner, 1 U-shaped`,
      /class="k-total" role="status">9</.test(range) && JSON.stringify(["island", "linear", "corner", "u"].map((plan) => cards.filter((card) => card.plan === plan).length)) === "[2,3,3,1]");
    check(`${lang}: the layouts as one choice, open on all, and as plain links without script`,
      /value="all" autocomplete="off" checked/.test(range) && count(range, /name="layout"/g) === 5 && count((range.match(/<noscript>[\s\S]*?<\/noscript>/) || [""])[0], /\?layout=(island|linear|corner|u)#rooms"/g) === 4);
    check(`${lang}: a save for each variation, named by what tells it apart`,
      count(range, /data-afd="SaveToggle"/g) === 9 && new Set([...range.matchAll(/class="k-save k-js"[^>]*aria-label="([^"]*)"/g)].map((match) => match[1])).size === 9);
    check(`${lang}: the four selected materials in the owner's order, each a close-up and a name`,
      JSON.stringify(materials(html)) === JSON.stringify(HIGHLIGHTS[lang]) && count(part(html, "materials"), /\/media\/scavolini\/poetica\/detail-[a-z-]+\.webp" srcset/g) === 4, materials(html).join(", "));
    check(`${lang}: no code, cabinet, finish catalogue, legend or file request`,
      !/moduleExamples|\?doc=|<details class="po|<table|SCAV|\bmm\b/.test(html.slice(html.indexOf("<main"), html.indexOf('id="enquiry"'))) && !html.includes(pilot.doorDetails[0].text[lang]));
    check(`${lang}: the band offers information and a showroom visit, at both showrooms`,
      JSON.stringify([...part(html, "enquiry").matchAll(/name="type" value="([a-z]+)"/g)].map((match) => match[1])) === '["info","showroom"]' && /value="peristeri"/.test(html) && /value="kolonaki"/.test(html) && /name="consent"/.test(html));
    check(`${lang}: canonical without a query, the two languages and x-default`,
      new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/scavolini-poetica/"`).test(html) && /hreflang="el"/.test(html) && /hreflang="en"/.test(html) && /hreflang="x-default"/.test(html));
    const nodes = jsonLd(page.html).flatMap((block) => block["@graph"] || [block]);
    const list = nodes.find((node) => node["@type"] === "CollectionPage")?.mainEntity;
    check(`${lang}: structured data: a CollectionPage whose list names the nine kitchens apart, and nothing sold`,
      list?.numberOfItems === 9 && new Set(list.itemListElement.map((item) => item.name)).size === 9 && list.itemListElement[3].name === `Scavolini Poetica · ${LAYOUTS[lang].corner} · Dust · Pietra Avorio Abitum` &&
      !/"offers"|"price"|"availability"|"aggregateRating"|"gtin/.test(JSON.stringify(nodes)));
    check(`${lang}: the review site is not indexable`, /<meta name=['"]robots['"] content=['"]noindex/.test(html));
    const corner = decode((await get(`${path}?layout=corner`)).html);
    check(`${lang}: ?layout=corner opens on the three, keeps the rest in the page, and is no address of its own`,
      count(corner, /<article class="k-card"[^>]* hidden>/g) === 6 && /class="k-total" role="status">3</.test(corner) && /value="corner" autocomplete="off" checked/.test(corner) &&
      new RegExp(`<link rel="canonical" href="[^"?]*${prefix}/collections/scavolini-poetica/"`).test(corner) && new RegExp(`hreflang="${lang === "el" ? "en" : "el"}"[^>]*href="[^"]*\\?layout=corner"`).test(corner));
    check(`${lang}: a layout it does not know changes nothing`, count((await get(`${path}?layout=round`)).html, /<article class="k-card"[^>]* hidden>/g) === 0);
    check(`${lang}: a later page past the end and the first page's second address are Not found`,
      (await get(`${path}page/2/`)).status === 404 && (await get(`${path}page/1/`)).status === 404);
  }

  // ------------------------------------------------------------------------------------------ never by the maker's number
  const places = ["/", "/moodboards/", "/search/?q=poetica", "/brands/scavolini/", "/categories/kitchens/", "/collections/scavolini-poetica/", "/collections/", "/spaces/kitchen/",
    ...MATRIX.map(([id]) => `/products/scavolini-poetica-${id}/`)].flatMap((path) => [path, `/en${path}`]);
  places.push(...["el", "en"].flatMap((lang) => [`/wp-json/afd/v1/search?lang=${lang}&q=poetica&limit=20`, `/wp-json/afd/v1/moodboards/scavolini-poetica?lang=${lang}`]));
  const numbered = [];
  for (const path of places) {
    const found = decode((await get(path)).html).match(NUMBERED);
    if (found) numbered.push(`${path}: ${found[0]}`);
  }
  check(`no page, search answer or board of ${places.length} names a kitchen by the maker's number or a finish by its code`, numbered.length === 0, numbered.join("; "));
  const search = await (await fetch(`${base}/wp-json/afd/v1/search?lang=el&q=poetica&kind=product&limit=20`)).json();
  check("the search tells the nine apart by layout and finishes",
    search.entries.length === 9 && search.entries.every((entry) => entry.name === "Poetica") && MATRIX.every(([id, plan, pair]) => search.entries.some((entry) => entry.href === `/products/scavolini-poetica-${id}` && entry.meta === `Scavolini · ${LAYOUTS.el[plan]} · ${pair}`)),
    JSON.stringify(search.entries?.slice(0, 2)));
  const one = await (await fetch(`${base}/wp-json/afd/v1/search?lang=el&q=${encodeURIComponent("poetica dust")}&kind=product`)).json();
  check("a finish finds its kitchen", one.entries.length >= 1 && one.entries[0].href === "/products/scavolini-poetica-3-1", JSON.stringify(one.entries));
  const titles = wp(["post", "list", "--post_type=afd_product", "--s=Poetica", "--field=post_title", "--posts_per_page=60"]).out;
  check("WordPress's own titles carry no number", !NUMBERED.test(titles) && titles.includes("Poetica · Corner · Dust · Pietra Avorio Abitum"), titles.slice(0, 200));

  // ------------------------------------------------------------------------------------------ the saved list and a request
  const kept = await (await fetch(`${base}/wp-json/afd/v1/kitchens?lang=en&ids=scavolini-poetica-6,scavolini-poetica-3-1,nope,fantini-nostromo-5002t904w,../x`)).json();
  check("the saved list is told a kitchen by its id, in the page's language, and nothing of anything else",
    JSON.stringify(Object.keys(kept).sort()) === '["scavolini-poetica-3-1","scavolini-poetica-6"]' && kept["scavolini-poetica-6"].name === "Poetica" && kept["scavolini-poetica-6"].sel === "Island · Steel Stopsol · Fusion White", JSON.stringify(kept));
  const resolve = (path) => {
    const run = wp(["eval", `echo wp_json_encode( afoideli_enquiry_resolve( ${JSON.stringify(path)} ) );`]);
    try {
      return JSON.parse(run.out.trim().split("\n").pop());
    } catch {
      return { error: run.out.slice(-300) };
    }
  };
  check("the band names the model", resolve("/collections/scavolini-poetica")?.label === "Scavolini Poetica");
  const names = MATRIX.map(([id]) => resolve(`/en/products/scavolini-poetica-${id}`));
  check("and each of the nine by its layout and finishes, its own address kept",
    names.every((found, i) => found?.label === `Scavolini Poetica · ${LAYOUTS.el[MATRIX[i][1]]} · ${MATRIX[i][2]}` && found.key === `/products/scavolini-poetica-${MATRIX[i][0]}`), JSON.stringify(names[0]));
  check("a file's old address and a board's finish still name what they named; a stray key names nothing",
    /^Scavolini Poetica · .+ \(PDF\)$/.test(resolve("/en/collections/scavolini-poetica?doc=download-the-complete-colour-chart")?.label ?? "") &&
    resolve("/products/scavolini-poetica-1?fin=space-black-scav-1031-door")?.label === "Scavolini Poetica · Με νησίδα · Pecan Ash · Space Black · Space Black" &&
    resolve("/collections/scavolini-poetica?doc=nope") === null && resolve("/collections/scavolini-poetica?layout=corner") === null && resolve("/products/scavolini-poetica-1?cod=1") === null);

  // ------------------------------------------------------------------------------------------ a record that holds little
  const first = read("products/scavolini-poetica-3.json");
  const sparse = { ...pilot, id: "zz-test-kitchen-sparse", slug: "zz-test-kitchen-sparse", name: "ZZ Kitchen", sources: pilot.sources.slice(0, 1), colours: [], keyFacts: [], downloads: [], unknown: [] };
  for (const key of ["doorDetails", "moduleExamples", "editorial", "kitchen"]) delete sparse[key];
  sparse.media = { card: { ...pilot.media.card, src: null, rights: "pending" } };
  delete sparse.media.card.rightsSource;
  const lone = { ...first, id: "zz-test-kitchen-sparse-1", slug: "zz-test-kitchen-sparse-1", name: "ZZ Kitchen 1", collection: "zz-test-kitchen-sparse", keyFacts: [], sources: first.sources.slice(0, 1), unknown: [] };
  for (const key of ["doors", "features", "kitchen"]) delete lone[key];
  lone.media = { card: { ...first.media.card, src: null, rights: "pending" } };
  delete lone.media.card.rightsSource;
  // And a model longer than a page: 26 variations, five of them in a corner, the last on the second page.
  const long = { ...sparse, id: "zz-test-kitchen-long", slug: "zz-test-kitchen-long", name: "ZZ Long" };
  const many = Array.from({ length: 26 }, (_, i) => ({
    ...lone, id: `zz-test-kitchen-long-${i + 1}`, slug: `zz-test-kitchen-long-${i + 1}`, name: `ZZ Long ${i + 1}`, collection: long.id,
    type: i % 6 === 1 ? { el: "Γωνιακή σύνθεση", en: "Corner composition" } : { el: "Γραμμική σύνθεση", en: "Linear composition" },
  }));
  write(`collections/${sparse.id}.json`, sparse);
  write(`products/${lone.id}.json`, lone);
  write(`collections/${long.id}.json`, long);
  for (const record of many) write(`products/${record.id}.json`, record);
  check("the import with two more kitchen collections succeeds", importAll().ok);
  for (const prefix of ["", "/en"]) {
    const thin = await get(`${prefix}/collections/${sparse.id}/`);
    const html = decode(thin.html);
    check(`${prefix || "/el"}: the sparse record: its name, the maker's summary, one variation in the pending frame, and no filter, credit, materials or jump`,
      thin.status === 200 && /<h1>ZZ Kitchen<\/h1>/.test(html) && html.includes(sparse.summary[prefix ? "en" : "el"]) && count(html, /<article class="k-card"/g) === 1 && /class="k-photo"><span class="ad-media--empty k-empty">/.test(html) &&
      !/name="layout"|class="k-meta"|id="materials"|href="#materials"/.test(html) && !/ZZ Kitchen 1/.test(html) && /id="enquiry"/.test(html), String(thin.status));
    const at = `${prefix}/collections/${long.id}/`;
    const pages = [await get(at), await get(`${at}page/2/`)];
    const held = pages.map((page) => [...page.html.matchAll(/<article class="k-card" id="([^"]*)"/g)].map((match) => match[1]));
    check(`${prefix || "/el"}: a longer model is 24 and 2, each once, joined by plain links`,
      held[0].length === 24 && held[1].length === 2 && new Set(held.flat()).size === 26 && pages[0].html.includes(`${at}page/2/"`) && pages[1].html.includes('rel="prev"') && (await get(`${at}page/3/`)).status === 404);
    const corner = await get(`${at}?layout=corner`);
    check(`${prefix || "/el"}: its filter asks the server for every one of the five, wherever it stands`,
      count(corner.html, /<article class="k-card"/g) === 5 && /class="k-total" role="status">5</.test(corner.html) && /data-goes/.test(corner.html) && (await get(`${at}page/2/?layout=corner`)).status === 404);
  }
  for (const record of [sparse, long]) unlinkSync(join(dir, `collections/${record.id}.json`));
  for (const record of [lone, ...many]) unlinkSync(join(dir, `products/${record.id}.json`));
  importAll();
  wp(["afd", "retire", `--dir=${dir}`, "--max=40"]);
  check("after their retirement the test records have no page", (await get(`/collections/${sparse.id}/`)).status !== 200 && (await get(`/collections/${long.id}/`)).status !== 200);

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
