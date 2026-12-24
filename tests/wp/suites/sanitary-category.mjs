// The sanitary category on a real WordPress (docs/locks/sanitary-category.md, part 4): its workflow, its sequences,
// the empty Bathtubs page, its budgets (tests/wp/run.mjs runs it after 00-engine.mjs, which has imported the copy of
// content/). Its test records begin "zz-test-sani" and are listed in 00-engine.mjs's TEST_ADDRESSES.
export default async function sanitaryCategory({ check, wp, importAll, read, write, get, api, ids, tabCounts, lastMetric, manifest, crawl, budgets, gzipSync, join, unlinkSync, dir }) {
  const family = "sanitary-category";
  const before = manifest("sanitary");
  const home = await get("/categories/sanitary/");
  check("the sanitary page counts every sanitary collection and product", JSON.stringify(tabCounts(home.html)) === JSON.stringify([before.collection.length, before.product.length]), `${tabCounts(home.html)} vs ${before.collection.length},${before.product.length}`);
  const bathsBefore = await get("/categories/sanitary/baths/");
  check("Bathtubs answers, says it holds nothing, links All and is never indexed", bathsBefore.status === 200 && /<section class="empty-range">/.test(bathsBefore.html) && /href="[^"]*\/categories\/sanitary\/"/.test(bathsBefore.html.match(/<section class="empty-range">[\s\S]*?<\/section>/)?.[0] ?? "") && /<meta name=['"]robots['"] content=['"][^'"]*noindex/.test(bathsBefore.html));
  check("Bathtubs has no later page", (await get("/categories/sanitary/baths/page/2/")).status === 404);
  // Rooms first (D-222): an opening photograph drawn in the browser, tabs for the fixtures that hold a product.
  const slides = [...home.html.matchAll(/<a class="slide"[^>]*data-hero="([^"]+)" data-holds="[^"]+" hidden>/g)].map((match) => match[1]);
  check("the page opens on rooms of its collections, one each, none of them loaded by the HTML but in noscript", slides.length > 1 && new Set(slides).size === slides.length && slides.every((id) => before.collection.includes(id)) && !/<a class="slide"[^>]*hidden><img src=/.test(home.html) && /<noscript><a class="slide"/.test(home.html), slides.join(","));
  check("no room is preloaded: which one a visitor sees is not known here", !/<link rel=['"]preload['"][^>]*\/media\//.test(home.html));
  check("one h1, and the header over the photograph", (home.html.match(/<h1\b/g) || []).length === 1 && /header--over/.test(home.html));
  check("a page with no room keeps the paper header", !/header--over/.test(bathsBefore.html) && !/class="feature/.test(bathsBefore.html));
  const tabs = (html) => [...(html.match(/<nav class="looks"[\s\S]*?<\/nav>/)?.[0] ?? "").matchAll(/href="[^"]*\/categories\/sanitary\/([a-z-]*)\/?"/g)].map((match) => match[1]);
  check("Bathtubs has no tab while it holds nothing", JSON.stringify(tabs(home.html)) === JSON.stringify(["", "wc", "bidets", "washbasins"]), tabs(home.html).join(","));
  check("only a product has a plus", !/<article class="card collection-card"(?:(?!<\/article>)[\s\S])*plus-btn/.test(home.html) && /<article class="card product-card(?:(?!<\/article>)[\s\S])*plus-btn/.test(home.html));
  const untouched = await api(family, { lang: "el", sub: "bidets", views: "collection,product", limit: 24 });

  // ---------------------------------------------------------------------------- an unseen maker, collection, product
  const brand = read("brands/ceramica-cielo.json");
  write("brands/zz-test-sani.json", { ...brand, id: "zz-test-sani", slug: "zz-test-sani", name: "ZZ Test Sani" });
  const collection = read("collections/ceramica-cielo-enjoy.json");
  write("collections/zz-test-sani-onda.json", { ...collection, id: "zz-test-sani-onda", slug: "zz-test-sani-onda", name: "Onda Prova", brand: "zz-test-sani" });
  const product = read("products/ceramica-cielo-enjoy-ejvs.json");
  write("products/zz-test-sani-onda-wc.json", { ...product, id: "zz-test-sani-onda-wc", slug: "zz-test-sani-onda-wc", name: "Onda WC", brand: "zz-test-sani", collection: "zz-test-sani-onda", kind: "wc", mounting: ["wall-hung"], subs: ["wc"] });
  const added = importAll();
  check("the three new records are created and no other record is written again", /Success: 3 created, 0 updated/.test(added.out), added.out.slice(-300));
  check("the import publishes a new sanitary build by itself", /sanitary-category: build \d+ published/.test(added.out), added.out.slice(-400));
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const page = await get(`${prefix}/categories/sanitary/`);
    check(`${lang}: the counts rise by one collection and one product, with no purge by hand`, JSON.stringify(tabCounts(page.html)) === JSON.stringify([before.collection.length + 1, before.product.length + 1]), String(tabCounts(page.html)));
    check(`${lang}: the description names the new maker`, /<meta name="description" content="[^"]*ZZ Test Sani/.test(page.html));
    const toilets = await crawl(`${prefix}/categories/sanitary/wc/`, "products");
    check(`${lang}: the WC is on Toilets, by its own subs`, toilets.found.includes("zz-test-sani-onda-wc"));
    const makers = await api(family, { lang, sub: "wc", group: "maker" });
    const maker = makers.group.choices.find((choice) => choice.text === "ZZ Test Sani");
    check(`${lang}: the maker is a choice, with its one product`, maker?.n === 1, JSON.stringify(maker));
    const filtered = await api(family, { lang, sub: "wc", views: "collection,product", maker: maker?.id ?? 0 });
    check(`${lang}: choosing the maker gives its collection, matched through its product, and the product`, filtered.totals?.collection === 1 && filtered.totals?.product === 1 && /data-id="zz-test-sani-onda"/.test(filtered.views.collection.html), JSON.stringify(filtered.totals));
    const types = await api(family, { lang, group: "line" });
    const named = (word) => types.group.choices.find((choice) => choice.text === word)?.id ?? 0;
    const hung = named(lang === "en" ? "Wall-hung WCs" : "Κρεμαστές λεκάνες");
    const floor = named(lang === "en" ? "Floor-standing WCs" : "Επιδαπέδιες λεκάνες");
    check(`${lang}: Type offers at most 12 general kinds, and no kind or mounting filter stands beside it (D-211)`, types.group.total <= 12 && !/data-group="(?:kind|mount)"/.test(page.html), String(types.group.total));
    const both = await api(family, { lang, views: "product", line: `${floor},${hung}`, q: "onda" });
    check(`${lang}: a wall-hung WC is found by floor-standing or wall-hung WCs`, hung > 0 && floor > 0 && both.totals?.product === 1, JSON.stringify(both.totals));
    const notFloor = await api(family, { lang, views: "product", line: floor, q: "onda" });
    check(`${lang}: and not by floor-standing ones`, notFloor.totals?.product === 0, JSON.stringify(notFloor.totals));
    const search = await api(family, { lang, views: "collection,product", q: "onda prova" });
    check(`${lang}: its collection's name finds its product and, through it, the collection`, search.totals?.collection === 1 && search.totals?.product === 1, JSON.stringify(search.totals));
  }
  const still = await api(family, { lang: "el", sub: "bidets", views: "collection,product", limit: 24 });
  check("the cards of an untouched sub-category are byte for byte as before", JSON.stringify(still.views) === JSON.stringify(untouched.views));

  // ------------------------------------------------------------------------------- a finish and a photograph change
  const changed = read("products/zz-test-sani-onda-wc.json");
  changed.finishes = changed.finishes.slice(0, 1);
  changed.finishes[0].name = "Verde Prova";
  changed.finishes[0].swatch = "/media/zz-test/verde-swatch.webp";
  changed.media.card.src = "/media/zz-test/onda-verde.webp";
  write("products/zz-test-sani-onda-wc.json", changed);
  const third = importAll();
  check("a changed product is the one record updated", /Success: 0 created, 1 updated/.test(third.out), third.out.slice(-300));
  const finishes = await api(family, { lang: "en", sub: "wc", group: "finish" });
  const verde = finishes.group.choices.find((choice) => choice.text === "Green");
  check("the new finish is offered by its colour, with a maker's sample (D-211, D-222)", /^\/media\/.+/.test(verde?.sample ?? "") && finishes.group.total <= 13, JSON.stringify(verde));
  const byFinish = await api(family, { lang: "en", sub: "wc", views: "collection,product", finish: verde?.id ?? 0, q: "onda" });
  check("the finish finds the product, and shows its swatch on the product and on its collection", byFinish.totals?.product === 1 && /zz-test-sani-onda-wc/.test(byFinish.views.product.html) && /class="selected-dots"><span class="dot"><img src="[^"]*verde-swatch\.webp/.test(byFinish.views.product.html) && /verde-swatch\.webp/.test(byFinish.views.collection.html), JSON.stringify(byFinish.totals));
  check("its card shows the new photograph", /zz-test\/onda-verde\.webp/.test(byFinish.views.product.html));
  check("one exact finish of the colour goes with the link and is named; the collection opens on the colour and the fixture", /href="[^"]*\/products\/zz-test-sani-onda-wc\/\?fin=[^"]+"/.test(byFinish.views.product.html) && /class="card-spec">Verde Prova</.test(byFinish.views.product.html) && /href="[^"]*\/collections\/zz-test-sani-onda\/#colour=green&(?:amp;|#038;)fit=wc"/.test(byFinish.views.collection.html), byFinish.views.product.html.match(/<h3>.*?<\/h3>/)?.[0]);
  const chart = await api(family, { lang: "en", sub: "wc", views: "product", card: "zz-test-sani-onda-wc" });
  check("its finish chart is asked on demand and names the finish", /<div class="options"/.test(chart.card?.html ?? "") && /Verde Prova/.test(chart.card.html) && new RegExp(`data-tone="${verde?.id}"`).test(chart.card.html));
  const deep = await get("/categories/sanitary/");
  check("the first HTML holds no finish chart", !/<li data-tone=/.test(deep.html));

  // ----------------------------------------------------------------------- a move between sub-categories, and a bath
  const moved = read("products/zz-test-sani-onda-wc.json");
  moved.kind = "bidet";
  moved.subs = ["bidets"];
  write("products/zz-test-sani-onda-wc.json", moved);
  const bath = read("products/zz-test-sani-onda-wc.json");
  write("products/zz-test-sani-onda-bath.json", { ...bath, id: "zz-test-sani-onda-bath", slug: "zz-test-sani-onda-bath", name: "Onda Bath", kind: "bath", mounting: ["freestanding"], subs: ["baths"] });
  importAll();
  check("after the move the product is on Bidets", (await crawl("/categories/sanitary/bidets/", "products")).found.includes("zz-test-sani-onda-wc"));
  check("and no longer on Toilets", !(await crawl("/categories/sanitary/wc/", "products")).found.includes("zz-test-sani-onda-wc"));
  const baths = await get("/categories/sanitary/baths/");
  check("a bath gives Bathtubs its list and its card", baths.status === 200 && ids(baths.html, "products").includes("zz-test-sani-onda-bath") && !/<section class="empty-range">/.test(baths.html));
  check("and Bathtubs its tab, on every page of the category", tabs(baths.html).includes("baths") && tabs((await get("/categories/sanitary/")).html).includes("baths"));

  // ------------------------------------------------------------- every sequence, by plain links, without script
  const now = manifest("sanitary");
  for (const lang of ["el", "en"]) {
    for (const [panel, kind] of [["collections", "collection"], ["products", "product"]]) {
      const walked = await crawl(`${lang === "en" ? "/en" : ""}/categories/sanitary/`, panel);
      const unique = new Set(walked.found);
      const missing = now[kind].filter((id) => !unique.has(id));
      check(`${lang} ${panel}: ${walked.pages} pages by plain links hold each of ${now[kind].length} records once`, walked.broken === null && unique.size === walked.found.length && missing.length === 0 && unique.size === now[kind].length, `${walked.broken ?? ""} ${walked.found.length} found, ${unique.size} unique, missing ${missing.slice(0, 3)}`);
    }
    for (const sub of ["wc", "bidets", "washbasins", "baths"]) {
      for (const panel of ["collections", "products"]) {
        const walked = await crawl(`${lang === "en" ? "/en" : ""}/categories/sanitary/${sub}/`, panel);
        check(`${lang} ${sub} ${panel}: ${walked.found.length} cards over ${walked.pages} page(s), none twice`, walked.broken === null && new Set(walked.found).size === walked.found.length, walked.broken ?? "");
      }
    }
  }
  check("a page past the end of a list is Not found", (await get("/categories/sanitary/products/page/99/")).status === 404);
  check("the first page has one address", (await get("/categories/sanitary/page/1/")).status === 404 && (await get("/categories/sanitary/products/")).status === 404);
  check("an address that names no sub-category is Not found", (await get("/categories/sanitary/nothing/")).status === 404);
  const two = await get("/categories/sanitary/products/page/2/");
  check("a later page is its own canonical page, with its other language", /<link rel="canonical" href="[^"]*\/categories\/sanitary\/products\/page\/2\/">/.test(two.html) && /hreflang="en" href="[^"]*\/en\/categories\/sanitary\/products\/page\/2\/"/.test(two.html));
  check("a later page has its own title", /<title>[^<]*Προϊόντα, σελίδα 2[^<]*<\/title>/.test(two.html));
  check("staging stays out of search engines", /<meta name=['"]robots['"] content=['"][^'"]*noindex/.test(two.html));
  const ld = JSON.parse(home.html.match(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/)[1]);
  const list = ld["@graph"].find((node) => node["@type"] === "CollectionPage").mainEntity;
  check("the structured data lists what the page shows", list.itemListElement.length === ids(home.html, "collections").length && list.numberOfItems === before.collection.length, `${list.itemListElement.length} listed, ${list.numberOfItems} stated`);

  // ---------------------------------------------------------------------------------------------------- budgets
  for (const path of ["/categories/sanitary/", "/en/categories/sanitary/", "/categories/sanitary/washbasins/", "/categories/sanitary/products/page/2/"]) {
    const page = await get(path);
    const metric = lastMetric(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    check(`${path}: no query reads a whole record, ${metric?.queries} queries in all`, metric !== null && metric.record_queries <= budgets.record_queries && metric.queries <= budgets.queries, JSON.stringify(metric));
    check(`${path}: no filter choice is in the first HTML`, (page.html.match(/type="checkbox"/g) || []).length <= 1 + budgets.choices_in_html);
    check(`${path}: at most one batch of each list`, ids(page.html, "collections").length <= budgets.batch && ids(page.html, "products").length <= budgets.batch);
  }

  // ------------------------------------------------- the bathroom furniture category, by the same template (D-211)
  const furniture = manifest("furniture");
  for (const lang of ["el", "en"]) {
    const path = `${lang === "en" ? "/en" : ""}/categories/furniture/`;
    const page = await get(path);
    check(`${lang}: the furniture category is drawn from the records, one h1`, page.status === 200 && (page.html.match(/<h1\b/g) || []).length === 1 && ids(page.html, "collections").length > 0);
    const found = [...(await crawl(path, "products")).found];
    check(`${lang}: it lists each furniture product once`, new Set(found).size === found.length && furniture.product.every((id) => found.includes(id)), furniture.product.filter((id) => !found.includes(id)).slice(0, 3).join(","));
    check(`${lang}: beyond them only washbasins with their cabinet`, found.filter((id) => !furniture.product.includes(id)).every((id) => { const record = read(`products/${id}.json`); return record.kind === "vanity" || /cabinet/i.test(typeof record.type === "object" ? record.type.en : record.type ?? ""); }));
    const types = await api("furniture-category", { lang, group: "line" });
    check(`${lang}: its Type filter has at most three general kinds`, types.group.total >= 2 && types.group.total <= 3, String(types.group?.total));
    const gzip = gzipSync(page.html).length;
    const metric = lastMetric(path);
    check(`${lang}: within the category's budget, no record read`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes && metric?.record_queries <= budgets.record_queries && metric?.queries <= budgets.queries, JSON.stringify(metric));
  }

  // ---------------------------------------------------------------------------------------------- retirement
  for (const file of ["products/zz-test-sani-onda-wc.json", "products/zz-test-sani-onda-bath.json", "collections/zz-test-sani-onda.json", "brands/zz-test-sani.json"]) unlinkSync(join(dir, file));
  importAll();
  const retired = wp(["afd", "retire", `--dir=${dir}`]);
  check("wp afd retire retires the four and builds the listings", retired.ok && /4 record\(s\) retired/.test(retired.out) && /sanitary-category: build \d+ published/.test(retired.out), retired.out.slice(-400));
  check("the retired records are gone from the lists, the counts and the search", (await api(family, { lang: "en", views: "collection,product", q: "onda prova" })).totals.product === 0 && JSON.stringify(tabCounts((await get("/categories/sanitary/")).html)) === JSON.stringify([before.collection.length, before.product.length]));
  check("Bathtubs is empty again, and never indexed", /<section class="empty-range">/.test((await get("/categories/sanitary/baths/")).html));
  check("the retired product's address is redirected", (await get("/products/zz-test-sani-onda-wc/")).status === 301);
  check("wp afd verify passes after the retirement", wp(["afd", "verify", `--dir=${dir}`]).ok);
}
