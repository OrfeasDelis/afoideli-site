// The tile collection page, v2 (docs/locks/tile-collection.md, D-180), on a real WordPress: what the server's HTML must
// hold before any script, on the pilot (Florim SensiTerre) and on the regression records of the merged design (#103),
// then every tile collection of the catalogue in both languages, and the pilot's budgets. tests/wp/run.mjs runs it
// after 00-engine.mjs, which has imported the copy of content/. It changes no record.
import { readFileSync, readdirSync } from "node:fs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const section = (html, id) => (html.match(new RegExp(`<section[^>]*\\bid="${id}"[\\s\\S]*?</section>`)) || [""])[0];
const jsonLd = (html) => [...html.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((match) => match[1]).join("\n");

export default async function tileCollection({ ROOT, check, read, get, lastMetric, gzipSync, join, dir }) {
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.collection;
  const codesOf = (record) => Object.values(record.formats || {}).flat().flatMap((row) => Object.values(row.codes || {}).filter(Boolean));

  // ------------------------------------------------------------------------------------------ the pilot, both languages
  const pilot = read("collections/florim-sensiterre.json");
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const path = `${prefix}/collections/florim-sensiterre/`;
    const page = await get(path);
    const html = page.html;
    check(`${lang}: the pilot answers 200`, page.status === 200, String(page.status));
    check(`${lang}: one h1, the collection's name`, count(html, /<h1\b/g) === 1 && /<h1[^>]*>SensiTerre<\/h1>/.test(html));
    check(`${lang}: the maker links to its profile, the trail to the category and its look`,
      html.includes(`href="http://localhost`) && new RegExp(`href="[^"]*${prefix}/brands/florim/"`).test(html) && new RegExp(`href="[^"]*${prefix}/categories/tiles/"`).test(html));
    check(`${lang}: the opener is text then room (identity, room, summary, facts in one column)`,
      /class="tc-intro shell[^"]*"[\s\S]*class="tc-trail"[\s\S]*class="identity"[\s\S]*class="tc-room"[\s\S]*class="type-body-lg tc-lead"[\s\S]*class="tc-facts/.test(html));
    check(`${lang}: an enlarged room's caption links the article it shows, and the page prints no caption (D-218)`, !/<figcaption class="tc-key"/.test(html) && /<dialog class="tc-viewer"[\s\S]*<a class="tc-floor" href="[^"]*\?col=[^"]*&(?:amp|#038);sur=[^"]*&(?:amp|#038);cod=\d+#sizes"/.test(html));
    const index = (html.match(/<nav class="tc-index shell"[\s\S]*?<\/nav>/) || [""])[0];
    check(`${lang}: a static page index with the question about the collection`,
      index !== "" && !/SectionNav/.test(index) && !/href="#(?:range|sizes)"/.test(index) && /href="#products"/.test(index) && /href="#documents"/.test(index) && /class="ask-collection" href="#enquiry" data-request="collection"/.test(index));
    const all = codesOf(pilot);
    const range = section(html, "range");
    check(`${lang}: every article code of the record is a radio of the range, once (${all.length})`,
      all.length === 120 && all.every((code) => count(range, new RegExp(`name="article" value="${code}"`, "g")) === 1));
    check(`${lang}: 781549 and 781494 are in the server's HTML with their rows`,
      /<tr data-size="60x120.cm" data-siz="60x120-cm" data-thk="20-mm">(?:(?!<\/tr>)[\s\S])*value="781549"/.test(range) && /value="781494"/.test(range));
    check(`${lang}: the surfaces are a choice, the six of the record`, count(range, /<input type="radio" name="surface"/g) === pilot.surfaces.length);
    check(`${lang}: the opening colour is chosen and named once, the range heading is visually hidden (D-218)`,
      /<h2 class="ad-sr" id="range-title">/.test(range) && /name="colour" value="sabbia" checked/.test(range) && count(range, /<span class="tc-name type-fact">Sabbia<\/span>/g) === 1 && !/tone-title/.test(range));
    check(`${lang}: every code is under one closed fold, after the choices (D-211)`, /<details class="tc-codes[^"]*"(?![^>]*\bopen\b)[^>]*>/.test(range) && range.indexOf("tc-codes") > range.indexOf('id="sizes"') && range.indexOf("tc-codes") < range.indexOf('name="article"'));
    check(`${lang}: the size is a choice of its own`, /<fieldset[^>]*id="sizes"/.test(range));
    check(`${lang}: one picture, not drawn to size, and its board action, with its dialog`,
      !/view-modes|tc-compare/.test(range) && /<a class="tc-sample"[^>]*>\s*<span class="cutout"><img/.test(range) && /class="board-open"/.test(range) && /<dialog class="board-dialog"/.test(range));
    check(`${lang}: the actions row is the family's own, not .tc-tools (no second board action)`, /class="fb-actions tc-actions"/.test(range) && !/tc-tools/.test(html));
    check(`${lang}: the action carries the request type of the record`, /data-request="tile" data-type="samples"/.test(range));
    const intro = (html.match(/<section class="tc-intro[\s\S]*?<\/section>/) || [""])[0];
    check(`${lang}: no save plus for the collection itself`, intro !== "" && !/SaveToggle|savebtn/.test(intro));
    const products = section(html, "products");
    check(`${lang}: eight product cards, each a link to its sheet, with no arrow and no brand (D-218)`, count(products, /<h3 class="ad-card__name"><a href="[^"]*\/products\/florim-sensiterre-[^"]+\/">[^<]+<\/a>/g) === 8 && !/fb-go|ad-card__brand/.test(products));
    const documents = section(html, "documents");
    check(`${lang}: the technical table's 22 rows and the files, without script`, count(documents, /<tr><th scope="row">/g) === 22 && /class="spec-files"/.test(documents) && count(documents, /data-request="document"/g) === 2);
    check(`${lang}: canonical without a query, the two languages and x-default`,
      new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/florim-sensiterre/"`).test(html) && /hreflang="el"/.test(html) && /hreflang="en"/.test(html) && /hreflang="x-default"/.test(html));
    const ld = jsonLd(html);
    check(`${lang}: structured data: a CollectionPage and a BreadcrumbList, nothing sold`, /"CollectionPage"/.test(ld) && /"BreadcrumbList"/.test(ld) && !/"Product"|"offers"|"price"|"aggregateRating"|"gtin/.test(ld));
    check(`${lang}: the review site is not indexable`, /<meta name=['"]robots['"] content=['"]noindex/.test(html));

    const deep = await get(`${path}?col=sabbia-grana&sur=smart-in-out-r11-ptv&cod=781549`);
    check(`${lang}: a deep link opens on its article, the canonical stays the page's own`,
      /value="781549"[^>]*checked/.test(deep.html) && new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/florim-sensiterre/"`).test(deep.html));
    const bad = await get(`${path}?col=x&sur=y&cod=000`);
    check(`${lang}: an unknown article link still answers 200 on the opening choice`, bad.status === 200 && /value="781531"[^>]*checked/.test(bad.html));
  }

  // ------------------------------------------------------------------------------- the regression records of #103
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const filati = (await get(`${prefix}/collections/florim-i-filati/`)).html;
    check(`${lang}: I Filati: 34 colours with the name filter, 102 codes, no product section or link`,
      count(filati, /class="tc-slab[" ]/g) === 34 && /class="tc-palette extended"/.test(filati) && /class="find-colour" hidden/.test(filati) &&
      count(filati, /name="article" value=/g) === 102 && !/id="products"/.test(filati) && !/href="#products"/.test(filati));
    const rocks = (await get(`${prefix}/collections/kronos-rocks/`)).html;
    check(`${lang}: Kronos Rocks: two swatches, 16 codes, metric and imperial sizes and «Grip», no surface photograph`,
      count(rocks, /class="tc-slab[" ]/g) === 2 && count(rocks, /name="article" value=/g) === 16 && /32"x72"/.test(rocks.replace(/&quot;|&#0?34;/g, '"')) && /Grip/.test(section(rocks, "range")) && !/data-picture=/.test(rocks));
    const icon = (await get(`${prefix}/collections/wow-design-icon/`)).html;
    check(`${lang}: WOW Design Icon: the whole piece, no size matrix, two linked products`,
      /class="tc-work no-formats by-colour"/.test(icon) && !/id="sizes"/.test(icon) && count(section(icon, "products"), /<h3 class="ad-card__name"><a href=/g) === 2 && /class="board-open"/.test(icon));
    const lunaris = (await get(`${prefix}/collections/ceramica-sant-agostino-lunaris/`)).html;
    check(`${lang}: Lunaris: CSALUNWK12 carries its own photograph, apart from the White chip`,
      /value="CSALUNWK12"[^>]*data-picture="[^"]*kry[^"]*"/i.test(lunaris));
  }

  // --------------------------------------------------------------------------- every tile collection, both languages
  const tiles = readdirSync(join(dir, "collections")).filter((file) => file.endsWith(".json")).map((file) => read(`collections/${file}`)).filter((record) => record.category === "tiles");
  let broken = [];
  for (const record of tiles) {
    const codes = codesOf(record);
    for (const prefix of ["", "/en"]) {
      const page = await get(`${prefix}/collections/${record.slug}/`);
      const range = section(page.html, "range");
      const ok = page.status === 200 && count(page.html, /<h1\b/g) === 1 && /class="tc-index shell"/.test(page.html) &&
        codes.every((code) => range.includes(`name="article" value="${code.replace(/&/g, "&amp;").replace(/"/g, "&quot;")}"`));
      if (!ok) broken.push(`${prefix || "/el"} ${record.slug} ${page.status}`);
    }
  }
  check(`all ${tiles.length} tile collections answer in both languages with one h1, the index and every code`, tiles.length > 100 && broken.length === 0, broken.slice(0, 5).join("; "));

  // ---------------------------------------------------------------------------------------------- budgets
  for (const path of ["/collections/florim-sensiterre/", "/en/collections/florim-sensiterre/"]) {
    const page = await get(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the HTML budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    const metric = lastMetric(path);
    // The record reads are over the page type's budget since before v2 (the lock's part 4, "Older pages to follow up");
    // the v2 build adds none: the number is held where it stands.
    check(`${path}: ${metric?.queries} queries, ${metric?.record_queries} that read a record, no more than before v2`, metric !== null && metric.queries <= budgets.queries && metric.record_queries <= 12, JSON.stringify(metric));
  }
}
