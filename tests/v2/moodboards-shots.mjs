// Screenshots of the built Moodboards page in the states the reference captures (tests/v2/reference.mjs): empty, the
// picker open, Florim Earthtech placed in Desert Flakes and Carbon Ground, Compare, and the enlarged board; Greek and
// English at 350, 390, 768 and 1440 px. Each context starts from empty storage. Nothing is saved or sent.
//
//   node tests/v2/moodboards-shots.mjs --base=http://localhost:8193 --out=<folder> [--widths=350,390,768,1440]
import { mkdirSync, writeFileSync } from "node:fs";
import { join } from "node:path";
import { loadPlaywright } from "./lib.mjs";

const args = Object.fromEntries(process.argv.slice(2).map((a) => a.replace(/^--/u, "").split(/=(.*)/su)).map(([k, v]) => [k, v ?? "1"]));
if (!args.base || !args.out) {
  console.error("usage: node tests/v2/moodboards-shots.mjs --base=<site> --out=<folder> [--widths=350,390,768,1440]");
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
    const shot = async (name) => {
      const file = `${name}--${lang}--${width}.png`;
      await page.waitForTimeout(700);
      await page.screenshot({ path: join(args.out, file) });
      index.shots.push({ name, lang, width, file });
    };
    const step = async (name, run) => {
      try {
        await run();
      } catch (error) {
        index.failed.push({ name, lang, width, error: String(error.message || error).split("\n")[0].slice(0, 300) });
      }
    };
    const add = async (words) => {
      await page.locator(".mb-tools .mb-btn--dark").click();
      const dialog = page.locator("dialog.mb-dialog--picker");
      await dialog.locator("input[type=search]").fill(words);
      await dialog.locator(".mb-grid > li > .mb-pick").first().waitFor({ timeout: 15000 });
      await page.waitForTimeout(500);
      await dialog.locator(".mb-grid > li > .mb-pick").first().click();
      await page.waitForTimeout(500);
    };
    await page.goto(`${base}${lang === "en" ? "/en" : ""}/moodboards/`, { waitUntil: "load" });
    await page.evaluate(() => localStorage.clear());
    await page.reload({ waitUntil: "load" });
    await page.locator(".mb-panel .mb-tabs").waitFor();
    await step("empty", () => shot("moodboards-empty"));
    await step("picker", async () => {
      await page.locator(".mb-tools .mb-btn--dark").click();
      await page.locator("dialog.mb-dialog--picker .mb-grid > li").first().waitFor({ timeout: 15000 });
      await shot("moodboards-picker");
      await page.keyboard.press("Escape");
    });
    await step("earthtech", async () => {
      await add("earthtech desert flakes");
      await add("earthtech carbon ground");
      await shot("moodboards-earthtech-two-finishes");
    });
    await step("compare", async () => {
      await page.locator(".mb-tabs button, .mb-tabs a, .mb-panel button", { hasText: /^(Σύγκριση|Compare)$/u }).first().click();
      await page.waitForTimeout(600);
      await shot("moodboards-compare");
      await page.keyboard.press("Escape");
    });
    await step("enlarged", async () => {
      await page.locator("button[aria-label*=Μεγέθυνση], button[aria-label*=Enlarge], button[aria-label*=Expand], button[aria-label*=Ανάπτυξη]").first().click();
      await page.waitForTimeout(600);
      await shot("moodboards-enlarged");
      await page.keyboard.press("Escape");
    });
    await context.close();
  }
}
await browser.close();
writeFileSync(join(args.out, "index.json"), `${JSON.stringify(index, null, 1)}\n`);
console.log(`moodboards-shots: ${index.shots.length} taken, ${index.failed.length} failed`);
