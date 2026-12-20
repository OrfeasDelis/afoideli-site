// Crawls a site by its plain links, as a search engine without script sees it (tests/v2/README.md). It starts from the
// home pages in both languages and records, for every public address it reaches: the status, the redirect target, the
// title, the meta description, the canonical address, the language alternates, robots, the headings and the JSON-LD
// types. It also requests every source of content/site/redirects.json and checks where each leads.
//
//   node tests/v2/crawl.mjs --base=http://localhost:8093 --out=<file.json> [--redirects=content/site/redirects.json]
//        [--concurrency=4] [--max=6000] [--label="..."] [--seeds=<file, one path per line>] [--fixture=<file.json.gz>]
//
// With --seeds, the addresses of the file that the plain links did not reach are requested after the link crawl and
// marked `"via": "seed"` (with what they link to): the fixture then holds every record's page even when a listing
// does not link it, and the counts say how many were reached by links alone.
// It follows links without a query string, and the head's canonical and language alternates (a filter or a sort is the same page) and never follows wp-admin, wp-login,
// wp-json, feeds or files. It changes nothing on the site. The output is the fixture tests/v2/parity.mjs compares.
import { readFileSync, writeFileSync } from "node:fs";
import { gzipSync } from "node:zlib";
import { compactCrawl, kindOf, localPath, readPage } from "./lib.mjs";

const args = Object.fromEntries(process.argv.slice(2).map((a) => a.replace(/^--/u, "").split(/=(.*)/su)).map(([k, v]) => [k, v ?? "1"]));
if (!args.base || !args.out) {
  console.error("usage: node tests/v2/crawl.mjs --base=<site> --out=<file.json> [--redirects=<file>] [--concurrency=4] [--max=6000]");
  process.exit(1);
}
const base = args.base.replace(/\/$/u, "");
const max = Number(args.max ?? 6000);
const concurrency = Number(args.concurrency ?? 4);
const skip = /^\/(?:en\/)?(?:wp-admin|wp-login\.php|wp-json|xmlrpc\.php|feed|wp-content|wp-includes|comments\/feed)(?:\/|$)|\/feed\/?$|\.(?:xml|php|jpe?g|png|webp|avif|gif|svg|pdf|zip|css|js|ico|woff2?)$/iu;

const pages = {};
const queue = ["/", "/en/"];
const seen = new Set(queue);
const queryLinks = new Set();
const external = new Set();
let phase = "link";
const via = {};
const enqueue = (path) => {
  if (!path) return;
  const clean = path.split("#")[0];
  if (clean.includes("?")) {
    queryLinks.add(clean);
    return;
  }
  if (skip.test(clean) || seen.has(clean) || seen.size >= max) return;
  seen.add(clean);
  via[clean] = phase;
  queue.push(clean);
};

async function fetchPage(path) {
  for (let attempt = 0; attempt < 3; attempt++) {
    try {
      const response = await fetch(base + path, { redirect: "manual", headers: { "user-agent": "afd-v2-crawl" } });
      return { status: response.status, location: response.headers.get("location"), type: response.headers.get("content-type") || "", html: await response.text() };
    } catch (error) {
      if (attempt === 2) return { status: 0, location: null, type: "", html: "", error: String(error.message || error) };
      await new Promise((r) => setTimeout(r, 500));
    }
  }
}

async function visit(path) {
  const got = await fetchPage(path);
  const entry = { status: got.status };
  if (got.error) entry.error = got.error;
  if (got.location) {
    entry.location = localPath(got.location, base + path) ?? got.location;
    if (entry.location.startsWith("/")) enqueue(entry.location);
  }
  if (got.status === 200 && got.type.includes("html")) {
    const page = readPage(got.html, base + path);
    for (const href of page.links) {
      const local = localPath(href, base + path);
      if (local === null) {
        if (/^https?:/iu.test(href)) external.add(new URL(href).host);
      } else enqueue(local);
    }
    // A search engine also follows the canonical address and the language alternates of the head.
    for (const href of [page.canonical, ...Object.values(page.alternates)]) if (typeof href === "string" && href.startsWith("/")) enqueue(href);
    delete page.links;
    Object.assign(entry, page);
  }
  if (via[path] === "seed") entry.via = "seed";
  pages[path] = entry;
}

const started = Date.now();
let active = 0;
const drain = () => new Promise((resolve) => {
  const pump = () => {
    if (!queue.length && !active) return resolve();
    while (active < concurrency && queue.length) {
      const path = queue.shift();
      active++;
      visit(path).finally(() => {
        active--;
        if (Object.keys(pages).length % 200 === 0) console.log(`  ${Object.keys(pages).length} pages, ${queue.length} queued`);
        pump();
      });
    }
  };
  pump();
});
via["/"] = via["/en/"] = "link";
await drain();
const byLinks = Object.keys(pages).length;
if (args.seeds) {
  phase = "seed";
  for (const line of readFileSync(args.seeds, "utf8").split("\n")) {
    const path = line.trim();
    if (path) enqueue(localPath(path, base) ?? path);
  }
  await drain();
}

// The redirect list: each source must answer with a redirect to its target.
const redirects = [];
if (args.redirects) {
  for (const { from, to } of JSON.parse(readFileSync(args.redirects, "utf8"))) {
    const got = await fetchPage(from.endsWith("/") ? from : `${from}/`);
    const location = got.location ? (localPath(got.location, base) ?? got.location) : null;
    const strip = (p) => (p || "").replace(/\/$/u, "");
    redirects.push({ from, to, status: got.status, location, ok: [301, 302, 307, 308].includes(got.status) && strip(location) === strip(to) });
  }
}

const sortedPages = Object.fromEntries(Object.entries(pages).sort(([a], [b]) => a.localeCompare(b)));
const counts = { pages: 0, reachedByLinks: byLinks, seededOnly: 0, byStatus: {}, byLang: {}, bySection: {}, bySectionByLinks: {} };
for (const [path, page] of Object.entries(sortedPages)) {
  counts.pages++;
  counts.byStatus[page.status] = (counts.byStatus[page.status] || 0) + 1;
  if (page.status !== 200) continue;
  const { lang, section } = kindOf(path);
  counts.byLang[lang] = (counts.byLang[lang] || 0) + 1;
  counts.bySection[`${lang} ${section}`] = (counts.bySection[`${lang} ${section}`] || 0) + 1;
  if (page.via === "seed") counts.seededOnly++;
  else counts.bySectionByLinks[`${lang} ${section}`] = (counts.bySectionByLinks[`${lang} ${section}`] || 0) + 1;
}
const result = {
  label: args.label ?? null,
  base,
  crawled_at: new Date().toISOString(),
  seconds: Math.round((Date.now() - started) / 1000),
  limit_reached: seen.size >= max,
  counts,
  redirects_checked: redirects.length,
  redirects_failed: redirects.filter((r) => !r.ok),
  query_links_not_followed: queryLinks.size,
  query_link_examples: [...queryLinks].sort().slice(0, 40),
  external_hosts: [...external].sort(),
  pages: sortedPages,
};
writeFileSync(args.out, `${JSON.stringify(result, null, 1)}\n`);
if (args.fixture) writeFileSync(args.fixture, gzipSync(`${JSON.stringify(compactCrawl(result))}\n`, { level: 9 }));
console.log(JSON.stringify({ ...result, pages: undefined, query_link_examples: undefined, redirects_failed: result.redirects_failed.length }, null, 1));
