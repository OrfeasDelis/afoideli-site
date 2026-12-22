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
  const all = await page.locator("#products article").count();
  assert.equal(all, 24);
  await page.locator('.cc-group[aria-label="Είδος"] a', { hasText: "Άγκιστρα" }).click();
  await page.waitForFunction(() => document.querySelectorAll("#products article").length === 2);
  assert.match(decodeURIComponent(page.url()), /\?line=Άγκιστρα$/);
  assert.equal(await page.locator('.cc-group a[aria-current="true"]', { hasText: "Άγκιστρα" }).count(), 1);
  assert.equal(await page.evaluate(() => document.activeElement.textContent), "Άγκιστρα");
  assert.equal(await page.locator("#collections article").count(), 3, "the collections stay");
  await page.goBack();
  await page.waitForFunction(() => document.querySelectorAll("#products article").length === 24);
  await page.locator("#products .td-page a").click();
  await page.waitForFunction(() => document.querySelectorAll("#products article").length === 29);
  assert.equal(new Set(await page.locator("#products article").evaluateAll((cards) => cards.map((card) => card.dataset.id))).size, 29, "each product once");
  // A group in a list (D-218): it opens, Escape closes it, a choice names itself on the closed list and keeps the focus.
  const menu = page.locator('.cc-menu[aria-label="Συλλογή"]');
  await menu.locator("summary").click();
  await page.keyboard.press("Escape");
  assert.equal(await menu.evaluate((node) => node.open), false);
  await menu.locator("summary").click();
  await menu.locator("a", { hasText: "BROWNIE" }).click();
  await page.waitForFunction(() => document.querySelectorAll("#products article").length === 4);
  assert.match(page.url(), /\?set=BROWNIE$/);
  assert.equal(await text(page, '.cc-menu[aria-label="Συλλογή"] summary'), "Συλλογή: BROWNIE");
  assert.equal(await page.evaluate(() => document.activeElement.textContent), "Συλλογή: BROWNIE");
  await page.close();
}

// A category without products leads to its colours, each opening its collection on that colour.
{
  const page = await open("/categories/natural-materials/");
  await page.locator("#colours h3 a", { hasText: "MAVEL" }).click();
  await page.waitForURL(/\/collections\/euval-matheria\/\?col=mavel/);
  const chosen = ".tc-slab:has(:checked) .tc-name";
  assert.equal(await text(page, chosen), "MAVEL");
  assert.match(await text(page, ".tc-tone"), /82\.60$/);
  assert.equal(await page.locator(".invalid-link").isVisible(), false);
  // Another colour: the picture, its words and the address follow; the request names it.
  await page.locator(".tc-slab", { hasText: "NUREK" }).click();
  assert.equal(await text(page, chosen), "NUREK");
  assert.match(page.url(), /\?col=nurek/);
  assert.match(await page.locator(".tc-sample img").getAttribute("src"), /nurek/i);
  // «Add to board» places that colour, a visual reference.
  await page.locator(".board-open").click();
  await page.locator('.board-pair [data-board="0"]').click();
  assert.match(await page.evaluate(() => localStorage.getItem("afoideli:moodboards:1")), /"euval-matheria\|c:nurek"/);
  await page.locator(".board-dialog .tc-close").click();
  await page.locator(".tc-order a").click();
  await attached(page, "/collections/euval-matheria?col=nurek");
  await page.close();
}

// A parquet's grade and pattern are choices like a tile's surface and size, and end in the maker's code.
{
  const page = await open("/collections/original-parquet-impregnati/");
  await page.locator(".tc-slab", { hasText: "Cognac" }).click();
  await page.locator(".finish-picker label", { hasText: "Rustic Select" }).click();
  // The choices say what is chosen; the line under them only its code (D-218). The request still names all of it.
  assert.equal(await text(page, "[data-article-status]"), "DT/RO/Q/RX");
  assert.match(await page.locator(".tc-save").getAttribute("aria-description"), /^Cognac, Rustic Select, DOGHE TOSCANE 190, .*DT\/RO\/Q\/RX$/);
  await page.locator(".size-picker label", { hasText: "SPINA ITALIANA" }).click();
  assert.match(await page.locator(".tc-save").getAttribute("aria-description"), /SPINA ITALIANA/);
  assert.match(await page.locator(".specimen").getAttribute("style"), /cognac/i);
  await page.close();
}

// Tiles for which the maker prints no code (D-218): their sizes are a list, once, and a colour is asked for by itself.
{
  const page = await open("/collections/mutina-din/");
  assert.equal(await page.locator(".tc-query, .tc-codes input").count(), 0);
  assert.equal(await page.locator(".tc-codes tr[data-siz]").count(), 4);
  await page.locator(".tc-slab", { hasText: "Dark Green" }).click();
  await page.locator(".tc-order a").click();
  await attached(page, "/collections/mutina-din?col=dark-green");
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

// Every page leads on, and nothing overflows, at three widths.
for (const width of [390, 820, 1440]) {
  for (const path of ["/categories/parquet/", "/categories/wall-panels/", "/collections/euval-matheria/", "/collections/mutina-emisferi/", "/collections/decor-walther-stone/", "/collections/zebis-smile/", "/collections/tubes-terre/", "/collections/scavolini-poetica/", "/products/zebis-smile-170e/", "/en/collections/original-parquet-impregnati/"]) {
    const page = await open(path, width);
    assert.ok((await page.evaluate(() => document.documentElement.scrollWidth)) <= width, `${path} overflows at ${width}`);
    if (!path.includes("/categories/")) assert.ok((await page.locator(".br article h3 a").count()) >= 1, `${path} leads nowhere`);
    await page.close();
  }
}

assert.deepEqual(errors, []);
await browser.close();
console.log("one-template: ok");
