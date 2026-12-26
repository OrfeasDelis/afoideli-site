// The six-card review of the Sunbreaks design (D-228) on a disposable site: the published catalogue with three invented
// SAMPLE records beside it, Medes, Bloc and Volta, so that missing and incomplete pictures are seen. They are written to a
// temporary copy of content/ and imported from there: none is ever in content/, in the store or on a public site.
// Usage: node tests/browser/sunbreaks-review.mjs <site folder> <base> <folder for the screenshots>
import assert from "node:assert/strict";
import { execFileSync } from "node:child_process";
import { cpSync, mkdirSync, mkdtempSync, readFileSync, writeFileSync } from "node:fs";
import { createRequire } from "node:module";
import { tmpdir } from "node:os";
import { join } from "node:path";
const { chromium } = createRequire(import.meta.url)("playwright");

const [site, base = "http://localhost:8088", shots] = process.argv.slice(2);
if (!site || !shots) throw new Error("usage: node tests/browser/sunbreaks-review.mjs <site folder> <base> <folder for the screenshots>");
const root = join(import.meta.dirname, "../..");
const copy = mkdtempSync(join(tmpdir(), "afd-sunbreaks-review-"));
cpSync(join(root, "content"), join(copy, "content"), { recursive: true });
cpSync(join(root, "schema"), join(copy, "schema"), { recursive: true });
mkdirSync(shots, { recursive: true });

// ---- The samples: names, sizes and finishes of the merged design's notes, each marked; no code and no picture made up.
const both = (el, en) => ({ el, en });
const none = { src: null, width: null, height: null, alt: both("", ""), rights: "unknown" };
const group = { src: `${base}/wp-content/themes/afoideli/assets/img/categories/shading-medes.jpg`, width: 1600, height: 1168, position: "57% 50%", alt: both("Στοιχεία Medes σε δύο αποχρώσεις", "Medes modules in two shades"), rights: "cleared", rightsSource: "SAMPLE" };
const mark = "ΔΕΙΓΜΑ / SAMPLE";
const samples = [
  ["ceramica-ferres-medes", "Medes", "ceramica-ferres", "QB Arquitectos", "12x24x7 cm", ["Rojo 15", "Arena 14"], group],
  ["mutina-bloc", "Bloc", "mutina", "Ronan & Erwan Bouroullec", "13x13x10 cm", ["Natural", "Pearl Matt", "Pearl Glossy", "Blue Matt", "Blue Glossy", "Red Matt", "Red Glossy", "Grey Matt", "Grey Glossy"], none],
  ["ceramica-ferres-volta", "Volta", "ceramica-ferres", "Twobo Arquitectura", "12x24x7 cm", ["Arena 14", "Rojo 15"], none],
];
const slug = (text) => text.toLowerCase().replace(/[^a-z0-9]+/g, "-");
const save = (path, value) => writeFileSync(join(copy, "content", path), JSON.stringify(value));
const enquiry = { types: ["info"] };
const meta = (id) => ({ id, slug: id, status: "review", sources: [], unknown: [mark] });
// The importer refuses a collection whose maker has no record: the sample maker is one too, without a logo.
const maker = JSON.parse(readFileSync(join(root, "content/brands/wow-design.json"), "utf8"));
save("brands/ceramica-ferres.json", { ...maker, ...meta("ceramica-ferres"), name: "Ceràmica Ferrés", summary: both(mark, mark), intro: both(mark, mark), legal: undefined, website: undefined });
samples.forEach(([id, name, brand, designer, size, finishes, card], i) => {
  save(`collections/${id}.json`, { ...meta(id), name: `${name} · ${mark}`, brand, category: "shading", sub: null, order: 900 + i, summary: both(mark, mark), intro: both(mark, mark), facts: [], keyFacts: [{ label: both("Σχεδιαστής", "Designer"), value: designer }], colours: [], surfaces: [], formats: {}, formatLegend: [], material: {}, applications: ["wall"], thickness: [], formatGroups: [], media: { card }, downloads: [], enquiry });
  save(`products/${id}-module.json`, { ...meta(`${id}-module`), name, brand, collection: id, category: "shading", type: both("Διάτρητο στοιχείο", "Lattice"), summary: null, formats: [], formatLegend: [], finishes: finishes.map((finish) => ({ id: slug(finish), name: finish, swatch: null, status: "documented" })), keyFacts: [{ label: both("Μέγεθος", "Size"), value: size }], downloads: [], enquiry, gallery: [], media: { card: none }, imageMode: "isolated" });
});
const wp = (...args) => execFileSync("wp", ["--allow-root", `--path=${site}`, "afd", ...args], { encoding: "utf8", stdio: ["ignore", "pipe", "pipe"], maxBuffer: 1 << 26 });

try {
  assert.match(wp("import", `--dir=${join(copy, "content")}`), / 0 failed/);
  const proxy = process.env.HTTPS_PROXY && { server: process.env.HTTPS_PROXY, bypass: "localhost,127.0.0.1" };
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH || undefined, proxy: proxy || undefined, args: proxy ? ["--ignore-certificate-errors"] : [] });
  for (const width of [390, 1440]) for (const [lang, prefix] of [["el", ""], ["en", "/en"]]) {
    const page = await browser.newPage({ viewport: { width, height: width < 800 ? 844 : 900 }, reducedMotion: "reduce" });
    for (const [name, path] of [["grid", "/categories/shading/"], ["models", "/categories/shading/?view=models"], ["medes", "/collections/ceramica-ferres-medes/"], ["bloc", "/collections/mutina-bloc/"], ["volta", "/collections/ceramica-ferres-volta/"]]) {
      await page.goto(base + prefix + path, { waitUntil: "load" });
      if (name === "grid" || name === "models") {
        assert.equal(await page.locator("#collections article").count(), 6);
        assert.equal(await page.locator(".td-picture.ad-media--empty").count(), name === "grid" ? 2 : 3, "a missing picture is a dotted frame");
      } else {
        assert.equal(await page.locator(".pk-article:visible", { hasText: /\d/ }).count(), 0, "no code is made up");
        assert.equal(await page.locator(".pk-pending").count(), name === "medes" ? 0 : 1);
        assert.match(await page.locator(".pk-variants:visible .pk-note").innerText(), lang === "en" ? /^Finish image pending/ : /^Εικόνα απόχρωσης σε αναμονή/);
      }
      assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
      await page.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 500) { scrollTo(0, y); await new Promise((next) => setTimeout(next, 50)); } scrollTo(0, 0); });
      await page.waitForTimeout(300);
      await page.screenshot({ path: join(shots, `sample-${name}-${lang}-${width}.jpg`), type: "jpeg", quality: 82, fullPage: name === "grid" });
    }
    await page.close();
  }
  await browser.close();
} finally {
  // The site as the repository holds it: the samples are withdrawn.
  wp("retire", `--dir=${join(root, "content")}`);
  wp("import", `--dir=${join(root, "content")}`);
}
console.log("sunbreaks review: six cards, two languages, two widths; the samples are withdrawn");
