// The home page drawn from the records (D-120; v2 by D-136): `/` and `/en/` print the opener's slides (navigation.json's
// `home.worlds`, «Είδη Υγιεινής» first), the fourteen primary categories as cards of one size (D-223, with `home.families`'
// pictures), with no «More categories» left, the company section's figures and the rolling brand ribbon in the
// owner's order, from the data `wp afd import` prepares with the frame's; the showrooms are the footer's; a change to
// those rules shows after an import, with no code; the first slide's photograph is the one loaded at once, in several
// widths, and preloaded so; nothing is printed twice in the head. It changes navigation.json and puts it back.

import { readdirSync } from "node:fs";

// The fourteen primary categories, written here and never read from what the site rendered or from navigation.json (D-223).
const PRIMARY = [
  ["tiles", "Πλακάκια", "Tiles"], ["natural-materials", "Φυσικά υλικά", "Natural materials"], ["parquet", "Παρκέ", "Parquet"],
  ["wall-panels", "Ξύλινα πάνελ τοίχου", "Wooden wall panels"], ["sanitary", "Είδη Υγιεινής", "Sanitary ware"], ["taps", "Μπαταρίες", "Taps"],
  ["furniture", "Έπιπλα μπάνιου", "Bathroom furniture"], ["accessories", "Αξεσουάρ μπάνιου", "Bathroom accessories"], ["mirrors", "Καθρέπτες", "Mirrors"],
  ["enclosures", "Καμπίνες & πάνελ ντους", "Shower panels & enclosures"], ["kitchens", "Κουζίνες", "Kitchens"], ["shading", "Σκίαστρα", "Sunbreaks"],
  ["wellness", "Wellness", "Wellness"], ["radiators", "Καλοριφέρ", "Radiators"],
];

const decode = (text) => text.replace(/&amp;/g, "&").replace(/&quot;/g, '"').replace(/&#0?39;/g, "'").replace(/&lt;/g, "<").replace(/&gt;/g, ">").replace(/&nbsp;/g, "\u00a0");
const between = (html, start, end) => {
  const from = html.indexOf(start);
  const to = from < 0 ? -1 : html.indexOf(end, from);
  return from < 0 || to < 0 ? "" : html.slice(from, to + end.length);
};
const islands = (html) => JSON.parse(between(html, '<script type="application/json" id="afoideli-islands">', "</script>").replace(/^<script[^>]*>/, "").replace(/<\/script>$/, "") || "{}");
const slideLabels = (html) => [...between(html, '<section class="hv-hero"', "</section>").matchAll(/<h2>([^<]*)<\/h2>/g)].map((match) => decode(match[1]));
const brandNames = (html) => [...between(html, 'id="home-brands-line"', "</ul>").matchAll(/(?:alt="([^"]+)"|hv-brand__name">([^<]*)<)/g)].map((match) => decode(match[1] ?? match[2]));

