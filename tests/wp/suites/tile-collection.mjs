// The tile collection page, one picker (docs/locks/tile-collection.md, D-221), on a real WordPress: what the server's HTML
// must hold before any script, on the pilot (Florim SensiTerre) and on records unlike it, then every tile collection of
// the catalogue in both languages, the decors' own addresses, what a request names, and the budgets. tests/wp/run.mjs
// runs it after 00-engine.mjs, which has imported the copy of content/. It changes no record.
// tests/browser/tile-configurator.mjs holds what the script does.
import { readFileSync, readdirSync } from "node:fs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const element = (html, tag, id) => (html.match(new RegExp(`<${tag}[^>]*\\bid="${id}"[\\s\\S]*?</${tag}>`)) || [""])[0];
const jsonLd = (html) => [...html.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((match) => match[1]).join("\n");
const escaped = (text) => text.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");

export default async function tileCollection({ ROOT, check, read, get, wp, base, lastMetric, gzipSync, join, dir }) {
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.collection;
  const codesOf = (record) => Object.values(record.formats || {}).flat().flatMap((row) => Object.values(row.codes || {}).filter(Boolean));
  const products = readdirSync(join(dir, "products")).filter((file) => file.endsWith(".json")).map((file) => read(`products/${file}`));
  const picture = (html) => (html.match(/<img class="pk-img" src="([^"]+)"/) || [])[1] || "";
  const chosen = (html, name) => (html.match(new RegExp(`<a (?:href="[^"]*" )?class="${name}"[^>]*aria-current="true"[^>]*>`)) || [""])[0];

  // ------------------------------------------------------------------------------------------ the pilot, both languages
  const pilot = read("collections/florim-sensiterre.json");
  const decors = products.filter((product) => product.collection === pilot.id);
  const variants = decors.flatMap((product) => product.variants?.map((variant) => variant.code) ?? codesOf({ formats: { _: product.formats } }));
  const pieces = (pilot.pieces ?? []).flatMap((piece) => piece.articles.map((article) => article.code));
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const path = `${prefix}/collections/florim-sensiterre/`;
    const page = await get(path);
    const html = page.html;
    check(`${lang}: the pilot answers 200`, page.status === 200, String(page.status));
    check(`${lang}: one h1, the collection's name; one main`, count(html, /<h1\b/g) === 1 && /<h1[^>]*>SensiTerre<\/h1>/.test(html) && count(html, /<main\b/g) === 1);
    check(`${lang}: the maker links to its profile, the trail to the category`, new RegExp(`href="[^"]*${prefix}/brands/florim/"`).test(html) && new RegExp(`href="[^"]*${prefix}/categories/tiles/"`).test(html));
    const range = element(html, "section", "range");
    check(`${lang}: the picture, then the name, then the choices: kinds, colours, textures, sizes, files, the actions`,
      /class="pk-stage"[\s\S]*class="pk-intro[\s\S]*class="pk-tabs"[\s\S]*class="pk-swatches"[\s\S]*class="pk-textures"[\s\S]*id="sizes"[\s\S]*id="files"[\s\S]*class="pk-actions"/.test(range));
    const all = codesOf(pilot);
    const sizes = element(html, "details", "sizes");
    check(`${lang}: every article of the record is one link by its code, with its size, surface and thickness (${all.length})`,
      all.length === 120 && all.every((code) => count(sizes, new RegExp(`<a href="\\?cod=${code}" data-code="${code}"`, "g")) === 1) &&
      new RegExp('data-code="781549"[^>]*><b>60×120.cm</b> <i></i> <span>Smart In&amp;Out - R11 \\+ PTV</span> <span>20.mm</span> <small>781549</small>').test(sizes));
    check(`${lang}: the folds are closed at entry`, !/<details[^>]*\sopen/.test(range));
    check(`${lang}: every decor article and every special piece's is a link by its code (${variants.length}, ${pieces.length})`,
      variants.length === 38 && [...variants, ...pieces].every((code) => count(range, new RegExp(`<a class="pk-chip" href="\\?cod=${code}"`, "g")) === 1));
    check(`${lang}: six colours, their textures, one chosen of each`, count(range, /class="pk-swatch"/g) === 6 && count(range, /data-col="[a-z-]+" data-tone=/g) === pilot.colours.length && /data-label="Sabbia"/.test(chosen(range, "pk-swatch")));
    check(`${lang}: it opens on its first photograph, preloaded, and no other of the gallery loads at once`,
      picture(html) !== "" && html.includes(`<link rel='preload'`) && count(element(html, "section", "gallery"), /<img (?![^>]*loading="lazy")/g) === 0);
    const gallery = element(html, "section", "gallery");
    check(`${lang}: every photograph of the record, each whole by its link, its articles named`, count(gallery, /class="pk-shot"/g) >= 2 && /class="pk-shown"><a href="\?cod=781531" data-code="781531"/.test(gallery));
    check(`${lang}: no technical table, no page of codes, no save plus for the collection`, !/<table/.test(html) && !/SaveToggle/.test(element(html, "main", "main")));
    check(`${lang}: the paperwork is one question with its choices`, count(html, /<input type="checkbox" name="doc"/g) >= 4 && /value="leed"/.test(html) && !/href="[^"]*"[^>]*>[^<]*(?:Download|Λήψη)/.test(range));
    check(`${lang}: its own sheet and script, and not the other categories'`, /tile-picker\.css/.test(html) && /tile-picker\.js/.test(html) && !/tile-collection\.(?:css|js)/.test(html));
    check(`${lang}: canonical without a query, the two languages and x-default`,
      new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/florim-sensiterre/"`).test(html) && /hreflang="el"/.test(html) && /hreflang="en"/.test(html) && /hreflang="x-default"/.test(html));
    const ld = jsonLd(html);
    check(`${lang}: structured data: a CollectionPage and a BreadcrumbList, nothing sold`, /"CollectionPage"/.test(ld) && /"BreadcrumbList"/.test(ld) && !/"Product"|"offers"|"price"|"aggregateRating"|"gtin/.test(ld));
    check(`${lang}: the review site is not indexable`, /<meta name=['"]robots['"] content=['"]noindex/.test(html));

    const own = new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/florim-sensiterre/"`);
    const deep = await get(`${path}?col=sabbia-grana&sur=smart-in-out-r11-ptv&cod=781549`);
    check(`${lang}: a deep link opens on its article, the canonical stays the page's own`, /<a href="\?cod=781549"[^>]*aria-current/.test(deep.html) && own.test(deep.html) && !/class="pk-invalid" role="status">/.test(deep.html));
    const cubo = await get(`${path}?cod=781841`);
    check(`${lang}: a decor's code opens the decor, its picture preloaded`, /data-group="decor"/.test(cubo.html) && /781841/.test(picture(cubo.html)) && /data-code="781841"/.test(chosen(cubo.html, "pk-chip")) && own.test(cubo.html));
    const mixed = await get(`${path}?col=cotone&sur=matte&cod=781841`);
    check(`${lang}: a code wins over other words of the address`, /data-group="decor"/.test(mixed.html) && /781841/.test(picture(mixed.html)));
    if (pieces.length) {
      const piece = await get(`${path}?cod=${pieces[0]}`);
      check(`${lang}: a special piece's code opens its drawing`, /data-group="piece"/.test(piece.html) && /data-look="drawing"/.test(piece.html));
    }
    const bad = await get(`${path}?col=x&sur=y&cod=000`);
    check(`${lang}: an unknown link answers 200 on the opening choice and says so`, bad.status === 200 && /<a href="\?cod=781531"[^>]*aria-current/.test(bad.html) && /class="pk-invalid" role="status">/.test(bad.html));
  }

  // -------------------------------------------------------------------------------------------- records unlike it
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const filati = (await get(`${prefix}/collections/florim-i-filati/`)).html;
    check(`${lang}: I Filati: 34 named colours with a finder, 102 articles, no kinds to switch`, count(filati, /class="pk-swatch"/g) === 34 && /class="pk-swatches pk-swatches--long"/.test(filati) && /class="pk-find" hidden/.test(filati) && count(element(filati, "details", "sizes"), /data-code="[^"]+"/g) === 102 && !/class="pk-tabs"/.test(filati));
    const rocks = (await get(`${prefix}/collections/kronos-rocks/`)).html;
    check(`${lang}: Kronos Rocks: two colours, 16 articles, centimetres with the language's decimals, «Grip» kept apart`,
      count(rocks, /class="pk-swatch"/g) === 2 && count(element(rocks, "details", "sizes"), /data-code="[^"]+"/g) === 16 && rocks.includes(lang === "en" ? "20.2×30.4" : "20,2×30,4") && /<i>Grip/.test(rocks));
    const icon = (await get(`${prefix}/collections/wow-design-icon/`)).html;
    check(`${lang}: WOW Design Icon: two models, no palette and no kinds to switch (D-228)`, !/pk-tabs|pk-swatches/.test(icon) && count(icon, /class="pk-piece[ "]/g) === 2);
    const lunaris = (await get(`${prefix}/collections/ceramica-sant-agostino-lunaris/?cod=CSALUNWK12`)).html;
    check(`${lang}: Lunaris: CSALUNWK12 opens on White's own photograph in Kry`, /kry/i.test(picture(lunaris)) && /data-sur="kry" aria-current="true"/.test(lunaris));
    const crush = (await get(`${prefix}/collections/kronos-crush/`)).html;
    check(`${lang}: Kronos Crush: no colour, no palette, no size; the request stands`, !/pk-swatches|id="sizes"|pk-tabs/.test(crush) && /class="pk-solid pk-request"/.test(crush));
  }

  // --------------------------------------------------------------------------- every tile collection, both languages
  const tiles = readdirSync(join(dir, "collections")).filter((file) => file.endsWith(".json")).map((file) => read(`collections/${file}`)).filter((record) => record.category === "tiles");
  const broken = [];
  for (const record of tiles) {
    const codes = [...codesOf(record), ...products.filter((product) => product.collection === record.id).flatMap((product) => codesOf({ formats: { _: product.formats } }))];
    for (const prefix of ["", "/en"]) {
      const page = await get(`${prefix}/collections/${record.slug}/`);
      const missing = codes.filter((code) => count(page.html, new RegExp(`<a (?:class="pk-chip" )?href="\\?cod=${escaped(encodeURIComponent(code))}"[^>]*data-code="${escaped(code)}" data-(?:sur|tone)=`, "g")) !== 1);
      const ok = page.status === 200 && count(page.html, /<h1\b/g) === 1 && count(page.html, /<main\b/g) === 1 && /<main id="main" class="site-main tp pk(?: pk--models)?"/.test(page.html) && missing.length === 0;
      if (!ok) broken.push(`${prefix || "/el"} ${record.slug} ${page.status} ${missing.slice(0, 3)}`);
    }
  }
  check(`all ${tiles.length} tile collections answer in both languages with one h1, one main and every article's link once`, tiles.length > 100 && broken.length === 0, broken.slice(0, 5).join("; "));

  // -------------------------------------------------------------------------------- the decors' own addresses, the request
  const wrong = [];
  for (const product of products.filter((one) => tiles.some((record) => record.id === one.collection))) {
    const codes = codesOf({ formats: { _: product.formats } });
    const code = codes.at(-1);
    const response = await fetch(`${base}/en/products/${product.slug}/${code ? `?cod=${encodeURIComponent(code)}` : ""}`, { redirect: "manual" });
    const to = response.headers.get("location") ?? "";
    const slug = tiles.find((record) => record.id === product.collection).slug;
    if (response.status !== 302 || !to.includes(`/en/collections/${slug}/?${code ? `cod=${encodeURIComponent(code)}` : ""}`) || (!code && !/\?(?:dec|cod)=/.test(to))) wrong.push(`${product.slug} ${response.status} ${to}`);
  }
  check("every tile decor's address leads to its choice on the collection's page (302 at review)", wrong.length === 0, wrong.slice(0, 3).join("; "));
  const asks = ["?cod=781549", "?cod=781841", ...(pieces.length ? [`?cod=${pieces[0]}`] : []), "?col=sabbia", "?doc=leed", "?cod=000", "?doc=nothing", "?cod=781841&col=sabbia"].map((query) => `/collections/florim-sensiterre${query}`);
  const resolved = wp(["eval", `echo wp_json_encode( array_map( 'afoideli_enquiry_resolve', json_decode( '${JSON.stringify(asks)}', true ) ) );`]);
  const names = resolved.ok ? JSON.parse(resolved.out.trim().split("\n").pop()) : [];
  check("a request names a tile, a decor, a special piece, a colour and a document by the record; anything else names nothing",
    names[0]?.key === "/collections/florim-sensiterre?col=sabbia-grana&sur=smart-in-out-r11-ptv&cod=781549" && /Cubo · Rosato \/ Amaranto \/ Carbone · .*781841$/.test(names[1]?.label) &&
    names.slice(-3).every((name) => name === null) && names.slice(0, -3).every((name) => name?.label.startsWith("Florim SensiTerre · ")), resolved.out.slice(-600));

  // ---------------------------------------------------------------------------------------------- budgets
  for (const path of ["/collections/florim-sensiterre/", "/en/collections/florim-sensiterre/"]) {
    const page = await get(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the HTML budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    const metric = lastMetric(path);
    // The collection, its maker, the two showrooms of the band, and one query for all of its decors.
    check(`${path}: ${metric?.queries} queries, ${metric?.record_queries} that read a record`, metric !== null && metric.queries <= budgets.queries && metric.record_queries <= 5, JSON.stringify(metric));
  }
}
