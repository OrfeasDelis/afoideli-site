// The page corpus (D-115): every page the families built from the records draw, in Greek and English, with the
// variants their addresses accept, every answer of GET /wp-json/afd/v1/listing/<family> a page asks for, and what the
// request band's resolvers name for each address. Captured once on a site, it is fetched again after a change that
// must not change any page (a refactor of the shared base, inc/family.php) and compared byte for byte.
//
//   node tests/wp/corpus.mjs capture --wp=<site folder> --base=<site address> --out=<folder>
//   node tests/wp/corpus.mjs compare --wp=<site folder> --base=<site address> --out=<folder>
//
// `capture` builds the address list from the site's records and listing tables, fetches it, adds the query addresses
// the fetched pages link to and fetches those, and stores the answers and the list in <folder>. `compare` fetches the
// same list into <folder>/now and fails on any difference. The only normalisation is an asset's version (`?ver=…`),
// which follows a file's modification time. WordPress's own term archives of the taps' makers, which no family draws
// and which order posts of one date unstably, are compared by status only. The site must not be importing: run
// `wp afd import` before capturing. Serve the site with several workers (PHP_CLI_SERVER_WORKERS=8) to keep it short.
import { spawnSync } from "node:child_process";
import { createHash } from "node:crypto";
import { existsSync, mkdirSync, readFileSync, rmSync, writeFileSync } from "node:fs";
import { join } from "node:path";

const args = {};
const [command] = process.argv.slice(2);
for (const arg of process.argv.slice(3)) {
  const match = /^--([a-z]+)=(.*)$/.exec(arg);
  if (match) args[match[1]] = match[2];
}
if (!["capture", "compare"].includes(command) || !args.wp || !args.base || !args.out) {
  console.error("usage: node tests/wp/corpus.mjs capture|compare --wp=<site folder> --base=<site address> --out=<folder>");
  process.exit(1);
}
const CATEGORIES = ["tiles", "taps", "sanitary"];
const key = (u) => createHash("sha1").update(u).digest("hex").slice(0, 16);
// A PHP warning, notice or error printed while the request band's names are worked out fails the comparison.
let phpProblems = 0;
const wpEval = (php) => {
  const run = spawnSync("wp", ["--allow-root", `--path=${args.wp}`, "eval", php], { encoding: "utf8", maxBuffer: 512 * 1024 * 1024 });
  if (run.status !== 0) throw new Error(`wp eval failed: ${run.stderr}`);
  const problems = (run.stderr.match(/^(?:PHP )?(?:Warning|Notice|Deprecated|Fatal error):.*$/gm) ?? []);
  phpProblems += problems.length;
  for (const line of [...new Set(problems)].slice(0, 5)) console.log(`PHP: ${line}`);
  return run.stdout;
};

// What the site holds: the records of the three categories, the category tree, the listing pages and a few choices.
const SITE_PHP = `
global $wpdb;
$records = array( 'collection' => array(), 'product' => array() );
$cats    = array();
foreach ( $wpdb->get_results( "SELECT type, uid, json FROM {$wpdb->prefix}afd_records WHERE type IN ('collection','product') AND status <> 'retired' ORDER BY type, uid", ARRAY_A ) as $row ) {
	$j = json_decode( $row['json'], true );
	if ( 'collection' === $row['type'] ) { $cats[ $row['uid'] ] = $j['category'] ?? ''; }
	$records[ $row['type'] ][] = array( 'slug' => $j['slug'], 'category' => $j['category'] ?? '', 'collection' => $j['collection'] ?? '', 'size' => strlen( $row['json'] ) );
}
foreach ( $records['product'] as &$p ) { if ( '' === $p['category'] || ! is_string( $p['category'] ) ) { $p['category'] = $cats[ $p['collection'] ] ?? ''; } }
$state  = get_option( 'afd_listing_state', array() );
$lists  = array();
$facets = array();
foreach ( (array) $state as $family => $published ) {
	$def = function_exists( 'afoideli_listing_family' ) ? afoideli_listing_family( $family ) : null;
	if ( null === $def ) { continue; }
	$facets[ $family ] = array_keys( $def['facets'] ?? array() );
	$build = (int) ( $published['build'] ?? 0 );
	foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT id, lang, sub FROM {$wpdb->prefix}afd_listing_lists WHERE family = %s AND build = %d ORDER BY lang, sub", $family, $build ), ARRAY_A ) as $list ) {
		$choices = $wpdb->get_results( $wpdb->prepare( "SELECT facet, choice FROM {$wpdb->prefix}afd_listing_choices WHERE list_id = %d AND ord < 2 ORDER BY facet, ord", $list['id'] ), ARRAY_A );
		$lists[] = array( 'family' => $family, 'lang' => $list['lang'], 'sub' => $list['sub'], 'choices' => $choices );
	}
}
echo wp_json_encode( array( 'records' => $records, 'tree' => json_decode( file_get_contents( AFD_CONTENT_DIR . '/taxonomy/categories.json' ), true ), 'lists' => $lists, 'facets' => $facets ) );
`;

