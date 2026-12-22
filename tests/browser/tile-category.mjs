// node tests/browser/tile-category.mjs http://localhost:8090
// The tiles category with its script (docs/design/pages/TILE_CATEGORY.md, "v2 (D-185)") on a site holding the
// catalogue: the looks line, keyboard and Escape, the density, the chooser in place, a failed request and its
// retry, More in place, a decor's code, at 390 and 1440 px, with reduced motion.
import assert from "node:assert/strict";
import { createRequire } from "node:module";
import { pathToFileURL } from "node:url";

export async function checkTileCategory(browser, base) {
  const steps = [];
  const step = async (name, run) => { await run(); steps.push(name); };
  for (const [width, height, touch] of [[390, 844, true], [1440, 900, false]]) {
    const context = await browser.newContext({ viewport: { width, height }, reducedMotion: "reduce", hasTouch: touch, isMobile: touch });
    const page = await context.newPage();
    const errors = [];
    page.on("pageerror", (error) => errors.push(String(error)));
    await page.goto(base + "/categories/tiles/terracotta/", { waitUntil: "networkidle" });

    await step(`${width}: the current look is underlined, in view, and arrows move along the line`, async () => {
      const current = page.locator('.td-looks [aria-current="page"]');
      assert.equal(await current.getAttribute("data-look"), "terracotta");
      assert.ok(await current.isVisible());
      await current.focus();
      await page.keyboard.press("ArrowRight");
      assert.equal(await page.evaluate(() => document.activeElement.dataset.look), "wood");
      await page.keyboard.press("Home");
      assert.equal(await page.evaluate(() => document.activeElement.dataset.look), "all");
    });
    if (width === 390) {
      await step("390: All looks unfolds the same links in place, Escape folds them and returns focus", async () => {
        const expand = page.locator(".td-expand");
        assert.ok(await expand.isVisible(), "the line overflows at 390 px");
        await expand.click();
        assert.equal(await expand.getAttribute("aria-expanded"), "true");
        assert.ok(await page.locator(".td-looks.td-all").count());
        await page.locator('.td-looks a[data-look="bricklane"]').focus();
        await page.keyboard.press("Escape");
        assert.equal(await expand.getAttribute("aria-expanded"), "false");
        assert.ok(await page.evaluate(() => document.activeElement.classList.contains("td-expand")));
      });
    }
    await step(`${width}: density changes the columns within the bounds and says so`, async () => {
      const before = await page.evaluate(() => getComputedStyle(document.querySelector(".td")).getPropertyValue("--columns"));
      await page.locator(".td-density button:visible").last().click();
      const after = await page.evaluate(() => getComputedStyle(document.querySelector(".td")).getPropertyValue("--columns"));
      assert.notEqual(after, before);
      assert.match(await page.locator("#announce").innerText(), /\d/);
    });
    await step(`${width}: Filters opens the chooser in place; Escape closes it and focus returns`, async () => {
      // One control at a phone; a group's own at a desktop, where all four stand on the line (D-217).
      const filter = page.locator(".td-tools a:visible").first();
      await filter.click();
      await page.locator(".td-chooser").waitFor();
      assert.equal(await page.locator("dialog[open]").count(), 0, "no modal for the chooser");
      await page.keyboard.press("Escape");
      assert.equal(await page.locator(".td-chooser").count(), 0);
      assert.ok(await page.evaluate(() => document.activeElement === [...document.querySelectorAll(".td-tools a")].find((link) => link.offsetParent)));
    });
    await step(`${width}: a ticked choice updates the totals, Show results applies it by GET`, async () => {
      await page.locator(".td-tools a:visible").first().click();
      await page.locator('.td-chooser input[value="Florim"]').check();
      await page.waitForFunction(() => /1 συλλογή/.test(document.querySelector(".td-confirm output").textContent));
      await Promise.all([page.waitForNavigation(), page.locator(".td-confirm button").click()]);
      assert.match(page.url(), /maker=Florim/);
      assert.equal(await page.locator("#collections article").count(), 1);
    });
    await step(`${width}: a failed request keeps the page, says so, and its retry tries again`, async () => {
      await page.goto(base + "/categories/tiles/", { waitUntil: "networkidle" });
      let fail = true;
      await page.route(/\/categories\/tiles\/page\/2\//, (route) => (fail ? (fail = false, route.abort()) : route.continue()));
      const before = await page.locator("#collections article").count();
      await page.locator("#collections .td-page a").click();
      await page.locator(".td-error").waitFor({ state: "visible" });
      assert.equal(await page.locator("#collections article").count(), before);
      await page.locator(".td-error a").click();
      await page.waitForFunction((n) => document.querySelectorAll("#collections article").length > n, before);
      assert.equal(await page.locator("#collections article").count(), before + 24);
      assert.ok(await page.locator(".td-error").isHidden());
      await page.unroute(/\/categories\/tiles\/page\/2\//);
    });
    await step(`${width}: a decor's code finds its collection, with no save or board on the card (D-211)`, async () => {
      await page.goto(base + "/categories/tiles/?q=787177", { waitUntil: "networkidle" });
      assert.deepEqual(await page.locator("#collections article").evaluateAll((all) => all.map((one) => one.dataset.id)), ["florim-sensiterre"]);
      assert.equal(await page.locator(".td-save, .td-board, #boards").count(), 0);
    });
    assert.deepEqual(errors, []);
    await context.close();
  }
  return steps;
}

if (process.argv[1] && pathToFileURL(process.argv[1]).href === import.meta.url) {
  const { chromium } = createRequire(import.meta.url)("playwright");
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    const steps = await checkTileCategory(browser, process.argv[2] || "http://localhost:8090");
    for (const name of steps) console.log("ok", name);
    console.log(`tile-category: ${steps.length} steps passed`);
  } finally {
    await browser.close();
  }
}
