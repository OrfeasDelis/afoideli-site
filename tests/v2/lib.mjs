// Shared helpers of the v2 regression tools (tests/v2/README.md): what a page gives a search engine, read from the
// HTML as the server sends it, with no script run, and the comparison of two crawls. No dependencies.

const ENTITIES = { amp: "&", lt: "<", gt: ">", quot: '"', apos: "'", nbsp: " ", "#039": "'" };

export function decode(text) {
  return String(text)
    .replace(/&#x([0-9a-f]+);/giu, (_, hex) => String.fromCodePoint(parseInt(hex, 16)))
    .replace(/&#(\d+);/gu, (_, dec) => String.fromCodePoint(Number(dec)))
    .replace(/&([a-z0-9#]+);/giu, (whole, name) => ENTITIES[name.toLowerCase()] ?? whole);
}

const squash = (text) => decode(String(text).replace(/<[^>]*>/gu, " ")).replace(/\s+/gu, " ").trim();

// The attributes of one tag, lower-cased names.
export function attributes(tag) {
  const found = {};
  for (const match of tag.matchAll(/([a-zA-Z_:][-a-zA-Z0-9_:.]*)\s*(?:=\s*(?:"([^"]*)"|'([^']*)'|([^\s"'>]+)))?/gu)) {
    found[match[1].toLowerCase()] = decode(match[2] ?? match[3] ?? match[4] ?? "");
  }
  return found;
}

const tags = (html, name) => [...html.matchAll(new RegExp(`<${name}\\b[^>]*>`, "giu"))].map((match) => attributes(match[0].slice(name.length + 1)));

// An address of the site as a path (with its query), or null when it leads elsewhere.
export function localPath(href, base) {
  if (!href) return null;
  let url;
  try {
    url = new URL(href, base);
  } catch {
    return null;
  }
  const origin = new URL(base).origin;
  if (url.origin !== origin) return null;
  return url.pathname + url.search;
}

function ldTypes(value, into) {
  if (Array.isArray(value)) for (const item of value) ldTypes(item, into);
  else if (value && typeof value === "object") {
    if (value["@type"]) for (const type of [value["@type"]].flat()) into.add(String(type));
    for (const [key, child] of Object.entries(value)) if (key !== "@context") ldTypes(child, into);
  }
  return into;
}

// What a page gives a search engine. `base` is the address the page was fetched from.
export function readPage(html, base) {
  const head = html.split(/<body\b/iu)[0];
  const title = (head.match(/<title\b[^>]*>([\s\S]*?)<\/title>/iu) || [])[1];
  const metas = tags(head, "meta");
  const links = tags(head, "link");
  const meta = (name) => metas.find((m) => (m.name || "").toLowerCase() === name)?.content ?? null;
  const canonical = links.find((l) => (l.rel || "").toLowerCase().split(/\s+/u).includes("canonical"))?.href;
  const alternates = {};
  for (const link of links) {
    if ((link.rel || "").toLowerCase() === "alternate" && link.hreflang) alternates[link.hreflang] = localPath(link.href, base) ?? link.href;
  }
  const headings = [...html.matchAll(/<h([1-6])\b[^>]*>([\s\S]*?)<\/h\1>/giu)].map((m) => `${m[1]} ${squash(m[2]).slice(0, 120)}`);
  const types = new Set();
  let ldErrors = 0;
  for (const match of html.matchAll(/<script\b[^>]*type=["']application\/ld\+json["'][^>]*>([\s\S]*?)<\/script>/giu)) {
    try {
      ldTypes(JSON.parse(match[1]), types);
    } catch {
      ldErrors++;
    }
  }
  const lang = (html.match(/<html\b[^>]*\blang=["']([^"']+)["']/iu) || [])[1] ?? null;
  const hrefs = [...html.matchAll(/<a\b[^>]*\bhref\s*=\s*(?:"([^"]*)"|'([^']*)')/giu)].map((m) => decode(m[1] ?? m[2]));
  return {
    lang,
    title: title === undefined ? null : squash(title),
    description: meta("description"),
    canonical: canonical === undefined ? null : (localPath(canonical, base) ?? canonical),
    alternates,
    robots: meta("robots"),
    headings,
    jsonld: [...types].sort(),
    jsonldErrors: ldErrors,
    links: hrefs,
  };
}

// The pages of a crawl that are of one record type and one language, by address.
export function kindOf(path) {
  const clean = path.replace(/^\/en(?=\/|$)/u, "");
  const first = clean.split("/")[1] || "";
  return { lang: path === "/en" || path.startsWith("/en/") ? "en" : "el", section: first || "home" };
}

// Compares a later crawl with the fixture. Both are { pages: { path: page } } as tests/v2/crawl.mjs writes them.
export function compareCrawls(before, after) {
  const report = { missing: [], added: [], status: [], redirect: [], canonical: [], alternates: [], title: [], description: [], robots: [], lostHeadings: [], jsonld: [] };
  for (const [path, old] of Object.entries(before.pages)) {
    const now = after.pages[path];
    if (!now) {
      report.missing.push(path);
      continue;
    }
    if (old.status !== now.status) report.status.push({ path, before: old.status, after: now.status });
    if ((old.location ?? null) !== (now.location ?? null)) report.redirect.push({ path, before: old.location ?? null, after: now.location ?? null });
    if (old.status !== 200 || now.status !== 200) continue;
    if (old.canonical !== now.canonical) report.canonical.push({ path, before: old.canonical, after: now.canonical });
    if (JSON.stringify(sorted(old.alternates)) !== JSON.stringify(sorted(now.alternates))) report.alternates.push({ path, before: old.alternates, after: now.alternates });
    if (old.title !== now.title) report.title.push({ path, before: old.title, after: now.title });
    if (old.description !== now.description) report.description.push({ path, before: old.description, after: now.description });
    if ((old.robots ?? null) !== (now.robots ?? null)) report.robots.push({ path, before: old.robots ?? null, after: now.robots ?? null });
    // A heading is lost when its text no longer appears at any level; a change of level alone is not a loss.
    const text = (h) => h.slice(2).toLowerCase();
    const kept = new Set((now.headings || []).map(text));
    const lost = (old.headings || []).filter((h) => h.slice(2) && !kept.has(text(h)));
    const h1Before = (old.headings || []).filter((h) => h.startsWith("1 ")).length;
    const h1After = (now.headings || []).filter((h) => h.startsWith("1 ")).length;
    if (lost.length || h1Before !== h1After) report.lostHeadings.push({ path, lost, h1: [h1Before, h1After] });
    const types = new Set(now.jsonld || []);
    const lostTypes = (old.jsonld || []).filter((t) => !types.has(t));
    if (lostTypes.length) report.jsonld.push({ path, lost: lostTypes });
  }
  for (const path of Object.keys(after.pages)) if (!before.pages[path]) report.added.push(path);
  return report;
}

const sorted = (object) => Object.fromEntries(Object.entries(object || {}).sort(([a], [b]) => a.localeCompare(b)));

// Playwright: from the repository if it is installed there, else from the global npm folder.
export async function loadPlaywright() {
  const { createRequire } = await import("node:module");
  try {
    return createRequire(import.meta.url)("playwright");
  } catch {
    const { execSync } = await import("node:child_process");
    const root = execSync("npm root -g", { encoding: "utf8" }).trim();
    return createRequire(`${root}/`)("playwright");
  }
}

// The crawl as the repository keeps it: headings to h3, no empty fields, one line, gzip (tests/v2/fixtures/).
export function compactCrawl(crawl) {
  const copy = JSON.parse(JSON.stringify(crawl));
  for (const page of Object.values(copy.pages)) {
    if (page.jsonldErrors === 0) delete page.jsonldErrors;
    if (page.headings) page.headings = page.headings.filter((h) => "123".includes(h[0]));
  }
  return copy;
}
