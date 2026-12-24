// The sanitary product page on a real WordPress (docs/locks/sanitary-product.md, part 4): every sanitary product's page
// in both languages, a piece of one part and a piece chosen part by part with its preview, optional pieces and files, the selection of the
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
      if (page.status === 200 && /<div class="sw sw-product"/.test(page.html) && (page.html.match(/<h1\b/g) || []).length === 1) answered += 1;
    }
  }
  check(`every one of the ${sanitary.product.length} sanitary products answers in both languages with the family's page and one h1`, answered === sanitary.product.length * 2, `${answered} of ${sanitary.product.length * 2}`);

  // ------------------------------------------------------------------------------- a piece of one part: Itaca's WC
  const wcPath = "/products/ceramica-cielo-itaca-wall-hung-rimless";
  const wc = await get(wcPath + "/");
  const shot = (html) => html.match(/<span id="picture"[^>]*><img src="([^"]+)"/)?.[1] ?? "";
  const stage = (html) => html.match(/<div class="stage[^"]*" data-mode="([^"]+)"/)?.[1] ?? "";
  const notice = (html) => /<p id="badlink" role="status">/.test(html);
  const samples = [...wc.html.matchAll(/name="fin"[\s\S]*?<span class="dot"><img src="([^"]+)"/g)].map((match) => match[1]);
  check("the WC's one palette holds its 21 finishes, each sample the maker's own", radios(wc.html, "fin") === 21 && samples.length === 21 && samples.every((src) => src.includes("/media/ceramica-cielo/finishes/")));
  check("it opens on its first finish with a photograph of its own, in its room", checked(wc.html, "fin").join() === "terre-ln" && /7607-img-6/.test(shot(wc.html)) && stage(wc.html) === "room" && /<span role="status">Lino<\/span>/.test(wc.html));
  check("its facts: the size with its unit, its code, its designer", /<span class="value">53 × 37 × 26 cm<\/span>/.test(wc.html) && /<dd id="sku">ITVSK<\/dd>/.test(wc.html) && /Luca Cimarra/.test(wc.html));
  check("its four files are asked for, the technical sheet first, then other data", [...wc.html.matchAll(/<a href="#enquiry"[^>]*data-doc="([^"]+)"/g)].map((match) => match[1]).join() === "technical-sheet,2d-3d-drawings,toilet-seat-maintenance,assembly-instructions,more", [...wc.html.matchAll(/data-doc="([^"]+)"/g)].map((match) => match[1]).join());
  check("the pieces that go with it link their own pages with the finish they document too", (wc.html.match(/<a href="[^"]*\/products\/ceramica-cielo-itaca-[^"]*\?fin=terre-ln">/g) || []).length === 3);
  check("a tracing that waits for the owner is not on the page", !/class="elevation"|data-mode="try"/.test(wc.html) && read("products/ceramica-cielo-itaca-wall-hung-rimless.json").preview?.review === "pending");
  const agave = await get("/products/ceramica-cielo-itaca-wall-hung-rimless/?fin=terre-ag");
  check("?fin= opens on that finish and its photograph, and the footer's other language keeps it", checked(agave.html, "fin").join() === "terre-ag" && /8034-itaca-2/.test(shot(agave.html)) && /\/en\/products\/ceramica-cielo-itaca-wall-hung-rimless\/?\?fin=terre-ag/.test(agave.html));
  const unknown = await get("/products/ceramica-cielo-itaca-wall-hung-rimless/?fin=nothing");
  check("a finish the record does not hold opens on the page's own, with the notice", checked(unknown.html, "fin").join() === "terre-ln" && notice(unknown.html));

  // ------------------------------------------------------------- a piece chosen part by part: Itaca 128
  const vanity = await get("/en/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128/");
  check("the vanity has a palette for each part: 27 for its washbasin, 22 for its cabinet in lacquer and wood", radios(vanity.html, "bas") === 27 && radios(vanity.html, "cab") === 22 && /data-key="bas"/.test(vanity.html) && /data-key="cab"/.test(vanity.html));
  check("it opens on its photographed pair, Avena and Rovere sbiancato, that photograph on the stage", checked(vanity.html, "bas").join() === "ceramic-av" && checked(vanity.html, "cab").join() === "wooden-cabinet-rs" && /9406-260420_OMAR-CIELO-122_A/.test(shot(vanity.html)) && stage(vanity.html) === "room");
  check("a photograph of one finish is not taken for a pair", !/&quot;basin&quot;:&quot;ceramic-an&quot;,&quot;cabinet&quot;/.test(vanity.html) && /&quot;shows&quot;:{&quot;basin&quot;:&quot;ceramic-an&quot;}/.test(vanity.html));
  check("its preview is traced from the record on its front view, each part a layer", /<span class="elevation"[^>]* hidden><span class="drawing"[^>]*><img src="[^"]*mobile-lungo-terra-dx\.webp"/.test(vanity.html) && /data-key="bas" data-panels="\[\]" style="clip-path:polygon\(/.test(vanity.html) && /data-key="cab" data-panels="\[\[/.test(vanity.html));
  const pair = await get("/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128/?bas=ceramic-ag&cab=wooden-cabinet-rt");
  check("?bas= and ?cab= open on that pair", checked(pair.html, "bas").join() === "ceramic-ag" && checked(pair.html, "cab").join() === "wooden-cabinet-rt" && !notice(pair.html) && stage(pair.html) === "try" && /Ενδεικτική απεικόνιση/.test(pair.html) && !/Ενδεικτική απεικόνιση|elevation/.test(pair.html.match(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/)[1]));
  const halfPair = await get("/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128/?bas=nothing&cab=wooden-cabinet-rt");
  check("a part the record does not hold keeps the other part and shows the notice", checked(halfPair.html, "cab").join() === "wooden-cabinet-rt" && notice(halfPair.html));
  const shelf = await get("/products/ceramica-cielo-teseo-140-ceramic-shelf-with-basins/");
  check("a piece with a towel rail chooses it apart, and has no preview without a tracing", radios(shelf.html, "tow") === 10 && !/class="elevation"/.test(shelf.html));

  // --------------------------------------------------------------------- one finish, optional pieces, no dimensions
  const app = "/products/ceramica-flaminia-app-ap118";
  const plainWc = await get(app + "/");
  check("a piece of one finish names it, and without published dimensions has no fold for them", /<div class="fixed"[\s\S]*?White - glossy/.test(plainWc.html) && !/class="finish-picker"|id="dimensions"|class="stage-ui"/.test(plainWc.html) && /art\. 9008/.test(plainWc.html));
  check("its maker's caution stands before the request", plainWc.html.indexOf('class="notice caution"') > 0 && plainWc.html.indexOf('class="notice caution"') < plainWc.html.indexOf('class="actions sp-actions"'));
  check("the two seats its maker names are offered, none chosen", [...plainWc.html.matchAll(/name="opt" value="([^"]+)"/g)].map((match) => match[1]).join() === "ceramica-flaminia-app-qkcw07,ceramica-flaminia-app-qkcw09" && checked(plainWc.html, "opt").length === 0 && /Προαιρετικό κάθισμα/.test(plainWc.html));
  const seated = await get(app + "/?opt=ceramica-flaminia-app-qkcw09&opf=white-glossy");
  check("?opt= and ?opf= open on that seat in its finish, and the other language keeps both", checked(seated.html, "opt").join() === "ceramica-flaminia-app-qkcw09" && /<fieldset class="piece-finish" data-piece="ceramica-flaminia-app-qkcw09">/.test(seated.html) && !notice(seated.html) && /\/en\/products\/ceramica-flaminia-app-ap118\/?\?fin=white-glossy&(?:amp;|#038;)opt=ceramica-flaminia-app-qkcw09&(?:amp;|#038;)opf=white-glossy/.test(seated.html));
  let refused = 0;
  for (const bad of ["opt=ceramica-cielo-itaca-oval-washbasin", "opt[]=ceramica-flaminia-app-qkcw09", "opt=ceramica-flaminia-app-qkcw09&opt=ceramica-flaminia-app-qkcw07", "opf=white-glossy"]) {
    const page = await get(`${app}/?${bad}`);
    if (notice(page.html) && checked(page.html, "opt").length === 0) refused += 1;
  }
  check("a piece the record does not name, an array, two values or a finish alone choose nothing and say so", refused === 4, String(refused));
  const none = await get(wcPath + "/?opt=ceramica-flaminia-app-qkcw09");
  check("a piece without optional ones has no fold and takes none from the address", !/id="options"/.test(none.html) && notice(none.html));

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
  check("a record that holds little: its description is made of what the page shows, and it has no related row", /<meta name="description" content="Teseo 140 Wall-Hung Single-Hole Washbasin · [^"]+">/.test(teseo.html) && !/class="others"/.test(teseo.html));

  // The sanitary collection selects one documented component without committing to a matching finish for the other.
  const path = "/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128";
  const partial = await get(path + "/?bas=ceramic-av&sel=part");
  check("the requested basin does not invent a cabinet finish", checked(partial.html, "bas").join() === "ceramic-av" && checked(partial.html, "cab").length === 0);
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

  // An optional piece and a file are lines of their own, named from the records; the piece's own address takes neither.
  const lines = wp(["eval", `echo wp_json_encode( array_map( 'afoideli_enquiry_resolve', array(
    '${app}?fin=white-glossy', '/products/ceramica-flaminia-app-qkcw09?fin=white-glossy', '/en${app}?doc=data-sheet', '${app}?doc=more',
    '${app}?fin=white-glossy&opt=ceramica-flaminia-app-qkcw09', '${app}?doc=nothing', '${app}?doc=data-sheet&fin=white-glossy' ) ) );`]);
  const asked = lines.ok ? JSON.parse(lines.out.trim().split("\n").pop()) : [];
  check("the WC, the seat and a file resolve apart, each by its own address", /AP118$/.test(asked[0]?.label ?? "") && /White - glossy/.test(asked[1]?.label ?? "") && asked[2]?.label === "Ceramica Flaminia APP wall hung wc · Τεχνικό φύλλο PDF" && asked[2]?.href === `/en${app}?doc=data-sheet` && /· Σχέδια, πιστοποιητικά και άλλα στοιχεία$/.test(asked[3]?.label ?? ""), lines.out.slice(-900));
  check("an address that mixes them, or a file the record does not hold, names nothing", asked.length === 7 && asked.slice(4).every((found) => found === null));
  const attached = wp(["eval", `echo wp_json_encode( afoideli_enquiry_attached( afoideli_enquiry_items( array_map( static fn( $href ) => array( 'item', wp_json_encode( array( 'kind' => 'choice', 'href' => $href ) ) ), array( '${app}?fin=white-glossy', '/products/ceramica-flaminia-app-qkcw09?fin=white-glossy', '${app}?doc=data-sheet' ) ) ), null ) );`]);
  check("the request's own rules accept the three lines the page sends", attached.ok && JSON.parse(attached.out.trim().split("\n").pop())?.length === 3, attached.out.slice(-300));

  // ---------------------------------------------------------------------------------------------- budgets
  for (const path of ["/products/ceramica-cielo-itaca-wall-hung-rimless/", "/en/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128/", "/products/ceramica-flaminia-app-ap118g/", "/en/products/ceramica-cielo-teseo-140-wall-hung-washbasin/"]) {
    const page = await get(path);
    const metric = lastMetric(path);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${Buffer.byteLength(page.html)} B, ${gzip} B gzip, within the budget`, Buffer.byteLength(page.html) <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes);
    check(`${path}: ${metric?.record_queries} queries read a whole record, ${metric?.queries} queries in all, within the budget`, metric !== null && metric.record_queries <= budgets.record_queries && metric.queries <= budgets.queries, JSON.stringify(metric));
  }
}
