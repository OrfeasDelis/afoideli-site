// The taps category on a real WordPress (docs/locks/tap-category.md, part 4): its workflow, its regression cases, its
// sequences, its budgets (tests/wp/run.mjs runs it after 00-engine.mjs, which has imported the copy of content/).
// Its test records begin "zz-test-tapmaker" and their addresses are in 00-engine.mjs's TEST_ADDRESSES.
import { readdirSync } from "node:fs";

// The cards of a list of a taps page, by the slug of their link: the taps cards carry no data-id (the approved markup).
const cards = (html, panel) => {
  const section = html.match(new RegExp(`<section id="${panel}"[\\s\\S]*?</section>`));
  return section ? [...section[0].matchAll(/<article[\s\S]*?<h3 class="ad-card__name"><a href="[^"]*\/(?:collections|products)\/([^"/]+)\/?"/g)].map((match) => match[1]) : [];
};
const choices = (html, name) => Object.fromEntries([...html.matchAll(new RegExp(`name="${name}" value="(\\d+)"><span>([^<]*)<`, "g"))].map((match) => [match[2], match[1]]));
const uses = (html) => Object.fromEntries([...html.matchAll(/data-use="([^"]+)" data-choice="(\d+)"/g)].map((match) => [match[1], match[2]]));

export default async function tapCategory({ check, wp, importAll, read, write, get, api, tabCounts, lastMetric, manifest, budgets, gzipSync, join, unlinkSync, dir }) {
  const before = manifest("taps");
  const home = await get("/categories/taps/");
  check("the taps page counts every tap collection and product", JSON.stringify(tabCounts(home.html)) === JSON.stringify([before.collection.length, before.product.length]), `${tabCounts(home.html)} vs ${before.collection.length},${before.product.length}`);

  // Every list of a page, by its plain links, without script.
  const crawl = async (path, panel) => {
    const found = [];
    const seen = new Set();
    let url = path;
    while (url && !seen.has(url)) {
      seen.add(url);
      const page = await get(url);
      if (page.status !== 200) return { found, pages: seen.size, broken: `${url}: ${page.status}` };
      const named = /\/products\/page\//.test(url) ? "products" : /\/page\//.test(url) ? "collections" : null;
      if (!named || named === panel) found.push(...cards(page.html, panel));
      const section = page.html.match(new RegExp(`<section id="${panel}"[\\s\\S]*?</section>`));
      const next = section && section[0].match(/<div class="tcat-bottom"[^>]*>\s*<a class="ad-btn"(?: id="more")? href="([^"]+)"/);
      url = next ? new URL(next[1].replace(/&amp;/g, "&")).pathname : null;
    }
    return { found, pages: seen.size, broken: null };
  };

  // ------------------------------------------------------- a new maker, collection, product and a standalone product
  write("brands/zz-test-tapmaker.json", { ...read("brands/fima.json"), id: "zz-test-tapmaker", slug: "zz-test-tapmaker", name: "ZZ Test Tapmaker" });
  write("collections/zz-test-tapmaker-onda.json", { ...read("collections/fima-snap.json"), id: "zz-test-tapmaker-onda", slug: "zz-test-tapmaker-onda", name: "Onda Prova", brand: "zz-test-tapmaker" });
  const source = readdirSync(join(dir, "products")).find((file) => file.startsWith("fima-snap-"));
  const product = read(`products/${source}`);
  const coded = (record, code) => ({ ...record, keyFacts: [...(record.keyFacts || []).filter((fact) => fact.label?.en !== "Code"), { label: { el: "Κωδικός", en: "Code" }, value: code }] });
  write("products/zz-test-tapmaker-onda-uno.json", coded({ ...product, id: "zz-test-tapmaker-onda-uno", slug: "zz-test-tapmaker-onda-uno", name: "Uno Prova", brand: "zz-test-tapmaker", collection: "zz-test-tapmaker-onda", use: ["basin", "bidet"] }, "ZZT 77/A"));
  const solo = { ...product, id: "zz-test-tapmaker-solo", slug: "zz-test-tapmaker-solo", name: "Solo Prova", brand: "zz-test-tapmaker", category: "taps", use: ["shower"] };
  delete solo.collection;
  write("products/zz-test-tapmaker-solo.json", coded(solo, "ZZT 88"));
  const added = importAll();
  check("the four new records are created and no other record is written again", /Success: 4 created, 0 updated/.test(added.out), added.out.slice(-300));
  check("the import publishes a new taps build by itself", /tap-category: build \d+ published/.test(added.out), added.out.slice(-400));
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const page = await get(`${prefix}/categories/taps/`);
    check(`${lang}: the counts rise by one collection and two products, with no purge by hand`, JSON.stringify(tabCounts(page.html)) === JSON.stringify([before.collection.length + 1, before.product.length + 2]), String(tabCounts(page.html)));
    check(`${lang}: the sentence and the description name the new maker`, /<meta name="description" content="[^"]*ZZ Test Tapmaker/.test(page.html) && /ZZ Test Tapmaker<\/a>|ZZ Test Tapmaker[ .,]/.test(page.html));
    const maker = choices(page.html, "maker")["ZZ Test Tapmaker"];
    check(`${lang}: the maker is a choice of the filter`, Boolean(maker));
    const byMaker = await api("tap-category", { lang, views: "collection,product", maker });
    check(`${lang}: the maker gives its collection and its two products`, byMaker.totals?.collection === 1 && byMaker.totals?.product === 2, JSON.stringify(byMaker.totals));
    const sets = await api("tap-category", { lang, group: "set" });
    const set = sets.group?.choices.find((choice) => choice.text === "ZZ Test Tapmaker · Onda Prova");
    check(`${lang}: the collection is a choice of the collection list`, Boolean(set));
    const bySet = await api("tap-category", { lang, views: "collection,product", set: set?.id ?? 0 });
    check(`${lang}: the collection gives its one product`, bySet.totals?.collection === 1 && bySet.totals?.product === 1 && /zz-test-tapmaker-onda-uno/.test(bySet.views.product.html), JSON.stringify(bySet.totals));
    check(`${lang}: a filtered collection only links, its product has a working save index`,
      !/SaveToggle|tcat-saves/.test(bySet.views.collection.html) &&
      /data-afd="SaveToggle" data-afd-i="0"/.test(bySet.views.product.html) &&
      JSON.parse(bySet.views.product.html.match(/class="tcat-saves">([\s\S]*?)<\/script>/)?.[1] ?? "[]")[0]?.item?.id === "zz-test-tapmaker-onda-uno");
    const byCode = await api("tap-category", { lang, views: "collection,product", q: "zzt77a" });
    check(`${lang}: its code is found however it is typed`, byCode.totals?.product === 1 && /ZZT 77\/A/.test(byCode.views.product.html), JSON.stringify(byCode.totals));
    const loose = await api("tap-category", { lang, views: "collection,product", q: "ZZT 88" });
    check(`${lang}: the standalone product is found, and no collection holds it`, loose.totals?.product === 1 && loose.totals?.collection === 0 && /data-set=""/.test(loose.views.product.html), JSON.stringify(loose.totals));
    const both = await api("tap-category", { lang, views: "product", maker, use: [uses(page.html).bidet, uses(page.html).shower] });
    check(`${lang}: two uses take either: bidet or shower gives both of its products`, both.totals?.product === 2, JSON.stringify(both.totals));
    const own = await get(`${prefix}/products/zz-test-tapmaker-solo/`);
    check(`${lang}: the standalone product's own page answers`, own.status === 200 || own.status === 301, String(own.status));
  }

  // ---------------------------------------------------------------------------- a finish and its photograph change
  const changed = read("products/zz-test-tapmaker-onda-uno.json");
  changed.finishes[0].name = { el: "Πράσινο δοκιμής", en: "Verde Prova" };
  changed.finishes[0].note = { el: "ZZT-VERDE", en: "ZZT-VERDE" };
  changed.media.card.src = "/media/zz-test/uno-verde.webp";
  write("products/zz-test-tapmaker-onda-uno.json", changed);
  const third = importAll();
  check("a changed product is the one record updated", /Success: 0 created, 1 updated/.test(third.out), third.out.slice(-300));
  const english = await api("tap-category", { lang: "el", views: "product", q: "verde prova" });
  check("the new finish name is found in its other language too", english.totals?.product === 1, JSON.stringify(english.totals));
  const sigma = await api("tap-category", { lang: "el", views: "product", q: "δοκιμησ" });
  check("a final sigma typed as «σ» is not «ς», as main's script compared", sigma.totals?.product === 0, JSON.stringify(sigma.totals));
  const exact = await api("tap-category", { lang: "el", views: "product", q: "Πράσινο δοκιμής" });
  check("a Greek finish is found as written (its final sigma too)", exact.totals?.product === 1 && /zz-test\/uno-verde\.webp/.test(exact.views.product.html), JSON.stringify(exact.totals));
  for (const lang of ["el", "en"]) {
    const strip = (await get(`${lang === "en" ? "/en" : ""}/categories/taps/`)).html.match(/<div class="tcat-uses[\s\S]*?<\/div>/)?.[0] ?? "";
    check(`${lang}: the uses are words, All first, with no picture (D-212)`, /data-every aria-pressed="true">/.test(strip) && Object.keys(uses(strip)).length > 1 && !/<img/.test(strip));
    const finish = await api("tap-category", { lang, group: "finish" });
    check(`${lang}: Finish offers at most 8 general families, each with its dot (D-211)`, finish.group.total <= 8 && finish.group.choices.every((choice) => /^#[0-9a-f]{6}$/.test(choice.sample)), JSON.stringify(finish.group.choices));
    const black = finish.group.choices.find((choice) => choice.text === (lang === "en" ? "Black" : "Μαύρο"));
    const blacks = await api("tap-category", { lang, views: "product", finish: black.id, limit: 24 });
    const opened = (blacks.views.product.html.match(/<h3[^>]*><a href="[^"]*"/g) || []);
    check(`${lang}: a product of a chosen family opens in a finish of that family`, opened.length > 0 && opened.every((link) => /\?fin=[a-z0-9-]+"/.test(link)), opened.filter((link) => !/fin=/.test(link)).slice(0, 2).join(" "));
    const types = await api("tap-category", { lang, group: "type" });
    check(`${lang}: Type offers at most 9 general kinds`, types.group.total > 1 && types.group.total <= 9, String(types.group.total));
    const type = types.group.choices[0];
    const chosen = await api("tap-category", { lang, views: "product", type: type.id });
    check(`${lang}: a type finds as many products as its count says`, chosen.totals?.product === type.n, `${chosen.totals?.product} vs ${type.n}`);
  }
  const sheet = await get("/products/zz-test-tapmaker-onda-uno/");
  check("the product's own page holds the changed finish's code", sheet.status === 200 && /ZZT-VERDE/.test(sheet.html), String(sheet.status));
  const byNote = await api("tap-category", { lang: "en", views: "product", q: "zzt-verde" });
  check("and the field «Κωδικός ή φινίρισμα» finds it by that code", byNote.totals?.product === 1, JSON.stringify(byNote.totals));

  // ------------------------------------------------------------- every sequence, by plain links, without script
  const now = manifest("taps");
  for (const lang of ["el", "en"]) {
    for (const [panel, kind] of [["collections", "collection"], ["products", "product"]]) {
      const walked = await crawl(`${lang === "en" ? "/en" : ""}/categories/taps/`, panel);
      const unique = new Set(walked.found);
      const missing = now[kind].filter((id) => !unique.has(id));
      check(`${lang} ${panel}: ${walked.pages} page(s) by plain links hold each of ${now[kind].length} records once`, walked.broken === null && unique.size === walked.found.length && missing.length === 0 && unique.size === now[kind].length, `${walked.broken ?? ""} ${walked.found.length} found, ${unique.size} unique, missing ${missing.slice(0, 3)}`);
    }
  }
  check("a page past the end of a list is Not found", (await get("/categories/taps/products/page/999/")).status === 404 && (await get("/categories/taps/page/2/")).status === 404);
  check("the first page has one address", (await get("/categories/taps/page/1/")).status === 404 && (await get("/categories/taps/products/")).status === 404);
  const two = await get("/categories/taps/products/page/2/");
  check("a later page is its own canonical page, with its other language", /<link rel="canonical" href="[^"]*\/categories\/taps\/products\/page\/2\/">/.test(two.html) && /hreflang="en" href="[^"]*\/en\/categories\/taps\/products\/page\/2\/"/.test(two.html));
  check("a later page has its own title", /<title>[^<]*Προϊόντα, σελίδα 2[^<]*<\/title>/.test(two.html));
  check("staging stays out of search engines", /<meta name=['"]robots['"] content=['"][^'"]*noindex/.test(two.html));
  const ld = JSON.parse(home.html.match(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/)[1]);
  const list = ld["@graph"].find((node) => node["@type"] === "CollectionPage").mainEntity;
  check("the structured data lists what the page shows, with the whole list's length", list.itemListElement.length === cards(home.html, "collections").length && list.numberOfItems === before.collection.length && list.itemListElement[0].position === 1, `${list.itemListElement.length} listed, ${list.numberOfItems} stated`);

  // ---------------------------------------------------------------------------------------------------- budgets
  for (const path of ["/categories/taps/", "/en/categories/taps/", "/categories/taps/products/page/3/"]) {
    const page = await get(path);
    const metric = lastMetric(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    check(`${path}: no query reads a whole record, ${metric?.queries} queries in all`, metric !== null && metric.record_queries <= budgets.record_queries && metric.queries <= budgets.queries, JSON.stringify(metric));
    check(`${path}: no collection option is in the first HTML`, !/<option value="[a-z0-9]/.test(page.html) && (page.html.match(/<option /g) || []).length <= 1);
    check(`${path}: at most one batch of each list`, cards(page.html, "collections").length <= budgets.batch && cards(page.html, "products").length <= budgets.batch);
  }

  // ------------------------------------------------------------------------------------------------- retirement
  for (const file of ["products/zz-test-tapmaker-onda-uno.json", "products/zz-test-tapmaker-solo.json"]) unlinkSync(join(dir, file));
  const fifth = importAll();
  check("an import alone retires nothing", /no longer in content/.test(fifth.out) && (await api("tap-category", { lang: "el", views: "product", q: "ZZT 88" })).totals.product === 1);
  const retired = wp(["afd", "retire", `--dir=${dir}`]);
  check("wp afd retire retires the two and builds the listings", retired.ok && /2 record\(s\) retired/.test(retired.out) && /tap-category: build \d+ published/.test(retired.out), retired.out.slice(-400));
  check("the retired products are gone from the lists, the counts and the search", (await api("tap-category", { lang: "en", views: "product", q: "zzt" })).totals.product === 0 && tabCounts((await get("/categories/taps/")).html)[1] === before.product.length);
  check("the collection with no product left still shows, counting none", /zz-test-tapmaker-onda[\s\S]*?<li>0 προϊόντα<\/li>/.test((await get("/categories/taps/")).html));
  check("a retired product's address is redirected", (await get("/products/zz-test-tapmaker-solo/")).status === 301);
  check("wp afd verify passes after the retirement", wp(["afd", "verify", `--dir=${dir}`]).ok);

  // The test's maker and collection leave too: the site ends as it began.
  unlinkSync(join(dir, "collections/zz-test-tapmaker-onda.json"));
  unlinkSync(join(dir, "brands/zz-test-tapmaker.json"));
  importAll();
  wp(["afd", "retire", `--dir=${dir}`]);
  check("with the test's records retired the taps page counts what it counted at the start", JSON.stringify(tabCounts((await get("/categories/taps/")).html)) === JSON.stringify([before.collection.length, before.product.length]));
}
