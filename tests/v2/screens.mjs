// Screenshots of the pages the v2 comparison needs (tests/v2/README.md), in Greek and English, at 350, 390, 768 and
// 1440 px: the home, a category, a collection and a product of each built family, the brands, the showrooms, contact
// and search; and the home with reduced motion and with script off. The English address of each page is the one its
// Greek page names as its `en` alternate, so the tool works on a site whose English slugs differ (free Polylang).
//
//   node tests/v2/screens.mjs --base=http://localhost:8093 --out=<folder> [--widths=350,390,768,1440] [--only=home,brands]
//        [--full=1] [--extra=name:/path/,…]
//
// Chrome: /usr/bin/google-chrome unless CHROME_PATH says otherwise. Pictures from hosts the network refuses are
// missing; the index lists every failed request's host. Nothing is submitted and nothing is saved on the site.
import { mkdirSync, writeFileSync } from "node:fs";
import { join } from "node:path";
import { loadPlaywright, readPage } from "./lib.mjs";

const args = Object.fromEntries(process.argv.slice(2).map((a) => a.replace(/^--/u, "").split(/=(.*)/su)).map(([k, v]) => [k, v ?? "1"]));
if (!args.base || !args.out) {
  console.error("usage: node tests/v2/screens.mjs --base=<site> --out=<folder> [--widths=350,390,768,1440] [--only=a,b]");
  process.exit(1);
}
const base = args.base.replace(/\/$/u, "");
const widths = (args.widths ?? "350,390,768,1440").split(",").map(Number);
const full = args.full !== "0";

// The Greek addresses. Each is a page the v1 catalogue holds; a later site must answer the same addresses (URL parity).
const PAGES = {
  home: "/",
  "tile-category": "/categories/tiles/",
  "tap-category": "/categories/taps/",
  "sanitary-category": "/categories/sanitary/",
  "tile-collection": "/collections/florim-sensiterre/",
  "tile-decor": "/collections/florim-sensiterre/?cod=781841",
  "product-sheet": "/products/mutina-emisferi-element/",
  "tap-collection": "/collections/fantini-nostromo/",
  "tap-product": "/products/fantini-nostromo-5002e013b-4400m111a/",
  "sanitary-collection": "/collections/ceramica-cielo-itaca/",
  "sanitary-product": "/products/ceramica-cielo-itaca-washbasin-suspended-cabinet-128/",
  brands: "/brands/",
  showrooms: "/showrooms/",
  contact: "/contact/",
  search: "/search/?q=florim",
};
// --extra=name:/path/,name:/path/ adds pages (a pack-drawn page, an unbuilt category) to the set.
for (const pair of (args.extra ?? "").split(",").filter(Boolean)) {
  const at = pair.indexOf(":");
  PAGES[pair.slice(0, at)] = pair.slice(at + 1);
}
const only = args.only ? new Set(args.only.split(",")) : null;

async function english(path) {
  const response = await fetch(base + path);
  if (!response.ok) return null;
  const alt = readPage(await response.text(), base + path).alternates.en;
  if (!alt) return null;
  return alt.startsWith("/") ? alt + (path.includes("?") && !alt.includes("?") ? path.slice(path.indexOf("?")) : "") : null;
}

const { chromium } = await loadPlaywright();
const browser = await chromium.launch({ executablePath: process.env.CHROME_PATH || "/usr/bin/google-chrome" });
mkdirSync(args.out, { recursive: true });
const index = { base, taken_at: new Date().toISOString(), widths, shots: [], failed_hosts: {}, missing: [] };
const shoot = async (name, lang, path, width, variant = "") => {
  const options = { viewport: { width, height: width < 761 ? 844 : 900 }, hasTouch: width < 761, isMobile: width < 761, deviceScaleFactor: 1 };
  if (variant === "reduced-motion") options.reducedMotion = "reduce";
  if (variant === "no-js") options.javaScriptEnabled = false;
  const context = await browser.newContext(options);
  const page = await context.newPage();
  page.on("requestfailed", (request) => {
    const host = new URL(request.url()).host;
    index.failed_hosts[host] = (index.failed_hosts[host] || 0) + 1;
  });
  const file = `${name}${variant ? `--${variant}` : ""}--${lang}--${width}.png`;
  let status = 0;
  try {
    const response = await page.goto(base + path, { waitUntil: "load", timeout: 60000 });
    status = response ? response.status() : 0;
    await page.waitForTimeout(600);
    await page.screenshot({ path: join(args.out, file), fullPage: full, timeout: 60000 });
    index.shots.push({ name, variant: variant || null, lang, width, path, status, file });
  } catch (error) {
    index.missing.push({ name, variant: variant || null, lang, width, path, status, error: String(error.message || error).slice(0, 200) });
  }
  await context.close();
};

for (const [name, greek] of Object.entries(PAGES)) {
  if (only && !only.has(name)) continue;
  const en = await english(greek);
  for (const [lang, path] of [["el", greek], ["en", en]]) {
    if (!path) {
      index.missing.push({ name, lang, error: "no English alternate on the Greek page" });
      continue;
    }
    for (const width of widths) await shoot(name, lang, path, width);
    if (name === "home") for (const variant of ["reduced-motion", "no-js"]) for (const width of widths) await shoot(name, lang, path, width, variant);
  }
  console.log(`  ${name}: done`);
}
await browser.close();
writeFileSync(join(args.out, "index.json"), `${JSON.stringify(index, null, 1)}\n`);
console.log(`screens: ${index.shots.length} taken, ${index.missing.length} missing; failed hosts: ${JSON.stringify(index.failed_hosts)}`);
