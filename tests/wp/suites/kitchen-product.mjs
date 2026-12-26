// The kitchen variation page (docs/locks/kitchen-product.md, D-232), on a real WordPress: the nine kitchens in both
// languages, before any script; that their addresses are answered here and no longer sent to the model's page, while the
// older addresses still are; a record that holds little; and the
// budgets. tests/wp/run.mjs runs it after 00-engine.mjs. It adds one test collection and retires it again.
import { HIGHLIGHTS, LAYOUTS, MATRIX, NUMBERED, materials } from "./kitchen-collection.mjs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const jsonLd = (html) => [...html.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((match) => JSON.parse(match[1]));
const decode = (html) => html.replace(/&#0?38;|&amp;/g, "&").replace(/&#0?39;/g, "'").replace(/&quot;/g, '"').replace(/\u00a0/g, " ");
const between = (html, from, to) => html.slice(html.indexOf(from), html.indexOf(to, html.indexOf(from)));
/** The next to look at: the first other of the same layout, else the first other. */
const ALSO = { 1: "6", 2: "4", 3: "3-1", "3-1": "3", 4: "2", "4-1": "2", 5: "3", 6: "1", 7: "1" };

export default async function kitchenProduct({ ROOT, check, wp, importAll, read, write, get, lastMetric, gzipSync, join, dir, unlinkSync, base }) {
  const { readFileSync } = await import("node:fs");
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.product;
  const go = (path) => fetch(base + path, { redirect: "manual" });

  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const titles = new Set();
    const descriptions = new Set();
    for (const [i, [id, layout, pair]] of MATRIX.entries()) {
      const path = `${prefix}/products/scavolini-poetica-${id}/`;
      const record = read(`products/scavolini-poetica-${id}.json`);
      const direct = await go(path);
      const page = await get(path);
      const html = decode(page.html);
      const label = `Poetica · ${LAYOUTS[lang][layout]} · ${pair}`;
      check(`${path}: answered here, without a redirect; one h1, the maker, the layout and the two finishes`,
        direct.status === 200 && /<main id="main" class="site-main k-page" data-page="variation"/.test(html) && count(html, /<h1\b/g) === 1 && html.includes("<h1>Poetica</h1>") &&
        new RegExp(`class="k-brand k-label" href="[^"]*${prefix}/brands/scavolini/"`).test(html) && new RegExp(`<div class="k-type"><svg[\\s\\S]*?</svg>${LAYOUTS[lang][layout]}</div>\\s*<p>${pair}</p>`).test(html), String(direct.status));
      const near = [...between(html, 'class="k-siblings"', "</div>").matchAll(/href="[^"]*\/products\/scavolini-poetica-([\d-]+)\//g)].map((match) => match[1]);
      check(`${path}: the trail, its place among the nine and its neighbours, around the end`,
        new RegExp(`<nav class="k-trail"[\\s\\S]*?${prefix}/categories/kitchens/"[\\s\\S]*?${prefix}/collections/scavolini-poetica/"[\\s\\S]*?<span aria-current="page">${LAYOUTS[lang][layout]}</span>`).test(html) &&
        html.includes(`<span>${i + 1} / 9</span>`) && near[0] === MATRIX[(i + 8) % 9][0] && near[1] === MATRIX[(i + 1) % 9][0], near.join(" "));
      const scene = between(html, 'class="k-scene"', "</div>");
      const dots = [...scene.matchAll(/style="left:([\d.]+)%;top:([\d.]+)%" aria-label="([^"]*)"/g)];
      const points = record.kitchen.points?.at ?? [];
      check(`${path}: its whole photograph and ${points.length} point(s), where the record places them, by part and material`,
        scene.includes(`/media/scavolini/scavolini-poetica-${id}/room.webp`) && dots.length === points.length && dots.every((dot, n) => Number(dot[1]) === points[n].x && Number(dot[2]) === points[n].y && / · /.test(dot[3])) && count(html, /data-tip="/g) === points.length);
      check(`${path}: the four materials, in order`, JSON.stringify(materials(html)) === JSON.stringify(HIGHLIGHTS[lang]));
      check(`${path}: then ${ALSO[id]}, and the way back to all`, new RegExp(`id="k-next-title"><a href="[^"]*${prefix}/products/scavolini-poetica-${ALSO[id]}/"`).test(html) && html.includes(`${prefix}/collections/scavolini-poetica/#rooms"`));
      check(`${path}: saved and asked for as itself`, page.html.includes(`scavolini-poetica-${id}`) && /data-afd="SaveToggle"/.test(html) && html.includes('name="item" value="{"kind":"page"}"') && html.includes(`name="page" value="${path.slice(0, -1)}"`));
      const nodes = jsonLd(page.html).flatMap((block) => block["@graph"] || [block]);
      check(`${path}: a Product named apart, with its maker and trail, and nothing sold`,
        JSON.stringify(nodes).includes(label) && nodes.some((node) => node["@type"] === "BreadcrumbList") && !/"offers"|"price"|"availability"|"aggregateRating"|"gtin/.test(JSON.stringify(nodes)));
      check(`${path}: canonical and both languages`, new RegExp(`<link rel="canonical" href="[^"?]*${path}"`).test(html) && ["el", "en", "x-default"].every((key) => html.includes(`hreflang="${key}"`)));
      const main = html.slice(html.indexOf("<main"), html.indexOf('id="enquiry"'));
      check(`${path}: no number, code, legend, measure or file`, !NUMBERED.test(html) && !/SCAV|\?doc=|\?cod=|<details|<table|\d+\s?(mm|cm)\b/.test(main));
      titles.add((html.match(/<title>([^<]*)<\/title>/) || [])[1]);
      descriptions.add((html.match(/<meta name="description" content="([^"]*)"/) || [])[1]);
      const metric = lastMetric(path);
      if (i === 0) {
        const size = Buffer.byteLength(page.html);
        const gzip = gzipSync(page.html).length;
        check(`${path}: ${size} B, ${gzip} B gzip, ${metric?.queries} queries, ${metric?.record_queries} that read a record`, size <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
      }
      check(`${path}: within the product budget`, metric !== null && metric.queries <= budgets.queries && metric.record_queries <= budgets.record_queries, JSON.stringify(metric));
    }
    check(`${lang}: nine titles and nine descriptions, no two alike`, titles.size === 9 && descriptions.size === 9, [...titles][3]);
    // The older addresses hold: a kitchen's first address still leads to its place on the model's page, which is there.
    for (const id of ["1", "3-1"]) {
      const old = await go(`${prefix}/kitchens/scavolini-poetica-${id}/`);
      check(`${prefix}/kitchens/scavolini-poetica-${id}/ still leads to its place on the model's page`, old.status === 301 && old.headers.get("location").endsWith(`${prefix}/collections/scavolini-poetica/#scavolini-poetica-${id}`), old.headers.get("location"));
    }
    check(`${prefix || "/"}: a board's finish and a stray query draw the same page, one canonical`,
      new RegExp(`<link rel="canonical" href="[^"?]*${prefix}/products/scavolini-poetica-1/"`).test((await get(`${prefix}/products/scavolini-poetica-1/?fin=space-black-scav-1031-door`)).html));
    check(`${prefix || "/"}: a kitchen that is not there is Not found`, (await get(`${prefix}/products/scavolini-poetica-99/`)).status === 404);
  }

  // ------------------------------------------------------------------------------------------ a variation that holds little
  const pilot = read("collections/scavolini-poetica.json");
  const first = read("products/scavolini-poetica-3.json");
  const sparse = { ...pilot, id: "zz-test-kitchen-sparse", slug: "zz-test-kitchen-sparse", name: "ZZ Kitchen", sources: pilot.sources.slice(0, 1), colours: [], keyFacts: [], downloads: [], unknown: [] };
  for (const key of ["doorDetails", "moduleExamples", "editorial", "kitchen"]) delete sparse[key];
  const lone = { ...first, id: "zz-test-kitchen-sparse-1", slug: "zz-test-kitchen-sparse-1", name: "ZZ Kitchen 1", collection: sparse.id, keyFacts: [], sources: first.sources.slice(0, 1), unknown: [] };
  for (const key of ["doors", "features", "kitchen"]) delete lone[key];
  lone.media = { card: { ...first.media.card, src: null, rights: "pending" } };
  delete lone.media.card.rightsSource;
  // And points that were placed on another photograph.
  const moved = { ...first, id: "zz-test-kitchen-moved", slug: "zz-test-kitchen-moved", name: "ZZ Kitchen 2", collection: sparse.id, order: 2, kitchen: { ...first.kitchen, points: { ...first.kitchen.points, image: pilot.media.card.src } } };
  write(`collections/${sparse.id}.json`, sparse);
  write(`products/${lone.id}.json`, lone);
  check("the import with a sparse kitchen succeeds", importAll().ok);
  const held = await get("/products/zz-test-kitchen-sparse-1/");
  const alone = decode(held.html);
  check("a kitchen alone, without a photograph, finishes or points: the pending frame and no empty part",
    /<h1>ZZ Kitchen<\/h1>/.test(alone) && /class="k-scene"><span class="ad-media--empty/.test(alone) && !/class="k-dot|class="k-inspect |data-expand|class="k-siblings|id="materials"|class="k-next|<dialog class="k k-full/.test(alone) && alone.includes('id="enquiry"') && !alone.includes("ZZ Kitchen 1"),
    `${held.status} ` + (alone.match(/<h1[^]*?<\/h1>|class="k-dot|class="k-inspect |data-expand|class="k-siblings|id="materials"|class="k-next|<dialog class="k k-full|.{60}ZZ Kitchen 1/g) || []).join(" ") + between(alone, 'class="k-scene"', "</div>").slice(0, 200));
  write(`products/${moved.id}.json`, moved);
  importAll();
  const other = decode((await get("/en/products/zz-test-kitchen-moved/")).html);
  check("points placed on another photograph are not shown", other.includes("<h1>ZZ Kitchen</h1>") && !/class="k-dot|class="k-inspect /.test(other) && other.includes("<span>2 / 2</span>"));
  unlinkSync(join(dir, `collections/${sparse.id}.json`));
  for (const record of [lone, moved]) unlinkSync(join(dir, `products/${record.id}.json`));
  importAll();
  wp(["afd", "retire", `--dir=${dir}`]);
  check("after its retirement the test kitchen has no page", (await get("/products/zz-test-kitchen-sparse-1/")).status !== 200);
}
