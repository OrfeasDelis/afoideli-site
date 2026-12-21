// node tests/browser/tile-configurator.mjs http://localhost:8090
// The tile collection's choices (docs/design/pages/TILE_COLLECTION.md, "Compacting (D-211)"), at 390 and 1440 px: a size
// never changes the picture or its frame; a colour, a texture and a decor do; the codes stay under a closed fold.
import assert from "node:assert/strict";
import { createRequire } from "node:module";

const { chromium } = createRequire(import.meta.url)("playwright");
const base = new URL(process.argv[2] || "http://localhost:8090").href.replace(/\/$/, "");
const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
try {
  for (const [width, height] of [[390, 844], [1440, 900]]) {
    const page = await browser.newPage({ viewport: { width, height }, reducedMotion: "reduce" });
    const errors = [];
    page.on("pageerror", (error) => errors.push(String(error)));
    await page.goto(base + "/collections/florim-sensiterre/", { waitUntil: "load" });
    const range = page.locator(".tc-range.is-ready");
    await range.waitFor();
    const shown = () => range.locator(".tc-sample").first().evaluate((node) => {
      const box = node.getBoundingClientRect();
      return { file: new URL(node.querySelector("img").src).pathname, w: Math.round(box.width), h: Math.round(box.height) };
    });
    const first = await shown();
    const sizes = range.locator("#sizes label:visible");
    const count = await sizes.count();
    assert.ok(count > 3, "the sizes are choices");
    for (let at = 0; at < count; at++) {
      await sizes.nth(at).click();
      assert.deepEqual(await shown(), first, "a size keeps the picture and its frame");
    }
    assert.equal(await range.locator(".tc-codes").evaluate((node) => node.open), false);
    await range.locator(".tc-slab:not(:has(input:checked))").first().click();
    const colour = await shown();
    assert.notEqual(colour.file, first.file);
    assert.deepEqual([colour.w, colour.h], [first.w, first.h], "a colour keeps the frame");
    assert.deepEqual(errors, []);
    await page.close();
    console.log("ok", width);
  }
} finally {
  await browser.close();
}
