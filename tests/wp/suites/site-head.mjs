// What the site gives search engines beyond the families' own heads, and what it keeps from visitors (D-117): the
// business's JSON-LD on the home, contact and showroom pages, each value checked against the page's own text; the
// description and Open Graph tags of the pack's pages; two font preloads; the sitemap's providers; no user's name
// to a visitor who is not signed in; each head tag once, the home drawn from the records included (D-120). It adds no
// record.

const decode = (text) => text.replace(/&amp;/g, "&").replace(/&quot;/g, '"').replace(/&#0?39;|&#x27;/g, "'").replace(/&lt;/g, "<").replace(/&gt;/g, ">").replace(/&nbsp;|&#160;/g, " ");
const ld = (html) => [...html.matchAll(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/g)].map((match) => JSON.parse(match[1]));
const bodyText = (html) => decode(html.slice(html.indexOf("<body")).replace(/<script[\s\S]*?<\/script>/g, " ").replace(/<[^>]+>/g, " ")).replace(/\s+/g, " ");
const hrefs = (html) => [...html.matchAll(/href="([^"]+)"/g)].map((match) => decode(match[1]));
const meta = (html, attribute, name) => html.match(new RegExp(`<meta ${attribute}="${name}" content="([^"]*)"`))?.[1];

export default async function siteHead({ check, get, base, wp }) {
  // ------------------------------------------------------------------- the business, on the pages that show it
  const pages = ["/", "/contact/", "/showrooms/", "/showrooms/peristeri/", "/showrooms/kolonaki/"];
  for (const lang of ["el", "en"]) {
    for (const path of pages) {
      const address = lang === "en" ? `/en${path}` : path;
      const page = await get(address);
      let graph = null;
      try {
        const blocks = ld(page.html).filter((block) => Array.isArray(block["@graph"]) && block["@graph"].some((node) => node["@type"] === "LocalBusiness"));
        graph = blocks.length === 1 ? blocks[0]["@graph"] : null;
      } catch {
        graph = null;
      }
      check(`${address}: one business graph that parses, with both showrooms`, page.status === 200 && graph !== null && graph.filter((node) => node["@type"] === "LocalBusiness").length === 2);
      if (!graph) continue;
      // Every fact a showroom node states is printed on the page: names, street, postal code, place, phones, email,
      // the hours' times, the map's link. The organisation's name is WordPress's Site Title, which the test site does
      // not set to the shown name; it is left to the owner (D-117).
      const text = bodyText(page.html);
      const links = hrefs(page.html);
      const missing = [];
      for (const node of graph.filter((item) => item["@type"] === "LocalBusiness")) {
        const facts = [node.name, node.address?.streetAddress, node.address?.postalCode, node.address?.addressLocality, ...[node.telephone ?? []].flat(), node.email, ...(node.openingHoursSpecification ?? []).flatMap((spec) => [spec.opens, spec.closes])].filter(Boolean);
        for (const fact of facts) if (!text.includes(fact)) missing.push(fact);
        if (node.hasMap && !links.includes(node.hasMap)) missing.push(node.hasMap);
      }
      check(`${address}: every fact of the graph is on the page`, missing.length === 0, missing.join(" | "));
      check(`${address}: no price, offer, rating or placeholder`, !/price|offer|rating|PLACEHOLDER/i.test(JSON.stringify(graph)));
    }
  }
  const home = await get("/");
  check("the home's graph gives addresses, not phones or hours", !/telephone|openingHours/.test(JSON.stringify(ld(home.html))));

  // ------------------------------------------------------------------- description and Open Graph
  for (const address of ["/", "/en/", "/contact/", "/brands/", "/en/brands/florim/", "/categories/parquet/"]) {
    const page = await get(address);
    const canonical = page.html.match(/<link rel="canonical" href="([^"]+)"/)?.[1];
    check(`${address}: Open Graph's title and address, the address the canonical`, page.status === 200 && Boolean(meta(page.html, "property", "og:title")) && meta(page.html, "property", "og:url") === canonical && (page.html.match(/property="og:type"/g) || []).length === 1);
    const description = meta(page.html, "name", "description");
    check(`${address}: one canonical, one Open Graph title and address`, (page.html.match(/rel="canonical"/g) || []).length === 1 && (page.html.match(/property="og:title"/g) || []).length === 1 && (page.html.match(/property="og:url"/g) || []).length === 1);
    check(`${address}: one description at most, and Open Graph's says the same`, (page.html.match(/name="description"/g) || []).length <= 1 && meta(page.html, "property", "og:description") === description);
  }
  // A built family keeps its own head: one description, its own Open Graph tags, its own structured data alone.
  const family = await get("/collections/florim-sensiterre/");
  check("a built family's page keeps its own head, nothing added", (family.html.match(/name="description"/g) || []).length === 1 && (family.html.match(/property="og:type"/g) || []).length === 1 && ld(family.html).length === 1);
  const fonts = (family.html.match(/<link rel='preload' href='[^']*\/fonts\/[^']*'/g) || []).map((link) => link.match(/Manrope_(\d+)/)?.[1]);
  check("two fonts are preloaded, the weights 400 and 600", fonts.join() === "400,600", fonts.join());

  // ------------------------------------------------------------------- the sitemap
  // Read through WordPress itself: the test's server (php -S, no router) does not route an address ending .xml to
  // WordPress, and ?sitemap= is sent on to that address by WordPress's canonical redirect.
  const sitemap = wp(["eval", 'echo wp_json_encode(array_column(wp_sitemaps_get_server()->index->get_sitemap_list(), "loc"));']);
  let listed = [];
  try {
    listed = JSON.parse(sitemap.out.trim().split("\n").pop());
  } catch {
    listed = [];
  }
  check("the sitemap lists brands and categories, no users and no filter taxonomy", listed.some((url) => url.includes("taxonomies-afd_brand")) && listed.some((url) => url.includes("taxonomies-afd_category")) && !listed.some((url) => /users|afd_use|afd_format_group|afd_thickness|afd_finish|afd_install|afd_function|post_tag/.test(url)), listed.join(" "));
  const providers = wp(["eval", 'echo wp_json_encode(array_keys(wp_sitemaps_get_server()->registry->get_providers()));']);
  check("the sitemap has no users' provider", sitemap.ok && providers.ok && !/"users"/.test(providers.out) && /"taxonomies"/.test(providers.out), providers.out);

  // ------------------------------------------------------------------- no user's name to a visitor
  const users = await fetch(`${base}/wp-json/wp/v2/users`);
  const one = await fetch(`${base}/wp-json/wp/v2/users/1`);
  check("the REST API lists no user to a visitor", users.status === 401 && one.status === 401);
  const author = await fetch(`${base}/?author=1`, { redirect: "manual" });
  check("?author=1 is Not found, with no redirect to the author's name", author.status === 404 && !author.headers.get("location"));
}
