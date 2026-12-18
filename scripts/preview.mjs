// The stand: the theme's pages in a browser without WordPress, with the design proposals beside them.
//
//   npm run preview                                          serve http://localhost:3205
//   npm run preview -- --save=/collections/ID --to=FAMILY    start a proposal from a page as it stands
//   npm run preview -- --port=3300                           another port
//
// It needs Node and nothing installed (run on Node 22). It came from afoideli-wp-theme (tools/dev/serve.mjs at a41491b),
// where it was the test stand of the theme's scripts, and it prints a page of the pack the way the theme does: the
// doctype, <html lang class>, a head with the title and the stylesheets, then the frame's opening, the page and the
// frame's closing with their tokens replaced, the two JSON blocks and the scripts with defer, chosen by
// assets/js/scripts.json as inc/enqueue.php chooses them. Three things were added here: the default theme folder, the
// proposals of docs/design/proposals/, and --save.
//
//   /                            the Greek home; /en/… is English; every address of the pack, with a trailing slash
//   /theme/…                     the theme's files
//   /wp-content/themes/afoideli/…  the same files at the address WordPress gives them, which a saved page uses
//   /proposals/                  the list of proposals; /proposals/FAMILY/ is its index.html, and its other files
//   /frame/el.json, /frame/en.json  the menu's and the enquiry forms' data, as WordPress's /wp-json/afd/v1/frame gives it
//
// It shows the pack, so a page family that has left the pack (docs/page-workflow.md) is not here: that one is seen in
// WordPress. When the pack goes, this file and tests/scripts/preview.test.ts go with it.
import fs from "node:fs";
import http from "node:http";
import path from "node:path";
import zlib from "node:zlib";
import { fileURLToPath } from "node:url";

const SELF = fileURLToPath(import.meta.url);
const ROOT = path.resolve(path.dirname(SELF), "..");
const argument = (name) => process.argv.find((a) => a.startsWith(`--${name}=`))?.slice(name.length + 3);
const THEME = path.resolve(ROOT, argument("theme") ?? "web/wp-content/themes/afoideli");
const DATA = path.join(THEME, "data");
const PROPOSALS = path.join(ROOT, "docs", "design", "proposals");
const PORT = Number(argument("port") ?? process.env.PORT ?? 3205);
/** Where WordPress serves the theme's files. A saved page names them by this path, so it opens here on any port. */
const THEME_PATH = "/wp-content/themes/afoideli";

const TYPES = {
  ".html": "text/html; charset=utf-8",
  ".js": "text/javascript; charset=utf-8",
  ".css": "text/css; charset=utf-8",
  ".json": "application/json; charset=utf-8",
  ".md": "text/plain; charset=utf-8",
  ".woff2": "font/woff2",
  ".png": "image/png",
  ".jpg": "image/jpeg",
  ".jpeg": "image/jpeg",
  ".webp": "image/webp",
  ".avif": "image/avif",
  ".gif": "image/gif",
  ".svg": "image/svg+xml",
  ".pdf": "application/pdf",
  ".txt": "text/plain; charset=utf-8",
};
/** Without a scripts map: page files and the islands that make a record load them; search-page.js goes with the key /search. */
const PAGE_FILES = [{ file: "home.js", islands: ["Hero", "BrandLine", "HomeBrowse"] }];
const SEARCH_KEY = "/search";
const SCRIPTS_DIR = path.join(THEME, "assets", "js");
const SCRIPTS_MAP = path.join(SCRIPTS_DIR, "scripts.json");

const readJson = (file) => JSON.parse(fs.readFileSync(file, "utf8"));

