// The shading collection page (docs/locks/shading-collection.md, D-193), on a real WordPress: what the server's HTML
// must hold before any script, on the pilot (Mutina Emisferi) in both languages and on a sparse copy of it; what the
// request band names for a colour and a file; and the pilot's budgets. tests/wp/run.mjs runs it after 00-engine.mjs,
// which has imported the copy of content/. The sparse copy is created, checked and retired here.
import { readFileSync, readdirSync } from "node:fs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const section = (html, id) => (html.match(new RegExp(`<section id="${id}"[\\s\\S]*?</section>`)) || [""])[0];
const jsonLd = (html) => [...html.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((match) => match[1]).join("\n");
const decode = (html) => html.replace(/&#0?38;|&amp;/g, "&").replace(/&#0?39;/g, "'").replace(/&quot;/g, '"').replace(/\u00a0/g, " ");
const text = (value, lang) => (typeof value === "string" ? value : value?.[lang] ?? "");

export default async function shadingCollection({ ROOT, check, wp, importAll, read, write, get, lastMetric, gzipSync, join, unlinkSync, dir }) {
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.collection;
  const pilot = read("collections/mutina-emisferi.json");
  const products = readdirSync(join(dir, "products")).filter((file) => file.endsWith(".json")).map((file) => read(`products/${file}`)).filter((product) => product.collection === pilot.id);
  const choices = products.flatMap((product) => product.finishes.filter((finish) => finish.status === "documented" && !finish.separate).map((finish) => ({ product, finish })));

  // ------------------------------------------------------------------------------------------ the pilot, both languages
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const path = `${prefix}/collections/${pilot.slug}/`;
    const page = await get(path);
    const html = decode(page.html);
    check(`${lang}: the pilot answers 200, drawn by this family`, page.status === 200 && /<main id="main" class="site-main fb-collection sh"/.test(html), String(page.status));
    check(`${lang}: one h1, the collection's name, with the maker's profile link`,
      count(html, /<h1\b/g) === 1 && new RegExp(`<h1 id="collection-title">${pilot.name}</h1>`).test(html) && new RegExp(`class="s-maker s-label" href="[^"]*${prefix}/brands/mutina/"`).test(html));
    check(`${lang}: the trail goes through the category`, new RegExp(`<nav class="s-crumb"[\\s\\S]*?href="[^"]*${prefix}/categories/shading/"`).test(html));
    const opener = (html.match(/<div class="s-opening"[\s\S]*?<\/div>\s*<\/div>\s*<\/div>/) || [""])[0];
    check(`${lang}: the opener: the hero first and eager, the description, the size and use, the jump to the colours`,
      /class="s-gallery"[\s\S]*?<img [^>]*src="[^"]*ambient-01[^"]*"[^>]*fetchpriority="high"/.test(opener) &&
      opener.includes(text(pilot.intro, lang).slice(0, 40)) && /class="s-facts"><span>33·33·10 cm/.test(opener) && /class="s-jump" href="#range"/.test(opener));
    check(`${lang}: a single opener photograph has no steps and no counter`, !/data-step=/.test(opener));

    const range = section(html, "range");
    check(`${lang}: the range's heading counts one module and three colours`, lang === "el" ? /<h2 id="range-title">Ένα στοιχείο, τρία χρώματα<\/h2>/.test(range) : /<h2 id="range-title">One module, three colours<\/h2>/.test(range));
    check(`${lang}: the glaze line is the record's fact`, range.includes(text(pilot.facts[0], lang)));
    check(`${lang}: one radio for each documented colour (${choices.length}), Beige chosen first, each with its swatch`,
      count(range, /<input type="radio" name="fin"/g) === choices.length && /<input type="radio" name="fin" value="beige"[^>]* checked/.test(range) && count(range, /class="sh-chip"><img /g) === choices.length);
    check(`${lang}: one panel per colour, each with the module's own photograph`, choices.every(({ product, finish }) => {
      const panel = (range.match(new RegExp(`<div class="sh-choice" data-product="${product.id}" data-finish="${finish.id}"[\\s\\S]*?<!-- /choice -->`)) || [""])[0];
      const photo = product.gallery[finish.image]?.src ?? "";
      return panel !== "" && panel.includes(photo.split("/").pop());
    }));
    const beige = (range.match(/<div class="sh-choice" data-product="[^"]+" data-finish="beige"[\s\S]*?<!-- \/choice -->/) || [""])[0];
    const blue = (range.match(/<div class="sh-choice" data-product="[^"]+" data-finish="light-blue"[\s\S]*?<!-- \/choice -->/) || [""])[0];
    check(`${lang}: Beige's setting is the card's photograph; Light Blue, with none, shows the module alone`,
      /class="sh-photo sh-setting"[\s\S]*ambient-02/.test(beige) && !/sh-setting/.test(blue));
    check(`${lang}: each colour links to the module's page with its colour, saves, boards and asks for a sample`,
      choices.every(({ product, finish }) => range.includes(`${prefix}/products/${product.slug}/?fin=${finish.id}"`)) &&
      count(range, /data-afd="SaveToggle"/g) === choices.length && count(range, /class="s-link sh-board"/g) === choices.length && count(range, /class="s-link sh-sample"/g) === choices.length);
    check(`${lang}: only the colours have a save`, count(html, /data-afd="SaveToggle"/g) === choices.length);
    check(`${lang}: no pattern while its photographs are not on file`, !/id="pattern"/.test(html));

    const tech = section(html, "documents");
    check(`${lang}: the technical section: the module's facts, the tests, the packing as printed, two file requests, the caution`,
      /<h3[^>]*>[^<]+<\/h3>\s*<dl>/.test(tech) && /<details class="sh-tests">/.test(tech) && count(tech, /<tr><th scope="row">/g) === pilot.technical.rows.length &&
      /<details class="sh-packing">[\s\S]*<dd>9,18<\/dd>[\s\S]*<dd>257,60<\/dd>/.test(tech) && count(tech, /data-file="/g) === pilot.downloads.length && /class="sh-caution"/.test(tech));
    check(`${lang}: no fact is shown twice in the module's facts`, (() => {
      const values = [...tech.matchAll(/<dd>([^<]*)<\/dd>/g)].map((m) => m[1]);
      const facts = values.slice(0, values.indexOf("9,18") < 0 ? values.length : values.indexOf("9,18"));
      return new Set(facts).size === facts.length;
    })());
    check(`${lang}: canonical without a query, the two languages and x-default`,
      new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/${pilot.slug}/"`).test(html) && /hreflang="el"/.test(html) && /hreflang="en"/.test(html) && /hreflang="x-default"/.test(html));
    const ld = jsonLd(page.html);
    check(`${lang}: structured data: the collection page, its trail and its modules, nothing sold`,
      /"CollectionPage"/.test(ld) && /"BreadcrumbList"/.test(ld) && /"ItemList"/.test(ld) && !/"offers"|"price"|"aggregateRating"|"gtin|"sku"/.test(ld));
    check(`${lang}: the review site is not indexable`, /<meta name=['"]robots['"] content=['"]noindex/.test(html));
    const chosen = await get(`${path}?fin=brown`);
    check(`${lang}: a colour in the address answers 200 with the page's canonical`, chosen.status === 200 && new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/${pilot.slug}/"`).test(chosen.html));
  }

  // ---------------------------------------------------------------------------------------- the ways in
  const category = await get("/categories/shading/");
  check("the category links to the collection", category.status === 200 && /href="[^"]*\/collections\/mutina-emisferi\/"/.test(category.html));
  const maker = await get("/brands/mutina/");
  check("the maker's profile links to the collection", maker.status === 200 && /href="[^"]*\/collections\/mutina-emisferi\/"/.test(maker.html));

  // ---------------------------------------------------------------------------------------- the request band
  const product = products[0];
  const resolved = wp(["eval", `
    echo wp_json_encode( array(
      afoideli_enquiry_resolve( '/collections/${pilot.slug}' ),
      afoideli_enquiry_resolve( '/products/${product.slug}?fin=light-blue' ),
      afoideli_enquiry_resolve( '/en/products/${product.slug}?fin=brown' ),
      afoideli_enquiry_resolve( '/products/${product.slug}?fin=nothing' ),
      afoideli_enquiry_resolve( '/collections/${pilot.slug}?doc=' . afoideli_family_file_key( afoideli_record( 'collection', '${pilot.id}' )['downloads'][0] ) ),
      afoideli_enquiry_resolve( '/collections/${pilot.slug}?doc=nothing' )
    ) );`]);
  const names = resolved.ok ? JSON.parse(resolved.out.trim().split("\n").pop()) : null;
  check("the band names the page, a module in a colour in either language, and a file; it names nothing for an unknown colour or file",
    names?.[0]?.label === "Mutina Emisferi" && names?.[1]?.label === "Mutina Emisferi · Emisferi · Light Blue" && names?.[2]?.href === `/en/products/${product.slug}?fin=brown` &&
    names?.[3] === null && /^Mutina Emisferi · .+ \(PDF\)$/.test(names?.[4]?.label ?? "") && names?.[5] === null, resolved.out.slice(-400));

  // ---------------------------------------------------------------------------------------- a sparse record
  const bare = {
    ...pilot, id: "zz-test-shading-bare", slug: "zz-test-shading-bare", name: "Bare Prova", facts: [], keyFacts: [], colours: [],
    media: { card: pilot.media.card }, technical: undefined, finishSettings: undefined, packing: undefined, downloads: [],
  };
  write("collections/zz-test-shading-bare.json", JSON.parse(JSON.stringify(bare)));
  const added = importAll();
  check("the sparse collection is created and nothing else is written", /Success: 1 created, 0 updated/.test(added.out), added.out.slice(-300));
  for (const prefix of ["", "/en"]) {
    const page = await get(`${prefix}/collections/zz-test-shading-bare/`);
    const html = decode(page.html);
    check(`${prefix || "/el"}: the sparse page: one h1, the card in the opener, no range, no jump, no technical section, no empty heading`,
      page.status === 200 && count(html, /<h1\b/g) === 1 && /class="s-gallery"[\s\S]*?ambient-02/.test(html) && !/id="range"/.test(html) && !/class="s-jump"/.test(html) &&
      !/id="documents"/.test(html) && !/<h2[^>]*>\s*<\/h2>/.test(html) && count(html, /data-afd="SaveToggle"/g) === 0);
  }
  unlinkSync(join(dir, "collections/zz-test-shading-bare.json"));
  const retired = wp(["afd", "retire", `--dir=${dir}`]);
  check("the sparse collection is retired", retired.ok && /1 record\(s\) retired/.test(retired.out), retired.out.slice(-300));

  // ---------------------------------------------------------------------------------------------- budgets
  for (const path of [`/collections/${pilot.slug}/`, `/en/collections/${pilot.slug}/`]) {
    const page = await get(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the HTML budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    const metric = lastMetric(path);
    // The page's own reads are the collection, its maker and its one module: the page type's budget of 3. The request
    // band, the frame's (afoideli_family_band()), reads each showroom besides, as on every family's page.
    const showrooms = readdirSync(join(dir, "showrooms")).filter((file) => file.endsWith(".json")).length;
    check(`${path}: ${metric?.queries} queries, ${metric?.record_queries} that read a record (${showrooms} of them the band's showrooms), within the page type's budget`,
      metric !== null && metric.queries <= budgets.queries && metric.record_queries - showrooms <= budgets.record_queries, JSON.stringify(metric));
  }
}
