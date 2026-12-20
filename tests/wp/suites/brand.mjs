// The brand profiles (docs/design/pages/BRAND.md, docs/locks/brand.md): /brands/<slug>/ and /en/brands/<slug>/ from the
// listing tables. For every brand record, in both languages: one h1, the introduction, the canonical and the other
// language, the structured data (a Brand, the ItemList of the page's collections, the trail; nothing sold), and every
// one of its collections reached by plain links without script, page after page, none twice, none of another brand.
// A card carries no save. A maker of several categories offers them; one with a single collection opens on it; one
// with no published collection still has its page; two same-named ranges stay on their own brand's page. The route
// filters by category over every collection. The page reads no record and stays inside the `brand` budgets.
import { readdirSync, readFileSync } from "node:fs";

export default async function brand({ check, wp, importAll, read, write, get, api, dir, join, unlinkSync, lastMetric, gzipSync, ROOT }) {
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.brand;
  const text = (value, lang) => String((value && typeof value === "object" ? value[lang] ?? value.el : value) ?? "");
  const decode = (s) => s.replace(/&#0?39;/g, "'").replace(/&amp;/g, "&").replace(/&quot;/g, '"');
  const brands = () => readdirSync(join(dir, "brands")).filter((f) => f.endsWith(".json")).map((f) => read(`brands/${f}`)).filter((r) => !String(r.name).includes("[PLACEHOLDER]"));
  const collections = readdirSync(join(dir, "collections")).filter((f) => f.endsWith(".json")).map((f) => read(`collections/${f}`));
  const ld = (html) => [...html.matchAll(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/g)].flatMap((m) => { const d = JSON.parse(m[1]); return d["@graph"] ?? [d]; });
  const cards = (html) => [...html.matchAll(/<li data-kind="([^"]*)" data-look="[^"]*" data-collection="([^"]+)"/g)].map((m) => ({ kind: m[1], id: m[2] }));
  const crawl = async (path) => {
    const found = [];
    const seen = new Set();
    let url = path;
    while (url && !seen.has(url)) {
      seen.add(url);
      const page = await get(url);
      if (page.status !== 200) return { found, broken: `${url}: ${page.status}` };
      found.push(...cards(page.html).map((c) => c.id));
      const next = page.html.match(/<div class="maker-next">\s*<a class="type-body" href="([^"]+)" rel="next"/);
      url = next ? new URL(next[1]).pathname : null;
    }
    return { found, broken: null };
  };

  check("wp afd listing status: the brand profiles are current", wp(["afd", "listing", "status"]).ok);

  const wrong = [];
  for (const record of brands()) {
    const own = collections.filter((c) => c.brand === record.id).map((c) => c.id).sort();
    for (const lang of ["el", "en"]) {
      const prefix = lang === "en" ? "/en" : "";
      const path = `${prefix}/brands/${record.slug}/`;
      const page = await get(path);
      const h1 = page.html.match(/<h1 class="type-h1">([^<]+)<\/h1>/g) ?? [];
      const canonical = page.html.match(/<link rel="canonical" href="([^"]+)"/)?.[1];
      const graph = page.status === 200 ? ld(page.html) : [];
      const about = graph.find((node) => node["@type"] === "CollectionPage")?.about;
      const crawled = own.length > 1 ? await crawl(path) : { found: own, broken: null };
      const problems = [];
      if (page.status !== 200 || h1.length !== 1 || decode(h1[0]).indexOf(text(record.name, lang)) < 0) problems.push("h1");
      if (text(record.summary, lang) && !decode(page.html).includes(text(record.summary, lang))) problems.push("summary");
      if (!canonical || new URL(canonical).pathname !== path || !/hreflang="el"/.test(page.html) || !/hreflang="en"/.test(page.html)) problems.push("head");
      if (about?.["@type"] !== "Brand" || /"(Offer|AggregateRating|Review|price|availability)"/.test(JSON.stringify(graph))) problems.push("ld");
      if (crawled.broken || JSON.stringify([...crawled.found].sort()) !== JSON.stringify(own)) problems.push(`collections ${crawled.broken ?? ""}`);
      if (/SaveToggle|ad-save|data-save/.test(page.html.match(/<ul class="maker-range"[\s\S]*?<\/ul>/)?.[0] ?? "")) problems.push("save");
      if (problems.length) wrong.push(`${path}: ${problems.join(", ")}`);
    }
  }
  check(`every brand's page, in both languages: one h1, its introduction, its head, its collections by plain links, no save (${brands().length} brands)`, wrong.length === 0, wrong.slice(0, 6).join(" | "));

  // A maker of several categories.
  const cielo = await get("/brands/ceramica-cielo/");
  check("a maker of several categories offers them, each a choice of the listing", /role="radiogroup" aria-label="Κατηγορίες"/.test(cielo.html) && /value="sanitary" data-choice="\d+"/.test(cielo.html) && /value="furniture" data-choice="\d+"/.test(cielo.html));
  const furniture = cielo.html.match(/value="furniture" data-choice="(\d+)"/)?.[1];
  const answer = await api("brand", { lang: "el", sub: "ceramica-cielo", views: "collection", category: furniture });
  const furnitureIds = collections.filter((c) => c.brand === "ceramica-cielo" && c.category === "furniture").map((c) => c.id).sort();
  check(`the route filters a maker's collections by category (${furnitureIds.length} furniture)`, answer.totals?.collection === furnitureIds.length && JSON.stringify(cards(answer.views.collection.html).map((c) => c.id).sort()) === JSON.stringify(furnitureIds));
  const sensi = await api("brand", { lang: "en", sub: "florim", views: "collection", q: "SENSI" });
  check("the route searches all of a maker's collections, not only the first batch", sensi.totals?.collection >= 3 && cards(sensi.views.collection.html).every((c) => c.id.startsWith("florim-")));

  // A brand with one collection.
  const single = brands().find((r) => collections.filter((c) => c.brand === r.id).length === 1);
  const one = collections.find((c) => c.brand === single.id);
  const singlePage = await get(`/brands/${single.slug}/`);
  check(`a brand with one collection opens on it and does not repeat it (${single.id})`, singlePage.html.includes(`data-collection="${one.id}"`) && !singlePage.html.includes('id="collections"'));

  // Two same-named ranges under different brands.
  const names = new Map();
  for (const c of collections) names.set(text(c.name, "el"), [...(names.get(text(c.name, "el")) ?? []), c]);
  const twin = [...names.values()].find((list) => new Set(list.map((c) => c.brand)).size > 1);
  if (twin) {
    const pages = await Promise.all(twin.map(async (c) => ({ c, html: (await get(`/brands/${read(`brands/${c.brand}.json`).slug}/`)).html })));
    check(`two same-named ranges stay on their own brand's page («${text(twin[0].name, "el")}»)`, pages.every(({ c, html }) => (cards(html).some((x) => x.id === c.id) || html.includes(`/brands/${c.brand}/page/2/`)) && twin.filter((o) => o.brand !== c.brand).every((o) => !html.includes(`data-collection="${o.id}"`))));
  }

  // The budgets.
  for (const path of ["/brands/florim/", "/en/brands/ceramica-cielo/"]) {
    const page = await get(path);
    const metric = lastMetric(path);
    check(`${path}: no record read, bounded queries, the first HTML inside its budget`, metric !== null && metric.record_queries <= budgets.record_queries && metric.queries <= budgets.queries && page.html.length <= budgets.html_bytes && gzipSync(page.html).length <= budgets.html_gzip_bytes, `${JSON.stringify(metric)} ${page.html.length}`);
  }
  check("a later page past the end, and a first page under a second address, are Not found", (await get("/brands/florim/page/40/")).status === 404 && (await get("/brands/florim/page/1/")).status === 404);

  // A brand with no published collection still has its page, and goes with its retirement.
  write("brands/zz-test-bare.json", { ...read("brands/fima.json"), id: "zz-test-bare", slug: "zz-test-bare", name: "ZZ Test Bare" });
  check("the import with a brand of no collection succeeds", importAll().ok);
  const bare = await get("/en/brands/zz-test-bare/");
  check("a brand with no published collection has its page, its name and no range", bare.status === 200 && /<h1 class="type-h1">ZZ Test Bare<\/h1>/.test(bare.html) && !bare.html.includes('id="collections"'));
  unlinkSync(join(dir, "brands/zz-test-bare.json"));
  importAll();
  wp(["afd", "retire", `--dir=${dir}`]);
  check("after its retirement it has no page", (await get("/brands/zz-test-bare/")).status !== 200);
  check("wp afd verify passes after the brand profiles' workflow", wp(["afd", "verify", `--dir=${dir}`]).ok);
}
