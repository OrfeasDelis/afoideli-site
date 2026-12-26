// The mirrors (D-233) on a real WordPress: the published catalogue, one collection and its printed codes, with nothing to
// choose; then the invented mirrors of tests/fixtures/mirrors.mjs, imported, filtered, paged and withdrawn; and nothing of
// the design's samples anywhere. tests/wp/run.mjs runs it.
import { spawnSync } from "node:child_process";
import { readFileSync, readdirSync, unlinkSync } from "node:fs";
import { MAKERS, mirrorRecords } from "../../fixtures/mirrors.mjs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const main = (html) => html.slice(html.indexOf("<main"), html.indexOf("</main>"));
const cards = (html) => [...html.matchAll(/<article class="td-card" data-id="([^"]+)"/g)].map((match) => match[1]);
const names = (html) => cards(html).map((id) => id.replace(/^zz-mirror-/, "")).sort().join();
const plain = (text) => text.replace(/&(?:amp|#038);/g, "&");
const inputs = (html) => Object.fromEntries([...html.matchAll(/<input type="checkbox" name="([a-z]+)" value="([^"]+)"([^>]*)><span>([^<]*?) <small>(\d+)<\/small>/g)].map(([, group, key, state, , n]) => [`${group}=${key}`, state.includes("checked") ? `${n}!` : state.includes("disabled") ? `${n}-` : n]));
const NOISE = /<b>(?:Warning|Notice|Fatal error|Deprecated)<\/b>/;
const CODES = ["collage212", "collage213", "collage221", "collage225", "collage227", "collage252", "collage252b", "collage305", "collage307", "collage309", "collage314a", "collage314c", "collage317", "collage318", "collage350", "collage353", "COLLAGE353W", "collage354", "COLLAGE354W", "collage356", "collage365"];

export default async function mirrors({ ROOT, check, read, write, get, wp, importAll, lastMetric, gzipSync, join, dir }) {
  const budget = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.list;
  const of = (type) => readdirSync(join(dir, type)).filter((file) => file.endsWith(".json")).map((file) => read(`${type}/${file}`));
  const filed = Object.fromEntries(of("collections").map((record) => [record.id, record.category]));
  const ranges = of("collections").filter((record) => record.category === "mirrors" || record.alsoIn?.includes("mirrors"));
  const models = of("products").filter((record) => (record.category ?? filed[record.collection]) === "mirrors");
  const within = (path, html) => {
    const metric = lastMetric("/categories/mirrors/");
    check(`${path}: no whole record is read, ${metric?.queries} queries, ${Buffer.byteLength(html)} B`, metric !== null && metric.record_queries <= budget.record_queries && metric.queries <= budget.queries && Buffer.byteLength(html) <= budget.html_bytes && gzipSync(html).length <= budget.html_gzip_bytes, JSON.stringify(metric));
  };

  // ---------------------------------------------------------------- what is published
  check("the published mirrors are Collage, and no product", ranges.map((record) => record.id).join() === "antonio-lupi-collage" && models.length === 0);
  for (const root of ["", "/en"]) {
    const path = `${root}/categories/mirrors/`;
    const { status, html } = await get(path);
    const page = main(html);
    check(`${path}: one h1, one photograph, linked to Collage`, status === 200 && !NOISE.test(html) && count(html, /<h1\b/g) === 1 && count(page, /<img\b/g) === 1 && /<a class="tl-room" data-current href="[^"]*\/collections\/antonio-lupi-collage\/"/.test(page));
    check(`${path}: nothing to choose, nothing twice`, !/tl-steps|tl-bar|tl-looks|tl-filter|tl-views|td-card|td-makers|id="results"|application\/json/.test(page) && !/tile-category\.js|catalogue-category\.js/.test(html));
    check(`${path}: the maker's profile, the collection and its 21 references`, page.includes(`${root}/brands/antonio-lupi/"`) && new RegExp(`${root}/collections/antonio-lupi-collage/#references">21 `).test(page) && !/save|SaveToggle/i.test(page));
    check(`${path}: its canonical, both languages, open to search engines of a public site as any category`, new RegExp(`<link rel="canonical" href="[^"?]*${root}/categories/mirrors/"`).test(html) && count(html, /hreflang="(?:el|en)"/g) >= 2);
    const ld = JSON.parse(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/.exec(html)?.[1] ?? "{}");
    const list = ld["@graph"]?.find((node) => node["@type"] === "CollectionPage")?.mainEntity;
    check(`${path}: the structured data lists the one collection and sells nothing`, list?.numberOfItems === 1 && list.itemListElement.length === 1 && !/"(?:Offer|price|Product|aggregateRating)"/.test(JSON.stringify(ld)));
    check(`${path}: words the page does not hold are ignored`, cards((await get(`${path}?line=cabinet&shape=round&light=led`)).html).length === 0 && /mi-lone/.test((await get(`${path}?shape=round&choose=filters`)).html));
    check(`${root || "/el"}: the menu has no kinds of mirrors to choose`, !/categories\/mirrors\/\?line=/.test(html));
    within(path, html);

    // Collage: the codes as printed, none a product.
    const at = `${root}/collections/antonio-lupi-collage/`;
    const collage = (await get(at)).html;
    const listed = [...collage.matchAll(/\?cod=([^"#]+)#references"[^>]*>([^<]+)<\/a>/g)].map((match) => match[2]);
    check(`${at}: the 21 codes as printed, in their order`, listed.join() === CODES.join());
    check(`${at}: both constructions stand at the collection, no code and no file claimed`, /5[.,]4/.test(collage) && /4[.,]2/.test(collage) && !/tc-code-chosen/.test(collage) && !/href="[^"]*\.pdf"/.test(main(collage)));
    for (const [typed, code] of [["collage353", "collage353"], ["COLLAGE353W", "COLLAGE353W"], ["collage353w", "COLLAGE353W"], ["COLLAGE354", "collage354"], ["Collage354W", "COLLAGE354W"], ["collage252", "collage252"], ["COLLAGE252B", "collage252b"], ["collage314A", "collage314a"], ["collage314c", "collage314c"], ["collage35", ""], ["collage353x", ""]]) {
      const { html: found } = await get(`${at}?cod=${typed}`);
      check(`${at}?cod=${typed}: ${code || "no code"}`, (/tc-code-chosen"[^>]*><b>([^<]+)/.exec(found)?.[1] ?? "") === code && /<link rel="canonical" href="[^"?]*antonio-lupi-collage\/"/.test(found));
      if (code !== "") {
        const answer = await get(`/wp-json/afd/v1/search?lang=${root === "" ? "el" : "en"}&q=${typed}`);
        check(`the search for ${typed} leads to ${code}`, answer.html.replaceAll("\\/", "/").includes(`/collections/antonio-lupi-collage?cod=${code}#references"`), answer.html.slice(0, 300));
      }
    }
  }
  check("later pages that do not exist are Not found", (await get("/categories/mirrors/page/2/")).status === 404 && (await get("/categories/mirrors/products/page/2/")).status === 404 && (await get("/categories/mirrors/page/1/")).status === 404);

  // ---------------------------------------------------------------- the design's samples are nowhere
  // git grep answers 1 where it finds nothing.
  const search = spawnSync("git", ["-C", ROOT, "grep", "-lIiE", "prodotti-pdf/(ARSP[A-Z]*|SPETL|CASPC[OT]|MASPRE|SPORC?L|THSPCC)\\.pdf|mirrors-lamps/(circus|teca)|al_showroom_20[0-9_]+circus|___teca_06|products/mirrors/mirror\\+with|Δείγμα για την προεπισκόπηση|Design sample", "--", "content", "web", "schema", "generated"], { encoding: "utf8", maxBuffer: 1 << 26 });
  check("no reference, picture or code of the design's samples is in the records, the theme or the plugin", search.status === 1 && search.stdout === "", search.stdout + search.stderr);

  // ---------------------------------------------------------------- mirrors arrive
  const files = mirrorRecords({ maker: read("brands/antonio-lupi.json") });
  for (const [file, record] of Object.entries(files)) write(file, record);
  const made = Object.keys(files).filter((file) => file.startsWith("collections/")).length;
  const added = Object.keys(files).filter((file) => file.startsWith("products/")).length;
  const first = importAll();
  check("the invented mirrors import", / 0 failed/.test(first.out), first.out.slice(-800));
  check("a second import changes nothing", / 0 created, 0 updated/.test(importAll().out));

  for (const root of ["", "/en"]) {
    const path = `${root}/categories/mirrors/`;
    const ask = async (query) => (await get(`${path}?${query}`)).html;
    const { html } = await get(path);
    const page = main(html);
    check(`${path}: opens on the collections, 24 of ${made + 1}, one h1`, !NOISE.test(html) && count(html, /<h1\b/g) === 1 && cards(html).length === 24 && /tile-category\.js/.test(html) && !/type="checkbox"/.test(page));
    const line = [...page.matchAll(/data-look="([^"]+)"/g)].map((match) => match[1]);
    const menu = [...plain(html).matchAll(/categories\/mirrors\/\?line=([a-z]+)&view=products#browse"[^>]*>([^<]+)</g)].map((match) => [match[1], match[2]]);
    check(`${path}: the line and the menu say the five kinds, in one order`, line.join() === "all,wall,ceiling,cabinet,shelf,decorative" && [...new Map(menu)].slice(0, 5).map(([key]) => key).join() === "wall,ceiling,cabinet,shelf,decorative", JSON.stringify(menu));
    check(`${path}: each maker by its profile, and nothing to save on a card`, Object.keys(MAKERS).every((id) => page.includes(`${root}/brands/${id}/"`)) && !/tc-save|data-save|SaveToggle/.test(page));
    within(path, html);

    const every = new Set();
    for (const [start, held] of [[path, made + 1], [`${path}?view=products`, added + 2]]) {
      const seen = [];
      let next = start;
      while (next) {
        const answer = (await get(next)).html;
        seen.push(...cards(answer));
        const more = /class="td-page"><a href="([^"]+)"/.exec(answer)?.[1];
        next = more ? new URL(plain(more)).pathname + new URL(plain(more)).search : "";
      }
      check(`${start}: each of ${held} once, by plain links`, seen.length === held && new Set(seen).size === held, String(seen.length));
      seen.forEach((id) => every.add(id));
    }
    check(`${path}: a model of no stated kind is in All`, every.has("zz-mirror-silent-silent-m"));

    // The kinds: one each, the cabinet on the wall under its own.
    const kinds = {};
    for (const kind of ["ceiling", "cabinet", "shelf", "decorative"]) kinds[kind] = names(await ask(`line=${kind}&view=products`));
    check(`${path}: each kind holds its own`, kinds.ceiling === "drop-drop-m" && kinds.cabinet === "duo-duo-box-m" && kinds.shelf === "ledge-ledge-m" && kinds.decorative === "antonio-lupi-collage,print", JSON.stringify(kinds));
    check(`${path}: the kind shown is marked on the line and in the menu`, count(await ask("line=cabinet&view=products"), /line=cabinet[^>]*aria-current="page"/g) === 2);
    const mounted = cards(await ask("mount=wall&set=zz-mirror-duo"));
    check(`${path}: what goes on the wall includes the cabinet`, mounted.length === 2);
    check(`${path}: a selection opens on the models, and the collections stay a link away`, names(await ask("shape=oval")) === "duo-duo-plain-m" && names(await ask("shape=oval&view=collections")) === "duo");

    // One version of one model meets every choice.
    const lit = names(await ask("shape=round&light=led&view=products"));
    check(`${path}: round with LED: the optional light, and the one lit when narrow`, lit === "orbit-orbit-m,split-split-m", lit);
    check(`${path}: round without a light: the same two, once each`, names(await ask("shape=round&light=unlit")) === "orbit-orbit-m,split-split-m" && names(await ask("shape=round&light=led&light=unlit")) === "orbit-orbit-m,split-split-m");
    check(`${path}: lit and over 90 cm: no version is both`, cards(await ask("light=led&width=wide")).length === 0 && names(await ask("light=unlit&width=wide")) === "split-split-m");
    check(`${path}: an unstated light meets neither choice`, !/drop|silent|plain-m|collage|print/.test(names(await ask("light=led"))) && !/drop|silent|duo-plain|collage|print/.test(names(await ask("light=unlit&line=ceiling&view=products")) + names(await ask("light=unlit&set=zz-mirror-duo"))));
    check(`${path}: two widths of one model count it once`, names(await ask("width=small&width=wide&line=ceiling")) === "drop-drop-m");
    check(`${path}: 50 cm is up to 50, 50.5 the next, 90 not over 90`, names(await ask("width=small&line=cabinet")) === "duo-duo-box-m" && names(await ask("width=medium&set=zz-mirror-duo")) === "duo-duo-plain-m" && !/ledge|orbit/.test(names(await ask("width=wide"))));

    // The filters.
    const open = await ask("choose=filters&line=wall&shape=round");
    const held = inputs(open);
    check(`${path}: the open filters count models under the other choices`, held["shape=round"] === "2!" && held["shape=oval"] === "1" && held["light=led"] === "2" && held["frame=metal"] === "0-" && held["set=zz-mirror-split"] === "1" && held["maker=zz-mirror-beta"] === "0-" && !("set=zz-mirror-drop" in held), JSON.stringify(held).slice(0, 700));
    check(`${path}: a group that cannot narrow is left out`, !Object.keys(held).some((key) => key.startsWith("mount=")));
    check(`${path}: a half centimetre opens the words of its group`, main(await ask("choose=filters")).includes(root === "" ? "Πάνω από 50 έως 70 cm" : "Over 50 to 70 cm") && main(await ask("choose=filters")).includes("71–90 cm"));
    check(`${path}: the form keeps the kind and opens the models`, /<input type="hidden" name="line" value="wall">/.test(open) && /<input type="hidden" name="view" value="products">/.test(open));
    within(`${path}?choose=filters`, open);
    const none = await ask("light=led&width=wide");
    check(`${path}: nothing found says so, with a way out`, /class="td-empty"/.test(none) && /class="tl-clear"/.test(none));
    const chips = plain(await ask("shape=round&light=led&line=wall&view=products"));
    check(`${path}: each choice can be taken out, the rest kept`, chips.includes(`${path}?line=wall&light=led&view=products#browse"`) && chips.includes(`${path}?line=wall&shape=round&view=products#browse"`));
    check(`${path}: a kind the choices leave empty opens alone`, chips.includes(`${path}?line=ceiling&view=products#browse"`) && !chips.includes("line=ceiling&shape"));
    const twin = root === "" ? "/en" : "";
    check(`${path}: the other language keeps the selection; search engines get the path alone`, new RegExp(`${twin}/categories/mirrors/\\?line=wall&shape=round&light=led&view=products`).test(chips) && /<meta name=.robots.[^>]*noindex/.test(chips) && /<link rel="canonical" href="[^"?]*\/categories\/mirrors\/"/.test(chips));
    const second = (await get(`${path}products/page/2/?light=unlit`)).html;
    check(`${path}: a later page keeps the filters`, cards(second).length > 0 && /canonical" href="[^"?]*\/mirrors\/products\/page\/2\/"/.test(second) && (await get(`${path}products/page/2/?shape=round`)).status === 404);
    const maker = (await get(`${root}/brands/zz-mirror-beta/`)).html;
    check(`${root}/brands/zz-mirror-beta/: the maker's page has its mirrors`, maker.includes("/collections/zz-mirror-duo/") && maker.includes("/collections/zz-mirror-print/"));
    const model = await get(`${root}/products/zz-mirror-orbit-orbit-m/`);
    check(`${root}/products/…: a model has the site's product page, with its request and its list`, model.status === 200 && /class="site-main fb-product ps"/.test(model.html) && model.html.includes(`${root}/collections/zz-mirror-orbit/`));
  }

  // The other categories of the family have none of it.
  const accessories = (await get("/categories/accessories/")).html;
  check("no other category shows a mirror or its filters", !/zz-mirror|name="(?:shape|mount|light|frame|width)"/.test(main((await get("/categories/accessories/?choose=filters")).html)) && !/zz-mirror/.test(main(accessories)) && !/zz-mirror/.test(main((await get("/categories/furniture/")).html)));
  const sitemap = wp(["eval", "echo wp_json_encode( array_map( static fn( $u ) => $u['loc'], ( new WP_Sitemaps_Taxonomies() )->get_url_list( 1, 'afd_category' ) ) );"]).out;
  check("the sitemap holds the category's path and no selection", /categories\\?\/mirrors/.test(sitemap) && !/line=|view=/.test(sitemap), sitemap.slice(-300));

  // Each address they leave gets its redirect, as a withdrawn record's must.
  const redirects = Object.keys(files).flatMap((file) => ["", "/en"].map((root) => ({ from: `${root}/${file.slice(0, -5)}`, to: `${root}/${file.startsWith("brands/") ? "brands" : "categories/mirrors"}` })));
  write("site/redirects.json", [...read("site/redirects.json"), ...redirects]);
  for (const file of Object.keys(files)) unlinkSync(join(dir, file));
  check("withdrawn, they leave the category and the menu", wp(["afd", "retire", "--max=120", `--dir=${dir}`]).ok && importAll().ok && /mi-lone/.test((await get("/categories/mirrors/")).html) && !/zz-mirror|mirrors\/\?line=/.test((await get("/categories/mirrors/")).html) && (await get("/collections/zz-mirror-duo/")).status !== 200);
  check("wp afd verify passes after the mirrors came and went", wp(["afd", "verify", `--dir=${dir}`]).ok);
}
