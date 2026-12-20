// The Moodboards index (D-140, docs/moodboards.md): one entry for every collection shown under a brand, in both
// languages, built by `wp afd import` with no list to keep; its route bounded and searchable; and the workflow the
// import rule names: a brand-new collection appears by itself, a new finish adds its choice, a renamed collection keeps
// its id, two same-named ranges of two brands stay two entries, a multi-category maker's ranges carry each category, a
// one-tile collection has its one choice, a collection without a photograph keeps its entry, a retired collection
// leaves. Every change is made to the test's copy of content/ and undone before the suite ends. The production stage
// (drafts never in the index) is tested without WordPress, in tests/scripts/moodboards-check.test.ts: switching this
// site's stage back and forth re-slugs its pages under the free Polylang, which this suite must not leave behind.
import { readdirSync } from "node:fs";

export default async function moodboards({ ROOT, check, wp, importAll, read, write, get, dir, join, unlinkSync, budgets, gzipSync, lastMetric, base }) {
  const route = async (path, query = {}) => {
    const response = await get(`/wp-json/afd/v1/moodboards${path}?${new URLSearchParams(query)}`);
    return { status: response.status, ...(response.status === 200 || response.status === 404 ? JSON.parse(response.html) : {}) };
  };
  const verify = () => wp(["afd", "moodboards", "verify", "--format=json"]);
  const report = () => {
    const run = verify();
    try {
      return { ok: run.ok, ...JSON.parse(run.out.slice(run.out.indexOf("{"), run.out.lastIndexOf("}") + 1)) };
    } catch {
      return { ok: false, out: run.out };
    }
  };
  const ids = (folder) => readdirSync(join(dir, folder)).filter((f) => f.endsWith(".json")).map((f) => read(`${folder}/${f}`));
  const collections = ids("collections");

  check("wp afd moodboards status: current after the import", wp(["afd", "moodboards", "status"]).ok);
  const first = report();
  check(
    `one entry for each of the ${collections.length} collections, in each language, none missing or twice`,
    first.ok && ["el", "en"].every((lang) => first[lang]?.entries === collections.length && first[lang].missing.length === 0 && first[lang].duplicates.length === 0),
    JSON.stringify(first).slice(0, 400),
  );

  check(
    "the index and the brand directory (/brands/) hold the same brand ids and, under each, the same collection ids",
    ["el", "en"].every((lang) => Array.isArray(first[lang]?.directory) && first[lang].directory.length === 0),
    JSON.stringify(["el", "en"].map((lang) => first[lang]?.directory)).slice(0, 400),
  );

  // ------------------------------------------------------------------------------------------------ the route
  const all = [];
  for (let offset = 0; ; offset += 48) {
    const page = await route("", { lang: "en", offset, limit: 48 });
    all.push(...(page.entries ?? []));
    if (!page.entries || offset + 48 >= page.total) break;
  }
  check("the route's pages hold every entry once, in a stable order", all.length === collections.length && new Set(all.map((e) => e.id)).size === all.length);
  const capped = await route("", { lang: "el", limit: 1000 });
  check("an answer is bounded (48 at most)", capped.entries?.length === 48, `${capped.entries?.length}`);
  const fantini = await route("", { lang: "el", brand: "fantini", category: "taps" });
  check("brand and category narrow the entries", fantini.total > 0 && fantini.entries.every((e) => e.brand === "fantini" && e.categories.some((c) => c.id === "taps")));
  const cielo = await Promise.all(["sanitary", "furniture"].map((category) => route("", { lang: "en", brand: "ceramica-cielo", category })));
  const cieloAll = await route("", { lang: "en", brand: "ceramica-cielo" });
  check(
    "a multi-category maker's ranges are each under their own category, once each",
    cielo.every((page) => page.total > 0) && cieloAll.total === cielo[0].total + cielo[1].total && new Set(cieloAll.entries.map((e) => e.id)).size === cieloAll.total,
    JSON.stringify(cielo.map((page) => page.total)),
  );
  // The catalogue's own same-named ranges of two makers (Marble, Stone, Terre): two entries each, with two ids.
  for (const name of ["Marble", "Stone", "Terre"]) {
    const same = collections.filter((c) => c.name.toLowerCase() === name.toLowerCase());
    const found = [];
    for (const c of same) {
      const page = await route("", { lang: "el", q: `${name} ${read(`brands/${c.brand}.json`).name}`, limit: 48 });
      found.push(...(page.entries || []).filter((e) => e.name.toLowerCase() === name.toLowerCase()).map((e) => e.id));
    }
    check(`the same-named «${name}» of ${same.length} makers: one entry each`, same.length >= 2 && same.every((c) => found.includes(c.id)) && new Set(found).size === found.length, JSON.stringify(found));
  }
  const finish = await route("", { lang: "en", q: "carbon ground" });
  const earthtech = finish.entries?.find((e) => e.id === "florim-earthtech");
  check("a finish's name finds its collection and names that finish", earthtech?.match && /carbon/i.test(earthtech.match.label), JSON.stringify(earthtech?.match ?? finish).slice(0, 300));
  const opened = await route("/florim-earthtech", { lang: "en", limit: 5 });
  check("a collection's choices are a bounded page, fetched on demand", opened.status === 200 && opened.choices.length <= 5 && opened.total >= opened.choices.length);
  check("a visual reference never carries a product reference", opened.choices.every((c) => c.exact === (c.ref !== null)));
  check("no internal ids are in an answer", !JSON.stringify(opened).includes('"internal"') && !JSON.stringify(opened).includes('"source"') && !JSON.stringify(opened).includes("maker.example"));
  check("every picture of an answer carries its address on the store", opened.choices.every((c) => typeof c.image.url === "string" && c.image.url.endsWith(c.image.src)));
  check("an exact choice names its product page and the saved item's id", opened.choices.filter((c) => c.exact).every((c) => /^\/en\/products\/[a-z0-9-]+(\?(cod|fin)=.+)?$/.test(c.ref.href) && c.ref.save.startsWith(c.ref.product)));

  // ------------------------------------------------------------------------------------------- the page
  const batch = 24;
  for (const prefix of ["", "/en"]) {
    const first = await get(`${prefix}/moodboards/`);
    const cards = [...first.html.matchAll(/<li class="mb-card" data-id="([^"]+)"/g)].map((m) => m[1]);
    check(`${prefix || "/"}moodboards: 200, one H1, ${batch} cards as plain links`, first.status === 200 && (first.html.match(/<h1\b/g) || []).length === 1 && cards.length === batch && (first.html.match(/class="mb-card-link" href="[^"]+\/collections\//g) || []).length === batch);
    check(`${prefix || "/"}moodboards: canonical, the other language and no board in the HTML`, first.html.includes(`<link rel="canonical" href="${base}${prefix}/moodboards/">`) && /hreflang="en"/.test(first.html) && /hreflang="el"/.test(first.html) && !first.html.includes("mb-piece") && !first.html.includes("afoideli:moodboards"));
    const ld = [...first.html.matchAll(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/g)].map((m) => { try { return JSON.parse(m[1]); } catch { return null; } });
    check(`${prefix || "/"}moodboards: the structured data parses and lists the page's cards`, ld.length > 0 && ld.every(Boolean) && JSON.stringify(ld).includes('"numberOfItems":' + collections.length) && !/price|offer|availability/i.test(JSON.stringify(ld)));
    // Every collection is reached by the plain next-page links.
    const seen = [];
    let url = `${prefix}/moodboards/`;
    for (let n = 0; url && n < 50; n++) {
      const page = await get(url);
      if (page.status !== 200) break;
      seen.push(...[...page.html.matchAll(/<li class="mb-card" data-id="([^"]+)"/g)].map((m) => m[1]));
      const next = page.html.match(/<a class="mb-btn" href="([^"]+)" data-mb-next>/);
      url = next ? new URL(next[1].replace(/&amp;|&#038;/g, "&")).pathname : null;
    }
    check(`${prefix || "/"}moodboards: every collection is reached once by plain links (${seen.length})`, seen.length === collections.length && new Set(seen).size === seen.length);
    check(`${prefix || "/"}moodboards/page/1 and a page past the end are Not found`, (await get(`${prefix}/moodboards/page/1/`)).status === 404 && (await get(`${prefix}/moodboards/page/999/`)).status === 404);
    const filtered = await get(`${prefix}/moodboards/?brand=fantini&q=chrome`);
    check(`${prefix || "/"}moodboards?brand=…&q=…: filtered on the server, canonical to the first page`, filtered.status === 200 && filtered.html.includes(`<link rel="canonical" href="${base}${prefix}/moodboards/">`) && [...filtered.html.matchAll(/<span class="mb-card-brand">([^<]+)</g)].every((m) => /fantini/i.test(m[1])));
  }
  const html = (await get("/moodboards/")).html;
  check("the page's HTML is within the list budget", Buffer.byteLength(html) <= budgets.html_bytes && gzipSync(html).length <= budgets.html_gzip_bytes, `${Buffer.byteLength(html)} / ${gzipSync(html).length}`);
  const metric = lastMetric("/moodboards/");
  check("the page reads no record and a bounded number of queries", metric !== null && metric.record_queries === 0 && metric.queries <= budgets.queries, JSON.stringify(metric));
  // The owner's rule: no size and no article code in a word a visitor reads, in either language.
  const measure = /\d+(?:[.,]\d+)?\s*["″]?\s*[x×]\s*\d+|\d+(?:[.,]\d+)?\s*(?:mm|cm)(?![\p{L}\p{N}])|(?:^|\s)(?=[\p{L}\p{N}.\-\/]*(?:\p{N}[^\p{N}\s]*){3})[\p{L}\p{N}.\-\/]{4,}/u;
  const words = (choice) => [choice.label, choice.model, choice.component, choice.image.alt].filter(Boolean);
  const nostromo = await route("/fantini-nostromo", { lang: "el", limit: 48 });
  const decoro = await route("/florim-sensi", { lang: "en", limit: 48 });
  const shownWords = [...nostromo.choices, ...decoro.choices].flatMap(words);
  check("no size and no article code in a choice's shown words", shownWords.length > 0 && shownWords.every((text) => !measure.test(text)), shownWords.filter((text) => measure.test(text)).slice(0, 5).join(" | "));
  // An unknown language answers as the plugin's other routes do (the listing and the search): in Greek.
  check("an unknown language answers as the other routes: in Greek", JSON.stringify(await route("", { lang: "xx", limit: 3 })) === JSON.stringify(await route("", { lang: "el", limit: 3 })));
  // The routes' own queries, counted by the test's helper against a request the plugin answers with none.
  await get("/wp-json/afd/v1/moodboards/NOT-A-ROUTE");
  const baseline = lastMetric("/wp-json/afd/v1/moodboards/NOT-A-ROUTE")?.queries ?? null;
  const own = async (path) => {
    await get(path);
    const metric = lastMetric(path);
    return metric === null || baseline === null ? null : metric.queries - baseline;
  };
  const counts = {
    list: await own("/wp-json/afd/v1/moodboards?lang=el"),
    search: await own("/wp-json/afd/v1/moodboards?lang=el&q=chrome&brand=fantini"),
    entry: await own("/wp-json/afd/v1/moodboards/fantini-nostromo?lang=el"),
    lookup: await own("/wp-json/afd/v1/moodboards/choices?lang=el&ids=fantini-nostromo%7Cc%3Ax"),
  };
  check("the routes' own queries: two for a page, three with words, two for a collection, one for saved choices", counts.list <= 2 && counts.search <= 3 && counts.entry <= 2 && counts.lookup <= 1, JSON.stringify({ baseline, ...counts }));
  check("an unknown collection is Not found", (await route("/zz-no-such-collection", { lang: "en" })).status === 404);

  // ---------------------------------------------------------------------------------------- the workflow
  const earth = read("collections/florim-earthtech.json");
  const other = collections.find((c) => c.brand !== "florim" && c.category === "tiles");
  const card = { ...earth.media.card, src: null, width: null, height: null, rights: "none" };
  delete card.rightsSource;
  write("collections/zz-test-mb-new.json", { ...earth, id: "zz-test-mb-new", slug: "zz-test-mb-new", name: "Zqmb Twin", colours: [earth.colours[0]], media: { card } });
  write("collections/zz-test-mb-twin.json", { ...other, id: "zz-test-mb-twin", slug: "zz-test-mb-twin", name: "Zqmb Twin" });
  write("collections/florim-earthtech.json", { ...earth, name: "Earthtech Zqmb", colours: [...earth.colours, { ...earth.colours[0], id: "zz-new-finish", name: "Zqmb Finish", swatch: "/media/florim/earthtech/zz-new-finish.webp" }] });
  const added = importAll();
  check("an import of new collections builds the index again", added.ok && /Moodboards: build \d+ published/.test(added.out), added.out.slice(-400));
  const twins = await route("", { lang: "el", q: "zqmb twin" });
  check("a brand-new collection appears by itself; two same-named ranges of two brands are two entries", twins.total === 2 && new Set(twins.entries.map((e) => e.brand)).size === 2, JSON.stringify(twins).slice(0, 300));
  const bare = twins.entries?.find((e) => e.id === "zz-test-mb-new");
  check("a collection without a photograph keeps its entry, its one sample its one choice", bare && bare.cover === null && bare.choices === 1, JSON.stringify(bare));
  const renamed = await route("", { lang: "en", q: "earthtech zqmb" });
  check("a renamed collection keeps its id", renamed.entries?.[0]?.id === "florim-earthtech");
  const newFinish = await route("", { lang: "en", q: "zqmb finish" });
  check("a new finish is a choice at once, selected by its name", newFinish.entries?.[0]?.match?.id === "c:zz-new-finish", JSON.stringify(newFinish).slice(0, 300));
  const again = importAll();
  check("an import that changes nothing leaves the index as it was", again.ok && /Moodboards: unchanged/.test(again.out), again.out.slice(-300));
  const after = report();
  // The test's two collections are redirected from the start (00-engine.mjs), so the check names them as entries at a
  // redirected address while they are live: that is the check working. Nothing else may be named.
  const live = ["el", "en"].every((lang) => after[lang] && after[lang].missing.length === 0 && after[lang].duplicates.length === 0 && after[lang].extra.length === 0 && after[lang].broken.length === 0 && after[lang].aliases.every((id) => id.startsWith("zz-test-mb-")));
  check("the check passes with the new collections, naming only the test's own redirected addresses", live && after.en.entries === collections.length + 2 && after.en.aliases.length === 2, JSON.stringify(after).slice(0, 300));

  // A retirement: the collection leaves the index; nothing else changes. Its addresses are redirected from the start
  // (00-engine.mjs), as a real removal's pull request redirects them.
  unlinkSync(join(dir, "collections/zz-test-mb-new.json"));
  unlinkSync(join(dir, "collections/zz-test-mb-twin.json"));
  write("collections/florim-earthtech.json", earth);
  const restored = importAll();
  const retired = wp(["afd", "retire", `--dir=${dir}`]);
  check("a retirement builds the index again", restored.ok && retired.ok && /Moodboards: build \d+ published/.test(retired.out), retired.out.slice(-300));
  const gone = await route("", { lang: "el", q: "zqmb" });
  const lookup = await route("/choices", { lang: "en", ids: "zz-test-mb-new|c:" + earth.colours[0].id + ",florim-earthtech|c:" + earth.colours[1]?.id });
  check("a retired collection is gone, and a saved choice of it reads as missing, never another", gone.total === 0 && lookup.choices?.[`zz-test-mb-new|c:${earth.colours[0].id}`] === null, JSON.stringify(lookup).slice(0, 300));
  const end = report();
  check("the check passes after the retirement", end.ok && end.el.entries === collections.length, JSON.stringify(end).slice(0, 300));

  // ------------------------------------------------------------------------- add to board (D-161 to D-163)
  const sel = (query) => route("/selection", query);
  const tap = await sel({ lang: "en", product: "fantini-nostromo-24028436", sel: "?fin=matt-black" });
  check("a tap product's finish: one exact choice, its address the page's", tap.status === 200 && tap.exact && tap.choices.length === 1 && tap.choices[0].ref.href === "/en/products/fantini-nostromo-24028436?fin=matt-black", JSON.stringify(tap).slice(0, 300));
  const sheet = await sel({ lang: "el", product: "wow-design-aqua-aqua-decor", sel: "?cod=132904" });
  check("a tile product sheet's article: exact, with its code and the page's saved id", sheet.exact && sheet.choices[0].ref.code === "132904" && sheet.choices[0].ref.save === "wow-design-aqua-aqua-decor-132904");
  const sensiterre = read("collections/florim-sensiterre.json");
  const [surface, rows] = Object.entries(sensiterre.formats).find(([, list]) => list.some((row) => Object.values(row.codes).some(Boolean)));
  const [colour, code] = Object.entries(rows.find((row) => Object.values(row.codes).some(Boolean)).codes).find(([, c]) => c);
  const article = await sel({ lang: "el", collection: "florim-sensiterre", sel: `?col=${colour}&sur=${surface}&cod=${encodeURIComponent(code)}` });
  check("a tile collection's article: exact, saved as the collection page saves it", article.exact && article.choices[0].ref.code === code && article.choices[0].ref.save === `florim-sensiterre-${code}` && article.choices[0].ref.href.startsWith("/collections/florim-sensiterre?"), JSON.stringify(article).slice(0, 200));
  const articleAgain = await route("/choices", { lang: "el", ids: `florim-sensiterre|${article.choices[0].id}` });
  check("a collection's article is found again on a later visit", articleAgain.choices?.[`florim-sensiterre|${article.choices[0].id}`]?.ref?.code === code);
  const teseo = read("products/ceramica-cielo-teseo-140-ceramic-shelf-with-basins.json");
  const groups = [...new Map(teseo.finishes.filter((f) => !f.separate).map((f) => [JSON.stringify(f.group), f.id])).values()];
  const partial = await sel({ lang: "el", product: teseo.id, sel: `?bas=${groups[0]}&sel=part` });
  check("one part of a product of parts: a visual reference, no combination", partial.status === 200 && !partial.exact && partial.choices.length === 1 && partial.combo === null && partial.choices[0].ref === null);
  const whole = await sel({ lang: "el", product: teseo.id, sel: `?bas=${groups[0]}&tow=${groups[1]}` });
  check("every part chosen: the parts, and the one item they make together", whole.exact && whole.choices.length === 2 && whole.combo.save === `${teseo.id}-${groups[0]}-${groups[1]}` && whole.choices.every((c) => c.ref === null));
  // A sanitary product's selection is what its page saves (D-164): the parts are the page's palettes, so the lacquered
  // and the wooden cabinet are one part; a WC in one finish is the product.
  const itaca = read("products/ceramica-cielo-itaca-washbasin-suspended-cabinet-128.json");
  const cabinet = await sel({ lang: "el", product: itaca.id, sel: "?bas=ceramic-fu&cab=lacquered-cabinet-tl" });
  check(
    "a washbasin and its lacquered cabinet, both chosen: one exact product of two parts, saved as its page saves it",
    cabinet.status === 200 && cabinet.exact && cabinet.parts && cabinet.choices.length === 2 && cabinet.combo?.save === `${itaca.id}-ceramic-fu-lacquered-cabinet-tl` && cabinet.combo?.href === `/products/${itaca.slug}?bas=ceramic-fu&cab=lacquered-cabinet-tl`,
    JSON.stringify(cabinet).slice(0, 300),
  );
  const basinOnly = await sel({ lang: "el", product: itaca.id, sel: "?bas=ceramic-fu&sel=part" });
  check("the washbasin alone, its cabinet not chosen: a visual reference of some parts", basinOnly.status === 200 && !basinOnly.exact && basinOnly.parts && basinOnly.combo === null && basinOnly.choices.length === 1, JSON.stringify(basinOnly).slice(0, 300));
  check("a whole selection that says it is partial is not one the page makes", (await sel({ lang: "el", product: itaca.id, sel: "?bas=ceramic-fu&cab=lacquered-cabinet-tl&sel=part" })).status === 404);
  const wc = read("products/ceramica-cielo-itaca-wall-hung-rimless.json");
  const wcFinish = wc.finishes.find((f) => !f.separate).id;
  const wcAnswer = await sel({ lang: "en", product: wc.id, sel: `?fin=${wcFinish}` });
  check(
    "a wall-hung WC in one finish: the exact product its page saves",
    wcAnswer.status === 200 && wcAnswer.exact && !wcAnswer.parts && wcAnswer.choices[0].ref?.save === `${wc.id}-${wcFinish}` && wcAnswer.choices[0].ref?.href === `/en/products/${wc.slug}?fin=${wcFinish}`,
    JSON.stringify(wcAnswer).slice(0, 300),
  );
  const wcAgain = await route("/choices", { lang: "en", ids: `${wc.collection}|${wcAnswer.choices[0].id}` });
  check("the WC placed so is exact again on a later visit", wcAgain.choices?.[`${wc.collection}|${wcAnswer.choices[0].id}`]?.exact === true);
  const scan = wp(["eval-file", join(ROOT, "tests/wp/scripts/sanitary-boards.php")]);
  let scanned = null;
  try {
    scanned = JSON.parse(scan.out.slice(scan.out.indexOf("{"), scan.out.lastIndexOf("}") + 1));
  } catch {}
  check(
    `every selection of every sanitary product: the board's verdict is the page's (${scanned?.selections ?? 0} selections, ${scanned?.disagree?.length ?? "?"} disagreeing)`,
    scan.ok && scanned !== null && scanned.selections > 0 && scanned.disagree.length === 0,
    JSON.stringify(scanned?.disagree ?? scan.out).slice(0, 400),
  );
  check("an unknown finish is not placed", (await sel({ lang: "el", product: "fantini-nostromo-24028436", sel: "?fin=no-such-finish" })).status === 404);
  const coded = await route("/choices", { lang: "en", ids: `wow-design-aqua|${sheet.choices[0].id}` });
  check("an article placed by its code is found again on a later visit", coded.choices?.[`wow-design-aqua|${sheet.choices[0].id}`]?.ref?.code === "132904", JSON.stringify(coded).slice(0, 200));
  const product = await get("/products/fantini-nostromo-24028436/");
  check("a product page loads the action's script and words; its HTML holds no board", /moodboards-add\.js/.test(product.html) && /"moodboards":\{/.test(product.html) && !product.html.includes("mb-add-panel"));

  // ------------------------------------------------------------------------- a maker's collection previews (D-165, D-166)
  const preview = (lang, collection) => sel({ lang, collection, preview: "1" });
  const firstChoice = async (lang, collection) => (await route(`/${collection}`, { lang, limit: "1" })).choices?.[0];
  for (const lang of ["el", "en"]) {
    const marbles = await Promise.all(["florim-marble", "wow-design-marble"].map((id) => preview(lang, id)));
    check(
      `${lang}: the two Marble ranges of two makers preview as two entries, each its own default choice`,
      marbles.every((m, i) => m.status === 200 && m.entry.id === ["florim-marble", "wow-design-marble"][i] && m.choices.length === 1) && marbles[0].choices[0].image.src !== marbles[1].choices[0].image.src,
      JSON.stringify(marbles.map((m) => [m.entry?.id, m.choices?.[0]?.id])),
    );
    const field = await firstChoice(lang, "florim-marble");
    check(`${lang}: a tile range's preview is its first choice, the field tile's sample, with the index's verdict`, marbles[0].choices[0].id === field?.id && marbles[0].choices[0].type === "tile-sample" && marbles[0].exact === field?.exact);
    const photo = await preview(lang, "fima-slide");
    check(`${lang}: a photo-only collection previews as its labelled collection photograph, a visual reference`, photo.status === 200 && photo.choices[0].type === "collection-photo" && photo.choices[0].labelled === true && !photo.exact && photo.choices[0].image?.url, JSON.stringify(photo).slice(0, 300));
    // Every collection other than tiles opens on its labelled collection photograph (D-166), a visual reference; its
    // product and finish choices stay as they were, and a saved chip is never substituted.
    for (const id of ["ceramica-cielo-itaca", "ceramica-flaminia-app", "fantini-nostromo"]) {
      const answer = await preview(lang, id);
      const own = await firstChoice(lang, id);
      check(
        `${lang}: ${id} previews as its labelled collection photograph, a visual reference; its first finish choice stays`,
        answer.status === 200 && answer.choices[0].id === "cover" && answer.choices[0].type === "collection-photo" && answer.choices[0].labelled === true && answer.exact === false && answer.choices[0].image?.url && own?.id?.startsWith("p:"),
        JSON.stringify([answer.choices?.[0]?.id, own?.id]),
      );
      const kept = await route("/choices", { lang, ids: `${id}|${own?.id}` });
      check(`${lang}: ${id}: a board already holding its first finish choice keeps it`, kept.choices?.[`${id}|${own?.id}`]?.id === own?.id);
    }
  }
  const listed = (await route("", { lang: "en", q: "itaca" })).entries?.find((e) => e.id === "ceramica-cielo-itaca");
  check("the catalogue card names its default: the photograph for a collection other than tiles, the field tile for tiles", listed?.default === "cover" && (await route("", { lang: "en", brand: "florim", q: "marble" })).entries?.find((e) => e.id === "florim-marble")?.default?.startsWith("c:"));
  check("wp afd moodboards status counts the collections other than tiles that open on a choice for want of a photograph", /default without photo/.test(wp(["afd", "moodboards", "status"]).out));
  check("an unknown collection has no preview", (await preview("el", "no-such-collection")).status === 404);
  const makerPage = await get("/brands/florim/");
  check(
    "a maker's page loads the action and its words, never the board editor; its HTML holds no board and no action",
    /moodboards-add\.js/.test(makerPage.html) && !/assets\/js\/moodboards\.js/.test(makerPage.html) && /"moodboards":\{/.test(makerPage.html) && !/class="mb-add/.test(makerPage.html),
  );

  check("wp afd verify passes after the Moodboards workflow", wp(["afd", "verify", `--dir=${dir}`]).ok);
}
