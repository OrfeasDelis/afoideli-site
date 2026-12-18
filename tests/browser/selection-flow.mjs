// Optional on an imported review site. Use a fresh browser context per language.
// node tests/browser/selection-flow.mjs http://localhost:8090
import assert from "node:assert/strict";
import { createRequire } from "node:module";
import { pathToFileURL } from "node:url";

export async function checkSelectionFlow(page, prefix) {
  const product = "ceramica-cielo-itaca-washbasin-suspended-cabinet-128";
  const list = () => page.evaluate(() => window.AFD.saved.items().at(-1));
  await page.goto(prefix + "/collections/ceramica-cielo-itaca/#finish=ceramic%3Aagave", { waitUntil: "domcontentloaded" });
  await page.locator('.ic-grid:not([aria-busy]) a[href*="fin=terre-ag"]').first().waitFor();
  assert.equal(await page.locator(".ic-picks select").count(), 0);
  const card = page.locator("#" + product);
  if (!(await card.isVisible())) await page.locator(".ic-bottom [data-more]").click();
  const link = card.locator("h3 a");
  await link.waitFor();
  assert.match(await link.getAttribute("href"), /\?bas=ceramic-ag&sel=part$/);
  await card.locator(".ad-savebtn").click();
  const selection = await list();
  assert.equal(selection.id, product + "-part-bas-ceramic-ag");
  assert.match(selection.href, /\?bas=ceramic-ag&sel=part$/);
  await link.click();
  await page.locator("main.sp.sp-ready").waitFor();
  assert.equal(await page.locator('input[name="basin"]:checked').inputValue(), "ceramic-ag");
  assert.equal(await page.locator('input[name="cabinet"]:checked').count(), 0);
  assert.equal(await page.locator(".sp-save").getAttribute("aria-pressed"), "true");
  await page.locator('.sp-option:has(input[name="cabinet"])').first().click();
  const pair = new URL(page.url()).searchParams;
  assert.equal(pair.get("bas"), "ceramic-ag");
  assert(pair.get("cab"));
  assert.equal(pair.has("sel"), false);
  await page.goBack();
  await page.locator("#" + product + ' h3 a[href*="bas=ceramic-ag"]').waitFor();

  await page.goto(prefix + "/collections/fantini-nostromo/?fin=matt-black", { waitUntil: "domcontentloaded" });
  const model = page.locator("#fantini-nostromo-5002e010b-4400m111a");
  await model.locator(".ad-savebtn").click();
  const tap = await list();
  assert.match(tap.href, /\?fin=matt-black$/);
  assert.match(tap.name, /4400M111A/);
  await model.locator(".nt-quick").click();
  await page.locator('#quick [name="variant"]').selectOption("chrome");
  assert.match(await page.locator("#quick .nt-product").getAttribute("href"), /\?fin=chrome$/);
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const base = new URL(process.argv[2]).href.replace(/\/$/, "");
  const { chromium } = createRequire(import.meta.url)("playwright");
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    for (const prefix of [base, base + "/en"]) {
      const page = await browser.newPage({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
      await checkSelectionFlow(page, prefix);
      await page.context().close();
    }
  } finally {
    await browser.close();
  }
}
