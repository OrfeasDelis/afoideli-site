// Screenshots of the v2 frame (D-131) in Greek and English at 350, 390, 768 and 1440 px: the header, the menu dialog on
// its Category tab, on its Feel tab and with «More categories» open, and the footer. For setting beside the reference
// captures of tests/v2/reference.mjs (tests/v2/README.md). Selectors are the frame's: #menu-toggle, #menu-panel,
// #fm-tab-category, #fm-tab-feel, details.fm-more, footer.
//
//   node tests/v2/frame-shots.mjs --base=http://localhost:8093 --out=<folder> [--widths=350,390,768,1440]
import { mkdirSync, writeFileSync } from "node:fs";
import { join } from "node:path";
import { loadPlaywright } from "./lib.mjs";

const args = Object.fromEntries(process.argv.slice(2).map((a) => a.replace(/^--/u, "").split(/=(.*)/su)).map(([k, v]) => [k, v ?? "1"]));
if (!args.base || !args.out) {
  console.error("usage: node tests/v2/frame-shots.mjs --base=<site> --out=<folder> [--widths=350,390,768,1440]");
  process.exit(1);
}
const base = args.base.replace(/\/$/u, "");
const widths = (args.widths ?? "350,390,768,1440").split(",").map(Number);
const { chromium } = await loadPlaywright();
const browser = await chromium.launch({ executablePath: process.env.CHROME_PATH || "/usr/bin/google-chrome" });
mkdirSync(args.out, { recursive: true });
const index = { base, taken_at: new Date().toISOString(), shots: [], failed: [] };
for (const lang of ["el", "en"]) {
  for (const width of widths) {
    const context = await browser.newContext({ viewport: { width, height: width < 761 ? 844 : 900 }, hasTouch: width < 761, isMobile: width < 761 });
    const page = await context.newPage();
    const shot = async (name, options = {}) => {
      const file = `${name}--${lang}--${width}.png`;
      await page.waitForTimeout(600);
      if (options.locator) await options.locator.screenshot({ path: join(args.out, file) });
      else await page.screenshot({ path: join(args.out, file) });
      index.shots.push({ name, lang, width, file });
    };
    const step = async (name, run) => {
      try {
        await run();
      } catch (error) {
        index.failed.push({ name, lang, width, error: String(error.message || error).split("\n")[0].slice(0, 300) });
      }
    };
    await page.goto(`${base}${lang === "en" ? "/en" : ""}/`, { waitUntil: "load" });
    await step("header", () => shot("header"));
    await step("menu", async () => {
      await page.locator("#menu-toggle").click();
      await page.locator("#menu-panel[open]").waitFor({ timeout: 5000 });
      await page.locator("#fm-tab-category").click();
      await shot("menu-category");
      await page.locator("#menu-panel details.fm-more > summary").first().click();
      await page.locator("#menu-panel details.fm-more[open]").first().scrollIntoViewIfNeeded();
      await shot("menu-more");
      await page.locator("#fm-tab-feel").click();
      await shot("menu-feel");
      await page.keyboard.press("Escape");
    });
    await step("footer", async () => {
      const footer = page.locator("footer").last();
      await footer.scrollIntoViewIfNeeded();
      await shot("footer", { locator: footer });
    });
    await context.close();
  }
}
await browser.close();
writeFileSync(join(args.out, "index.json"), `${JSON.stringify(index, null, 1)}\n`);
console.log(`frame-shots: ${index.shots.length} taken, ${index.failed.length} failed`);
