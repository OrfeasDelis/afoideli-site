import assert from "node:assert/strict";

// Exercise the imported Itaca and taps fixtures. Hold a real response and fail a single request
// in this page only. No test endpoint or change to the catalogue is needed.
export async function checkFilters(page, prefix) {
  await page.goto(prefix + "/collections/ceramica-cielo-itaca/", { waitUntil: "domcontentloaded" });
  const count = page.locator("#product-list [data-product]");
  const total = await count.count();
  await page.evaluate(() => {
    const send = window.fetch;
    window.fetch = async (...args) => {
      const url = new URL(args[0], location.href);
      if (!url.searchParams.has("fit") || !url.searchParams.has("views")) return send(...args);
      window.fetch = send;
      const response = await send(...args);
      const data = await response.json();
      response.json = () => new Promise(resolve => { window.releaseFilter = () => resolve(data); });
      return response;
    };
  });
  const basin = page.locator('.looks [data-kind="basin"]');
  const whole = page.locator('.looks [data-kind=""]');
  await basin.tap();
  await page.waitForFunction(() => typeof window.releaseFilter === "function");
  await whole.tap();
  await page.evaluate(() => {
    window.releaseFilter();
    return new Promise(resolve => requestAnimationFrame(() => resolve()));
  });
  assert.equal(await basin.getAttribute("aria-current"), null);
  assert.equal(await count.count(), total, "Clearing the filter supersedes the older result");

  await page.goto(prefix + "/categories/taps/", { waitUntil: "domcontentloaded" });
  // A phone can open any primary group without going through the secondary filters.
  for (const key of ["type", "finish"]) {
    const trigger = page.locator(`[data-facet="${key}"]`);
    const box = await trigger.boundingBox();
    assert(box && box.width >= 44 && box.height >= 44 && box.x >= 0 && box.x + box.width <= page.viewportSize().width + 1);
    await trigger.tap();
    await page.locator(".tcat-options .ad-check").first().waitFor();
    assert.equal(await trigger.getAttribute("aria-expanded"), "true");
  }
  const first = page.locator(".tcat-options .ad-check").first();
  const expected = await first.locator("small").textContent();
  const totalProducts = await page.locator("#products").getAttribute("data-total");
  const waitForTotal = total => page.waitForFunction(n =>
    document.querySelector("#products .tcat-bottom .ad-caption").textContent.endsWith(" " + n), total);
  await first.tap();
  await waitForTotal(expected);
  assert.equal(await page.locator("#by-product").getAttribute("aria-selected"), "true");
  assert.equal(await page.locator("[data-filter-count]").innerText(), "1");
  await page.locator("#tap-options [data-done]").tap();
  await page.locator(".listing-bar .ad-chip").tap();
  await waitForTotal(totalProducts);
  assert.equal(await page.locator(".listing-bar .ad-chip").count(), 0);
  assert.equal(await page.locator("[data-filter-count]").textContent(), "");

  // Return the same controls when reversing direction without covering the cards on the way down.
  // Each scroll waits for its scroll event, as a visitor's two movements arrive in different frames: two programmatic
  // scrolls inside one frame reach the page as a single event and the direction between them is lost.
  const scrolled = move => page.evaluate(move => new Promise(resolve => {
    addEventListener("scroll", () => resolve(), { once: true, passive: true });
    if (move.to !== undefined) window.scrollTo({ top: move.to, behavior: "instant" });
    else window.scrollBy({ top: move.by, behavior: "instant" });
  }), move);
  await scrolled({ to: 1000 });
  await page.waitForFunction(() => document.querySelector(".listing-bar").getBoundingClientRect().bottom < 0);
  await scrolled({ by: -160 });
  await page.waitForFunction(() => {
    const bar = document.querySelector(".listing-bar").getBoundingClientRect();
    const header = document.querySelector("header.header").getBoundingClientRect();
    return bar.top >= header.bottom - 2 && bar.bottom <= innerHeight;
  });
  assert.equal(await page.locator(".listing-bar").count(), 1);
  await page.locator("#by-product").tap();
  const more = page.locator("#products .tcat-bottom .ad-btn");
  const cards = page.locator("#products article:visible");
  await more.tap(); // Show the rest of the 24 cards in the initial response.
  const held = await cards.count();
  assert.equal(held, 24);
  await page.evaluate(() => {
    const send = window.fetch;
    window.batches = 0;
    window.fetch = (...args) => {
      const url = new URL(args[0], location.href);
      if (Number(url.searchParams.get("offset")) > 0 && ++window.batches === 1) {
        return Promise.reject(new TypeError("Simulated interruption"));
      }
      return send(...args);
    };
  });
  await more.tap();
  await page.waitForFunction(() => window.batches > 0 && !document.querySelector("#products [aria-busy=true]"));
  assert.equal(await page.evaluate(() => window.batches), 1, "Only a visitor action retries a failed batch");
  assert.equal(await cards.count(), held);
  await more.tap();
  await cards.nth(held).waitFor();
  assert(await cards.nth(held).evaluate(node => node.contains(document.activeElement)));
  assert.equal(await page.evaluate(() => window.batches), 2);

  // The tiles (D-221): one Filters entry on a phone opens every group in place; Escape closes them and returns focus.
  await page.goto(prefix + "/categories/tiles/", { waitUntil: "load" });
  const trigger = page.locator(".tl-filter");
  await trigger.tap();
  for (const key of ["maker", "colour", "size", "surface"]) await page.locator(`.tl-panel input[name="${key}"]`).first().waitFor();
  const colour = page.locator('.tl-panel label:has(input[name="colour"]:not([disabled]))').first();
  assert((await colour.boundingBox()).height >= 44);
  const expectedTiles = await colour.locator("small").textContent();
  await colour.tap();
  await page.waitForFunction(n => document.querySelector(".tl-panel output").textContent === `(${n})`, expectedTiles);
  await page.keyboard.press("Escape");
  await page.locator(".tl-panel").waitFor({ state: "detached" });
  assert(await trigger.evaluate(link => link === document.activeElement));
  await page.goto(prefix + "/categories/sanitary/", { waitUntil: "domcontentloaded" });
  // Filters is a draft: the number on the page's button changes when it is applied (D-222).
  await page.locator("#openfilters").tap();
  await page.locator('#filters [data-group="line"] label').first().tap();
  assert.equal(await page.locator("[data-filter-count]").textContent(), "");
  await page.locator("#filters [type=submit]").tap();
  assert.equal(await page.locator("[data-filter-count]").innerText(), "1");
  await page.locator(".applied div button").tap();
  assert.equal(await page.locator("[data-filter-count]").textContent(), "");
}