/** `'<key>' => [offset, length],` lines of an .idx.php, as a Map. */
function readIndex(file) {
  const index = new Map();
  const line = /^'((?:[^'\\]|\\.)*)' => \[(\d+), (\d+)\],$/gmu;
  for (const [, key, offset, length] of fs.readFileSync(file, "utf8").matchAll(line)) {
    index.set(key.replace(/\\(['\\])/gu, "$1"), [Number(offset), Number(length)]);
  }
  return index;
}

/** One record of a pack: raw DEFLATE of UTF-8 JSON. */
function readRecord(pack, [offset, length]) {
  return JSON.parse(zlib.inflateRawSync(pack.subarray(offset, offset + length)).toString("utf8"));
}

const manifest = readJson(path.join(DATA, "manifest.json"));
const version = manifest.version ?? manifest.site.commit.slice(0, 8);
const frags = { index: readIndex(path.join(DATA, "frags.idx.php")), pack: fs.readFileSync(path.join(DATA, "frags.pack")) };
const pages = Object.fromEntries(
  manifest.langs.map((lang) => [lang, { index: readIndex(path.join(DATA, `pages-${lang}.idx.php`)), pack: fs.readFileSync(path.join(DATA, `pages-${lang}.pack`)) }]),
);
const redirects = new Map(readJson(path.join(DATA, "redirects.json")).map(({ from, to }) => [from, to]));
const genScripts = fs.readdirSync(path.join(THEME, "assets/js/gen")).filter((name) => name.endsWith(".js")).sort();

const fragment = (id) => readRecord(frags.pack, frags.index.get(id));

// ---- The frame's data (D-119) ----
// WordPress answers the menu's and the enquiry forms' data from what `wp afd import` prepares (the plugin's
// inc/frame-build.php, the theme's afoideli_frame_shell()). The stand has no WordPress, so it reads the same sources from
// content/ by the same rules, for the pack's pages it shows: navigation.json's `frame`, the taxonomy, the showrooms, the
// settings and the records' sub-categories. Every record counts as published here (the review stage).

const CONTENT = path.join(ROOT, "content");
const contentJson = (file) => readJson(path.join(CONTENT, file));
const contentFolder = (folder) => fs.readdirSync(path.join(CONTENT, folder)).filter((name) => name.endsWith(".json")).sort().map((name) => contentJson(`${folder}/${name}`));
const FRAME_PAGES = { home: "/", categories: "/#categories", collections: "/collections", brands: "/brands", showrooms: "/showrooms", contact: "/contact", enquiry: "/contact#enquiry", credits: "/credits" };
const localize = (sitePath, lang) => (lang !== "en" ? sitePath : sitePath === "/" ? "/en" : `/en${sitePath.startsWith("/#") ? sitePath.slice(1) : sitePath}`);
const frameShells = new Map();

/** The frame's data of a language, in the shape the route /wp-json/afd/v1/frame answers. */
function frameShell(lang) {
  if (frameShells.has(lang)) return frameShells.get(lang);
  const messages = readJson(path.join(DATA, `messages-${lang}.json`));
  const word = (key) => String(key ?? "").split(".").reduce((value, part) => (value !== null && typeof value === "object" ? value[part] : undefined), messages) ?? "";
  const frame = contentJson("site/navigation.json").frame ?? {};
  const settings = contentJson("site/settings.json");
  const taxonomy = contentJson("taxonomy/categories.json");
  const byId = new Map(taxonomy.map((category) => [category.id, category]));
  const collections = contentFolder("collections");
  const held = new Set();
  const placeOf = new Map(collections.map((c) => [c.id, c]));
  for (const c of collections) if (c.sub) held.add(`${c.category}/${c.sub}`);
  for (const p of contentFolder("products")) {
    const parent = placeOf.get(p.collection);
    const category = p.category || parent?.category;
    for (const sub of Array.isArray(p.subs) ? p.subs : parent?.sub ? [parent.sub] : []) held.add(`${category}/${sub}`);
  }
  const order = [...new Set([...(frame.categories ?? []).filter((id) => byId.has(id)), ...taxonomy.map((c) => c.id)])];
  const group = (id) => ({
    id,
    title: { href: localize(`/categories/${id}`, lang), label: byId.get(id).label[lang] },
    links: (frame.subPages ?? []).includes(id)
      ? byId.get(id).subs.filter((sub) => held.has(`${id}/${sub.id}`)).map((sub) => ({ href: localize(`/categories/${id}/${sub.id}`, lang), label: sub.label[lang] }))
      : [],
  });
  const placed = new Set();
  const columns = (frame.menu?.columns ?? [[]]).map((ids) => ids.filter((id) => byId.has(id) && !placed.has(id) && placed.add(id)));
  columns[columns.length - 1].push(...order.filter((id) => !placed.has(id)));
  const link = (entry) => (entry && FRAME_PAGES[entry.page] ? { href: localize(FRAME_PAGES[entry.page], lang), label: word(entry.words) } : null);
  const showrooms = contentFolder("showrooms").sort((a, b) => (a.order ?? 0) - (b.order ?? 0));
  const pictures = {};
  for (const [id, collection] of Object.entries(frame.menu?.pictures ?? {})) {
    const src = placeOf.get(collection)?.media?.card?.src;
    if (byId.has(id) && src) pictures[id] = src.startsWith("/media/") ? `${manifest.mediaBase}${src}` : src;
  }
  const consent = (settings.enquiry?.consent?.[lang] ?? "").replaceAll(" ({privacy})", "").replaceAll("{privacy}", "").replace(/ {2,}/gu, " ").trim();
  const shell = {
    FrameNav: {
      menu: {
        allProducts: link(frame.menu?.allProducts),
        columns: columns.map((ids) => ids.map(group)),
        library: { title: word(frame.menu?.library?.words), links: (frame.menu?.library?.links ?? []).map(link).filter(Boolean) },
        spaces: { title: word(frame.menu?.spaces?.words), links: (frame.menu?.spaces?.links ?? []).map((space) => ({ href: localize(`/spaces/${space.space}`, lang), label: word(space.words) })) },
        showrooms: { title: word(frame.menu?.showrooms?.words), links: showrooms.map((room) => ({ href: localize(`/showrooms/${room.slug}`, lang), label: `${room.name[lang]} ↗` })) },
        enquiry: link(frame.menu?.enquiry),
        categoryImages: pictures,
      },
    },
    EnquirySiteProvider: {
      value: {
        contacts: {
          showrooms: showrooms.map((room) => ({ showroom: room.name[lang], phones: (room.phones ?? []).map((phone) => ({ href: `tel:+30${phone.replace(/\s/gu, "")}`, label: phone })) })),
          email: { href: `mailto:${settings.company.email}`, label: settings.company.email },
        },
        consent: consent === "" ? [] : [consent],
      },
    },
  };
  frameShells.set(lang, shell);
  return shell;
}
const escapeHtml = (text) => String(text).replace(/[&<>"]/gu, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" })[c]);
/** JSON safe inside a script element, as wp_json_encode leaves it. */
const scriptJson = (value) => JSON.stringify(value).replace(/[<>&\u2028\u2029]/gu, (c) => `\\u${c.charCodeAt(0).toString(16).padStart(4, "0")}`);

/** With a permalink structure ending in /: the WordPress address of a site path (query and hash kept). */
function wpUrl(home, sitePath) {
  const cut = sitePath.search(/[?#]/u);
  const pathPart = cut === -1 ? sitePath : sitePath.slice(0, cut);
  const rest = cut === -1 ? "" : sitePath.slice(cut);
  return `${home}${pathPart === "/" ? "/" : `${pathPart}/`}${rest}`;
}

/** A fragment with its tokens replaced; `record` gives %%ALT:<lang>%% its page in that language. */
function render(html, ctx, record) {
  const alternates = record?.head?.alternates ?? {};
  return html
    .replace(/%%URL:(.*?)%%/gu, (_, sitePath) => wpUrl(ctx.home, sitePath))
    .replace(/%%ALT:([a-z-]+)%%/gu, (_, lang) => wpUrl(ctx.home, typeof alternates[lang] === "string" ? alternates[lang] : lang === "en" ? "/en" : "/"))
    .replaceAll("%%THEME%%", ctx.theme)
    .replaceAll("%%MEDIA%%", manifest.mediaBase);
}

/**
 * The script files of a record, relative to assets/js, as inc/enqueue.php lists them (afoideli_script_files): the map's
 * core files, the files of each island the record holds, in the map's order, and those of its key; each once, and only
 * files that exist. The map is read on every request, so a change to it shows without a restart.
 */
function scriptFiles(record) {
  let map = null;
  try {
    map = readJson(SCRIPTS_MAP);
  } catch {
    map = null;
  }
  const islands = Object.keys(record.islands ?? {});
  const list = (value) => (Array.isArray(value) ? value.filter((file) => typeof file === "string") : []);
  let files;
  if (map === null || typeof map !== "object") {
    files = [...genScripts.map((name) => `gen/${name}`), "core.js", ...PAGE_FILES.filter(({ islands: names }) => names.some((name) => islands.includes(name))).map(({ file }) => file)];
    if (record.key === SEARCH_KEY) files.push("search-page.js");
  } else {
    files = list(map.core);
    for (const [name, own] of Object.entries(map.islands ?? {})) if (islands.includes(name)) files.push(...list(own));
    files.push(...list((map.keys ?? {})[record.key]));
  }
  return [...new Set(files)].filter((file) => file.endsWith(".js") && fs.existsSync(path.join(SCRIPTS_DIR, file)));
}

/** One page of the pack as a document. `headEnd` holds lines put last in the head: a saved page's note and its own sheet. */
function page(record, lang, ctx, headEnd = []) {
  const config = {
    lang,
    home: ctx.home,
    theme: ctx.theme,
    media: manifest.mediaBase,
    slash: true,
    data: `${ctx.theme}/data`,
    version,
    stage: manifest.site.stage,
    key: record.key,
    contacts: frameShell(lang).EnquirySiteProvider.value.contacts,
    frame: `${ctx.home}/frame/${lang}.json`,
  };
  const sheets = (record.css ?? []).map((id) => manifest.css.find((sheet) => sheet.id === id)).filter(Boolean);
  const scripts = scriptFiles(record);
  return [
    "<!DOCTYPE html>",
    `<html lang="${lang}" class="${escapeHtml(manifest.htmlClass)}"><head><meta charset="utf-8"/>`,
    '<meta name="viewport" content="width=device-width, initial-scale=1"/>',
    `<title>${escapeHtml(record.head.title)}</title>`,
    ...sheets.map((sheet) => `<link rel="stylesheet" href="${ctx.theme}/${sheet.file}"/>`),
    `<link rel="stylesheet" href="${ctx.theme}/assets/css/menu.css"/>`,
    ...(record.key === "/contact" ? [`<link rel="stylesheet" href="${ctx.theme}/assets/css/contact.css"/>`] : []),
    ...(record.key === "/" ? [`<link rel="stylesheet" href="${ctx.theme}/assets/css/home.css"/>`] : []),
    ...headEnd,
    "</head><body>",
    render(fragment(record.pre), ctx, record),
    render(record.main, ctx, record),
    render(fragment(record.post), ctx, record),
    `<script type="application/json" id="afoideli-config">${scriptJson(config)}</script>`,
    `<script type="application/json" id="afoideli-islands">${scriptJson(record.islands ?? {})}</script>`,
    ...scripts.map((file) => `<script defer src="${ctx.theme}/assets/js/${file}?v=${config.version}"></script>`),
    "</body></html>",
  ].join("");
}

// ---- A page saved as the start of a proposal ----

/** Elements whose content is not markup: it is copied as it stands. */
const RAW_TEXT = new Set(["script", "style", "textarea", "pre", "title"]);
const VOID = new Set(["area", "base", "br", "col", "embed", "hr", "img", "input", "link", "meta", "source", "track", "wbr"]);
const DEEPEST_INDENT = 16;

/**
 * Markup with one tag to a line, so that a page of the pack, which is one line, can be read and edited. Every line
 * break it adds stands inside a tag, before its closing ">", where a browser ignores it. No text between two tags
 * gains or loses a space, so the page is drawn exactly as before. The indentation follows the nesting and is a
 * reading aid only.
 */
export function formatHtml(html) {
  const lower = html.toLowerCase();
  const tagStart = /<(\/?)([a-z][^\s/>]*)/giy;
  const out = [];
  let depth = 0;
  let at = 0;
  while (at < html.length) {
    const open = html.indexOf("<", at);
    if (open === -1) break;
    out.push(html.slice(at, open));
    at = open;
    if (html.startsWith("<!--", open)) {
      const end = html.indexOf("-->", open + 4);
      at = end === -1 ? html.length : end + 3;
      out.push(html.slice(open, at));
      continue;
    }
    tagStart.lastIndex = open;
    const tag = tagStart.exec(html);
    if (tag === null) {
      // A doctype or a processing instruction is copied whole; a "<" that opens no tag is text.
      const whole = html[open + 1] === "!" || html[open + 1] === "?";
      const end = whole ? html.indexOf(">", open) : open;
      at = end === -1 ? html.length : end + 1;
      out.push(html.slice(open, at));
      continue;
    }
    let end = tagStart.lastIndex;
    for (let quote = ""; end < html.length; end += 1) {
      const c = html[end];
      if (quote !== "") {
        if (c === quote) quote = "";
      } else if (c === '"' || c === "'") quote = c;
      else if (c === ">") break;
    }
    if (end >= html.length) {
      out.push(html.slice(open));
      at = html.length;
      break;
    }
    const closing = tag[1] === "/";
    const name = tag[2].toLowerCase();
    const selfClosing = !closing && html[end - 1] === "/";
    const opens = !closing && !selfClosing && !VOID.has(name);
    if (closing) depth = Math.max(0, depth - 1);
    const indent = "  ".repeat(Math.min(opens ? depth + 1 : depth, DEEPEST_INDENT));
    out.push(html.slice(open, selfClosing ? end - 1 : end), "\n", indent, selfClosing ? "/>" : ">");
    at = end + 1;
    if (!opens) continue;
    depth += 1;
    if (RAW_TEXT.has(name)) {
      const close = lower.indexOf(`</${name}`, at);
      const stop = close === -1 ? html.length : close;
      out.push(html.slice(at, stop));
      at = stop;
    }
  }
  out.push(html.slice(at));
  return out.join("");
}

/** A saved page's addresses start at the site's root, so the file opens on any port. */
const SAVED = { home: "", theme: THEME_PATH };
/** The file a language is saved as: index.html for the first language of the pack, <lang>.html for the others. */
const savedName = (lang) => (lang === manifest.langs[0] ? "index.html" : `${lang}.html`);

/**
 * A page of the pack as the first file of a proposal, or null when the pack has no such page in that language.
 * `oneLine` leaves the markup as the pack holds it, for the tests to compare with.
 */
export function savedPage(key, lang, { oneLine = false } = {}) {
  const held = pages[lang];
  if (held === undefined || key.startsWith("/__") || !held.index.has(key)) return null;
  // No two hyphens in a row inside the comment: some parsers end a comment there.
  const note = `<!-- The page ${key} in ${lang === "en" ? "English" : "Greek"}, as the theme's pack held it (version ${escapeHtml(version)}), saved by the stand. Its addresses start at the site's root, so open it through "npm run preview", under /proposals/. Styles go in proposal.css. -->`;
  const html = page(readRecord(held.pack, held.index.get(key)), lang, SAVED, [note, '<link rel="stylesheet" href="proposal.css"/>']);
  return oneLine ? html : `${formatHtml(html)}\n`;
}

/** The pack's key of an address someone typed: no trailing slash, no /en in front. */
export function keyOf(address) {
  const sitePath = `/${String(address).trim().replace(/^\/+|\/+$/gu, "")}`;
  if (sitePath === "/en") return "/";
  return sitePath.startsWith("/en/") ? sitePath.slice(3) : sitePath;
}

const FAMILY = /^[a-z0-9]+(?:-[a-z0-9]+)*$/u;

/** --save: writes the page in each language, and an empty proposal.css, into docs/design/proposals/<family>/. */
function save(address, family) {
  const stop = (message) => {
    console.error(message);
    process.exit(1);
  };
  if (address === undefined || family === undefined) stop("Give both: --save=/collections/florim-sensiterre --to=tile-collection");
  if (!FAMILY.test(family)) stop(`--to names the page family in small letters, digits and hyphens, as in --to=tile-collection. Got "${family}".`);
  const key = keyOf(address);
  const files = manifest.langs.map((lang) => ({ name: savedName(lang), html: savedPage(key, lang) }));
  if (files.some(({ html }) => html === null)) stop(`The pack has no page at ${key}. Open http://localhost:${PORT}/ with "npm run preview" and copy the address of the page you mean.`);
  const folder = path.join(PROPOSALS, family);
  const shown = (name) => path.relative(ROOT, path.join(folder, name));
  const there = files.filter(({ name }) => fs.existsSync(path.join(folder, name))).map(({ name }) => shown(name));
  if (there.length > 0) stop(`${there.join(" and ")} already there. A saved page is never written over: delete it first if you mean to start again.`);
  fs.mkdirSync(folder, { recursive: true });
  for (const { name, html } of files) fs.writeFileSync(path.join(folder, name), html);
  const sheet = path.join(folder, "proposal.css");
  if (!fs.existsSync(sheet)) fs.writeFileSync(sheet, "/* The proposal's own styles. They load after the theme's, so they win. The theme's files are not changed. */\n");
  console.log(`Saved ${key} as ${files.map(({ name }) => shown(name)).join(" and ")}, with ${shown("proposal.css")}.`);
  console.log(`Open http://localhost:${PORT}/proposals/${family}/ while "npm run preview" runs.`);
}

// ---- The server ----

function sendFile(res, file) {
  fs.readFile(file, (error, body) => {
    if (error) {
      res.writeHead(404, { "content-type": "text/plain" }).end("not found");
      return;
    }
    res.writeHead(200, { "content-type": TYPES[path.extname(file).toLowerCase()] ?? "application/octet-stream", "cache-control": "no-cache" }).end(body);
  });
}

/** A file of `folder` named by the rest of an address, or null when the address climbs out of it. */
function inside(folder, rest) {
  const file = path.join(folder, path.normalize(rest));
  return file.startsWith(`${folder}${path.sep}`) ? file : null;
}

/** /proposals/: the list. /proposals/<family>/: its index.html. Anything deeper: that file of the proposal. */
function sendProposal(res, url, pathname) {
  const rest = pathname.slice("/proposals".length);
  if (rest === "") {
    res.writeHead(301, { location: `/proposals/${url.search}` }).end();
    return;
  }
  if (rest === "/") {
    let families = [];
    try {
      families = fs.readdirSync(PROPOSALS, { withFileTypes: true }).filter((entry) => entry.isDirectory()).map((entry) => entry.name).sort();
    } catch {
      families = [];
    }
    const has = (family, name) => fs.existsSync(path.join(PROPOSALS, family, name));
    const link = (family, name, label) => (has(family, name) ? ` · <a href="/proposals/${encodeURIComponent(family)}/${name}">${label}</a>` : "");
    const rows = families.map((family) => `<li><a href="/proposals/${encodeURIComponent(family)}/">${escapeHtml(family)}</a>${link(family, "en.html", "English")}${link(family, "NOTES.md", "notes")}</li>`);
    const body = rows.length > 0 ? `<ul>${rows.join("")}</ul>` : "<p>No proposal yet. They are the folders of docs/design/proposals/.</p>";
    res.writeHead(200, { "content-type": "text/html; charset=utf-8", "cache-control": "no-store" });
    res.end(`<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"/><meta name="viewport" content="width=device-width, initial-scale=1"/><title>Design proposals</title><style>body{font:16px/1.6 system-ui,sans-serif;margin:2rem;max-width:40rem}li{margin:.4rem 0}</style></head><body><h1>Design proposals</h1>${body}<p><a href="/">The site as it stands</a></p></body></html>`);
    return;
  }
  const file = inside(PROPOSALS, rest);
  if (file === null) {
    res.writeHead(403).end();
    return;
  }
  let folder = false;
  try {
    folder = fs.statSync(file).isDirectory();
  } catch {
    folder = false;
  }
  if (folder && !pathname.endsWith("/")) res.writeHead(301, { location: `${url.pathname}/${url.search}` }).end();
  else sendFile(res, folder ? path.join(file, "index.html") : file);
}

export function handle(req, res) {
  const url = new URL(req.url, `http://${req.headers.host ?? `localhost:${PORT}`}`);
  const ctx = { home: url.origin, theme: `${url.origin}/theme` };
  let pathname;
  try {
    pathname = decodeURIComponent(url.pathname);
  } catch {
    res.writeHead(400).end();
    return;
  }
  for (const prefix of ["/theme", THEME_PATH]) {
    if (!pathname.startsWith(`${prefix}/`)) continue;
    const file = inside(THEME, pathname.slice(prefix.length));
    if (file === null) res.writeHead(403).end();
    else sendFile(res, file);
    return;
  }
  const frameData = /^\/frame\/(el|en)\.json$/u.exec(pathname);
  if (frameData !== null) {
    res.writeHead(200, { "content-type": TYPES[".json"], "cache-control": "no-store" }).end(JSON.stringify(frameShell(frameData[1])));
    return;
  }
  if (pathname === "/proposals" || pathname.startsWith("/proposals/")) {
    sendProposal(res, url, pathname);
    return;
  }
  if (!pathname.endsWith("/")) {
    res.writeHead(301, { location: `${url.pathname}/${url.search}` }).end();
    return;
  }
  const sitePath = pathname === "/" ? "/" : pathname.slice(0, -1);
  const english = sitePath === "/en" || sitePath.startsWith("/en/");
  const lang = english ? "en" : "el";
  const key = english ? sitePath.slice(3) || "/" : sitePath;
  if (redirects.has(sitePath)) {
    res.writeHead(301, { location: wpUrl(ctx.home, redirects.get(sitePath)) }).end();
    return;
  }
  const { index, pack } = pages[lang];
  const known = !key.startsWith("/__") && index.has(key);
  const record = readRecord(pack, index.get(known ? key : "/__not-found"));
  const body = page(record, lang, ctx);
  res.writeHead(known ? 200 : 404, { "content-type": "text/html; charset=utf-8", "cache-control": "no-store" });
  res.end(req.method === "HEAD" ? undefined : body);
}

/** The addresses of the pack in one language, for the tests. */
export const keysOf = (lang) => [...(pages[lang]?.index.keys() ?? [])];
export const languages = [...manifest.langs];

/** True when this file is the command that was run, false when a test imports it. */
function runAsCommand() {
  try {
    return process.argv[1] !== undefined && fs.realpathSync(process.argv[1]) === fs.realpathSync(SELF);
  } catch {
    return false;
  }
}

if (runAsCommand()) {
  if (argument("save") !== undefined || argument("to") !== undefined) {
    save(argument("save"), argument("to"));
  } else {
    http.createServer(handle).listen(PORT, "localhost", () => {
      console.log(`The stand: http://localhost:${PORT}/   proposals: http://localhost:${PORT}/proposals/   (pid ${process.pid})`);
    });
  }
}