function addresses(site) {
  const pages = new Set();
  const add = (path) => {
    pages.add(path);
    pages.add("/en" + path);
  };
  for (const category of CATEGORIES) {
    const node = site.tree.find((c) => c.id === category) ?? { subs: [] };
    for (const sub of [""].concat((node.subs ?? []).map((s) => "/" + s.id))) {
      const path = `/categories/${category}${sub}`;
      for (const tail of ["/", "/products/", "/page/2/", "/products/page/2/", "/page/3/", "/products/page/5/", "/page/1/", "/products/page/1/", "/page/999/", "/collections/"]) add(path + tail);
      for (const query of ["?q=marble", "?maker=1", "?page=2", "?colour=x&size=y", "?utm_source=x", "?fin=a"]) add(`${path}/${query}`);
    }
    add(`/categories/${category}/nonexistent-sub/`);
  }
  const mine = (type) => site.records[type].filter((r) => CATEGORIES.includes(r.category));
  for (const c of mine("collection")) {
    add(`/collections/${c.slug}/`);
    add(`/collections/${c.slug}/?col=nope&sur=nope&cod=nope`);
    add(`/collections/${c.slug}/page/2/`);
  }
  const products = mine("product");
  for (const p of products) add(`/products/${p.slug}/`);
  // The records that hold least and most, with queries that name nothing.
  const bySize = [...products].sort((a, b) => a.size - b.size);
  for (const p of bySize.slice(0, 15).concat(bySize.slice(-5))) {
    for (const query of ["?fin=nope", "?fin[]=a", "?fin=a&fin=b", "?cod=nope", "?cod=a&cod=b"]) add(`/products/${p.slug}/${query}`);
  }
  const rest = new Set();
  for (const list of site.lists) {
    const facets = site.facets[list.family] ?? [];
    const base = `/wp-json/afd/v1/listing/${list.family}?lang=${list.lang}&sub=${encodeURIComponent(list.sub)}`;
    for (const view of ["collection", "product"]) {
      for (const tail of ["", "&offset=24&limit=24", "&offset=48&limit=48", "&q=a", "&words=chips"]) rest.add(`${base}&views=${view}${tail}`);
    }
    rest.add(`${base}&views=collection,product`);
    for (const facet of facets) {
      rest.add(`${base}&views=collection&group=${facet}`);
      rest.add(`${base}&views=collection&spread=${facet}`);
    }
    const named = list.choices.map((c) => [facets[Number(c.facet) - 1], c.choice]).filter(([facet]) => facet);
    for (const [facet, choice] of named) {
      rest.add(`${base}&views=collection,product&${facet}=${choice}`);
      rest.add(`${base}&views=product&${facet}=${choice}&words=chips`);
    }
    if (named.length > 1) {
      const [a, b] = [named[0], named[named.length - 1]];
      rest.add(`${base}&views=collection,product&${a[0]}=${a[1]}&${b[0]}=${b[1]}&q=e`);
    }
  }
  return [...pages, ...rest];
}

async function fetchAll(list, dir) {
  mkdirSync(dir, { recursive: true });
  let next = 0;
  const worker = async () => {
    while (next < list.length) {
      const u = list[next++];
      let res;
      for (let attempt = 0; ; attempt++) {
        try {
          res = await fetch(args.base + u, { redirect: "manual" });
          break;
        } catch (error) {
          if (attempt === 2) throw error;
        }
      }
      const body = await res.text();
      writeFileSync(join(dir, key(u)), `${res.status} ${res.headers.get("location") ?? ""} ${res.headers.get("content-type") ?? ""}\n${body}`);
    }
  };
  await Promise.all(Array.from({ length: 8 }, worker));
}