export default async function home({ check, importAll, read, write, get, join, dir }) {
  const taxonomy = read("taxonomy/categories.json");
  const navigation = read("site/navigation.json");
  const brands = navigation.home.brands;
  const brandIds = new Set(brands.map(name => name.normalize("NFD").replace(/\p{Mark}/gu, "").toLowerCase().replace(/ +/g, "-")));
  for (const file of readdirSync(join(dir, "brands")).filter(name => name.endsWith(".json"))) {
    const record = read("brands/" + file);
    if (!String(record.name?.el ?? record.name).includes("[PLACEHOLDER]")) brandIds.add(record.id);
  }

  for (const lang of ["el", "en"]) {
    const address = lang === "en" ? "/en/" : "/";
    const page = await get(address);
    const html = page.html;
    const main = between(html, "<main", "</main>");
    const data = islands(html);
    check(`${address}: the home answers, drawn with no token left and no placeholder`, page.status === 200 && main !== "" && !html.includes("%%") && !main.includes("PLACEHOLDER"));

    // The families: the fourteen, each once, each a card with its photograph and one link to its own address.
    const prefix = lang === "en" ? "/en" : "";
    const label = (id) => taxonomy.find((category) => category.id === id)?.label[lang];
    const wanted = taxonomy.map((category) => category.label[lang]);
    const tiles = [...between(html, '<div class="hv-gallery">', "</div>").matchAll(/<a class="hv-family[^"]*" data-category="([^"]+)" href="([^"]*)">([\s\S]*?)<\/a>/g)]
      .map((match) => ({ id: match[1], path: new URL(decode(match[2])).pathname.replace(/\/$/, ""), label: decode(/<h3><span>([^<]*)/.exec(match[3])?.[1] ?? ""), picture: /<img [^>]*src="[^"]+"/.test(match[3]) && /srcset="|width="\d+"/.test(match[3]) }));
    const expected = PRIMARY.map(([id, el, en]) => ({ id, path: `${prefix}/categories/${id}`, label: lang === "en" ? en : el, picture: true }));
    check(`${address}: the fourteen primary categories, in their order, each with its name, its photograph and its address`, JSON.stringify(tiles) === JSON.stringify(expected), tiles.map((tile) => Object.values(tile).join(" ")).join(" | "));
    check(`${address}: no «More categories» row is left`, !html.includes("hv-more"));
    const landing = await get(prefix + "/categories/enclosures/");
    check(`${address}: the editorial page retains the photograph and the category-specific enquiry`,
      landing.status === 200 && landing.html.includes("/categories/enclosures-indissima-walk-in.jpg") && decode(landing.html).includes("type=info&category=enclosures#enquiry"));
    // D-136: the home's own showrooms section and booking action are gone; the footer's showrooms lead (D-131).
    const footer = between(html, '<footer class="footer">', "</footer>");
    check(address + ": the showrooms are the footer's, each with its visit, and not repeated in the main",
      !main.includes('class="book"') && !main.includes("home-showrooms") && (footer.match(/<article class="fx-store">/g) || []).length === 2 && (footer.match(/type=showroom&amp;showroom=/g) || []).length === 2);
    const directory = await get(prefix + "/showrooms/");
    check(address + ": the showroom directory offers the two locations without draft helper copy",
      directory.status === 200 && !between(directory.html, "<main", "</main>").includes("[PLACEHOLDER]"));
    for (const room of ["kolonaki", "peristeri"]) {
      const location = await get(prefix + "/showrooms/" + room + "/");
      const content = between(location.html, "<main", "</main>");
      check(address + ": one booking shortcut for " + room + " with addresses and enquiry intact",
        location.status === 200 && (content.match(/href="#enquiry"/g) || []).length === 1 &&
        content.includes("<address>") && content.includes('id="enquiry"') &&
        !between(content, '<section class="page-hero', "</section>").includes("[PLACEHOLDER]"));
    }
    const furniture = await get(prefix + "/categories/furniture/");
    if ((furniture.html.match(/<article class="ad-card ad-card--model">/g) || []).length === 1) {
      check(`${address}: the one-model grid keeps its choices on the product`,
        !furniture.html.includes('data-afd="FilterBar"') && !islands(furniture.html).FilterBar && furniture.html.includes('/products/'));
    }
    // D-136: «Ανά χώρο» and «Τι κάνουμε» are dropped (the owner: "Drop"); the opener is a manual sequence.
    check(`${address}: no spaces and no «Τι κάνουμε»`, !main.includes("/spaces/") && !main.includes("home-services") && !data.HomeBrowse);
    const slides = slideLabels(html);
    check(`${address}: the opener's slides of navigation.json, in its order, «${label("sanitary")}» first`, slides.length === navigation.home.worlds.length && JSON.stringify(slides) === JSON.stringify(navigation.home.worlds.map((world) => label(world.category))) && slides[0] === label("sanitary"), slides.join(" | "));
    check(`${address}: one slide shown, the others hidden and inert; the pager waits for the script`, (main.match(/class="hv-slide"[^>]*data-active="true"/g) || []).length === 1 && (main.match(/data-active="false" aria-hidden="true" inert/g) || []).length === slides.length - 1 && /<div class="hv-pager" hidden>/.test(main));

    // D-136 reverses D-124 point 1: the rolling ribbon of every brand, in the owner's order, one copy for the keyboard.
    const names = brandNames(html);
    check(`${address}: the ribbon holds every brand of the line, the owner's first, in his order`, names.length === brandIds.size && JSON.stringify(names.slice(0, brands.length)) === JSON.stringify(brands), names.join(" | "));
    check(`${address}: the ribbon's second copy is hidden and inert; no pause control (D-211); one link to the brand directory`,
      /<ul class="hv-marks hv-marks--echo" aria-hidden="true" inert>/.test(main) && !/hv-pause/.test(main) && (main.match(/href="[^"]*\/brands\/?"/g) || []).length === 1 && Boolean(data.BrandLine));
    const counts = [...between(main, "<dl>", "</dl>").matchAll(/<dt>(\d+)<\/dt>/g)].map((match) => Number(match[1]));
    check(`${address}: the counts are the showrooms, the categories and the complete brand directory`, counts.join() === [2, wanted.length, brandIds.size].join(), counts.join());

    // The opener's photographs: the first at once and in several widths; the rest lazy.
    const images = [...between(main, '<section class="hv-hero"', "</section>").matchAll(/<img [^>]*>/g)].map((match) => match[0]);
    check(`${address}: the first photograph is fetched first, in several widths, with its size`, /fetchpriority="high"/.test(images[0]) && /srcset="[^"]*-640\.jpg 640w/.test(images[0]) && /sizes="max\(100vw, 160vh\)"/.test(images[0]) && /width="\d+" height="\d+"/.test(images[0]) && !/loading="lazy"/.test(images[0]));
    check(`${address}: the other photographs wait (loading="lazy") and none is fetched first`, images.slice(1).every((image) => /loading="lazy"/.test(image) && !/fetchpriority/.test(image)));
    const head = between(html, "<head>", "</head>");
    const preloads = head.match(/<link rel='preload'[^>]*as='image'[^>]*>/g) || [];
    check(`${address}: the head preloads the first photograph by its widths, and no brand logo`, preloads.some((link) => /landing-bath\.jpg/.test(link) && /imagesrcset='[^']*640w/.test(link) && /imagesizes='max\(100vw, 160vh\)'/.test(link) && /fetchpriority='high'/.test(link)) && !preloads.some((link) => /\/brands\//.test(link)), preloads.join(" "));
    check(`${address}: each head tag once: title, canonical, three alternates, Open Graph, one JSON-LD`, (head.match(/<title>/g) || []).length === 1 && (head.match(/rel="canonical"/g) || []).length === 1 && (head.match(/rel="alternate" hreflang=/g) || []).length === 3 && (head.match(/property="og:type"/g) || []).length === 1 && (head.match(/property="og:url"/g) || []).length === 1 && (head.match(/name="description"/g) || []).length <= 1 && (head.match(/application\/ld\+json/g) || []).length === 1);
  }

  // ------------------------------------------------------------------- a rule changed
  const tilesSlide = navigation.home.worlds.findIndex((world) => world.category === "tiles");
  const worlds = [navigation.home.worlds[tilesSlide], ...navigation.home.worlds.filter((_, i) => i !== tilesSlide)];
  const { tiles: _tiles, ...families } = navigation.home.families;
  const reordered = { ...navigation, home: { ...navigation.home, brands: [brands[1], brands[0], ...brands.slice(2)], worlds, families } };
  write("site/navigation.json", reordered);
  const imported = importAll();
  const after = await get("/");
  check("after an import, the owner's order of brands as navigation.json now gives it", imported.ok && brandNames(after.html).slice(0, 2).join() === [brands[1], brands[0]].join(), brandNames(after.html).slice(0, 2).join());
  const sensiterre = read("collections/florim-sensiterre.json");
  check("after an import, the opener begins with the slide navigation.json now puts first, its store picture preloaded", slideLabels(after.html)[0] === taxonomy.find((c) => c.id === "tiles").label.el && /<link rel='preload'[^>]*sensiterre\/gallery-14[^>]*fetchpriority='high'/.test(after.html));
  const tilesFamily = between(after.html, '<div class="hv-gallery">', "</a>");
  check("after an import, a family navigation.json names no picture for shows its category's own (the menu's collection)", tilesFamily.includes(sensiterre.media.card.src.replace(/\.webp$/, "")), tilesFamily.slice(0, 300));
  write("site/navigation.json", navigation);
  const restored = importAll();
  const back = await get("/");
  check("put back, the home is as it was", restored.ok && brandNames(back.html).slice(0, 2).join() === brands.slice(0, 2).join() && slideLabels(back.html)[0] === taxonomy.find((c) => c.id === "sanitary").label.el);
}
