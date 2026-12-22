import assert from "node:assert/strict";

// Exercise the imported Itaca and taps fixtures. Hold a real response and fail a single request
// in this page only. No test endpoint or change to the catalogue is needed.
export async function checkFilters(page, prefix) {
  await page.goto(prefix + "/collections/ceramica-cielo-itaca/", { waitUntil: "domcontentloaded" });
  const count = page.locator(".ic-toolbar [role=status]");
  const total = await count.innerText();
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
  const basin = page.locator("#by-basin");
  await basin.tap();
  await page.waitForFunction(() => typeof window.releaseFilter === "function");
  await basin.tap();
  await page.evaluate(() => {
    window.releaseFilter();
    return new Promise(resolve => requestAnimationFrame(() => resolve()));
  });
  assert.equal(await basin.getAttribute("aria-pressed"), "false");
  assert.equal(await count.innerText(), total, "Clearing the filter supersedes the older result");

  await page.goto(prefix + "/categories/taps/", { waitUntil: "domcontentloaded" });
  // Every group of filters stands on the page: a phone opens any of them at once.
  for (const key of ["type", "finish", "maker"]) {
    const trigger = page.locator(`[data-facet="${key}"]`);
    const box = await trigger.boundingBox();
    assert(box && box.width >= 44 && box.height >= 44 && box.x >= 0 && box.x + box.width <= page.viewportSize().width + 1);
    await trigger.tap();
    await page.locator(".tcat-options .ad-check").first().waitFor();
    assert.equal(await trigger.getAttribute("aria-expanded"), "true");
  }
  const first = page.locator(".tcat-options .ad-check").first();
  const totalProducts = Number(await page.locator("#products").getAttribute("data-total"));
  const box = await first.boundingBox();
  await first.tap();
  await page.waitForFunction(n => Number(document.querySelector("#products").dataset.total) < n, totalProducts);
  assert(Number(await page.locator("#products").getAttribute("data-total")) > 0);
  assert.equal(await page.locator("#by-product").getAttribute("aria-selected"), "true");
  assert.deepEqual(await first.boundingBox(), box, "A choice does not move under the finger");
  const chip = page.locator(".tcat-active .ad-chip");
  assert.equal((await chip.innerText()).trim(), (await first.innerText()).trim());
  await page.locator('[data-facet="maker"]').tap();
  assert.equal(await page.locator("#tap-options").isVisible(), false);
  await chip.tap();
  await page.waitForFunction(n => Number(document.querySelector("#products").dataset.total) === n, totalProducts);
  assert.equal(await chip.count(), 0);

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

  // v2 (D-185): one Filters entry on a phone opens the chooser in place; Escape closes it and returns focus.
  await page.goto(prefix + "/categories/tiles/", { waitUntil: "networkidle" });
  const trigger = page.locator(".td-filter");
  for (const key of ["colour", "size", "surface"]) {
    await trigger.tap();
    await page.locator(".td-chooser").waitFor();
    await page.locator(`.td-groups a[href*="choose=${key}"]`).tap();
    await page.locator(`.td-chooser input[name="${key}"]`).first().waitFor();
    await page.keyboard.press("Escape");
    await page.locator(".td-chooser").waitFor({ state: "detached" });
    assert(await trigger.evaluate(link => link === document.activeElement));
  }
  await page.goto(prefix + "/categories/sanitary/", { waitUntil: "domcontentloaded" });
  await page.locator("#fold-line").tap();
  await page.locator("#options-line .ad-check").first().tap();
  // One removable chip for the choice, no number beside it (D-218); the address keeps the selection.
  assert.equal(await page.locator(".listing-bar .ad-chip").count(), 1);
  await page.waitForFunction(() => /[#&]line=/.test(location.hash));
  await page.locator(".listing-bar .ad-chip").tap();
  assert.equal(await page.locator(".listing-bar .ad-chip").count(), 0);
}
