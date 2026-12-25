// The frame drawn from the records (D-119; v2 by D-131): the header, the menu's dialog, the footer led by the showrooms, the saved list's drawer and the toast on every kind
// of page (a page of the pack, WordPress's own page, a family built from the records, the home with its light header),
// in both languages; the menu's data from GET /wp-json/afd/v1/frame; a category added to the taxonomy appears in the
// footer and the menu after an import, with no code; `wp afd verify` fails while the prepared frame is out of date.
// It adds one test category and one WordPress page, and takes both away again.

const decode = (text) => text.replace(/&amp;/g, "&").replace(/&quot;/g, '"').replace(/&#0?39;/g, "'").replace(/&lt;/g, "<").replace(/&gt;/g, ">");
const between = (html, start, end) => {
  const from = html.indexOf(start);
  const to = from < 0 ? -1 : html.indexOf(end, from);
  return from < 0 || to < 0 ? "" : html.slice(from, to + end.length);
};
// The menu's fourteen, written here and never read from what the site rendered (D-223): its parts by place, in their order.
const MENU = ["tiles", "natural-materials", "parquet", "wall-panels", "sanitary", "taps", "furniture", "mirrors", "enclosures", "accessories", "radiators", "wellness", "kitchens", "shading"];
const USES = ["hammams", "saunas", "outdoor-spa", "hydromassage-bathtubs"];
const footerLabels = (html) => [...between(between(html, '<footer class="footer">', "</footer>"), '<p class="kicker">', "</div>").matchAll(/<a href="[^"]*">([^<]*)</g)].map((match) => decode(match[1]));

export default async function frame({ check, wp, importAll, read, write, get, base, dir }) {
  const taxonomy = read("taxonomy/categories.json");
  const navigation = read("site/navigation.json");
  const order = [...navigation.frame.categories.filter((id) => taxonomy.some((c) => c.id === id)), ...taxonomy.map((c) => c.id).filter((id) => !navigation.frame.categories.includes(id))];
  const showrooms = ["peristeri", "kolonaki"].map((id) => read(`showrooms/${id}.json`));

  // A WordPress page of its own in each language, printed in the frame by header.php and footer.php.
  const pageIds = [];
  for (const [lang, slug] of [["el", "zz-test-frame-selida"], ["en", "zz-test-frame-page"]]) {
    const made = wp(["post", "create", "--post_type=page", `--post_name=${slug}`, `--post_title=${slug}`, "--post_status=publish", "--porcelain"]);
    const id = made.out.trim().split("\n").pop();
    pageIds.push(id);
    wp(["eval", `pll_set_post_language(${Number(id)}, '${lang}');`]);
  }

  const pages = [
    ["a page of the pack", "/brands/", "/en/brands/"],
    ["WordPress's own page", "/zz-test-frame-selida/", "/en/zz-test-frame-page/"],
    ["a family's page", "/categories/tiles/", "/en/categories/tiles/"],
    ["the home", "/", "/en/"],
    ["a collection's page", "/collections/euval-matheria/", "/en/collections/euval-matheria/"],
    ["a product's page", "/products/4design-arch-s6p10-sp/", "/en/products/4design-arch-s6p10-sp/"],
  ];
  for (const [what, el, en] of pages) {
    for (const [lang, address] of [["el", el], ["en", en]]) {
      const page = await get(address);
      const html = page.html;
      const header = between(html, '<div class="ad-page">', "</header>");
      const over = header.includes("header--over header--light");
      check(`${address} (${what}): one header, one footer, the drawer and the toast`, page.status === 200 && (html.match(/<header class="header/g) || []).length === 1 && (html.match(/<footer class="footer">/g) || []).length === 1 && html.includes('id="list-drawer"') && html.includes('data-afd="Toast"'));
      // The transparent header over a page that opens on a photograph across the window: the home (D-136) and the tiles
      // category (D-221); the solid paper header everywhere else (D-131).
      const opens = ["the home", "a family's page"].includes(what);
      check(`${address}: the ${opens ? "transparent header over the opener" : "solid paper header"}`, over === opens);
      check(`${address}: the v2 header: Menu and Search, the wordmark, Showrooms, the saved list, the other language`, /id="menu-toggle"[^>]*aria-controls="menu-panel"/.test(header) && /class="hbtn hbtn--search"/.test(header) && /class="hbtn fh-saved"/.test(header) && /class="fh-link" href="[^"]*\/showrooms\/?"/.test(header) && new RegExp(`class="fh-lang" lang="${lang === "en" ? "el" : "en"}"`).test(header) && !header.includes("%%"));
      check(`${address}: the logo of its language`, lang === "en" ? /logo--latin/.test(header) && /afoideli-logo-en-(ink|paper)/.test(header) : /floor-bath\/logo-(black|white)\.png/.test(header));
      const dialog = between(html, '<dialog id="menu-panel"', "</dialog>");
      const rows = [...dialog.matchAll(/<div class="fm-row"><a class="fm-cat" href="([^"]*)"/g)].map((match) => new URL(match[1]).pathname.replace(/\/$/, ""));
      const prefix = lang === "en" ? "/en" : "";
      check(`${address}: the menu is a dialog in the first HTML, its fourteen categories once each at their own address, in the order of its three parts (D-211, D-223)`, dialog !== "" && JSON.stringify(rows) === JSON.stringify(MENU.map((id) => `${prefix}/categories/${id}`)), rows.join(","));
      const uses = [...dialog.matchAll(/<li><a href="([^"]*\/categories\/wellness\/[^"]*)"/g)].map((match) => new URL(match[1]).pathname.replace(/\/$/, ""));
      check(`${address}: wellness's four uses are under it`, JSON.stringify(uses) === JSON.stringify(USES.map((id) => `${prefix}/categories/wellness/${id}`)), uses.join(","));
      const named = [...dialog.matchAll(/\/categories\/([a-z-]+)\/?"|category=([a-z-]+)#enquiry/g)].map((match) => match[1] ?? match[2]);
      check(`${address}: the menu reaches every category, by its page or its enquiry`, order.every((id) => named.includes(id)), order.filter((id) => !named.includes(id)).join(","));
      check(`${address}: the menu's parts are headed as navigation.json names them, with no tab`, navigation.frame.menu.groups.every((group) => dialog.includes(group.label[lang])) && !/role="tab"/.test(dialog));
      check(`${address}: the menu's side: Moodboards, Brands, the saved list, Showrooms, Contact`, new RegExp(`href="[^"]*${lang === "en" ? "/en" : ""}/moodboards/?"`).test(dialog) && /class="fm-saved"/.test(dialog) && /\/brands\/?"/.test(dialog) && /\/contact\/?"/.test(dialog) && !/href="#/.test(dialog) && !dialog.includes("%%"));
      const labels = footerLabels(html);
      const wanted = order.map((id) => taxonomy.find((c) => c.id === id).label[lang]);
      check(`${address}: the footer lists every category in navigation.json's order, with the taxonomy's labels`, JSON.stringify(labels.slice(0, wanted.length)) === JSON.stringify(wanted), labels.slice(0, wanted.length).join(" | "));
      const footer = decode(between(html, '<footer class="footer">', "</footer>"));
      // D-131: the footer is led by both showrooms (name, address with the map, phones, email, hours), on every page,
      // the home included since its own section left it (D-136).
      check(`${address}: the footer's showrooms with their addresses, from their records`, showrooms.every((room) => footer.includes(room.name[lang]) && footer.includes(room.address[lang].join(", "))));
      check(`${address}: the footer's showrooms: map, phones, email and hours from their records`, (footer.match(/<article class="fx-store">/g) || []).length === showrooms.length && showrooms.every((room) => footer.includes(room.maps) && room.phones.every((phone) => footer.includes(phone)) && footer.includes(`mailto:${room.email}`) && room.hours.every((row) => footer.includes(row.days[lang]) && footer.includes(row.time[lang]))));
      // D-136: the spaces' pages stay reachable by plain links from the first HTML of every page (the footer).
      const spaceLinks = [...footer.matchAll(/href="([^"]*\/spaces\/[a-z0-9-]+)\/?"/g)].map((match) => new URL(match[1]).pathname.replace(/\/$/, ""));
      check(`${address}: every space's page is a plain link in the footer`, navigation.frame.menu.spaces.links.every((space) => spaceLinks.includes(`${lang === "en" ? "/en" : ""}/spaces/${space.space}`)), spaceLinks.join(" "));
      check(`${address}: the footer's language links lead to a page`, (footer.match(/hrefLang="(el|en)"/g) || []).length === 2 && !footer.includes("%%"));
      check(`${address}: the config names the menu's route`, new RegExp(`"frame":"${base.replace(/[/.]/g, "\\$&")}\\/wp-json\\/afd\\/v1\\/frame\\?lang=${lang}`).test(html));
    }
  }

  // ------------------------------------------------------------------- the menu's data
  for (const lang of ["el", "en"]) {
    const response = await fetch(`${base}/wp-json/afd/v1/frame?lang=${lang}`);
    const data = await response.json();
    const menu = data.FrameNav?.menu ?? {};
    const groups = (menu.columns ?? []).flat();
    check(`the menu's data (${lang}) is public and may be kept`, response.ok && /public/.test(response.headers.get("cache-control") ?? ""));
    check(`the menu (${lang}) holds every category once, in navigation.json's columns`, JSON.stringify(groups.map((g) => g.id).sort()) === JSON.stringify(order.slice().sort()) && JSON.stringify((menu.columns ?? [])[0]?.map((g) => g.id)) === JSON.stringify(navigation.frame.menu.columns[0]));
    const tiles = groups.find((g) => g.id === "tiles");
    const looks = new Set(read("taxonomy/categories.json").find((c) => c.id === "tiles").subs.map((s) => s.id));
    check(`the menu (${lang}) lists tile looks that are sub-categories, at their pages`, tiles !== undefined && tiles.links.length > 0 && tiles.links.every((link) => looks.has(link.href.split("/").pop()) && link.href.startsWith(lang === "en" ? "/en/categories/tiles/" : "/categories/tiles/")));
    check(`the menu (${lang}): no sub-category of a category without pages of its own`, groups.filter((g) => !navigation.frame.subPages.includes(g.id)).every((g) => g.links.length === 0));
    check(`the menu (${lang}): the showrooms from their records, the library and spaces with their words`, menu.showrooms?.links?.length === 2 && menu.library?.links?.length === 4 && menu.spaces?.links?.length === 4 && menu.library.links.every((link) => link.label !== ""));
    const contacts = data.EnquirySiteProvider?.value?.contacts;
    check(`the enquiry contacts (${lang}): each showroom's phones and the email`, contacts?.showrooms?.length === 2 && contacts.showrooms.every((room, i) => room.phones.length === showrooms[i].phones.length) && contacts.email?.href === "mailto:info@afoideli.gr");
    for (const link of tiles?.links.slice(0, 3) ?? []) {
      const sub = await get(`${link.href}/`);
      check(`${link.href}/: a look the menu links has its page`, sub.status === 200);
    }
  }

  // ------------------------------------------------------------------- a category the taxonomy adds
  const added = { id: "zz-test-frame", label: { el: "Δοκιμή πλαισίου", en: "Frame test" }, subs: [] };
  write("taxonomy/categories.json", [...taxonomy, added]);
  const imported = importAll();
  check("an import with a category added prepares the frame again", imported.ok && /Frame: built/.test(imported.out), imported.out.slice(-300));
  const after = await get("/brands/");
  const afterEn = await get("/en/brands/");
  check("the added category is the footer's last category, with its label, in both languages", footerLabels(after.html)[order.length] === added.label.el && footerLabels(afterEn.html)[order.length] === added.label.en);
  const menu = await (await fetch(`${base}/wp-json/afd/v1/frame?lang=el`)).json();
  const columns = menu.FrameNav.menu.columns;
  check("the added category joins the menu's last column", columns[columns.length - 1].at(-1)?.id === added.id && columns[columns.length - 1].at(-1)?.title.label === added.label.el);
  check("the added category, which holds nothing, is under «More categories» and leads to its enquiry", /<details class="fm-more">[\s\S]*category=zz-test-frame#enquiry[\s\S]*<\/details>/.test(between(after.html, '<dialog id="menu-panel"', "</dialog>")));
  write("taxonomy/categories.json", taxonomy);
  const terms = wp(["term", "list", "afd_category", "--field=term_id", "--meta_key=_afd_uid", `--meta_value=${added.id}`, "--lang="]).out.trim().split(/\s+/).filter((id) => /^\d+$/.test(id));
  for (const id of terms) wp(["term", "delete", "afd_category", id]);
  const restored = importAll();
  const gone = await get("/brands/");
  check("taken away again, it leaves the footer", restored.ok && !footerLabels(gone.html).includes(added.label.el), terms.join(","));

  // ------------------------------------------------------------------- staleness
  const fresh = wp(["afd", "verify", `--dir=${dir}`], { fail: true });
  check("wp afd verify passes with the frame prepared", fresh.ok && !/frame:/.test(fresh.out), fresh.out.slice(-300));
  wp(["eval", "$s = get_option('afd_frame'); $s['fingerprint'] = 'stale'; update_option('afd_frame', $s);"]);
  const stale = wp(["afd", "verify", `--dir=${dir}`], { fail: true });
  check("wp afd verify fails while the prepared frame is out of date, and says so", !stale.ok && /frame: out of date/.test(stale.out), stale.out.slice(-300));
  const status = wp(["afd", "frame", "status"], { fail: true });
  check("wp afd frame status reports it", !status.ok && /out of date/.test(status.out));
  const built = wp(["afd", "frame", "build"]);
  check("wp afd frame build prepares it again", built.ok && wp(["afd", "frame", "status"]).ok);
  for (const id of pageIds) wp(["post", "delete", id, "--force"], { fail: true });
}
