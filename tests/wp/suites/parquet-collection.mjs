// The parquet collection page (docs/locks/parquet-collection.md, D-190), on a real WordPress: what the server's HTML
// must hold before any script, on the pilot (Original Parquet Impregnati) in both languages and on a record that holds
// little; the request band's answers for a shade, an article, a question and a file; the budgets. tests/wp/run.mjs runs
// it after 00-engine.mjs, which has imported the copy of content/. Its test record begins "zz-test-parquet" and is listed
// in 00-engine.mjs's TEST_ADDRESSES; the suite retires it before it ends.
import { readFileSync } from "node:fs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const section = (html, id) => (html.match(new RegExp(`<section[^>]*\\bid="${id}"[\\s\\S]*?</section>`)) || [""])[0];
const jsonLd = (html) => [...html.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((match) => match[1]).join("\n");
const decode = (html) => html.replace(/&#0?38;|&amp;/g, "&").replace(/&#0?39;/g, "'").replace(/&quot;/g, '"').replace(/&#8211;/g, "–").replace(/\u00a0/g, " ");

/** The codes the record must never print: withheld for a conflict, or of a format withheld whole (D-191). */
const WITHHELD = ["SPUN/RO/S45/MIL/SX", "SPUN/RO/S45/MIL/RX", "SPFR/RO/S30/MIL/SX", "SPFR/RO/S30/MIL/RX", "TR/RO/EU/SX", "SD/RO/2/SX", "JS38/RO/2/SX"];

export default async function parquetCollection({ ROOT, check, wp, importAll, read, write, get, lastMetric, gzipSync, join, unlinkSync, dir }) {
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.collection;
  const pilot = read("collections/original-parquet-impregnati.json");
  const rows = Object.values(pilot.formats).flat();
  const codes = rows.reduce((n, row) => n + Object.keys(row.codes).length, 0);
  const formats = new Set(rows.map((row) => row.format.en)).size;
  const words = {
    el: { range: "Αποχρώσεις δρυός", formats: "Διαστάσεις και διαλογή", details: "Τεχνικά στοιχεία", pattern: "Σχέδιο τοποθέτησης", grade: "Διαλογή ξύλου", files: "Έγγραφα της Original Parquet", sample: "Ζητήστε δείγμα" },
    en: { range: "Shades of oak", formats: "Format and grade", details: "Technical details", pattern: "Laying pattern", grade: "Wood grade", files: "Original Parquet documents", sample: "Request a sample" },
  };

  // ------------------------------------------------------------------------------------------ the pilot, both languages
  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const path = `${prefix}/collections/original-parquet-impregnati/`;
    const page = await get(path);
    const html = decode(page.html);
    const w = words[lang];
    check(`${lang}: the pilot answers 200 and is the family's page`, page.status === 200 && /<div class="study pc"/.test(html), String(page.status));
    check(`${lang}: one h1, the collection's name, with the maker's link`,
      count(html, /<h1\b/g) === 1 && /<h1 id="collection-title">Impregnati<\/h1>/.test(html) && new RegExp(`class="s-maker s-label" href="[^"]*${prefix}/brands/original-parquet/"`).test(html));
    check(`${lang}: the trail goes to the parquet category`, new RegExp(`<nav class="s-crumb"[\\s\\S]*?href="[^"]*${prefix}/categories/parquet/"`).test(html));
    check(`${lang}: the opener: name, photograph, summary, facts line, the jump to the shades`,
      /class="s-name"[\s\S]*class="s-gallery"[\s\S]*class="s-description"[\s\S]*class="s-facts"[\s\S]*class="s-jump" href="#range"/.test(html) &&
      /tintonocemiele-ambientazione\.webp/.test((html.match(/<div class="s-gallery"[\s\S]*?<\/figure>/) || [""])[0]));
    check(`${lang}: the headings of the specification, in order`,
      new RegExp(`<h2 id="range-title">${w.range}</h2>[\\s\\S]*<h2 id="formats-title">${w.formats}</h2>[\\s\\S]*<h3 id="pattern-title">${w.pattern}</h3>[\\s\\S]*<h3 id="grade-title">${w.grade}</h3>[\\s\\S]*<h2 id="details-title">${w.details}</h2>[\\s\\S]*<h3 id="files-title">${w.files}</h3>`).test(html));

    const range = section(html, "range");
    check(`${lang}: every shade with its strip, in the record's order (${pilot.colours.length})`,
      count(range, /<figure data-tone="/g) === pilot.colours.length && pilot.colours.every((colour) => range.includes(`data-tone="${colour.id}"`) && range.includes(colour.swatch)) &&
      count(range, /<input type="radio" name="col"/g) === pilot.colours.length && /name="col" value="noce-miele" checked/.test(range));
    check(`${lang}: a shade's room photograph where the record has one, the pending frame where it has none`,
      /<figure data-tone="noce-miele"><div class="wood-setting"><img src="[^"]*tintonocemiele-ambientazione\.webp"/.test(range) &&
      count(range, /class="wood-setting ad-media--empty"/g) === pilot.colours.filter((colour) => colour.setting === undefined).length);
    check(`${lang}: the sample request names the shade only`, new RegExp(`<a class="s-link" href="[^"]*${prefix}/collections/original-parquet-impregnati/\\?col=noce-miele#enquiry" data-request="sample"[^>]*>${w.sample}</a>`).test(range));

    const options = section(html, "formats");
    check(`${lang}: every format once (${formats}), as printed, and both grades with their marks`,
      count(options, /<input type="radio" name="fmt"/g) === formats && /value="doghe-toscane-190" checked/.test(options) && options.includes("DOGHE TOSCANE 190") &&
      count(options, /<input type="radio" name="grd"/g) === pilot.grades.length && /Standard Prime <span class="wood-mark"[^>]*>▵<\/span>/.test(options) && /Rustic Select/.test(options));
    check(`${lang}: the format legend is under the formats`, pilot.formatLegend.every((entry) => options.includes(entry.meaning[lang].replace(/\u00a0/g, " "))));
    check(`${lang}: no format the maker's sources disagree on`, !/SUPERDOGHE|JUMBO SPINA 45/.test(html));

    const details = section(html, "details");
    check(`${lang}: every code of the record is a row of the table (${codes}), in a labelled region`,
      count(details, /<tr data-tone="/g) === codes && /<div class="wood-table" role="region" aria-label="[^"]+" tabindex="0">/.test(details));
    check(`${lang}: the answer: Noce Miele in DOGHE TOSCANE 190, Standard Prime is DT/RO/2/SX, and it is the chosen row`,
      /<tr data-tone="noce-miele" data-format="doghe-toscane-190" data-grade="standard-prime" aria-current="true"><th scope="row">DT\/RO\/2\/SX<\/th><td>Noce Miele<\/td><td>DOGHE TOSCANE 190<\/td><td>Standard Prime<\/td><\/tr>/.test(details));
    check(`${lang}: no withheld code anywhere in the page`, WITHHELD.every((code) => !html.includes(code)));
    check(`${lang}: the pairs without a code are named as questions, with no code`,
      count(details, /<li data-limited="milano-eleganza"/g) === 4 && count(details, /<li data-limited="noce-scuro"/g) === 1 &&
      /href="[^"]*\?col=noce-scuro&fmt=tre-formati-260-90-190&grd=standard-prime#enquiry" data-request="pair"/.test(details));
    check(`${lang}: the article's actions: save and ask, no board, no island save`,
      /data-action="save" aria-pressed="false"/.test(details) && /data-request="article"/.test(details) && !/data-action="board"|data-afd="SaveToggle"/.test(html));
    check(`${lang}: the facts as the record prints them, and a request for each file`,
      details.includes(String(pilot.thickness[0]).replace(/\u00a0/g, " ")) && pilot.facts.every((fact) => details.includes(fact[lang].replace(/\u00a0/g, " "))) && count(details, /data-request="file"/g) === pilot.downloads.length);

    const islands = JSON.parse(page.html.match(/id="afoideli-islands">([\s\S]*?)<\/script>/)?.[1] ?? "{}");
    check(`${lang}: the request band starts with no attachment`, Array.isArray(islands.LiveEnquiryForm?.[0]?.context) && islands.LiveEnquiryForm[0].context.length === 0 && /id="enquiry"/.test(html));
    check(`${lang}: canonical without a query, the two languages and x-default`,
      new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/original-parquet-impregnati/"`).test(html) && /hreflang="el"/.test(html) && /hreflang="en"/.test(html) && /hreflang="x-default"/.test(html));
    const ld = jsonLd(page.html);
    check(`${lang}: structured data: the collection page and its maker, nothing sold, no code`,
      /"CollectionPage"/.test(ld) && /"Original Parquet"/.test(ld) && !/"offers"|"price"|"aggregateRating"|"gtin|"sku"|DT\\?\/RO/.test(ld));
    check(`${lang}: the review site is not indexable`, /<meta name=['"]robots['"] content=['"]noindex/.test(html));

    const chosen = decode((await get(`${path}?col=milano-eleganza&fmt=spina-italiana-90&grd=rustic-select`)).html);
    check(`${lang}: a chosen article's address opens on it, with the page's canonical`,
      /<tr data-tone="milano-eleganza" data-format="spina-italiana-90" data-grade="rustic-select" aria-current="true">/.test(chosen) && count(chosen, /aria-current="true"><th/g) === 1 &&
      /name="col" value="milano-eleganza" checked/.test(chosen) && new RegExp(`<link rel="canonical" href="http://localhost:\\d+${prefix}/collections/original-parquet-impregnati/"`).test(chosen));
    const wrong = decode((await get(`${path}?col=milano-eleganza&fmt=spina-francese-45&grd=standard-prime`)).html);
    check(`${lang}: an address with no code is not repaired: the page opens on its first article`,
      /data-tone="noce-miele" data-format="doghe-toscane-190" data-grade="standard-prime" aria-current="true"/.test(wrong));
  }

  // ------------------------------------------------------------------------------------------ what the request band names
  const resolved = wp(["eval", `
    $page = '/collections/original-parquet-impregnati';
    echo wp_json_encode( array(
      afoideli_enquiry_resolve( $page ),
      afoideli_enquiry_resolve( $page . '?col=noce-miele' ),
      afoideli_enquiry_resolve( '/en' . $page . '?grd=standard-prime&col=noce-miele&fmt=doghe-toscane-190' ),
      afoideli_enquiry_resolve( $page . '?col=milano-eleganza&fmt=spina-francese-45&grd=standard-prime' ),
      afoideli_enquiry_resolve( $page . '?col=noce-miele&fmt=superdoghe-260&grd=standard-prime' ),
      afoideli_enquiry_resolve( $page . '?col=walnut' ),
      afoideli_enquiry_resolve( $page . '?doc=impregnati-technical-specifications' ),
      afoideli_enquiry_attached( array( array( 'kind' => 'saved', 'href' => '/en' . $page . '?col=noce-miele&fmt=doghe-toscane-190&grd=standard-prime' ) ), afoideli_enquiry_resolve( $page ) )
    ) );`]);
  const names = resolved.ok ? JSON.parse(resolved.out.trim().split("\n").pop()) : null;
  check("the band names the page, a shade, an exact article in either language and order",
    names?.[0]?.label === "Original Parquet Impregnati" && names?.[1]?.label === "Original Parquet Impregnati · Noce Miele" &&
    names?.[2]?.label === "Original Parquet Impregnati · Noce Miele · DOGHE TOSCANE 190 · Standard Prime · DT/RO/2/SX" &&
    names?.[2]?.key === "/collections/original-parquet-impregnati?col=noce-miele&fmt=doghe-toscane-190&grd=standard-prime", resolved.out.slice(-600));
  check("a pair without a code is a question that carries no code; a format withheld or an unknown shade names nothing",
    /^Original Parquet Impregnati · Milano Eleganza · SPINA FRANCESE 45° · Standard Prime · /.test(names?.[3]?.label ?? "") && !/\//.test(names?.[3]?.label ?? "/") &&
    names?.[4] === null && names?.[5] === null, resolved.out.slice(-600));
  check("a file is named by its key, and a saved article is accepted as an attachment",
    names?.[6]?.label === "Original Parquet Impregnati · Τεχνικές προδιαγραφές Impregnati (PDF)" && names?.[7]?.[0]?.label === names?.[2]?.label, resolved.out.slice(-600));

  // ------------------------------------------------------------------------------------------ a record that holds little
  const { grades, ...ungraded } = pilot;
  write("collections/zz-test-parquet-bare.json", {
    ...ungraded,
    id: "zz-test-parquet-bare",
    slug: "zz-test-parquet-bare",
    name: "Prova Nuda",
    colours: pilot.colours.slice(1, 3).map(({ setting, ...colour }) => colour),
    formats: { _: [{ format: rows[0].format, thickness: rows[0].thickness, codes: {} }] },
    formatLegend: [],
    facts: [],
    keyFacts: [],
    thickness: [],
    downloads: [],
    unknown: [],
  });
  const added = importAll();
  check("the bare record imports alone", /Success: 1 created, 0 updated/.test(added.out), added.out.slice(-300));
  for (const prefix of ["", "/en"]) {
    const page = await get(`${prefix}/collections/zz-test-parquet-bare/`);
    const html = decode(page.html);
    check(`${prefix || "/el"}: the bare record: one h1, its two shades with pending frames, its format, no grade, no table, no details, no actions`,
      page.status === 200 && count(html, /<h1\b/g) === 1 && count(html, /<figure data-tone="/g) === 2 && count(html, /class="wood-setting ad-media--empty"/g) === 2 &&
      count(html, /name="fmt"/g) === 1 && !/name="grd"/.test(html) && !/<table/.test(html) && !/id="details"/.test(html) && !/data-action="save"/.test(html) &&
      /data-request="sample"/.test(html) && /<div class="s-facts"><span>[^<]+<\/span><\/div>/.test(html), String(page.status));
  }
  unlinkSync(join(dir, "collections/zz-test-parquet-bare.json"));
  importAll();
  const retired = wp(["afd", "retire", `--dir=${dir}`]);
  check("the bare record is retired, and verify passes", retired.ok && /1 record\(s\) retired/.test(retired.out) && wp(["afd", "verify", `--dir=${dir}`]).ok, retired.out.slice(-300));

  // ---------------------------------------------------------------------------------------------- budgets
  for (const path of ["/collections/original-parquet-impregnati/", "/en/collections/original-parquet-impregnati/"]) {
    const page = await get(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    const metric = lastMetric(path);
    check(`${path}: ${metric?.queries} queries, ${metric?.record_queries} that read a record, within the budget`, metric !== null && metric.queries <= budgets.queries && metric.record_queries <= budgets.record_queries, JSON.stringify(metric));
  }
}
