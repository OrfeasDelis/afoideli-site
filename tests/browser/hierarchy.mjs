// Optional product checks on an imported review site. No enquiry is sent.
// node tests/browser/hierarchy.mjs http://localhost:8090
import assert from "node:assert/strict";
import { createRequire } from "node:module";
import { pathToFileURL } from "node:url";

export async function checkHierarchy(page, prefix) {
  const product = slug => page.goto(prefix + "/products/" + slug + "/", { waitUntil: "domcontentloaded" });
  const atAGlance = async selector => {
    const node = page.locator(selector).first();
    assert(await node.isVisible(), selector);
    assert(!await node.evaluate(element => element.closest("details") !== null), selector);
  };
  const openWithKeyboard = async (control, content) => {
    const summary = page.locator(control + " > summary");
    const body = page.locator(content).first();
    assert(!await body.isVisible(), content);
    await summary.press("Enter");
    assert(await body.isVisible(), content);
    await summary.press("Space");
    assert(!await body.isVisible(), content);
  };

  await product("ceramica-cielo-itaca-washbasin-suspended-cabinet-128");
  assert.equal(await page.locator(".sp-desc").count(), 0);
  await atAGlance(".sp-facts");
  assert.match(await page.locator(".sp-facts").innerText(), /128/);
  await atAGlance(".sp-finishes .sp-option");
  await openWithKeyboard(".sp-files", ".sp-files a");
  await openWithKeyboard(".sp-related details", ".sp-related article");

  await product("fantini-nostromo-5002e804wf");
  assert.equal(await page.locator(".tp-summary").count(), 0);
  await atAGlance(".tp-reach");
  await atAGlance(".tp-outer");
  await openWithKeyboard(".tp-specs", ".tp-facts");
  await openWithKeyboard(".tp-drawings", ".tp-files");
  if (await page.locator('.tp-jumps a[href="#files"]').isVisible()) {
    await page.locator('.tp-jumps a[href="#files"]').click();
    await page.locator(".tp-files").waitFor();
  }

  await product("zucchetti-z93230");
  await atAGlance(".tp-dimension");
  assert.match(await page.locator(".tp-dimension").innerText(), /350/);
  await product("provenza-fornace-provenza-parentesi");
  await atAGlance(".ps-spec");
  await atAGlance(".ps-use");
  assert.match(await page.locator(".ps-spec").innerText(), /10[.,]5/);
  await openWithKeyboard(".ps-details", ".ps-more");
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const base = new URL(process.argv[2]).href.replace(/\/$/, "");
  const { chromium } = createRequire(import.meta.url)("playwright");
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    for (const prefix of [base, base + "/en"]) {
      for (const width of [320, 1280]) {
        const page = await browser.newPage({ viewport: { width, height: 800 } });
        await checkHierarchy(page, prefix);
        await page.context().close();
      }
    }
  } finally {
    await browser.close();
  }
}
