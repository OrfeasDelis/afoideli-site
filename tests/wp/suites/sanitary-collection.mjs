// The sanitary collection page on a real WordPress (docs/locks/sanitary-collection.md, part 4): its pages and their
// choices, a new collection with more products than one batch, its sequence by plain links without script, its head,
// its budgets and a retirement (tests/wp/run.mjs runs it after 00-engine.mjs, which has imported the copy of
// content/). Its test records begin "zz-test-sanicol" and are listed in 00-engine.mjs's TEST_ADDRESSES.
import { readFileSync } from "node:fs";

/** How many products the test collection has: more than one batch, so that it has a second page. */
export const SANCOL_TEST_PRODUCTS = 26;

export default async function sanitaryCollection({ ROOT, check, wp, importAll, read, write, get, api, lastMetric, manifest, gzipSync, join, unlinkSync, dir }) {
  const family = "sanitary-collection";
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.collection;
  const batch = 24;
  const cards = (html) => [...html.matchAll(/<article class="card product-card[^"]*" data-product="([^"]+)"/g)].map((match) => match[1]);
  // Every product of a collection's page, by its plain links, as a visitor without script reaches them.
  const crawl = async (path) => {
    const found = [];
    const seen = new Set();
    let url = path;
    while (url && !seen.has(url)) {
      seen.add(url);
      const page = await get(url);
      if (page.status !== 200) return { found, pages: seen.size, broken: `${url}: ${page.status}` };
      found.push(...cards(page.html));
      const next = page.html.match(/<p class="more"><a class="link" href="([^"]+)"/);
      url = next ? new URL(next[1].replace(/&amp;/g, "&")).pathname : null;
    }
    return { found, pages: seen.size, broken: null };
  };
  const ofCollection = (id) => manifest("sanitary").product.filter((product) => read(`products/${product}.json`).collection === id);

  // ------------------------------------------------------------------------------- the pages of the catalogue
  const sanitary = manifest("sanitary");
  for (const id of sanitary.collection) {
    const slug = read(`collections/${id}.json`).slug;
    for (const lang of ["el", "en"]) {
      const page = await get(`${lang === "en" ? "/en" : ""}/collections/${slug}/`);
      const expected = ofCollection(id);
      const shown = cards(page.html);
      const islands = JSON.parse(page.html.match(/id="afoideli-islands">([\s\S]*?)<\/script>/)?.[1] ?? "{}");
      const enquiry = islands.LiveEnquiryForm?.[0];
      const form = page.html.match(/<form\b[^>]*data-afd="LiveEnquiryForm"[^>]*>[\s\S]*?<\/form>/)?.[0];
      const models = [...page.html.matchAll(/<article class="card product-card[^"]*"[^>]*>([\s\S]*?)<\/article>/g)];
      check(`${lang} ${slug}: save controls belong to products only`,
        (page.html.match(/class="plus-btn/g) ?? []).length === shown.length && !(islands.SaveToggle ?? []).some(({ item }) => item.kind === "collection") &&
        models.length === shown.length && models.every(([, card]) => /class="plus-btn site-savebtn"/.test(card) && /href="[^"]*\/products\//.test(card)));
      check(`${lang} ${slug}: the enquiry starts with no attachment or context chips`,
        enquiry?.live?.lang === lang && Array.isArray(enquiry.context) && enquiry.context.length === 0 &&
        Boolean(form) && !/site-enquiry__about|ad-chiprow|ad-chip--context|name="item"/.test(form));
      check(`${lang} ${slug}: the page answers with each of its ${expected.length} products once`, page.status === 200 && new Set(shown).size === shown.length && expected.every((product) => shown.includes(product)) && shown.length === expected.length, `${page.status} ${shown.length}`);
    }
  }
  const itaca = await get("/collections/ceramica-cielo-itaca/");
  check("Itaca's page is the family's, with its one h1", /<main id="main"[^>]*><div class="sw sw-collection">/.test(itaca.html) && (itaca.html.match(/<h1\b/g) || []).length === 1);
  const tabsOf = (html) => [...html.matchAll(/data-kind="([a-z]+)" data-id="\d+">([^<]+)</g)].map(([, key, text]) => `${key}:${text}`).join();
  check("a tab for each fixture it has and one for its complementary pieces; the installations in full", tabsOf(itaca.html) === "wc:Λεκάνες,bidet:Μπιντέ,basin:Νιπτήρες,extra:Συμπληρωματικά" && /value="basin-furniture"[^>]*><span>Νιπτήρας με έπιπλο</.test(itaca.html), tabsOf(itaca.html));
  check("the palette is grouped by material, every sample the maker's own, a name on two materials two samples",
    /id="material-ceramic">Κεραμικό</.test(itaca.html) && /id="material-lacquer">Λάκα</.test(itaca.html) && /id="material-wood">Ξύλο</.test(itaca.html) &&
    /aria-label="Κεραμικό · Agave"/.test(itaca.html) && /aria-label="Λάκα · Agave"/.test(itaca.html) && !/class="dot"><img src="(?![^"]*\/media\/ceramica-cielo\/)/.test(itaca.html));
  const pictures = (html) => (html.match(/class="slide" data-hero="\d+"/g) ?? []).length;
  check("it opens on its own photographs, the first asked for at once, with its maker linked and its designer", pictures(itaca.html) === 4 && (itaca.html.match(/fetchpriority="high" loading="eager"/g) ?? []).length === 1 && /<p class="series-credit"><a href="[^"]*\/brands\/ceramica-cielo\/?">Ceramica Cielo<\/a><i><\/i><span>Luca Cimarra<\/span>/.test(itaca.html));
  check("its file on request is asked for by its name", /<a href="#enquiry" data-ask="Κατάλογος News 2024 · PDF">/.test(itaca.html));
  const idOf = (html, name, key) => Number(html.match(new RegExp(`${name}="${key}"[^>]*data-id="(\\d+)"`))?.[1] ?? 0);
  const accessories = await api(family, { lang: "el", sub: "ceramica-cielo-itaca", views: "product", fit: idOf(itaca.html, "data-kind", "extra") });
  check("Itaca's four fittings, which have no category of their own, stand under the accessories", (accessories.views?.product.html.match(/data-product="[^"]*fitting[^"]*"/g) ?? []).length === 4, JSON.stringify(accessories.totals));
  const teseo = await get("/collections/ceramica-cielo-teseo/");
  const shelves = await api(family, { lang: "el", sub: "ceramica-cielo-teseo", views: "product", fit: idOf(teseo.html, "data-kind", "basin") });
  check("Teseo's two shelf models stand under the washbasins", (shelves.views?.product.html.match(/data-product="[^"]*ceramic-shelf-with-basins"/g) ?? []).length === 2, JSON.stringify(shelves.totals));
  check("a collection without facts or files prints no empty part", !/series-facts|file-links/.test(teseo.html));
  const furnitureId = idOf(itaca.html, "value", "basin-furniture");
  const furniture = await api(family, { lang: "el", sub: "ceramica-cielo-itaca", views: "product", fit: furnitureId, group: "finish" });
  check("«Με έπιπλο» gives Itaca's six washbasins with furniture", furniture.totals?.product === 6, JSON.stringify(furniture.totals));
  const agave = idOf(itaca.html, "data-finish", "ceramic:agave");
  const withAgave = await api(family, { lang: "el", sub: "ceramica-cielo-itaca", views: "product", fit: furnitureId, finish: agave });
  const inAgave = withAgave.views?.product.html ?? "";
  check("in ceramic Agave, all six, each with its sample and name, opening on its basin with the cabinet open",
    withAgave.totals?.product === 6 && (inAgave.match(/\?bas=ceramic-ag&#038;sel=part"/g) ?? []).length === 6 && (inAgave.match(/<p class="card-spec">Agave</g) ?? []).length === 6, JSON.stringify(withAgave.totals));
  const green = Number(JSON.parse((itaca.html.match(/data-tones="([^"]*)"/)?.[1] ?? "{}").replace(/&quot;/g, '"')).green?.[0] ?? 0);
  const greens = await api(family, { lang: "el", sub: "ceramica-cielo-itaca", views: "product", tone: green });
  check("a broad colour gives the products that have it, with their samples and no finish taken for chosen",
    green > 0 && greens.totals?.product === 18 && /class="selected-dots"><span class="dot">/.test(greens.views.product.html) && !/<p class="card-spec">[^<]/.test(greens.views.product.html), JSON.stringify(greens.totals));
  const code = await api(family, { lang: "el", sub: "ceramica-cielo-itaca", views: "product", q: "it-vsk" });
  check("a code typed any way finds its product", code.totals?.product === 1 && /ceramica-cielo-itaca-wall-hung-rimless/.test(code.views.product.html), JSON.stringify(code.totals));
  const sets = await api(family, { lang: "el", group: "set", fit: furnitureId });
  check("the whole category names the collections that hold an installation", (sets.group?.choices ?? []).map((choice) => choice.text).sort().join() === "Itaca,Teseo", JSON.stringify(sets.group?.choices?.map((choice) => choice.text)));
  const resolved = wp(["eval", `
    $source = afoideli_enquiry_resolve( '/collections/ceramica-cielo-itaca' );
    $product = '/en/products/ceramica-cielo-itaca-wall-hung-rimless';
    echo wp_json_encode( array(
      $source, afoideli_enquiry_resolve( $product ), afoideli_enquiry_resolve( '/collections/ceramica-cielo-itaca?doc=x' ),
      afoideli_enquiry_attached( array( array( 'kind' => 'page' ) ), $source ),
      afoideli_enquiry_attached( array( array( 'kind' => 'saved', 'href' => '/en/collections/ceramica-cielo-itaca' ) ), $source ),
      afoideli_enquiry_attached( array( array( 'kind' => 'saved', 'href' => $product ) ), $source )
    ) );`]);
  const names = resolved.ok ? JSON.parse(resolved.out.trim().split("\n").pop()) : null;
  check("the collection remains a source page and unknown queries are rejected", names?.[0]?.label === "Ceramica Cielo Itaca" && names?.[2] === null, resolved.out.slice(-300));
  check("only the product can be attached, even through a legacy saved link",
    names?.[1]?.label === "Ceramica Cielo Itaca wall-hung - rimless" && names[1].href === "/en/products/ceramica-cielo-itaca-wall-hung-rimless" &&
    names[3] === null && names[4] === null && names[5]?.[0]?.label === names[1].label, resolved.out.slice(-300));

  // ------------------------------------------------------- a new collection, more products than one batch
  const collection = read("collections/ceramica-cielo-itaca.json");
  write("collections/zz-test-sanicol-aria.json", { ...collection, id: "zz-test-sanicol-aria", slug: "zz-test-sanicol-aria", name: "Aria Prova", sub: null });
  const model = read("products/ceramica-cielo-itaca-wall-hung-rimless.json");
  const kinds = [["wc", ["wall-hung"]], ["basin", ["countertop"]], ["bidet", ["floor-standing"]]];
  for (let i = 1; i <= SANCOL_TEST_PRODUCTS; i++) {
    const at = String(i).padStart(2, "0");
    const [kind, mounting] = kinds[i % kinds.length];
    const keyFacts = model.keyFacts.map((fact) => (/article codes|^code$/i.test(fact.label?.en ?? "") ? { ...fact, value: `ZZAR${at}` } : fact));
    write(`products/zz-test-sanicol-aria-${at}.json`, { ...model, id: `zz-test-sanicol-aria-${at}`, slug: `zz-test-sanicol-aria-${at}`, name: `Aria Prova ${at}`, collection: "zz-test-sanicol-aria", kind, mounting, keyFacts, order: i });
  }
  const added = importAll();
  check(`the new collection and its ${SANCOL_TEST_PRODUCTS} products are created and nothing else is written`, new RegExp(`Success: ${SANCOL_TEST_PRODUCTS + 1} created, 0 updated`).test(added.out), added.out.slice(-300));
  check("the import publishes a new build of the family by itself", /sanitary-collection: build \d+ published/.test(added.out), added.out.slice(-500));
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const first = await get(`${prefix}/collections/zz-test-sanicol-aria/`);
    // One product of each installation in turn, each installation's in the records' order: the WC 03, the washbasin
    // 01, the bidet 02, then 06, 04, 05.
    const order = cards(first.html).slice(0, 6).map((id) => id.slice(-2)).join();
    check(`${lang}: the new page holds one batch, one of each installation in turn, and a plain link to the next`, first.status === 200 && cards(first.html).length === batch && order === "03,01,02,06,04,05" && new RegExp(`<p class="more"><a class="link" href="[^"]*${prefix}/collections/zz-test-sanicol-aria/page/2/"`).test(first.html), order);
    const walked = await crawl(`${prefix}/collections/zz-test-sanicol-aria/`);
    const unique = new Set(walked.found);
    check(`${lang}: ${walked.pages} pages by plain links hold each of its ${SANCOL_TEST_PRODUCTS} products once`, walked.broken === null && unique.size === walked.found.length && unique.size === SANCOL_TEST_PRODUCTS, `${walked.broken ?? ""} ${walked.found.length} found, ${unique.size} unique`);
    const two = await get(`${prefix}/collections/zz-test-sanicol-aria/page/2/`);
    check(`${lang}: the second page is its own canonical page, with its own title and its other language`, new RegExp(`<link rel="canonical" href="[^"]*${prefix}/collections/zz-test-sanicol-aria/page/2/">`).test(two.html) && /<title>[^<]*(σελίδα|page) 2[^<]*<\/title>/.test(two.html) && /hreflang="el" href="[^"]*\/collections\/zz-test-sanicol-aria\/page\/2\/"/.test(two.html) && /hreflang="en" href="[^"]*\/en\/collections\/zz-test-sanicol-aria\/page\/2\/"/.test(two.html));
    const ld = JSON.parse(two.html.match(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/)[1]);
    const list = ld["@graph"].find((node) => node["@type"] === "ItemList");
    check(`${lang}: its structured data lists what the page shows, from its place in the whole list`, list?.numberOfItems === SANCOL_TEST_PRODUCTS && list.itemListElement.length === SANCOL_TEST_PRODUCTS - batch && list.itemListElement[0].position === batch + 1 && !/"(offers|price|gtin|sku|aggregateRating)"/.test(JSON.stringify(ld)), JSON.stringify(list).slice(0, 200));
  }
  check("a page past the end is Not found", (await get("/collections/zz-test-sanicol-aria/page/3/")).status === 404);
  check("the first page has one address", (await get("/collections/zz-test-sanicol-aria/page/1/")).status === 404);
  check("staging stays out of search engines", /<meta name=['"]robots['"] content=['"][^'"]*noindex/.test((await get("/collections/zz-test-sanicol-aria/")).html));
  const basins = await api(family, { lang: "en", sub: "zz-test-sanicol-aria", views: "product", group: "fit", limit: 48 });
  const top = basins.group?.choices.find((choice) => choice.text === "On top");
  const washbasins = Array.from({ length: SANCOL_TEST_PRODUCTS }, (_, k) => k + 1).filter((i) => i % kinds.length === 1).length;
  check("a washbasin documented as countertop is «On top», with the number of its products", top?.n === washbasins, JSON.stringify(basins.group?.choices));
  const later = await api(family, { lang: "en", sub: "zz-test-sanicol-aria", views: "product", q: "zzar26" });
  check("a code of the second batch is found from the first page's route", later.totals?.product === 1 && /zz-test-sanicol-aria-26/.test(later.views.product.html), JSON.stringify(later.totals));

  // -------------------------------------------------------------------------------- a change, and its card
  const changed = read("products/zz-test-sanicol-aria-01.json");
  changed.name = "Aria Prova Uno";
  changed.type = { el: "Λεκάνη δοκιμής", en: "Test WC" };
  write("products/zz-test-sanicol-aria-01.json", changed);
  const third = importAll();
  check("a changed product is the one record updated", /Success: 0 created, 1 updated/.test(third.out), third.out.slice(-300));
  const after = await get("/en/collections/zz-test-sanicol-aria/");
  check("its card shows the change with no purge by hand", /&quot;name&quot;:&quot;Aria Prova Uno&quot;/.test(after.html));

  // ---------------------------------------------------------------------------------------------- budgets
  for (const path of ["/collections/ceramica-cielo-itaca/", "/en/collections/ceramica-cielo-itaca/", "/collections/zz-test-sanicol-aria/", "/collections/zz-test-sanicol-aria/page/2/"]) {
    const page = await get(path);
    const metric = lastMetric(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    check(`${path}: ${metric?.record_queries} queries read a whole record, ${metric?.queries} queries in all, within the budget`, metric !== null && metric.record_queries <= budgets.record_queries && metric.queries <= budgets.queries, JSON.stringify(metric));
    check(`${path}: at most one batch of products`, cards(page.html).length <= batch);
  }

  // ---------------------------------------------------------------------------------------------- retirement
  for (let i = 1; i <= SANCOL_TEST_PRODUCTS; i++) unlinkSync(join(dir, `products/zz-test-sanicol-aria-${String(i).padStart(2, "0")}.json`));
  unlinkSync(join(dir, "collections/zz-test-sanicol-aria.json"));
  importAll();
  // More than the command's guard of 25 at once: the number is said, as the command asks.
  const dry = wp(["afd", "retire", "--dry-run", `--dir=${dir}`, `--max=${SANCOL_TEST_PRODUCTS + 1}`]);
  const proposed = dry.out.split("\n").map(line => line.trim()).filter(line => /^(product|collection) /.test(line));
  const expected = Array.from({ length: SANCOL_TEST_PRODUCTS }, (_, i) => `product zz-test-sanicol-aria-${String(i + 1).padStart(2, "0")}`);
  check("the retirement dry run lists every missing ID, including those after the first 20",
    dry.ok && proposed.sort().join("\n") === ["collection zz-test-sanicol-aria", ...expected].join("\n"), dry.out.slice(-500));
  const retired = wp(["afd", "retire", `--dir=${dir}`, `--max=${SANCOL_TEST_PRODUCTS + 1}`]);
  check(`wp afd retire retires the ${SANCOL_TEST_PRODUCTS + 1} and builds the listings`, retired.ok && new RegExp(`${SANCOL_TEST_PRODUCTS + 1} record\\(s\\) retired`).test(retired.out) && /sanitary-collection: build \d+ published/.test(retired.out), retired.out.slice(-400));
  check("the retired collection's address is redirected", (await get("/collections/zz-test-sanicol-aria/")).status === 301);
  check("and its later page is gone", [301, 404].includes((await get("/collections/zz-test-sanicol-aria/page/2/")).status));
  check("wp afd verify passes after the retirement", wp(["afd", "verify", `--dir=${dir}`]).ok);
}
