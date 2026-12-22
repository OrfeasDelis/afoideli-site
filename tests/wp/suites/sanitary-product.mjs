// The sanitary product page on a real WordPress (docs/locks/sanitary-product.md, part 4): every sanitary product's page
// in both languages, a piece of one part and a piece chosen part by part with its preview, the selection of the
// address, what the head gives a search engine, the request band's words for a selection, and the budgets
// (tests/wp/run.mjs runs it after 00-engine.mjs, which has imported the copy of content/). It adds no record.
import { readFileSync } from "node:fs";

export default async function sanitaryProduct({ ROOT, check, wp, read, get, lastMetric, manifest, gzipSync, join }) {
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.product;
  const checked = (html, name) => [...html.matchAll(new RegExp(`<input type="radio" name="${name}" value="([^"]+)"[^>]*\\bchecked\\b`, "g"))].map((match) => match[1]);
  const radios = (html, name) => (html.match(new RegExp(`<input type="radio" name="${name}" `, "g")) || []).length;

  // ------------------------------------------------------------------------------- the pages of the catalogue
  const sanitary = manifest("sanitary");
  let answered = 0;
  for (const id of sanitary.product) {
    const slug = read(`products/${id}.json`).slug;
    for (const lang of ["el", "en"]) {
      const page = await get(`${lang === "en" ? "/en" : ""}/products/${slug}/`);
      if (page.status === 200 && /<main[^>]*class="[^"]*\bsp\b/.test(page.html) && (page.html.match(/<h1\b/g) || []).length === 1) answered += 1;
    }
  }
  check(`every one of the ${sanitary.product.length} sanitary products answers in both languages with the family's page and one h1`, answered === sanitary.product.length * 2, `${answered} of ${sanitary.product.length * 2}`);

  // ------------------------------------------------------------------------------- a piece of one part: Itaca's WC
  const wc = await get("/products/ceramica-cielo-itaca-wall-hung-rimless/");
  const saves = JSON.parse(wc.html.match(/id="afoideli-islands">([\s\S]*?)<\/script>/)?.[1] ?? "{}").SaveToggle ?? [];
  check("the WC and related pieces use the model kind accepted by the saved list on reload", saves.length > 1 && saves.every(({ item }) => item.kind === "model"));
  check("the WC's one palette holds its 21 finishes in its maker's three groups, each sample the maker's own", radios(wc.html, "finish") === 21 && /<p class="sp-group-name[^"]*"[^>]*>Βασικά χρώματα</.test(wc.html) && /<p class="sp-group-name[^"]*"[^>]*>Le Terre di Cielo</.test(wc.html) && !/class="sp-sample"><img src="(?![^"]*\/media\/ceramica-cielo\/finishes\/)/.test(wc.html));
  check("it opens on its first finish with a photograph of its own, that photograph first", checked(wc.html, "finish").join() === "terre-ln" && /<a class="sp-shot[^"]*" [^>]*data-finish="terre-ln"/.test(wc.html.slice(wc.html.indexOf('class="sp-track"'))));
  check("its facts: the size as printed, its code, its designer", />\s*53 × 37 × 26 cm\s*</.test(wc.html) && /<span data-code data-base="ITVSK">ITVSK<\/span>/.test(wc.html) && /Luca Cimarra/.test(wc.html));
  check("its four files are asked for, the technical sheet first", (/<details class="sp-files[^"]*">([\s\S]*?)<\/details>/.exec(wc.html)?.[1].match(/<a href="#enquiry" data-request><span>[^<]+/g) ?? []).map((link) => link.split("<span>")[1]).join("|").startsWith("Τεχνικό φύλλο|") && (/<details class="sp-files[^"]*">([\s\S]*?)<\/details>/.exec(wc.html)?.[1].match(/data-request/g) ?? []).length === 4);
  check("the pieces that go with it link their own pages and say which of its finishes they document", (wc.html.match(/<a data-matches="[^"]*terre-ln[^"]*" href="[^"]*\/products\/ceramica-cielo-itaca-/g) || []).length === 3);
  const agave = await get("/products/ceramica-cielo-itaca-wall-hung-rimless/?fin=terre-ag");
  check("?fin= opens on that finish and its photograph, and the footer's other language keeps it", checked(agave.html, "finish").join() === "terre-ag" && /<a class="sp-shot[^"]*" [^>]*data-finish="terre-ag"/.test(agave.html) && /\/en\/products\/ceramica-cielo-itaca-wall-hung-rimless\/?\?fin=terre-ag/.test(agave.html));
  const unknown = await get("/products/ceramica-cielo-itaca-wall-hung-rimless/?fin=nothing");
  check("a finish the record does not hold opens on the page's own, with the notice", checked(unknown.html, "finish").join() === "terre-ln" && /<p class="sp-unavailable type-body-sm" role="status">/.test(unknown.html));

  // ------------------------------------------------------------- a piece chosen part by part: Itaca 128
  const vanity = await get("/en/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128/");
  check("the vanity has a palette for each part: 27 for its washbasin, 22 for its cabinet in lacquer and wood", radios(vanity.html, "basin") === 27 && radios(vanity.html, "cabinet") === 22 && /data-key="bas"/.test(vanity.html) && /data-key="cab"/.test(vanity.html));
  check("it opens on its photographed pair, Avena and Rovere sbiancato, that photograph first", checked(vanity.html, "basin").join() === "ceramic-av" && checked(vanity.html, "cabinet").join() === "wooden-cabinet-rs" && /<a class="sp-shot[^"]*" [^>]*data-basin="ceramic-av" data-cabinet="wooden-cabinet-rs"/.test(vanity.html));
  check("a photograph of one finish is not taken for a pair", !/data-basin="ceramic-an" data-cabinet=/.test(vanity.html));
  check("its preview is traced from the record on its front view, each part a layer", /<div class="sp-elevation"[^>]*>\s*<img src="[^"]*mobile-lungo-terra-dx\.webp"/.test(vanity.html) && /data-layer="basin" style="clip-path:polygon\(/.test(vanity.html) && /data-layer="cabinet" style="clip-path:polygon\([^"]*" data-panels=/.test(vanity.html));
  const pair = await get("/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128/?bas=ceramic-ag&cab=wooden-cabinet-rt");
  check("?bas= and ?cab= open on that pair", checked(pair.html, "basin").join() === "ceramic-ag" && checked(pair.html, "cabinet").join() === "wooden-cabinet-rt" && !/<p class="sp-unavailable type-body-sm" role="status">/.test(pair.html));
  const halfPair = await get("/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128/?bas=nothing&cab=wooden-cabinet-rt");
  check("a part the record does not hold keeps the other part and shows the notice", checked(halfPair.html, "cabinet").join() === "wooden-cabinet-rt" && /<p class="sp-unavailable type-body-sm" role="status">/.test(halfPair.html));
  const shelf = await get("/products/ceramica-cielo-teseo-140-ceramic-shelf-with-basins/");
  check("a piece with a towel rail chooses it apart, and has no preview without a tracing", radios(shelf.html, "towel-rail") === 10 && !/class="sp-elevation"/.test(shelf.html));

  // ---------------------------------------------------------------------------------- what a search engine reads
  for (const path of ["/products/ceramica-cielo-itaca-wall-hung-rimless/?fin=terre-ag", "/en/products/ceramica-cielo-teseo-140-wall-hung-washbasin/"]) {
    const page = await get(path);
    const en = path.startsWith("/en/");
    const bare = path.replace(/\?.*$/u, "");
    const ld = JSON.parse(page.html.match(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/)[1]);
    check(`${path}: one canonical address without the selection, both languages, and noindex before production`, new RegExp(`<link rel="canonical" href="[^"]*${bare.replace(/[/]/g, "\\/")}"`).test(page.html) && /hreflang="el" href="[^"]*\/products\//.test(page.html) && /hreflang="en" href="[^"]*\/en\/products\//.test(page.html) && /<meta name=['"]robots['"] content=['"][^'"]*noindex/.test(page.html) && en === /<html[^>]*lang="en/.test(page.html));
    check(`${path}: its structured data is the page, the piece and the trail, with nothing sold`, ld["@graph"].map((node) => node["@type"]).join() === "ItemPage,Product,BreadcrumbList" && !/"(offers|price|gtin|sku|aggregateRating|availability)"/.test(JSON.stringify(ld)));
  }
  const teseo = await get("/products/ceramica-cielo-teseo-140-wall-hung-washbasin/");
  check("a record that holds little: its description is made of what the page shows, and it has no related row", /<meta name="description" content="Teseo 140 Wall-Hung Single-Hole Washbasin · [^"]+">/.test(teseo.html) && !/class="shell sp-related"/.test(teseo.html));

  // The sanitary collection selects one documented component without committing to a matching finish for the other.
  const path = "/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128";
  const partial = await get(path + "/?bas=ceramic-av&sel=part");
  check("the requested basin does not invent a cabinet finish", checked(partial.html, "basin").join() === "ceramic-av" && checked(partial.html, "cabinet").length === 0);
  const labels = wp(["eval", `echo wp_json_encode( array(
    afoideli_enquiry_resolve( '${path}?bas=ceramic-av&sel=part' ),
    afoideli_enquiry_resolve( '${path}?cab=ceramic-av&sel=part' ),
    afoideli_enquiry_resolve( '${path}?bas=ceramic-av&sel=part&sel=part' )
  ) );`]);
  const picked = labels.ok ? JSON.parse(labels.out.trim().split("\n").pop()) : null;
  check("only the correct part resolves and names its missing partner", picked?.[0]?.href === path + "?bas=ceramic-av&sel=part" &&
    /Νιπτήρας · Avena \/ Έπιπλο · χωρίς επιλογή/.test(picked[0].label) && picked[1] === null && picked[2] === null, labels.out.slice(-300));

  // ---------------------------------------------------------------------------------------------- the request band
  const resolved = wp(["eval", "echo wp_json_encode( array( afoideli_enquiry_resolve( '/products/ceramica-cielo-itaca-wall-hung-rimless?fin=terre-ag' ), afoideli_enquiry_resolve( '/en/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128?bas=ceramic-av&cab=wooden-cabinet-rs' ), afoideli_enquiry_resolve( '/products/ceramica-flaminia-app-ap118g?fin=argilla-matt' ), afoideli_enquiry_resolve( '/products/ceramica-cielo-itaca-wall-hung-rimless?fin=nothing' ), afoideli_enquiry_resolve( '/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128?bas=ceramic-av' ) ) );"]);
  const names = resolved.ok ? JSON.parse(resolved.out.trim().split("\n").pop()) : null;
  check(
    "a request names the piece in its finish, a pair, a finish with its own code, and nothing for a finish or a part it does not hold",
    names?.[0]?.label === "Ceramica Cielo Itaca wall-hung - rimless · Agave" &&
      names?.[1]?.label === "Ceramica Cielo Itaca freestanding washbasin with floor-standing cabinet 128 · Avena / Rovere sbiancato" &&
      names?.[1]?.href === "/en/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128?bas=ceramic-av&cab=wooden-cabinet-rs" &&
      /· AP118GARG$/.test(names?.[2]?.label ?? "") &&
      names?.[3] === null &&
      names?.[4] === null,
    resolved.out.slice(-500),
  );

  // ---------------------------------------------------------------------------------------------- budgets
  for (const path of ["/products/ceramica-cielo-itaca-wall-hung-rimless/", "/en/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128/", "/products/ceramica-flaminia-app-ap118g/", "/en/products/ceramica-cielo-teseo-140-wall-hung-washbasin/"]) {
    const page = await get(path);
    const metric = lastMetric(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    check(`${path}: ${metric?.record_queries} queries read a whole record, ${metric?.queries} queries in all, within the budget`, metric !== null && metric.record_queries <= budgets.record_queries && metric.queries <= budgets.queries, JSON.stringify(metric));
  }
}
