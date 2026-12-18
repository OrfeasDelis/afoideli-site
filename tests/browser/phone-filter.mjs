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
}
