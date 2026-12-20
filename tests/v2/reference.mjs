// Captures the owner's visual reference, the frame proposal of PR #76 (commit 69dc020), as `npm run preview` serves it,
// so v2's pages can be set beside it (tests/v2/README.md). It reads the proposal in a browser and writes screenshots
// and an index; it never copies or changes a proposal file.
//
//   node tests/v2/reference.mjs --base=http://localhost:3205/proposals/frame --out=<folder> [--widths=350,390,768,1440]
//
// For each language and width: the home's first screen and its full page; the sliding menu on its Category tab and on
// its Feel tab; #brands; #brands/florim; a product view (#lunaris); and #moodboards with the material picker open,
// with Florim Earthtech added in Desert Flakes and duplicated in Carbon Ground, and with that board enlarged. Requests
// that fail (hosts the network refuses) are counted by host in the index.
import { mkdirSync, writeFileSync } from "node:fs";
import { join } from "node:path";
import { loadPlaywright } from "./lib.mjs";

const args = Object.fromEntries(process.argv.slice(2).map((a) => a.replace(/^--/u, "").split(/=(.*)/su)).map(([k, v]) => [k, v ?? "1"]));
if (!args.base || !args.out) {
  console.error("usage: node tests/v2/reference.mjs --base=<proposal address> --out=<folder> [--widths=350,390,768,1440]");
  process.exit(1);
}
const base = args.base.replace(/\/$/u, "");
const widths = (args.widths ?? "350,390,768,1440").split(",").map(Number);
const LABELS = {
  el: { file: "/", menu: "Μενού", category: "Κατηγορία", feel: "Αισθητική", enlarge: "Μεγέθυνση σύνθεσης" },
  en: { file: "/en.html", menu: "Menu", category: "Category", feel: "Feel", enlarge: "Enlarge board" },
};

const { chromium } = await loadPlaywright();
const browser = await chromium.launch({ executablePath: process.env.CHROME_PATH || "/usr/bin/google-chrome" });
mkdirSync(args.out, { recursive: true });
const index = { base, source: "PR #76, design/frame-gpt, commit 69dc020, served by npm run preview", taken_at: new Date().toISOString(), widths, shots: [], failed: [], failed_hosts: {} };

for (const lang of ["el", "en"]) {
  const L = LABELS[lang];
  for (const width of widths) {
    const context = await browser.newContext({ viewport: { width, height: width < 761 ? 844 : 900 }, hasTouch: width < 761, isMobile: width < 761 });
    const page = await context.newPage();
    page.on("requestfailed", (request) => {
      const host = new URL(request.url()).host;
      index.failed_hosts[host] = (index.failed_hosts[host] || 0) + 1;
    });
    const shot = async (name, fullPage = false) => {
      const file = `${name}--${lang}--${width}.png`;
      await page.waitForTimeout(700);
      await page.screenshot({ path: join(args.out, file), fullPage, timeout: 90000 });
      index.shots.push({ name, lang, width, hash: new URL(page.url()).hash || null, file });
    };
    const step = async (name, run) => {
      try {
        await run();
      } catch (error) {
        index.failed.push({ name, lang, width, error: String(error.message || error).split("\n")[0].slice(0, 300) });
        console.log(`  FAIL ${name} ${lang} ${width}: ${String(error.message || error).split("\n")[0]}`);
      }
    };
    const go = async (hash) => {
      await page.goto(`${base}${L.file}${hash}`, { waitUntil: "load", timeout: 90000 });
      await page.waitForTimeout(900);
    };
    await step("home", async () => {
      await go("");
      await shot("home-top");
      await shot("home-full", true);
    });
    await step("menu", async () => {
      await go("");
      await page.getByRole("button", { name: L.menu, exact: true }).first().click();
      await page.getByRole("button", { name: L.category, exact: true }).first().click();
      await shot("menu-category");
      await page.getByRole("button", { name: L.feel, exact: true }).first().click();
      await shot("menu-feel");
    });
    await step("brands", async () => {
      await go("#brands");
      await shot("brands");
    });
    await step("brand-florim", async () => {
      await go("#brands/florim");
      await shot("brand-florim");
    });
    await step("product", async () => {
      await go("#lunaris");
      await shot("product-lunaris");
    });
    await step("moodboards", async () => {
      await go("#moodboards");
      await shot("moodboards");
      await page.locator("#pairings button.btn.dark").first().click();
      const search = page.locator("dialog[open] input[type=search]");
      await search.waitFor();
      await shot("moodboards-picker");
      await search.fill("Desert Flakes");
      await page.waitForTimeout(500);
      await page.locator("dialog[open] .pick-row", { hasText: "Earthtech" }).first().click();
      await page.waitForTimeout(500);
      await page.locator("#pairings button.text-link:visible", { hasText: /^(Duplicate|Αντίγραφο)$/u }).first().click();
      await page.waitForTimeout(500);
      await page.locator('#pairings input[aria-label="Carbon Ground"]:visible').first().check({ force: true });
      const pieces = await page.locator("#pairings .piece").evaluateAll((list) => list.map((el) => el.getAttribute("aria-label")));
      index.board = { lang, width, pieces };
      await shot("moodboards-earthtech-two-finishes");
      await page.getByRole("button", { name: L.enlarge }).first().click();
      await shot("moodboards-enlarged");
    });
    await context.close();
    console.log(`  ${lang} ${width}: done`);
  }
}
await browser.close();
writeFileSync(join(args.out, "index.json"), `${JSON.stringify(index, null, 1)}\n`);
console.log(`reference: ${index.shots.length} taken, ${index.failed.length} failed; failed hosts: ${JSON.stringify(index.failed_hosts)}`);