function harvest(list, dir) {
  const found = new Set();
  const perPath = new Map();
  for (const u of list) {
    if (u.startsWith("/wp-json/")) continue;
    const html = readFileSync(join(dir, key(u)), "utf8");
    for (const match of html.matchAll(/href="(?:https?:\/\/[^/"]+)?(\/(?:en\/)?(?:collections|products|categories)\/[^"#]*\?[^"#]+)/g)) {
      const href = match[1].replace(/&amp;/g, "&");
      const path = href.split("?")[0];
      perPath.set(path, (perPath.get(path) ?? 0) + 1);
      if (perPath.get(path) <= 6 && !list.includes(href)) found.add(href);
    }
  }
  return [...found];
}

// What the request band's resolver names for each address (inc/enquiry/site.php), as one JSON text.
function resolutions(list) {
  const paths = list.filter((u) => !u.startsWith("/wp-json/")).map((u) => u.replace(/\/(\?|$)/, "$1"));
  writeFileSync(join(args.out, "paths.json"), JSON.stringify(paths));
  return wpEval(`$o = array(); foreach ( json_decode( file_get_contents( ${JSON.stringify(join(args.out, "paths.json"))} ), true ) as $p ) { $o[ $p ] = afoideli_enquiry_resolve( $p ); } echo wp_json_encode( $o, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );`);
}

const normalise = (text) => text.replace(/([?&](?:amp;|#038;)?ver=)[^"'&\s]+/g, "$1VER");
const unstable = (u) => /^(\/en)?\/categories\/taps\/(?!products|page|collections|nonexistent)[a-z0-9-]+\//.test(u);

if (command === "capture") {
  rmSync(args.out, { recursive: true, force: true });
  mkdirSync(args.out, { recursive: true });
  const site = JSON.parse(wpEval(SITE_PHP));
  const list = addresses(site);
  await fetchAll(list, join(args.out, "pages"));
  const more = harvest(list, join(args.out, "pages"));
  await fetchAll(more, join(args.out, "pages"));
  const all = list.concat(more);
  writeFileSync(join(args.out, "list.json"), JSON.stringify(all, null, 1));
  writeFileSync(join(args.out, "enquiry.json"), resolutions(all));
  console.log(`corpus: ${all.length} answers (${list.length} from the records and tables, ${more.length} linked from the pages) in ${args.out}`);
} else {
  if (!existsSync(join(args.out, "list.json"))) {
    console.error(`corpus: NOT RUN: no capture in ${args.out}`);
    process.exit(1);
  }
  const list = JSON.parse(readFileSync(join(args.out, "list.json"), "utf8"));
  const now = join(args.out, "now");
  rmSync(now, { recursive: true, force: true });
  await fetchAll(list, now);
  let same = 0;
  let versions = 0;
  let statusOnly = 0;
  const differ = [];
  for (const u of list) {
    const before = readFileSync(join(args.out, "pages", key(u)), "utf8");
    const after = readFileSync(join(now, key(u)), "utf8");
    if (before === after) same++;
    else if (normalise(before) === normalise(after)) versions++;
    else if (unstable(u) && before.split(" ")[0] === after.split(" ")[0]) statusOnly++;
    else differ.push([u, normalise(before), normalise(after)]);
  }
  for (const [u, a, b] of differ.slice(0, 10)) {
    let at = 0;
    while (at < a.length && a[at] === b[at]) at++;
    console.log(`DIFFERS ${u}\n  before: ${JSON.stringify(a.slice(Math.max(0, at - 100), at + 160))}\n  now:    ${JSON.stringify(b.slice(Math.max(0, at - 100), at + 160))}`);
  }
  const enquiry = resolutions(list) === readFileSync(join(args.out, "enquiry.json"), "utf8");
  console.log(`corpus: ${list.length} answers: ${same + versions} the same (${versions} by asset version only), ${statusOnly} WordPress archives by status, ${differ.length} different; the request band's names ${enquiry ? "the same" : "DIFFERENT"}; ${phpProblems} PHP warning(s)`);
  process.exitCode = differ.length > 0 || !enquiry || phpProblems > 0 ? 1 : 0;
}
