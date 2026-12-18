// The home page drawn from the records (D-120): `/` and `/en/` print the categories with their brands and pictures, the
// opener's worlds, the spaces, the line of brands and the counts from the data `wp afd import` prepares with the frame's,
// by navigation.json's `home` and `frame`; a change to those rules or to a record shows after an import, with no code;
// the opener's first photograph is the one loaded at once, in several widths, and preloaded so; nothing is printed twice
// in the head. It changes navigation.json and one collection's `order`, and puts both back.

const decode = (text) => text.replace(/&amp;/g, "&").replace(/&quot;/g, '"').replace(/&#0?39;/g, "'").replace(/&lt;/g, "<").replace(/&gt;/g, ">").replace(/&nbsp;/g, "\u00a0");
const between = (html, start, end) => {
  const from = html.indexOf(start);
  const to = from < 0 ? -1 : html.indexOf(end, from);
  return from < 0 || to < 0 ? "" : html.slice(from, to + end.length);
};
const islands = (html) => JSON.parse(between(html, '<script type="application/json" id="afoideli-islands">', "</script>").replace(/^<script[^>]*>/, "").replace(/<\/script>$/, "") || "{}");
const tileLabels = (html, panel) => [...between(html, `id="${panel}"`, "</div></div>").matchAll(/<b>([^<]*)<\/b>/g)].map((match) => decode(match[1]));
const brandNames = (html) => [...between(html, 'id="home-brands-line"', "</ul>").matchAll(/(?:alt="([^"]+)"|fb-home-brand__name">([^<]*)<)/g)].map((match) => decode(match[1] ?? match[2]));

export default async function home({ check, importAll, read, write, get }) {
  const taxonomy = read("taxonomy/categories.json");
  const navigation = read("site/navigation.json");
  const brands = navigation.home.brands;

  for (const lang of ["el", "en"]) {
    const address = lang === "en" ? "/en/" : "/";
    const page = await get(address);
    const html = page.html;
    const main = between(html, "<main", "</main>");
    const data = islands(html);
    check(`${address}: the home answers, drawn with no token left and no placeholder`, page.status === 200 && main !== "" && !html.includes("%%") && !main.includes("PLACEHOLDER"));

    // The categories: every one of the taxonomy, those that hold something first, each with its label.
    const labels = tileLabels(html, "_R_195fjknmivb_-type");
    const wanted = taxonomy.map((category) => category.label[lang]);
    check(`${address}: a tile for every category, with the taxonomy's labels`, labels.length === wanted.length && wanted.every((label) => labels.includes(label)), labels.join(" | "));
    const enclosures = data.HomeBrowse?.[0]?.categories?.find((entry) => entry.id === "enclosures");
    check(`${address}: a category that holds nothing comes last and leads to the enquiry preset for it`, enclosures !== undefined && labels.at(-1) === enclosures.label && /\/contact\?type=info&category=enclosures#enquiry$/.test(enclosures.href) && enclosures.image?.src === navigation.home.pictures.enclosures.src);
    check(`${address}: the spaces of navigation.json, in its order`, (data.HomeBrowse?.[0]?.spaces ?? []).map((space) => space.id).join() === navigation.home.spaces.map((space) => `space-${space.space}`).join());
    check(`${address}: the opener's worlds of navigation.json, in its order`, (data.Hero?.[0]?.worlds ?? []).map((world) => world.id).join() === navigation.home.worlds.map((world) => world.category).join());

    // The line of brands: the owner's, in his order, then the other brand records; the count is its length.
    const names = brandNames(html);
    check(`${address}: the line of brands starts with the owner's, in his order`, JSON.stringify(names.slice(0, brands.length)) === JSON.stringify(brands), names.join(" | "));
    const counts = [...between(main, "<dl>", "</dl>").matchAll(/<dt>(\d+)<\/dt>/g)].map((match) => Number(match[1]));
    check(`${address}: the counts are the showrooms, the categories and the brands shown`, counts.join() === [2, wanted.length, names.length].join(), counts.join());

    // The opener's photographs: the first at once and in several widths; the rest lazy.
    const images = [...between(main, '<section class="fb-home-hero"', "</section>").matchAll(/<img [^>]*>/g)].map((match) => match[0]);
    check(`${address}: the first photograph is fetched first, in several widths, with its size`, /fetchpriority="high"/.test(images[0]) && /srcset="[^"]*-640\.jpg 640w/.test(images[0]) && /sizes="100vw"/.test(images[0]) && /width="\d+" height="\d+"/.test(images[0]) && !/loading="lazy"/.test(images[0]));
    check(`${address}: the other photographs wait (loading="lazy") and none is fetched first`, images.slice(1).every((image) => /loading="lazy"/.test(image) && !/fetchpriority/.test(image)));
    const head = between(html, "<head>", "</head>");
    const preloads = head.match(/<link rel='preload'[^>]*as='image'[^>]*>/g) || [];
    check(`${address}: the head preloads the first photograph by its widths, and no brand logo`, preloads.some((link) => /landing-surfaces\.jpg/.test(link) && /imagesrcset='[^']*640w/.test(link) && /imagesizes='100vw'/.test(link) && /fetchpriority='high'/.test(link)) && !preloads.some((link) => /\/brands\//.test(link)), preloads.join(" "));
    check(`${address}: each head tag once: title, canonical, three alternates, Open Graph, one JSON-LD`, (head.match(/<title>/g) || []).length === 1 && (head.match(/rel="canonical"/g) || []).length === 1 && (head.match(/rel="alternate" hreflang=/g) || []).length === 3 && (head.match(/property="og:type"/g) || []).length === 1 && (head.match(/property="og:url"/g) || []).length === 1 && (head.match(/name="description"/g) || []).length <= 1 && (head.match(/application\/ld\+json/g) || []).length === 1);
  }

  // ------------------------------------------------------------------- a rule changed, a record changed
  const reordered = { ...navigation, home: { ...navigation.home, brands: [brands[1], brands[0], ...brands.slice(2)] } };
  write("site/navigation.json", reordered);
  const app = read("collections/ceramica-flaminia-app.json");
  const itaca = read("collections/ceramica-cielo-itaca.json");
  write("collections/ceramica-cielo-itaca.json", { ...itaca, order: 1 });
  const imported = importAll();
  const after = await get("/");
  const bathroom = islands(after.html).HomeBrowse?.[0]?.spaces?.find((space) => space.id === "space-bathroom");
  check("after an import, the owner's order of brands as navigation.json now gives it", imported.ok && brandNames(after.html).slice(0, 2).join() === [brands[1], brands[0]].join(), brandNames(after.html).slice(0, 2).join());
  check("after an import, a space's picture follows its first category's first collection", bathroom?.image?.src?.endsWith(itaca.media.card.src) === true && app.media.card.src !== itaca.media.card.src, bathroom?.image?.src);
  write("site/navigation.json", navigation);
  write("collections/ceramica-cielo-itaca.json", itaca);
  const restored = importAll();
  const back = await get("/");
  check("put back, the home is as it was", restored.ok && brandNames(back.html).slice(0, 2).join() === brands.slice(0, 2).join() && islands(back.html).HomeBrowse?.[0]?.spaces?.[0]?.image?.src?.endsWith(app.media.card.src) === true);
}
