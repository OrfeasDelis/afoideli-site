// npm run test:wp: the listing system on a real WordPress (D-103; docs/rules/performance.md, tests/wp/README.md).
//
// It needs a disposable site made by tests/wp/setup.sh and never touches the real catalogue: it copies content/ to a
// temporary folder, changes the copy, and imports the copy with `wp afd import --dir`. It walks the whole workflow a
// later session relies on:
//
// The suites are tests/wp/suites/*.mjs, run in the order of their names, each a function of this file's helpers:
//   00-engine.mjs   the catalogue imports, a second import changes nothing, `wp afd verify` passes, the listings are
//                   current; the starter mapping builds and filters a category of its own; a build that fails leaves
//                   the last good one in use.
//   <family>.mjs    one for each listing family: its workflow (a new maker, collection and product, a change, a move,
//                   a retirement), its regression cases, every sequence crawled by its plain links, its budgets.
//   site-head.mjs   the business's JSON-LD against each page's text, the pack's pages' description and Open Graph,
//                   the font preloads, the sitemap's providers, no user's name to a visitor (D-117).
//
// Usage: node tests/wp/run.mjs --wp=<site folder> [--port=8090] [--only=<family>] [--keep]
import { spawn, spawnSync } from "node:child_process";
import { cpSync, existsSync, mkdtempSync, readFileSync, readdirSync, rmSync, unlinkSync, writeFileSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import { pathToFileURL } from "node:url";
import { gzipSync } from "node:zlib";

const ROOT = join(import.meta.dirname, "..", "..");
const args = Object.fromEntries(process.argv.slice(2).map((arg) => arg.replace(/^--/, "").split("=")).map(([key, value]) => [key, value ?? "1"]));
const site = args.wp;
const port = Number(args.port ?? 8090);
if (!site || !existsSync(join(site, "wp-load.php"))) {
  console.error("test:wp was NOT RUN: no test site. Make one with tests/wp/setup.sh <folder>, then: npm run test:wp -- --wp=<folder>");
  process.exit(1);
}
const base = `http://localhost:${port}`;
const content = mkdtempSync(join(tmpdir(), "afd-content-"));
const metrics = join(content, "metrics.log");
cpSync(join(ROOT, "content"), join(content, "content"), { recursive: true });
cpSync(join(ROOT, "schema"), join(content, "schema"), { recursive: true });
const dir = join(content, "content");
const budgets = JSON.parse(readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/config/budgets.json"), "utf8")).page_types.category;

let failed = 0;
let passed = 0;
const check = (name, ok, detail = "") => {
  if (ok) passed++;
  else failed++;
  console.log(`${ok ? "ok  " : "FAIL"} ${name}${detail && !ok ? ` — ${detail}` : ""}`);
};
const wp = (command, { env = {}, fail = false } = {}) => {
  const run = spawnSync("wp", ["--allow-root", `--path=${site}`, ...command], { encoding: "utf8", env: { ...process.env, ...env }, maxBuffer: 64 << 20 });
  const out = String(run.stdout || "") + String(run.stderr || "");
  if (run.status !== 0 && !fail) console.log(`     wp ${command.join(" ")} failed: ${out.slice(-900)}`);
  return { ok: run.status === 0, out };
};
const importAll = (extra = [], options = {}) => wp(["afd", "import", `--dir=${dir}`, ...extra], options);
const read = (file) => JSON.parse(readFileSync(join(dir, file), "utf8"));
const write = (file, data) => writeFileSync(join(dir, file), `${JSON.stringify(data, null, 2)}\n`);
const get = async (path) => {
  const response = await fetch(base + path, { redirect: "manual" });
  return { status: response.status, html: await response.text() };
};
const api = async (family, query) => {
  const url = new URL(`${base}/wp-json/afd/v1/listing/${family}`);
  for (const [key, value] of Object.entries(query)) url.searchParams.set(key, String(value));
  const response = await fetch(url);
  return response.ok ? response.json() : { status: response.status };
};
const ids = (html, panel) => {
  const section = html.match(new RegExp(`<section[^>]*id="${panel}"[\\s\\S]*?</section>`));
  return section ? [...section[0].matchAll(/<article[^>]*\bdata-id="([^"]+)"/g)].map((match) => match[1]) : [];
};
// The tab labels stay short. Their corresponding panels carry the totals for paging.
const tabCounts = (html) => [...html.matchAll(/<section\b[^>]*\bid="(?:collections|products)"[^>]*\bdata-total="(\d+)"/g)].map((match) => Number(match[1]));
const lastMetric = (uri) => {
  const lines = existsSync(metrics) ? readFileSync(metrics, "utf8").trim().split("\n").reverse() : [];
  for (const line of lines) {
    const metric = JSON.parse(line);
    if (metric.uri === uri) return metric;
  }
  return null;
};
// Every record of a category in the copy, as the pages should list them: a product takes its collection's category.
const manifest = (category) => {
  const collections = new Map(readdirSync(join(dir, "collections")).filter((f) => f.endsWith(".json")).map((f) => { const r = read(`collections/${f}`); return [r.id, r]; }));
  const products = readdirSync(join(dir, "products")).filter((f) => f.endsWith(".json")).map((f) => read(`products/${f}`));
  return {
    collection: [...collections.values()].filter((r) => r.category === category).map((r) => r.id).sort(),
    product: products.filter((r) => (r.category || collections.get(r.collection)?.category) === category).map((r) => r.id).sort(),
  };
};
const crawl = async (path, panel) => {
  const found = [];
  const seen = new Set();
  let url = path;
  while (url && !seen.has(url)) {
    seen.add(url);
    const page = await get(url);
    if (page.status !== 200) return { found, pages: seen.size, broken: `${url}: ${page.status}` };
    found.push(...ids(page.html, panel));
    const section = page.html.match(new RegExp(`<section[^>]*id="${panel}"[\\s\\S]*?</section>`));
    const next = section && section[0].match(/-more"><a class="ad-btn" href="([^"]+)"/);
    url = next ? new URL(next[1].replace(/&amp;/g, "&")).pathname : null;
  }
  return { found, pages: seen.size, broken: null };
};

const server = spawn("php", ["-S", `127.0.0.1:${port}`, "-t", site], { stdio: "ignore", env: { ...process.env, AFD_TEST_METRICS: metrics } });
const stop = () => {
  server.kill();
  if (!args.keep) rmSync(content, { recursive: true, force: true });
};
process.on("exit", stop);
await new Promise((resolve) => setTimeout(resolve, 1200));

const helpers = { ROOT, dir, base, budgets, check, wp, importAll, read, write, get, api, ids, tabCounts, lastMetric, manifest, crawl, gzipSync, join, unlinkSync };
const suites = readdirSync(join(import.meta.dirname, "suites")).filter((file) => file.endsWith(".mjs") && (!args.only || file.startsWith("00-") || file.includes(args.only))).sort();
for (const file of suites) {
  console.log(`--- ${file}`);
  try {
    const suite = await import(pathToFileURL(join(import.meta.dirname, "suites", file)).href);
    await suite.default(helpers);
  } catch (error) {
    failed++;
    console.log(`FAIL ${file} stopped: ${error.stack || error}`);
  }
}
console.log(failed === 0 ? `test:wp: ${passed} checks passed in ${suites.length} suite(s)` : `test:wp: ${failed} of ${passed + failed} checks FAILED`);
process.exitCode = failed === 0 ? 0 : 1;
stop();
process.exit(process.exitCode);
