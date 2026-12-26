// The site search from the records (D-116): the search table holds every brand, collection and product the import
// published, in both languages, and no showroom (D-118); the route answers any query, bounded; the results page works with script off, every result reached by its
// plain links; a new record is found after the import that adds it and gone after the retirement that removes it; the
// owner's synonyms are read from content/site/synonyms.json at the import.
import { readdirSync, readFileSync } from "node:fs";

const KINDS = { brand: "brands", collection: "collections", product: "products" };
const BATCH = 24;

export default async function search({ check, wp, importAll, read, write, get, dir, join, unlinkSync, lastMetric, gzipSync, ROOT }) {
  check("wp afd verify passes before the search's workflow", wp(["afd", "verify", `--dir=${dir}`]).ok);
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.search;
  const route = async (query) => {
    const params = new URLSearchParams(query);
    const response = await get(`/wp-json/afd/v1/search?${params}`);
    return response.status === 200 ? JSON.parse(response.html) : { status: response.status };
  };
  const text = (value, lang) => String((value && typeof value === "object" ? value[lang] ?? value.el : value) ?? "");

  check("wp afd search status: current", wp(["afd", "search", "status"]).ok);

  // ---------------------------------------------------------------------------------- every record, by its name
  const jobs = [];
  for (const [kind, folder] of Object.entries(KINDS)) {
    for (const file of readdirSync(join(dir, folder)).filter((f) => f.endsWith(".json"))) {
      const record = read(`${folder}/${file}`);
      // A tile product is no result: its name finds its collection (D-211), so the job asks for the collection.
      const set = kind === "product" && record.collection ? read(`collections/${record.collection}.json`) : null;
      if (set && (record.category ?? set.category) === "tiles") {
        for (const lang of ["el", "en"]) jobs.push({ kind: "collection", lang, name: text(record.name, lang), href: `${lang === "en" ? "/en" : ""}/collections/${set.slug}` });
        continue;
      }
      // A kitchen is found by its public name, the model and its two finishes: the maker's number is not one (D-230).
      const name = record.kitchen?.palette ? { el: `${set.name} ${record.kitchen.palette.join(" ")}`, en: `${set.name} ${record.kitchen.palette.join(" ")}` } : record.name;
      for (const lang of ["el", "en"]) jobs.push({ kind, lang, name: text(name, lang), href: `${lang === "en" ? "/en" : ""}/${folder}/${record.slug}` });
    }
  }
  const missing = [];
  let requests = 0;
  const findOne = async (job) => {
    for (let offset = 0; ; offset += 48) {
      const answer = await route({ lang: job.lang, q: job.name, kind: job.kind, offset, limit: 48 });
      requests++;
      if ((answer.entries ?? []).some((entry) => entry.href.split("?")[0] === job.href)) return;
      if (!answer.totals || offset + 48 >= answer.totals[job.kind]) return missing.push(job);
    }
  };
  const queue = [...jobs];
  await Promise.all(Array.from({ length: 4 }, async () => { while (queue.length) await findOne(queue.shift()); }));
  check(`every brand, collection and product of content/ is found by its name, a tile product through its collection, in both languages (${jobs.length} in ${requests} requests)`, missing.length === 0, JSON.stringify(missing.slice(0, 5)));

  // A tile's or a decor's code, and a decor's name, open the collection on that choice; a special piece is not searched for (D-221).
  const lands = async (q) => (await route({ lang: "el", q, kind: "collection" })).entries?.find((entry) => entry.href.startsWith("/collections/florim-sensiterre"))?.href ?? null;
  const pilot = read("collections/florim-sensiterre.json");
  const spina = read("products/florim-sensiterre-spina.json");
  const spinaCodes = Object.values(spina.formats[0].codes);
  check("a tile's code opens its article, a decor's code its own, a decor's name its first; the collection's name the page",
    (await lands("781549")) === "/collections/florim-sensiterre?cod=781549" && (await lands(spinaCodes[1])) === `/collections/florim-sensiterre?cod=${spinaCodes[1]}` &&
    (await lands("sensiterre spina")) === `/collections/florim-sensiterre?cod=${spinaCodes[0]}` && (await lands("sensiterre")) === "/collections/florim-sensiterre");
  if (pilot.pieces) check("a special piece's code finds nothing", (await lands(pilot.pieces[0].articles[0].code)) === null);

  // ------------------------------------------------------------------------------------ no showroom (D-118)
  const showrooms = readdirSync(join(dir, "showrooms")).filter((f) => f.endsWith(".json")).map((f) => read(`showrooms/${f}`));
  const roomHits = [];
  for (const room of showrooms) {
    for (const lang of ["el", "en"]) {
      for (const query of new Set([text(room.name, "el"), text(room.name, "en"), ...(room.address?.[lang] ?? [])])) {
        for (const kind of ["", "showroom"]) {
          const answer = await route({ lang, q: query, kind, limit: 48 });
          if ("showroom" in (answer.totals ?? {}) || (answer.entries ?? []).some((entry) => entry.kind === "showroom" || entry.href.includes("/showrooms/"))) roomHits.push({ lang, query, kind });
        }
        const html = (await get(`${lang === "en" ? "/en" : ""}/search/?q=${encodeURIComponent(query)}&kind=showroom`)).html;
        if (html.includes('id="search-showrooms"') || /<h3 class="ad-card__name"><a href="[^"]*\/showrooms\//.test(html)) roomHits.push({ lang, query, page: true });
      }
    }
  }
  check(`no showroom is found by its name or its address, by the route or on the results page (${showrooms.length} showrooms)`, showrooms.length > 0 && roomHits.length === 0, JSON.stringify(roomHits.slice(0, 5)));

  // ---------------------------------------------------------------------------------------- the route, bounded
  const wide = await route({ lang: "el", q: "a", limit: 1000 });
  check("the route gives at most 48 results however many are asked", (wide.entries ?? []).length === 48 && wide.total > 48, `${wide.entries?.length} of ${wide.total}`);
  const picks = await route({ lang: "el", q: "nostromo" });
  // The count is every kind's count: a brand is found by its name and by its line, its summary (D-116, D-150), so
  // «nostromo» also finds Fantini, whose introduction names Nostromo since #78.
  const counted = Object.values(picks.totals ?? {}).reduce((sum, n) => sum + n, 0);
  check("the route gives the first eight and the count by default", picks.entries?.length === 8 && picks.total === counted && picks.totals.collection > 0 && picks.totals.product > 0, JSON.stringify(picks.totals));
  const metric = lastMetric("/wp-json/afd/v1/search?lang=el&q=nostromo");
  check("the route reads no record and a bounded number of queries", metric !== null && metric.record_queries === 0 && metric.queries <= budgets.queries, JSON.stringify(metric));
  const typo = await route({ lang: "el", q: "ΝΟΣΤΡΟΜΟ" });
  const layout = await route({ lang: "el", q: "nostromo" });
  check("a query typed in capitals with Greek look-alikes, or on the other layout, finds the same", typo.total === layout.total && layout.total > 0, `${typo.total} ${layout.total}`);

  // ------------------------------------------------------------------------- the results page, with script off
  const page = await get("/search/?q=nostromo");
  const cards = (html) => [...html.matchAll(/<h3 class="ad-card__name"><a href="([^"]+)"/g)].map((m) => new URL(m[1]).pathname);
  check(
    "the results page prints its results in the first HTML, the query in the field and the count in the kicker",
    page.status === 200 && page.html.includes(`<p class="kicker">${picks.total} αποτελέσματα για «nostromo»</p><h1>`) && /id="search-page-query"[^>]*value="nostromo"/.test(page.html) && cards(page.html).length === Math.min(BATCH, picks.totals.product) + picks.totals.collection,
    `${page.status} ${cards(page.html).length}`,
  );
  const results = [...page.html.matchAll(/<article class="ad-card ad-card--(model|collection)">([\s\S]*?)<\/article>/g)];
  const saves = JSON.parse(page.html.match(/id="afoideli-islands">([\s\S]*?)<\/script>/)?.[1] ?? "{}").SaveToggle ?? [];
  check("search keeps saves on products only, in card order",
    results.length === cards(page.html).length && saves.length === results.filter(m => m[1] === "model").length &&
    results.every(([, kind, card]) => {
      const index = card.match(/data-afd="SaveToggle" data-afd-i="(\d+)"/)?.[1];
      if (kind === "collection") return index === undefined;
      const item = saves[index]?.item;
      return item?.kind === "model" && card.includes(item.href);
    }));
  check("the results page asks search engines not to index it", /<meta name=['"]robots['"] content=['"]noindex/.test(page.html));
  check("the results page is within the search budgets", Buffer.byteLength(page.html) <= budgets.html_bytes && gzipSync(page.html).length <= budgets.html_gzip_bytes, `${Buffer.byteLength(page.html)} B`);
  const pageMetric = lastMetric("/search/?q=nostromo");
  check("the results page reads no record", pageMetric !== null && pageMetric.record_queries === 0 && pageMetric.queries <= budgets.queries, JSON.stringify(pageMetric));
  for (const [lang, query] of [["el", "βρύσες"], ["en", "tile"]]) {
    const prefix = lang === "en" ? "/en" : "";
    const totals = (await route({ lang, q: query })).totals;
    let html = (await get(`${prefix}/search/?q=${encodeURIComponent(query)}`)).html;
    const seen = { collection: new Set(), product: new Set() };
    let count = { collection: 0, product: 0 };
    for (const kind of ["collection", "product"]) {
      let current = html;
      for (let pages = 0; pages < 100; pages++) {
        const at = current.indexOf(`id="search-${kind}s"`);
        const end = at < 0 ? -1 : current.indexOf("</section>", at);
        for (const path of at < 0 ? [] : cards(current.slice(at, end))) {
          seen[kind].add(path);
          count[kind]++;
        }
        const next = current.match(new RegExp(`href="([^"]*kind=${kind}(?:&#038;|&amp;|&)pg=\\d+)"`));
        if (!next) break;
        current = (await get(new URL(next[1].replace(/&#038;|&amp;/g, "&")).pathname + new URL(next[1].replace(/&#038;|&amp;/g, "&")).search)).html;
      }
    }
    check(
      `"${query}" (${lang}): every result reached by plain links, each once`,
      seen.collection.size === totals.collection && count.collection === totals.collection && seen.product.size === totals.product && count.product === totals.product,
      JSON.stringify({ totals, found: { collection: count.collection, product: count.product } }),
    );
  }
  const none = await get("/search/?q=zzzqqxx");
  check("a query that finds nothing says so", /Κανένα αποτέλεσμα για «zzzqqxx»/.test(none.html));

  // ---------------------------------------------------------------------------------- a new record, then gone
  const model = read("products/fantini-nostromo-24028436.json");
  write("products/zz-test-search-zqxv9001.json", { ...model, id: "zz-test-search-zqxv9001", slug: "zz-test-search-zqxv9001", name: "ZQXV9001" });
  const added = importAll();
  check("an import of a new product builds the search again", added.ok && /Search: build \d+ published/.test(added.out), added.out.slice(-300));
  const fresh = [await route({ lang: "el", q: "zqxv9001" }), await route({ lang: "en", q: "zqxv9001" })];
  check("the new product is found at once, in both languages", fresh[0].total === 1 && fresh[0].entries[0].href === "/products/zz-test-search-zqxv9001" && fresh[1].total === 1, JSON.stringify(fresh));
  const again = importAll();
  check("an import that changes nothing leaves the search as it was", again.ok && /Search: unchanged/.test(again.out), again.out.slice(-300));
  unlinkSync(join(dir, "products/zz-test-search-zqxv9001.json"));
  const retired = wp(["afd", "retire", `--dir=${dir}`]);
  check("its retirement builds the search again", retired.ok && /Search: build \d+ published/.test(retired.out), retired.out.slice(-300));
  check("the retired product is found no more", (await route({ lang: "el", q: "zqxv9001" })).total === 0);

  // ------------------------------------------------------------------------------------- the owner's synonyms
  const synonyms = read("site/synonyms.json");
  write("site/synonyms.json", { ...synonyms, el: [...synonyms.el, ["σκαφος", "nostromo"]] });
  const withGroup = importAll();
  const viaGroup = await route({ lang: "el", q: "σκάφη" });
  check("a synonym added to content/site/synonyms.json finds after the import", withGroup.ok && viaGroup.total === layout.total, `${viaGroup.total}`);
  write("site/synonyms.json", synonyms);
  importAll();
  check("and finds nothing once taken out", (await route({ lang: "el", q: "σκάφη" })).total === 0);
  check("wp afd verify passes after the search's workflow", wp(["afd", "verify", `--dir=${dir}`]).ok);
}
