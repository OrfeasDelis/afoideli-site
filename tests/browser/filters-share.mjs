// node tests/browser/filters-share.mjs http://localhost:8090
// These are published, stable English choice ids, not positions in a sorted list.
import assert from "node:assert/strict";
import { createRequire } from "node:module";
import { pathToFileURL } from "node:url";

export async function checkSharedFilters(page, base) {
  const cases = [
    ["taps", "finish", "179134465012665", "Black", "fin=brushed-black-chrome"],
    ["sanitary", "finish", "144486384356605", "Red", "fin=acque-co"],
  ];
  // The sanitary category has its own cards and chips (D-222); the client and the addresses are the same.
  const chip = page.locator(".listing-bar .ad-chip, .applied div button");
  for (const [family, group, id, label, option] of cases) {
    const target = base + "/en/categories/" + family + "/#view=product&" + group + "=" + id;
    const link = page.locator(':is(.ad-card--model, .product-card) h3 a[href$="' + option + '"]').first();
    await page.goto(target, { waitUntil: "domcontentloaded" });
    await link.waitFor();
    assert.equal((await chip.innerText()).replace(/\s*×$/u, ""), label);
    assert.doesNotMatch((await page.locator(".listing-bar :is([role=tab], [data-view])").allTextContents()).join(" "), /\d/);
    assert.equal(await page.locator(":is(.ad-card--collection, .collection-card) :is(.ad-savebtn, .plus-btn)").count(), 0);
    const save = link.locator("xpath=ancestor::article").locator(".ad-savebtn, .plus-btn");
    await save.click();
    assert.equal(await page.evaluate(() => window.AFD.saved.items().at(-1).href), await link.evaluate(a =>
      a.pathname.replace(/\/$/, "") + a.search));
    await save.click();
    const href = await link.getAttribute("href");
    await link.click();
    await page.waitForURL(url => url.search.includes(option));
    await page.goBack();
    await link.waitFor();
    assert.equal(page.url(), target);
    const el = page.locator(".fb-footer-lang a[lang=el]");
    const translated = new URL(await el.evaluate(a => a.href));
    const key = new URLSearchParams(translated.hash.slice(1)).get(group);
    assert(key && key !== id, "The language link uses the corresponding local choice id");
    await el.click();
    await page.waitForURL(translated.href);
    await link.waitFor();
    assert.equal(await chip.count(), 1);
    assert.equal(new URL(await link.getAttribute("href"), base).search, new URL(href, base).search);
    await chip.click();
    await page.waitForFunction(group => !new URLSearchParams(location.hash.slice(1)).has(group), group);
    assert.equal(await chip.count(), 0);
  }

  await page.goto(base + "/en/categories/taps/#view=product&q=4400M111A", { waitUntil: "domcontentloaded" });
  await chip.waitFor();
  assert.equal(await page.locator("#reference").inputValue(), "4400M111A");
  await page.locator('.ad-card--model h3 a[href*="4400m111a"]').first().waitFor();
  await page.locator("#by-collection").click();
  await page.waitForFunction(() => location.hash.includes("view=collection"));
  await page.locator("#by-product").click();
  // The tiles category speaks GET since v2 (D-185): a shared address is the selection. One list of collections (D-211).
  await page.goto(base + "/en/categories/tiles/?colour=White&view=products", { waitUntil: "domcontentloaded" });
  assert.equal(await page.locator('.tl-applied a[aria-label="Remove · White"]').count(), 1);
  assert.equal(await page.locator('[data-kind="products"], .td-product').count(), 0);
  await page.locator("#collections article").first().waitFor();
  // The other language opens on the same choice and view, in its own words (D-221).
  await page.goto(base + "/en/categories/tiles/?colour=White&view=materials", { waitUntil: "load" });
  await page.locator(".fb-footer-lang a[lang=el]").click();
  await page.waitForURL(url => url.pathname === "/categories/tiles/" && url.searchParams.get("colour") === "Λευκό" && url.searchParams.get("view") === "materials");
  assert.equal(await page.locator('.tl-applied a[aria-label="Αφαίρεση · Λευκό"]').count(), 1);
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const { chromium } = createRequire(import.meta.url)("playwright");
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    await checkSharedFilters(await browser.newPage(), new URL(process.argv[2]).href.replace(/\/$/, ""));
  } finally {
    await browser.close();
  }
}
