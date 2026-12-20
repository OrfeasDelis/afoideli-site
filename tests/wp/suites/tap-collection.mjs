// The tap collection page, v2 (docs/locks/tap-collection.md, D-182), on a real WordPress: what the server's HTML must
// hold before any script, on the pilot (Fantini Nostromo) and on the family's other collections, in both languages,
// and the pilot's budgets. tests/wp/run.mjs runs it after 00-engine.mjs, which has imported the copy of content/. It
// changes no record.
import { readFileSync, readdirSync } from "node:fs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const between = (html, start, end) => {
  const from = html.indexOf(start);
  const to = from < 0 ? -1 : html.indexOf(end, from);
  return from < 0 ? "" : html.slice(from, to < 0 ? undefined : to);
};
const jsonLd = (html) => [...html.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((match) => match[1]).join("\n");
const decode = (html) => html.replace(/&#0?38;|&amp;/g, "&").replace(/&#0?39;/g, "'").replace(/&quot;/g, '"').replace(/\u00a0/g, " ");

export default async function tapCollection({ ROOT, check, read, get, lastMetric, gzipSync, join, dir }) {
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.collection;
  const products = readdirSync(join(dir, "products")).filter((file) => file.endsWith(".json")).map((file) => read(`products/${file}`));
  const pilot = read("collections/fantini-nostromo.json");
  const pilotProducts = products.filter((product) => product.collection === pilot.id);

  // ------------------------------------------------------------------------------------------ the pilot, both languages
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const path = `${prefix}/collections/fantini-nostromo/`;
    const page = await get(path);
    const html = decode(page.html);
    check(`${lang}: the pilot answers 200`, page.status === 200, String(page.status));
    check(`${lang}: one h1, the collection's name, with the maker's link`,
      count(html, /<h1\b/g) === 1 && /<h1 id="collection-title">Nostromo<\/h1>/.test(html) && new RegExp(`class="s-maker s-label" href="[^"]*${prefix}/brands/fantini/"`).test(html));
    check(`${lang}: the trail goes to the category`, new RegExp(`<nav class="s-crumb"[\\s\\S]*?href="[^"]*${prefix}/categories/taps/"`).test(html));
    check(`${lang}: the opener: name, the room first, the summary, the material and the finish count, the jump to the finishes`,
      /class="s-name"[\s\S]*class="s-gallery"[\s\S]*class="s-description"[\s\S]*class="s-facts"[\s\S]*class="s-jump" href="#range"/.test(html) &&
      /hero\.webp/.test((html.match(/<div class="s-gallery"[\s\S]*?<\/figure>/) || [""])[0]));
    check(`${lang}: the designer's credit is not in the opener (the products credit their own)`, !/Matteo Thun/.test((html.match(/<div class="s-opening"[\s\S]*?<\/div>\s*<\/div>\s*<\/div>/) || [""])[0]));
    const study = (html.match(/<section id="range"[\s\S]*?<\/section>/) || [""])[0];
    check(`${lang}: the page links in the flow, no section tracking`, /<nav class="no-jumps"/.test(study) && !/SectionNav/.test(html));
    check(`${lang}: the finish study opens on E013B in Matt British Gold PVD: 50 P6 E013B and the built-in 4400M111A, apart`,
      /<p class="no-current">Matt British Gold PVD<\/p>/.test(study) && /<dd class="no-code">50 P6 E013B<\/dd>/.test(study) && /<dd>4400M111A<\/dd>/.test(study));
    check(`${lang}: eleven finishes, each with the featured model's own code`,
      count(study, /name="no-finish"/g) === 11 && /value="matt-white"[^>]*data-code="50 29 E013B"/.test(study) && /value="chrome"[^>]*data-code="50 02 E013B"/.test(study));
    check(`${lang}: a finish without a photograph of the model shows its own sample, never another finish's photograph`,
      /value="matt-british-gold-pvd"[^>]*data-sample="/.test(study) && !/value="matt-british-gold-pvd"[^>]*data-photo=/.test(study) && /class="no-sample"><img src="[^"]*p6-matt-british-gold-pvd/.test(study));
    check(`${lang}: the model link carries the finish, and «Models in this finish» applies it`,
      /class="s-link no-article" href="[^"]*\/products\/fantini-nostromo-5002e013b-4400m111a\/\?fin=matt-british-gold-pvd"/.test(study) && /class="s-link no-see" href="[^"]*\?fin=matt-british-gold-pvd#products"/.test(study));
    const models = between(html, '<section id="products"', '<dialog id="quick"');
    check(`${lang}: every product of the collection is a card linking to its page (${pilotProducts.length})`,
      count(models, /<li class="no-card"/g) === pilotProducts.length && pilotProducts.every((product) => models.includes(`/products/${product.slug}/"`)));
    check(`${lang}: the featured model leads its printed type`, (models.match(/<li class="no-card" id="([^"]+)"/) || [])[1] !== undefined &&
      models.indexOf('id="fantini-nostromo-5002e013b-4400m111a"') < models.indexOf('id="fantini-nostromo-5002e010b-4400m111a"'));
    const pairs = pilotProducts.reduce((n, product) => n + product.finishes.filter((finish) => finish.status === "documented" && !finish.separate).length, 0);
    check(`${lang}: every model's finish and code is in the HTML (${pairs} rows)`, count(models, /<tr data-finish="/g) === pairs);
    check(`${lang}: an H4 names each card's type and mark`, /<h4>[^<]+ <span>E013B<\/span><\/h4>/.test(models));
    check(`${lang}: the finder's five keys are offered`, /name="cod"/.test(models) && /name="typ"/.test(models) && /name="mnt"/.test(models) && /name="prj"/.test(models) && /name="fin"/.test(models));
    check(`${lang}: only individual models have a save`, count(html, /data-afd="SaveToggle"/g) === pilotProducts.length);
    const files = (html.match(/<section id="documents"[\s\S]*?<\/section>/) || [""])[0];
    check(`${lang}: details and files: the facts in the open and a request for each file`, /<ul><li>/.test(files) && count(files, /data-file="/g) === pilot.downloads.length);
    check(`${lang}: canonical without a query, the two languages and x-default`,
      new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/fantini-nostromo/"`).test(html) && /hreflang="el"/.test(html) && /hreflang="en"/.test(html) && /hreflang="x-default"/.test(html));
    const ld = jsonLd(page.html);
    check(`${lang}: structured data: nothing sold`, ld !== "" && !/"offers"|"price"|"aggregateRating"|"gtin/.test(ld));
    check(`${lang}: the review site is not indexable`, /<meta name=['"]robots['"] content=['"]noindex/.test(html));
    const filtered = await get(`${path}?fin=matt-british-gold-pvd&typ=basin-mixer&mnt=wall&prj=20-cm`);
    check(`${lang}: a filtered address answers 200 with the canonical of the page`, filtered.status === 200 && new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/fantini-nostromo/"`).test(filtered.html));
  }

  // --------------------------------------------------------------------------- every tap collection, both languages
  const taps = readdirSync(join(dir, "collections")).filter((file) => file.endsWith(".json")).map((file) => read(`collections/${file}`)).filter((record) => record.category === "taps");
  const broken = [];
  for (const record of taps) {
    const mine = products.filter((product) => product.collection === record.id);
    for (const prefix of ["", "/en"]) {
      const page = await get(`${prefix}/collections/${record.slug}/`);
      const ok = page.status === 200 && count(page.html, /<h1\b/g) === 1 && count(page.html, /<li class="no-card"/g) === mine.length &&
        (record.featured !== undefined || !/name="no-finish"/.test(page.html));
      if (!ok) broken.push(`${prefix || "/el"} ${record.slug} ${page.status}`);
    }
  }
  check(`all ${taps.length} tap collections answer in both languages with one h1 and every model; without a featured model the finishes are a list`, taps.length >= 5 && broken.length === 0, broken.join("; "));

  // ---------------------------------------------------------------------------------------------- budgets
  for (const path of ["/collections/fantini-nostromo/", "/en/collections/fantini-nostromo/"]) {
    const page = await get(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the HTML budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    const metric = lastMetric(path);
    // The record reads were over the page type's budget before v2 (the lock's part 4); v2 adds none.
    check(`${path}: ${metric?.queries} queries, ${metric?.record_queries} that read a record, no more than before v2`, metric !== null && metric.queries <= 102 && metric.record_queries <= 46, JSON.stringify(metric));
  }
}
