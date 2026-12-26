// The one collection template, the catalogue category pages and the strips of related items (D-216), in a real browser.
// Usage: node tests/browser/one-template.mjs [base]; needs playwright and the whole catalogue (`npm run site`).
import assert from "node:assert/strict";
import { createRequire } from "node:module";
const { chromium } = createRequire(import.meta.url)("playwright");

const base = process.argv[2] || "http://localhost:8088";
const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH || undefined });
const errors = [];
const open = async (path, width = 1440) => {
  const page = await browser.newPage({ viewport: { width, height: 900 }, reducedMotion: "reduce" });
  page.on("pageerror", (error) => errors.push(`${path}: ${error.message}`));
  await page.goto(base + path, { waitUntil: "load" });
  return page;
};
const text = (page, selector) => page.locator(selector).first().innerText();

// What a request carries: the form attaches the choice by its address, which the server names in the email.
const attached = (page, href) => page.waitForFunction((href) => [...document.querySelectorAll("#enquiry input[name=item]")].some((item) => JSON.parse(item.value).href === href), href, { timeout: 5000 });

// A category: a filter changes the products in place, says so in the address, and Back undoes it.
{
  const page = await open("/categories/accessories/");
  assert.equal(await page.locator("#collections article").count(), 3);
  await page.locator('.tl-looks a[data-look="hooks"]').click();
  await page.waitForFunction(() => document.querySelectorAll("#products article").length === 2);
  assert.match(page.url(), /\?line=hooks&view=products#browse$/);
  assert.equal(await page.locator('.tl-looks a[aria-current="page"][data-look="hooks"]').count(), 1);
  assert.equal(await page.evaluate(() => document.activeElement.dataset.look), "hooks");
  await page.goBack();
  await page.waitForFunction(() => document.querySelectorAll("#collections article").length === 3);
  // An earlier address, by the words its chips had.
  await page.goto(`${base}/categories/accessories/?line=${encodeURIComponent("Άγκιστρα")}#products`);
  assert.equal(await page.locator("#products article").count(), 2);
  await page.locator('.tl-views [data-view="products"]').click();
  await page.locator('.tl-looks a[data-look="all"]').click();
  await page.waitForFunction(() => document.querySelectorAll("#products article").length === 24);
  await page.locator("#products .td-page a").click();
  await page.waitForFunction(() => document.querySelectorAll("#products article").length === 29);
  assert.equal(new Set(await page.locator("#products article").evaluateAll((cards) => cards.map((card) => card.dataset.id))).size, 29, "each product once");
  await page.close();
}

// The one-choice lines of the categories that keep them (D-216): in place, in the address, with Back and the focus.
{
  const page = await open("/categories/radiators/");
  const all = await page.locator("#products article").count();
  const chip = page.locator('.cc-group[aria-label="Είδος"] a', { hasText: "Ράφια" });
  await chip.click();
  await page.waitForFunction((all) => document.querySelectorAll("#products article").length < all, all);
  assert.match(decodeURIComponent(page.url()), /\?line=Ράφια$/);
  assert.equal(await page.evaluate(() => document.activeElement.textContent), "Ράφια");
  await page.goBack();
  await page.waitForFunction((all) => document.querySelectorAll("#products article").length === all, all);
  await page.close();
}

// A category without products leads to its colours, each opening its collection on that colour.
{
  const page = await open("/categories/natural-materials/natural-terrazzo/?view=colours");
  // With script a colour opens a close view first (D-224, catalogue-category.mjs); its address is its place on the collection.
  await page.goto(await page.locator(".cm-shades .cs-shade", { hasText: "MAVEL" }).getAttribute("href"));
  await page.waitForURL(/\/collections\/euval-matheria\/\?col=mavel/);
  assert.equal(await text(page, ".pk-tone"), "MAVEL");
  assert.match(await text(page, ".pk-mix"), /^82\.60/);
  assert.equal(await page.locator(".pk-invalid").isVisible(), false);
  // Another colour: the picture, its words and the address follow; the request names it.
  await page.locator('.pk-swatch[data-label="NUREK"]').click();
  assert.equal(await text(page, ".pk-tone"), "NUREK");
  assert.match(page.url(), /\?col=nurek/);
  await page.waitForFunction(() => /nurek/i.test(document.querySelector(".pk-img:last-child").src));
  // «Add to board» places that colour, a visual reference.
  await page.locator(".pk-board .mb-add").click();
  await page.locator(".mb-add-boards button").first().click();
  assert.match(await page.evaluate(() => localStorage.getItem("afoideli:moodboards:1")), /"euval-matheria\|c:nurek"/);
  await page.locator(".pk-request").click();
  await attached(page, "/collections/euval-matheria?col=nurek");
  await page.close();
}

// A parquet's grade and pattern are choices like a tile's surface and size, and end in the maker's code.
{
  const page = await open("/collections/original-parquet-impregnati/");
  await page.locator('.pk-swatch[data-tone="cognac"]').click();
  await page.locator("#sizes summary").click();
  await page.locator(".pk-rows--grades .pk-row", { hasText: "Rustic Select" }).click();
  assert.equal(await text(page, ".pk-code"), "DT/RO/Q/RX");
  await page.locator(".pk-row", { hasText: "Spina Italiana" }).click();
  assert.equal(await text(page, ".pk-code"), "SPIT/RO/S90/Q/RX");
  assert.match(await page.locator(".pk-stage").getAttribute("style"), /cognac/i);
  await page.locator(".pk-request").click();
  await attached(page, "/collections/original-parquet-impregnati?col=cognac&sur=rustic-select&cod=SPIT%2FRO%2FS90%2FQ%2FRX");
  await page.close();
}

// A finish without a maker's code is named by the request.
{
  const page = await open("/products/mutina-emisferi-element/");
  await page.locator(".ps-choice", { hasText: "Brown" }).click();
  assert.match(page.url(), /\?fin=brown/);
  await page.locator('a[href*="#enquiry"][data-request]').first().click();
  await attached(page, "/products/mutina-emisferi-element?fin=brown");
  await page.close();
}

// The codes a maker prints of a whole collection alone (D-233): listed as printed, one marked, none an article.
{
  const page = await open("/collections/antonio-lupi-collage/?cod=collage353w#references");
  assert.equal(await page.locator(".tc-code-list a").count(), 21);
  assert.equal(await text(page, ".tc-code-chosen b"), "COLLAGE353W");
  assert.equal(await page.locator(".tc-save, #range").count(), 0);
  await page.close();
}

// Every page leads on (a kitchen model leads to its variations instead, D-230), and nothing overflows, at three widths.
for (const width of [390, 820, 1440]) {
  for (const path of ["/categories/parquet/", "/categories/wall-panels/", "/categories/mirrors/", "/collections/antonio-lupi-collage/", "/collections/euval-matheria/", "/collections/mutina-emisferi/", "/collections/decor-walther-stone/", "/collections/zebis-smile/", "/collections/tubes-terre/", "/products/zebis-smile-170e/", "/en/collections/original-parquet-impregnati/"]) {
    const page = await open(path, width);
    assert.ok((await page.evaluate(() => document.documentElement.scrollWidth)) <= width, `${path} overflows at ${width}`);
    if (!path.includes("/categories/")) assert.ok((await page.locator(".br article h3 a").count()) >= 1, `${path} leads nowhere`);
    await page.close();
  }
}

assert.deepEqual(errors, []);
await browser.close();
console.log("one-template: ok");
