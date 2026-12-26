// The Kitchens page (docs/locks/catalogue-category.md, D-231), on a real WordPress: what the server's HTML must hold before
// any script, in both languages; what it does when a pick is not published, when a second model comes, and when only one
// layout has a photograph; and its budget, which reads no record. tests/wp/run.mjs runs it after 00-engine.mjs. It adds
// one test collection and retires it again.
import { LAYOUTS, MATRIX, NUMBERED } from "./kitchen-collection.mjs";

const count = (html, pattern) => (html.match(pattern) || []).length;
const jsonLd = (html) => [...html.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((match) => JSON.parse(match[1]));
const decode = (html) => html.replace(/&#0?38;|&amp;/g, "&").replace(/&#0?39;/g, "'").replace(/&quot;/g, '"').replace(/\u00a0/g, " ");
const between = (html, from, to) => html.slice(html.indexOf(from), html.indexOf(to, html.indexOf(from)));

export default async function kitchenCategory({ ROOT, check, wp, importAll, read, write, get, lastMetric, gzipSync, join, dir, unlinkSync }) {
  const { readFileSync } = await import("node:fs");
  const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.list;
  const own = read("site/navigation.json").kitchens;
  const pilot = read("collections/scavolini-poetica.json");

  for (const lang of ["el", "en"]) {
    const prefix = lang === "en" ? "/en" : "";
    const path = `${prefix}/categories/kitchens/`;
    const page = await get(path);
    const html = decode(page.html);
    check(`${path}: 200, one h1, the category's name, under the header that lies on the photograph`,
      page.status === 200 && /<main id="main" class="site-main k-page" data-page="kitchens"/.test(html) && count(html, /<h1\b/g) === 1 && new RegExp(`<h1>${lang === "en" ? "Kitchens" : "Κουζίνες"}</h1>`).test(html) && /data-over|header[^>]*over|is-over/.test(html));
    const cover = between(html, '<section class="k-cover', "</section>");
    const slides = [...cover.matchAll(/<a href="([^"]*)" class="k-slide([^"]*)"/g)];
    check(`${path}: the four photographs of navigation.json, in order, the first alone active, one upright for the phone`,
      slides.length === 4 && slides.every(([, href, state], i) => href.endsWith(`${prefix}/products/${own.cover[i].product}/`) && state.includes("is-active") === (i === 0)) && count(cover, /<source media="\(max-aspect-ratio: 4\/5\)"/g) === 1 && count(cover, /loading="lazy"/g) === 3);
    const credits = [...between(cover, 'class="k-credits"', "</div>").matchAll(/<a href="([^"]*)"[^>]*aria-label="([^"]*)"/g)];
    check(`${path}: each photograph credited to its own kitchen, told apart by layout and finishes`,
      credits.length === 4 && credits.every(([, href], i) => href === slides[i][1]) && new Set(credits.map((credit) => credit[2])).size === 4 && credits.every((credit) => credit[2].startsWith("Scavolini · Poetica · ")), JSON.stringify(credits.map((credit) => credit[2])));
    check(`${path}: the main action opens the variations; the arrows have names`, new RegExp(`<a class="k-link" href="[^"]*${prefix}/collections/scavolini-poetica/">`).test(cover) && count(cover, /data-step="-?1" aria-label="[^"]+"/g) === 2);
    const lead = between(html, '<section class="k-lead', "</section>");
    check(`${path}: the model with its room, its glass, its maker and its words`,
      lead.includes("<h2>Poetica</h2>") && lead.includes(pilot.kitchen.lead[lang]) && new RegExp(`href="[^"]*${prefix}/brands/scavolini/"`).test(lead) && lead.includes(lang === "en" ? "<figcaption>Ribbed satin glass<" : "<figcaption>Ριγέ σατινέ γυαλί<"));
    const plans = between(html, '<section class="k-study', "</section>");
    check(`${path}: four layouts, each with its plan, its kitchen, its advice and its filtered link`,
      count(plans, /<input type="radio" name="plan"/g) === 4 && count(plans, /<svg class="k-plan/g) >= 8 &&
      Object.entries(LAYOUTS[lang]).every(([layout, word]) => {
        const figure = between(plans, `data-example="${layout}"`, "</figure>");
        return plans.includes(word) && figure.includes(own.layouts[layout].note[lang]) && figure.includes(`/media/scavolini/${own.layouts[layout].product}/room.webp`) && figure.includes(`${prefix}/collections/scavolini-poetica/?layout=${layout}#rooms`);
      }));
    const invite = between(html, '<section class="k-invite', "</section>");
    check(`${path}: the invitation to bring a floor plan, with the counter's own kitchen behind its photograph`,
      invite.includes(own.invitation.title[lang]) && invite.includes(own.invitation.text[lang]) && invite.includes(`${prefix}/products/${own.invitation.product}/`) && /data-ask="showroom"/.test(invite));
    const band = between(html, 'id="enquiry"', "</section>");
    check(`${path}: the request band names the page and no product`, band.includes(`name="page" value="${prefix}/categories/kitchens"`) && !band.includes('name="item"') && JSON.stringify([...band.matchAll(/name="type" value="([a-z]+)"/g)].map((match) => match[1])) === '["info","showroom"]');
    check(`${path}: no kitchen by the maker's number, no code, no saved control on a model`, !NUMBERED.test(html) && !/data-afd="SaveToggle"/.test(html.slice(html.indexOf("<main"))));
    const nodes = jsonLd(page.html).flatMap((block) => block["@graph"] || [block]);
    const listed = nodes.find((node) => node["@type"] === "CollectionPage");
    check(`${path}: canonical, languages, a CollectionPage that lists its model, and nothing sold`,
      new RegExp(`<link rel="canonical" href="[^"?]*${prefix}/categories/kitchens/"`).test(html) && /hreflang="x-default"/.test(html) && listed?.mainEntity?.numberOfItems === 1 && nodes.some((node) => node["@type"] === "BreadcrumbList") && !/"offers"|"price"|"availability"/.test(JSON.stringify(nodes)));
    check(`${path}: no later page and no address below it`, (await get(`${path}page/2/`)).status === 404 && (await get(`${path}corner/`)).status === 404);
    const metric = lastMetric(path);
    const size = Buffer.byteLength(page.html);
    const gzip = gzipSync(page.html).length;
    check(`${path}: ${size} B, ${gzip} B gzip, ${metric?.queries} queries, ${metric?.record_queries} that read a record`,
      size <= budgets.html_bytes && gzip <= budgets.html_gzip_bytes && metric !== null && metric.queries <= budgets.queries && metric.record_queries === 0, JSON.stringify(metric));
  }

  const named = JSON.parse(wp(["eval", 'echo wp_json_encode( array( afoideli_enquiry_resolve( "/categories/kitchens" ), afoideli_enquiry_resolve( "/en/categories/kitchens" ), afoideli_enquiry_resolve( "/categories/kitchens?x=1" ) ) );']).out.trim().split("\n").pop());
  check("the server takes the page's own request, in both languages", named[0]?.label === "Κουζίνες" && named[1]?.href === "/en/categories/kitchens" && named[2] === null, JSON.stringify(named));

  // ------------------------------------------------------------------- a second model, which says little and has no picture
  const first = read("products/scavolini-poetica-3.json");
  const second = { ...pilot, id: "zz-test-kitchen-sparse", slug: "zz-test-kitchen-sparse", name: "ZZ Kitchen", sources: pilot.sources.slice(0, 1), colours: [], keyFacts: [], downloads: [], unknown: [] };
  for (const key of ["doorDetails", "moduleExamples", "editorial", "kitchen"]) delete second[key];
  second.media = { card: { ...pilot.media.card, src: null, rights: "pending" } };
  delete second.media.card.rightsSource;
  const lone = { ...first, id: "zz-test-kitchen-sparse-1", slug: "zz-test-kitchen-sparse-1", name: "ZZ Kitchen 1", collection: second.id, keyFacts: [], sources: first.sources.slice(0, 1), unknown: [] };
  for (const key of ["doors", "features", "kitchen"]) delete lone[key];
  lone.media = { card: { ...first.media.card, src: null, rights: "pending" } };
  delete lone.media.card.rightsSource;
  write(`collections/${second.id}.json`, second);
  write(`products/${lone.id}.json`, lone);
  // The option the page reads its picks from: one pick that is nobody's, and no picture of a counter.
  const option = "afd_site";
  const held = wp(["option", "get", option, "--format=json"]).out.trim();
  check("the import with a second model succeeds", importAll().ok);
  const changed = JSON.parse(wp(["option", "get", option, "--format=json"]).out.trim());
  changed.navigation.kitchens = { cover: [{ product: "nobody" }, { product: MATRIX.map(([id]) => `scavolini-poetica-${id}`)[4] }], layouts: { ...own.layouts, corner: { product: "nobody", note: own.layouts.corner.note } }, invitation: { ...own.invitation, product: "nobody" } };
  wp(["option", "update", option, JSON.stringify(changed), "--format=json"]);
  const two = decode((await get("/categories/kitchens/")).html);
  check("a pick that is not published is passed over: one photograph, no arrows, another kitchen for its layout, no empty frame beside the invitation",
    count(two, /class="k-slide[ "]/g) === 1 && !two.includes("data-step") && !two.includes("k-counter") && /data-example="corner"[\s\S]*?scavolini-poetica-3\/room\.webp/.test(two) && two.includes("k-invite--one"));
  check("a second model stands after the first, in the pending frame, with no close-up; the layouts name each model that has them",
    count(two, /<section class="k-lead/g) === 2 && /k-pair--one"><a [^>]*><span class="ad-media--empty/.test(two) && two.includes("/collections/zz-test-kitchen-sparse/?layout=corner#rooms") && two.includes("/collections/scavolini-poetica/?layout=corner#rooms") && /<a class="k-link" href="#models"/.test(two));
  wp(["option", "update", option, held, "--format=json"]);
  unlinkSync(join(dir, `collections/${second.id}.json`));
  unlinkSync(join(dir, `products/${lone.id}.json`));
  importAll();
  wp(["afd", "retire", `--dir=${dir}`]);
  check("and the page is as it was", count((await get("/categories/kitchens/")).html, /class="k-slide[ "]/g) === 4);
}
