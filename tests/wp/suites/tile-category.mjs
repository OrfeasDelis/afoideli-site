// The tiles category on a real WordPress (docs/locks/tile-category.md, part 4): its workflow, its sequences, its
// budgets (tests/wp/run.mjs runs it after 00-engine.mjs, which has imported the copy of content/).
export default async function tileCategory({ base, check, wp, importAll, read, write, get, api, ids, tabCounts, lastMetric, manifest, crawl, budgets, gzipSync, join, unlinkSync, dir }) {
  const before = manifest("tiles");
  const home = await get("/categories/tiles/");
  check("the tiles page counts every tile collection and product", JSON.stringify(tabCounts(home.html)) === JSON.stringify([before.collection.length, before.product.length]), `${tabCounts(home.html)} vs ${before.collection.length},${before.product.length}`);
  // D-125 applies to both languages, including the fallback pack's old product routes.
  for (const prefix of ["", "/en"]) {
    const listing = await get(`${prefix}/categories/tiles/`);
    const labels = [...listing.html.matchAll(/<button [^>]*role="tab"[^>]*>(.*?)<\/button>/gs)];
    check(`${prefix}/tiles: the two view labels have no counts`, labels.length === 2 && labels.every(([, label]) => !/[0-9<]/.test(label)));
    const collectionPanel = listing.html.match(/<section [^>]*id="collections"[^>]*>([\s\S]*?)<\/section>/)?.[1];
    check(`${prefix}/tiles: collections link through without save buttons`, collectionPanel?.includes("/collections/") && !collectionPanel.includes("ad-savebtn"));
    const slug = "ceramica-sant-agostino-lunaris";
    const page = await get(`${prefix}/collections/${slug}/`);
    const islands = JSON.parse(page.html.match(/id="afoideli-islands">([\s\S]*?)<\/script>/)?.[1] ?? "{}");
    const models = (islands.SaveToggle ?? []).map(({ item }) => item);
    check(`${prefix}/Lunaris: browse without collection context or duplicate notes`, page.status === 200 && islands.LiveEnquiryForm?.[0]?.context?.length === 0 && !/site-enquiry__about|ad-chiprow|tc-notes|tc-advice|tc-summary/.test(page.html)
      // v2 (D-180): one question about the collection, in the page links only, as page context; never a collection action.
      && (page.html.match(/data-request="collection"/g) || []).length === 1 && /<a class="ask-collection" href="#enquiry" data-request="collection">/.test(page.html));
    check(`${prefix}/Lunaris: keep specific article and sample actions`, page.html.includes('value="CSALUNWK12"') && page.html.includes('data-article-status role="status"') && page.html.includes('data-request="tile"') && page.html.includes("tc-save"));
    check(`${prefix}/Lunaris: save the mosaic and decor, never a trim or whole collection`, models.every(({ kind }) => kind === "model") && ["mosaico", "lunaris-deco"].every((suffix) => models.some(({ id }) => id === slug + "-" + suffix)) && !/gradone|battiscopa/i.test(page.html));
    for (const [product, parent] of [[slug + "-ang-gradone-120-dx", slug], ["florim-sensiterre-step", "florim-sensiterre"]]) {
      const response = await fetch(`${base}${prefix}/products/${product}/`, { redirect: "manual" });
      const target = new URL(response.headers.get("location") ?? "/", base).pathname;
      check(`${prefix}/${product}: a retired piece redirects to the matching collection`, response.status === 301 && target === `${prefix}/collections/${parent}/`, `${response.status} ${target}`);
      await response.body?.cancel();
    }
  }

  const untouched = await api("tile-category", { lang: "el", sub: "wood", views: "collection,product", limit: 24 });

  // ---------------------------------------------------------------------------- 2. an unseen maker, collection, product
  const brand = read("brands/florim.json");
  write("brands/zz-test-maker.json", { ...brand, id: "zz-test-maker", slug: "zz-test-maker", name: "ZZ Test Maker" });
  const collection = read("collections/florim-sensiterre.json");
  write("collections/zz-test-maker-prova.json", { ...collection, id: "zz-test-maker-prova", slug: "zz-test-maker-prova", name: "Prova Nuova", brand: "zz-test-maker", sub: "terracotta" });
  const product = read("products/florim-sensiterre-onda-5.json");
  write("products/zz-test-maker-prova-uno.json", { ...product, id: "zz-test-maker-prova-uno", slug: "zz-test-maker-prova-uno", name: "Uno Prova", brand: "zz-test-maker", collection: "zz-test-maker-prova" });
  const added = importAll();
  check("the three new records are created and no other record is written again", /Success: 3 created, 0 updated/.test(added.out), added.out.slice(-300));
  check("the import publishes a new tiles build by itself", /tile-category: build \d+ published/.test(added.out), added.out.slice(-400));
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const page = await get(`${prefix}/categories/tiles/`);
    check(`${lang}: the counts rise by one collection and one product, with no purge by hand`, JSON.stringify(tabCounts(page.html)) === JSON.stringify([before.collection.length + 1, before.product.length + 1]), String(tabCounts(page.html)));
    check(`${lang}: the description names the new maker`, /<meta name="description" content="[^"]*ZZ Test Maker/.test(page.html));
    const look = await get(`${prefix}/categories/tiles/terracotta/`);
    check(`${lang}: the collection is on its look's page, with a plain link`, new RegExp(`data-id="zz-test-maker-prova"[\\s\\S]*?href="[^"]*/collections/zz-test-maker-prova[^"]*"`).test(look.html));
    const makers = await api("tile-category", { lang, sub: "terracotta", group: "maker" });
    const maker = makers.group.choices.find((choice) => choice.text === "ZZ Test Maker");
    check(`${lang}: the maker is a choice of the filter`, Boolean(maker));
    const filtered = await api("tile-category", { lang, sub: "terracotta", views: "collection,product", maker: maker?.id ?? 0 });
    check(`${lang}: choosing the maker gives its one collection and one product`, filtered.totals?.collection === 1 && filtered.totals?.product === 1, JSON.stringify(filtered.totals));
    const search = await api("tile-category", { lang, views: "collection,product", q: "prova nuova" });
    check(`${lang}: its name is found by search, wherever it stands in the list`, search.totals?.collection === 1 && /zz-test-maker-prova/.test(search.views.collection.html), JSON.stringify(search.totals));
    const deep = await get(`${prefix}/products/zz-test-maker-prova-uno${lang === "en" ? "-2" : ""}/`);
    const deepAlt = deep.status === 200 ? deep : await get(`${prefix}/products/zz-test-maker-prova-uno/`);
    check(`${lang}: the product's own page answers`, deepAlt.status === 200, String(deepAlt.status));
  }
  const still = await api("tile-category", { lang: "el", sub: "wood", views: "collection,product", limit: 24 });
  check("the cards of an untouched look are byte for byte as before", JSON.stringify(still.views) === JSON.stringify(untouched.views));

  // ------------------------------------------------------------------------------------ 3. a finish and a picture change
  const changed = read("products/zz-test-maker-prova-uno.json");
  changed.finishes[0].name = "Verde Prova";
  changed.media.card.src = "/media/zz-test/uno-verde.webp";
  write("products/zz-test-maker-prova-uno.json", changed);
  const third = importAll();
  check("a changed product is the one record updated", /Success: 0 created, 1 updated/.test(third.out), third.out.slice(-300));
  const colours = await api("tile-category", { lang: "en", sub: "terracotta", group: "colour", find: "Verde Prova" });
  const verde = colours.group.choices.find((choice) => choice.text === "Verde Prova");
  check("the new finish is a colour of the filter", Boolean(verde));
  const byColour = await api("tile-category", { lang: "en", sub: "terracotta", views: "product", colour: verde?.id ?? 0 });
  check("the colour finds the product", byColour.totals?.product === 1 && /zz-test-maker-prova-uno/.test(byColour.views.product.html), JSON.stringify(byColour.totals));
  const byName = await api("tile-category", { lang: "en", sub: "terracotta", views: "product", q: "uno prova" });
  check("its card shows the new picture", /zz-test\/uno-verde\.webp/.test(byName.views?.product?.html ?? ""));

  // ------------------------------------------------------------------------------------------ 4. the collection moves
  const moved = read("collections/zz-test-maker-prova.json");
  moved.sub = "stone";
  write("collections/zz-test-maker-prova.json", moved);
  importAll();
  check("after the move the collection and its product are on the new look", /zz-test-maker-prova"/.test((await get("/categories/tiles/stone/")).html) && (await api("tile-category", { lang: "el", sub: "stone", views: "product", q: "uno prova" })).totals.product === 1);
  check("and no longer on the old one", (await api("tile-category", { lang: "el", sub: "terracotta", views: "collection,product", q: "prova" })).totals.collection === 0);

  // ---------------------------------------------------------------------- 7. many variants, and 8. a missing picture
  const many = read("products/zz-test-maker-prova-uno.json");
  many.id = many.slug = "zz-test-maker-prova-many";
  many.name = "Many Prova";
  many.finishes = Array.from({ length: 400 }, (_, n) => ({ ...many.finishes[0], id: `tone-${n}`, name: `Tone ${String(n).padStart(3, "0")}`, image: undefined }));
  many.formats = Array.from({ length: 6 }, (_, n) => ({ format: `${10 + n}x${20 + n} cm`, thickness: 9, codes: Object.fromEntries(many.finishes.map((finish, at) => [finish.id, `Z${n}${at}`])) }));
  write("products/zz-test-maker-prova-many.json", JSON.parse(JSON.stringify(many)));
  const bare = read("products/zz-test-maker-prova-uno.json");
  bare.id = bare.slug = "zz-test-maker-prova-bare";
  bare.name = "Bare Prova";
  delete bare.media.card;
  bare.gallery = [];
  write("products/zz-test-maker-prova-bare.json", bare);
  const fourth = importAll();
  check("a product with 400 finishes in 6 sizes imports", /Success: 2 created/.test(fourth.out), fourth.out.slice(-300));
  const big = await api("tile-category", { lang: "el", sub: "stone", views: "product", q: "many prova" });
  check("its card is one card, and holds none of its 2,400 combinations", big.totals.product === 1 && big.views.product.html.length < 3000, String(big.views.product.html.length));
  const tones = await api("tile-category", { lang: "el", sub: "stone", group: "colour", find: "tone 39" });
  check("its finishes are found in the choices, a bounded page at a time", tones.group.choices.length === 10 && tones.group.choices.every((choice) => /^Tone 39/.test(choice.text)), JSON.stringify(tones.group.choices.map((c) => c.text)));
  const noPicture = await api("tile-category", { lang: "el", sub: "stone", views: "product", q: "bare prova" });
  check("a product without a picture shows the approved placeholder, never a guessed picture", noPicture.totals.product === 1 && /ad-media--empty/.test(noPicture.views.product.html) && !/<img/.test(noPicture.views.product.html));
  const stone = await crawl("/categories/tiles/stone/", "products");
  check("and stands after the pictured products of its list", stone.found.indexOf("zz-test-maker-prova-bare") > stone.found.indexOf("zz-test-maker-prova-many") && stone.found.includes("zz-test-maker-prova-many"), `${stone.found.indexOf("zz-test-maker-prova-bare")} of ${stone.found.length}`);

  // ------------------------------------------------------------- 10. every sequence, by plain links, without script
  const now = manifest("tiles");
  for (const lang of ["el", "en"]) {
    for (const [panel, kind] of [["collections", "collection"], ["products", "product"]]) {
      const walked = await crawl(`${lang === "en" ? "/en" : ""}/categories/tiles/`, panel);
      const unique = new Set(walked.found);
      const missing = now[kind].filter((id) => !unique.has(id));
      check(`${lang} ${panel}: ${walked.pages} pages by plain links hold each of ${now[kind].length} records once`, walked.broken === null && unique.size === walked.found.length && missing.length === 0 && unique.size === now[kind].length, `${walked.broken ?? ""} ${walked.found.length} found, ${unique.size} unique, missing ${missing.slice(0, 3)}`);
    }
  }
  check("a page past the end of a sequence is Not found", (await get("/categories/tiles/page/999/")).status === 404);
  check("the first page has one address", (await get("/categories/tiles/page/1/")).status === 404);
  const two = await get("/categories/tiles/products/page/2/");
  check("a later page is its own canonical page", /<link rel="canonical" href="[^"]*\/categories\/tiles\/products\/page\/2\/">/.test(two.html) && /hreflang="en" href="[^"]*\/en\/categories\/tiles\/products\/page\/2\/"/.test(two.html));
  check("staging stays out of search engines", /<meta name=['"]robots['"] content=['"][^'"]*noindex/.test(two.html));
  const ld = JSON.parse(home.html.match(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/)[1]);
  const list = ld["@graph"].find((node) => node["@type"] === "CollectionPage").mainEntity;
  check("the structured data lists what the page shows", list.itemListElement.length === ids(home.html, "collections").length && list.numberOfItems === before.collection.length, `${list.itemListElement.length} listed, ${list.numberOfItems} stated`);

  // ---------------------------------------------------------------------------------------------------- 11. budgets
  for (const path of ["/categories/tiles/", "/en/categories/tiles/", "/categories/tiles/stone/", "/categories/tiles/products/page/3/"]) {
    const page = await get(path);
    const metric = lastMetric(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    check(`${path}: no query reads a whole record, ${metric?.queries} queries in all`, metric !== null && metric.record_queries <= budgets.record_queries && metric.queries <= budgets.queries, JSON.stringify(metric));
    check(`${path}: no filter choice is in the first HTML`, (page.html.match(/type="checkbox"/g) || []).length <= 1 + budgets.choices_in_html);
    check(`${path}: at most one batch of each list`, ids(page.html, "collections").length <= budgets.batch && ids(page.html, "products").length <= budgets.batch);
  }

  // ---------------------------------------------------------------------------------------------- 5. retirement
  for (const file of ["products/zz-test-maker-prova-uno.json", "products/zz-test-maker-prova-many.json", "products/zz-test-maker-prova-bare.json"]) unlinkSync(join(dir, file));
  const fifth = importAll();
  check("an import alone retires nothing", /no longer in content/.test(fifth.out) && (await api("tile-category", { lang: "el", views: "product", q: "uno prova" })).totals.product === 1);
  const retired = wp(["afd", "retire", `--dir=${dir}`]);
  check("wp afd retire retires the three and builds the listings", retired.ok && /3 record\(s\) retired/.test(retired.out) && /tile-category: build \d+ published/.test(retired.out), retired.out.slice(-400));
  check("the retired product is gone from the lists, the counts and the search", (await api("tile-category", { lang: "en", views: "product", q: "prova" })).totals.product === 0 && tabCounts((await get("/categories/tiles/")).html)[1] === before.product.length);
  check("its address is redirected", (await get("/products/zz-test-maker-prova-uno/")).status === 301);
  check("wp afd verify passes after the retirement", wp(["afd", "verify", `--dir=${dir}`]).ok);

  // The test's maker and collection leave too: the site ends as it began.
  unlinkSync(join(dir, "collections/zz-test-maker-prova.json"));
  unlinkSync(join(dir, "brands/zz-test-maker.json"));
  importAll();
  wp(["afd", "retire", `--dir=${dir}`]);
  check("with the test's records retired the tiles page counts what it counted at the start", JSON.stringify(tabCounts((await get("/categories/tiles/")).html)) === JSON.stringify([before.collection.length, before.product.length]));
}
