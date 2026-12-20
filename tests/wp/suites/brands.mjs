// The brand directory (docs/design/pages/BRANDS.md, docs/locks/brands.md): /brands/ and /en/brands/ from the listing
// tables. With script off every brand record is a plain link to its page and the owner's names without a record are
// plain text; one h1; the head's canonical, languages, description and structured data (an ItemList of the linked
// makers, nothing sold); the categories derived from published collections; the listing route answers a name and a
// category over every brand; a later page past the end is Not found; a new brand appears after the import that adds
// it and goes with the retirement that removes it; the page reads no record and stays inside its budgets.
import { readdirSync, readFileSync } from "node:fs";

export default async function brands({ check, wp, importAll, read, write, get, api, dir, join, unlinkSync, lastMetric, gzipSync, ROOT }) {
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.list;
  const records = () => readdirSync(join(dir, "brands")).filter((f) => f.endsWith(".json")).map((f) => read(`brands/${f}`)).filter((r) => !String(r.name).includes("[PLACEHOLDER]"));
  const navigation = read("site/navigation.json");
  const unlinked = (navigation.home?.brands ?? []).filter((name) => !records().some((r) => r.name === name));
  const entries = (html) => [...html.matchAll(/<li data-kinds="([^"]*)">\s*<(a|div) (?:href="([^"]+)" )?class="makers-entry">[\s\S]*?<span class="makers-name type-h3">([^<]+)<\/span>/g)]
    .map((m) => ({ kinds: m[1], link: m[3] ? new URL(m[3]).pathname : null, name: m[4].replace(/&#0?39;/g, "'").replace(/&amp;/g, "&") }));
  const ld = (html) => [...html.matchAll(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/g)].map((m) => JSON.parse(m[1]));

  check("wp afd listing status: the brand directory is current", wp(["afd", "listing", "status"]).ok);

  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const page = await get(`${prefix}/brands/`);
    const found = entries(page.html);
    const linked = found.filter((e) => e.link);
    const all = records();
    check(`${lang}: the directory answers 200 with one h1`, page.status === 200 && (page.html.match(/<h1\b/g) ?? []).length === 1, String(page.status));
    check(
      `${lang}: every brand record is a plain link to its page, once (${all.length})`,
      all.every((r) => linked.filter((e) => e.link === `${prefix}/brands/${r.slug}/`).length === 1) && linked.length === all.length,
      JSON.stringify(linked.map((e) => e.link)),
    );
    check(`${lang}: the owner's names without a record are text, with no link (${unlinked.length})`, unlinked.every((name) => found.some((e) => e.name === name && e.link === null)));
    check(`${lang}: the entries are in alphabetical order`, found.map((e) => e.name).join("|") === [...found.map((e) => e.name)].sort((a, b) => a.localeCompare(b, lang, { sensitivity: "base" })).join("|"));
    check(`${lang}: no total is printed beside the title`, !/<p class="kicker">\d+ brands/.test(page.html));

    // A brand's categories are those of its published collections.
    const fima = read("brands/fima.json");
    check(`${lang}: a maker's categories come from its collections`, found.find((e) => e.link === `${prefix}/brands/${fima.slug}/`)?.kinds === "taps");

    // The head.
    const canonical = page.html.match(/<link rel="canonical" href="([^"]+)"/)?.[1] ?? "";
    check(`${lang}: the canonical is the page itself, with both languages and x-default`, new URL(canonical).pathname === `${prefix}/brands/` && /hreflang="el" href="[^"]*\/brands\/"/.test(page.html) && /hreflang="en" href="[^"]*\/en\/brands\/"/.test(page.html) && /hreflang="x-default"/.test(page.html));
    check(`${lang}: the description is the site's existing sentence`, /<meta name="description" content="[^"]{20,}"/.test(page.html));
    const graph = ld(page.html).flatMap((block) => block["@graph"] ?? [block]);
    const list = graph.find((node) => node["@type"] === "CollectionPage")?.mainEntity;
    check(`${lang}: the structured data lists the linked makers the page shows`, list?.["@type"] === "ItemList" && list.numberOfItems === all.length && list.itemListElement.length === linked.length);
    check(`${lang}: nothing sold in the structured data`, !/"(Offer|AggregateRating|Review|price|availability)"/.test(JSON.stringify(graph)));
    check(`${lang}: the head's trail matches the page's`, graph.some((node) => node["@type"] === "BreadcrumbList" && node.itemListElement.length === 2));

    // The budgets.
    const metric = lastMetric(`${prefix}/brands/`);
    check(`${lang}: the page reads no record and a bounded number of queries`, metric !== null && metric.record_queries === 0 && metric.queries <= budgets.queries, JSON.stringify(metric));
    check(`${lang}: the first HTML is inside its budget`, page.html.length <= budgets.html_bytes && gzipSync(page.html).length <= budgets.html_gzip_bytes, `${page.html.length} ${gzipSync(page.html).length}`);
  }

  check("a later page past the end, and a first page under a second address, are Not found", (await get("/brands/page/2/")).status === 404 && (await get("/brands/page/1/")).status === 404);
  check("a brand's own page is still the pack's", (await get(`/brands/${read("brands/florim.json").slug}/`)).status === 200);

  // The listing route: a name and a category over every brand.
  const byName = await api("brands", { lang: "el", views: "brand", q: "FLÓR" });
  check("the route finds a brand by its name, accents and case set aside", byName.totals?.brand === 1 && /\/brands\/florim\//.test(byName.views.brand.html));
  const choice = (await get("/brands/")).html.match(/value="taps" data-choice="(\d+)"/)?.[1];
  const taps = await api("brands", { lang: "el", views: "brand", category: choice });
  const makers = new Set(readdirSync(join(dir, "collections")).map((f) => read(`collections/${f}`)).filter((r) => r.category === "taps").map((r) => r.brand));
  check(`the route lists the makers of a category (${makers.size} for taps)`, taps.totals?.brand === makers.size, JSON.stringify(taps.totals));

  // A new brand appears after the import that adds it, and goes with the retirement.
  write("brands/zz-test-directory.json", { ...read("brands/fima.json"), id: "zz-test-directory", slug: "zz-test-directory", name: "ZZ Test Directory" });
  check("the import with a new brand succeeds", importAll().ok);
  check("the new brand is listed, linked, with no category", entries((await get("/en/brands/")).html).some((e) => e.name === "ZZ Test Directory" && e.link === "/en/brands/zz-test-directory/" && e.kinds === ""));
  unlinkSync(join(dir, "brands/zz-test-directory.json"));
  importAll();
  wp(["afd", "retire", `--dir=${dir}`]);
  check("after its retirement the new brand is gone", !(await get("/brands/")).html.includes("ZZ Test Directory"));
  check("wp afd verify passes after the brand directory's workflow", wp(["afd", "verify", `--dir=${dir}`]).ok);
}
