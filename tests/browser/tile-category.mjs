// node tests/browser/tile-category.mjs http://localhost:8090
// The tiles category (docs/design/pages/TILE_CATEGORY.md, "Rooms first (D-221)") on a site holding the catalogue: the
// draw of the rooms over thirty visits, one photograph at a time, the keys, a swipe, a photograph that fails, the
// filters, the views and Back without a new draw, the other language, the looks' line, More and its retry, and the page
// without script; at 390 and 1440 px, with no sideways overflow from 320 to 1440 px.
import assert from "node:assert/strict";
import { createRequire } from "node:module";
import { pathToFileURL } from "node:url";

const rooms = (page) => page.evaluate(() => { const { deck, at } = document.querySelector(".tl-opener").afdRooms; return { ids: deck.map((room) => room.id), at }; });
const shown = (page) => page.locator(".tl-room[data-current]").getAttribute("href");
const cards = (page) => page.locator("#collections article").evaluateAll((all) => all.map((one) => one.dataset.id));

export async function checkTileCategory(browser, base) {
  const steps = [];
  const step = async (name, run) => { await run(); steps.push(name); };

  await step("thirty visits: four different rooms each, never the last visit's opener, one photograph asked for", async () => {
    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();
    let asked = [];
    let last = null;
    const openers = new Set();
    page.on("request", (request) => asked.push(request.url()));
    for (let n = 0; n < 30; n++) {
      asked = [];
      await (n ? page.reload({ waitUntil: "domcontentloaded" }) : page.goto(base + "/categories/tiles/", { waitUntil: "domcontentloaded" }));
      const { ids, at } = await rooms(page);
      assert.equal(new Set(ids).size, 4);
      assert.equal(at, 0);
      assert.notEqual(ids[0], last);
      last = ids[0];
      openers.add(last);
      const pool = await page.evaluate(() => JSON.parse(document.querySelector('.tl-opener script[type="application/json"]').textContent)
        .map((room) => room.src.replace(/\.\w+$/, "")));
      const own = await page.evaluate(() => document.querySelector(".tl-room img").src.replace(/\.\w+$/, ""));
      const cardPictures = await page.locator("#collections img").evaluateAll((all) => all.map((img) => img.src.replace(/\.\w+$/, "")));
      const foreign = pool.filter((src) => src !== own && !cardPictures.includes(src) && asked.some((url) => url.startsWith(src + ".")));
      assert.deepEqual(foreign, [], "no other room's photograph is fetched");
    }
    assert.ok(openers.size > 3, `${openers.size} openers in 30 visits`);
    const image = page.locator(".tl-room img");
    assert.equal(await image.getAttribute("fetchpriority"), "high");
    assert.equal(await page.locator('#collections img[fetchpriority="high"], link[rel=preload][as=image][fetchpriority="high"]').count(), 0);
    await context.close();
  });

  for (const [width, height, touch] of [[390, 844, true], [1440, 900, false]]) {
    const context = await browser.newContext({ viewport: { width, height }, reducedMotion: "reduce", hasTouch: touch, isMobile: touch });
    const page = await context.newPage();
    const errors = [];
    page.on("pageerror", (error) => errors.push(String(error)));
    await page.goto(base + "/categories/tiles/", { waitUntil: "load" });

    await step(`${width}: the buttons and the arrow keys turn the rooms, focus stays on the photograph, the counter and the words follow`, async () => {
      const { ids } = await rooms(page);
      await page.locator('.tl-steps [data-move="1"]').click();
      await page.waitForFunction(() => document.querySelector(".tl-opener").afdRooms.at === 1);
      assert.match(await page.locator(".tl-opener [role=status]").textContent(), /^2 από 4: /);
      await page.locator(".tl-room[data-current]").focus();
      await page.keyboard.press("ArrowLeft");
      await page.waitForFunction(() => document.querySelector(".tl-opener").afdRooms.at === 0);
      await page.keyboard.press("ArrowLeft");
      await page.waitForFunction(() => document.querySelector(".tl-opener").afdRooms.at === 3);
      assert.ok(await page.evaluate(() => document.activeElement.matches(".tl-room[data-current]")));
      assert.ok((await shown(page)).includes("/collections/"));
      assert.equal(await page.locator(".tl-room:visible").count(), 1);
      assert.deepEqual((await rooms(page)).ids, ids);
    });
    if (touch) {
      await step("390: a swipe turns the room and does not follow its link", async () => {
        const before = (await rooms(page)).at;
        await page.evaluate(() => {
          const box = document.querySelector(".tl-room[data-current]");
          const fire = (type, x) => {
            const point = new Touch({ identifier: 1, target: box, clientX: x, clientY: 200 });
            box.dispatchEvent(new TouchEvent(type, { bubbles: true, cancelable: true, touches: type === "touchend" ? [] : [point], changedTouches: [point] }));
          };
          fire("touchstart", 300);
          fire("touchend", 120);
          box.click();
        });
        await page.waitForFunction((at) => document.querySelector(".tl-opener").afdRooms.at === (at + 1) % 4, before);
        assert.equal(new URL(page.url()).pathname, "/categories/tiles/");
      });
    }
    await step(`${width}: a photograph that cannot be loaded leaves the one shown, and says so`, async () => {
      await page.goto(base + "/categories/tiles/", { waitUntil: "load" });
      const next = await page.evaluate(() => document.querySelector(".tl-opener").afdRooms.deck[1].src.split("/").pop().replace(/\.\w+$/, ""));
      const block = (url) => decodeURI(url.pathname).includes("/" + next + ".");
      await page.route(block, (route) => route.abort());
      const before = await shown(page);
      await page.locator('.tl-steps [data-move="1"]').click();
      await page.waitForFunction(() => document.querySelector(".tl-opener [role=status]").textContent === "Η φωτογραφία δεν φορτώθηκε.");
      assert.equal(await shown(page), before);
      await page.unroute(block);
      let missing = null;
      const first = (url) => /\.webp$/.test(url.pathname) && (missing ??= url.pathname.split(".")[0]) === url.pathname.split(".")[0];
      await page.route(first, (route) => route.abort());
      await page.reload({ waitUntil: "load" });
      await page.waitForFunction(() => document.querySelector(".tl-opener").afdRooms.at === 1);
      assert.ok(await page.locator(".tl-room[data-current] img").evaluate((img) => img.naturalWidth > 0), "the next room stands in for a first photograph that is missing");
      await page.unroute(first);
    });
    await step(`${width}: the filters open in place with every group; Escape closes them and focus returns`, async () => {
      const filter = page.locator(".tl-filter");
      await filter.click();
      await page.locator(".tl-panel").waitFor();
      assert.equal(await page.locator(".tl-panel fieldset").count(), 4);
      assert.equal(await filter.getAttribute("aria-expanded"), "true");
      await page.keyboard.press("Escape");
      assert.equal(await page.locator(".tl-panel").count(), 0);
      assert.ok(await page.evaluate(() => document.activeElement.classList.contains("tl-filter")));
    });
    await step(`${width}: two groups together: the button counts what is ticked, the list holds as many, no new draw`, async () => {
      const deck = await rooms(page);
      await page.locator(".tl-filter").click();
      await page.locator('.tl-panel input[value="Kronos"]').check();
      await page.waitForFunction(() => document.querySelector(".tl-panel output").textContent === "(18)");
      const box = page.locator('.tl-panel input[name="colour"]:not([disabled])').first();
      const left = Number(await box.locator("xpath=..").locator("small").textContent());
      await box.check();
      await page.waitForFunction((n) => document.querySelector(".tl-panel output").textContent === `(${n})`, left);
      await page.locator(".tl-confirm button").click();
      await page.waitForFunction(() => location.search.includes("maker=Kronos") && location.search.includes("colour="));
      assert.equal((await cards(page)).length, Math.min(24, left));
      assert.equal(await page.locator("#collections").getAttribute("data-count"), String(left));
      assert.equal(await page.locator("[data-chip]").count(), 2);
      assert.deepEqual(await rooms(page), deck);
    });
    await step(`${width}: «Υφές» keeps the filters and the rooms; each band opens its colour`, async () => {
      const deck = await rooms(page);
      await page.locator('[data-view="materials"]').click();
      await page.waitForFunction(() => location.search.includes("view=materials"));
      assert.match(page.url(), /maker=Kronos/);
      assert.equal(await page.locator('[data-view="materials"]').getAttribute("aria-current"), "true");
      assert.match(await page.locator(".tl-band").first().getAttribute("href"), /\/collections\/[a-z0-9-]+\/\?col=[a-z0-9-]+$/);
      assert.ok((await page.locator(".tl-band:visible").first().boundingBox()).width >= 24);
      assert.deepEqual(await rooms(page), deck);
      assert.match(await page.locator(".fh-lang").first().getAttribute("href"), /\/en\/categories\/tiles\/\?maker=Kronos&colour=[A-Za-z]+&view=materials#browse$/);
    });
    await step(`${width}: Back and Forward restore the view, the filters and the rooms, also from a collection`, async () => {
      const deck = await rooms(page);
      await page.goBack();
      await page.waitForFunction(() => !location.search.includes("view=") && document.querySelectorAll(".tl-band").length === 0);
      await page.goForward();
      await page.waitForFunction(() => location.search.includes("view=materials") && document.querySelectorAll(".tl-band").length > 0);
      assert.deepEqual(await rooms(page), deck);
      await page.locator("#collections h3 a").last().scrollIntoViewIfNeeded();
      const y = await page.evaluate(() => scrollY);
      await page.waitForTimeout(400);
      await Promise.all([page.waitForURL(/\/collections\//), page.locator("#collections h3 a").last().click()]);
      await page.goBack({ waitUntil: "load" });
      await page.waitForFunction((to) => Math.abs(scrollY - to) < 40, y);
      assert.deepEqual(await rooms(page), deck);
      assert.ok(await page.locator(".tl-band").count() > 0);
    });
    await step(`${width}: a choice taken away comes back in place; Clear all keeps the view`, async () => {
      await page.locator("[data-chip]").first().click();
      await page.waitForFunction(() => !location.search.includes("maker="));
      assert.equal(await page.locator("[data-chip]").count(), 1);
      await page.locator(".tl-clear").click();
      await page.waitForFunction(() => location.search === "?view=materials");
      assert.ok(await page.locator(".tl-applied").isHidden());
    });
    await step(`${width}: a failed request keeps the page, says so, and its retry tries again`, async () => {
      let fail = true;
      await page.route(/\/categories\/tiles\/page\/2\//, (route) => (fail ? (fail = false, route.abort()) : route.continue()));
      await page.locator(".td-page a").click();
      await page.locator(".td-error").waitFor({ state: "visible" });
      assert.equal((await cards(page)).length, 24);
      await page.locator(".td-error a").click();
      await page.waitForFunction(() => document.querySelectorAll("#collections article").length === 48);
      assert.equal(new Set(await cards(page)).size, 48);
      assert.ok(await page.locator(".td-error").isHidden());
      assert.ok(await page.evaluate(() => document.querySelectorAll("#collections article")[24].contains(document.activeElement)));
      await page.unroute(/\/categories\/tiles\/page\/2\//);
    });
    await step(`${width}: the pages added and the place come back after a collection`, async () => {
      const y = await page.evaluate(() => scrollY);
      await page.waitForTimeout(400);
      await page.goto(base + "/collections/kronos-rocks/", { waitUntil: "domcontentloaded" });
      await page.goBack({ waitUntil: "load" });
      await page.waitForFunction((to) => document.querySelectorAll("#collections article").length === 48 && Math.abs(scrollY - to) < 60, y);
    });
    await step(`${width}: the other language opens on the same rooms`, async () => {
      await page.goto(base + "/categories/tiles/", { waitUntil: "load" });
      await page.locator('.tl-steps [data-move="1"]').click();
      await page.waitForFunction(() => document.querySelector(".tl-opener").afdRooms.at === 1);
      const deck = await rooms(page);
      const link = page.locator('a[hreflang="en"], .fb-footer-lang a[lang="en"]').locator("visible=true").first();
      await Promise.all([page.waitForURL(/\/en\/categories\/tiles\//), link.click()]);
      assert.deepEqual(await rooms(page), deck);
      assert.match(await shown(page), /\/en\/collections\//);
    });
    await step(`${width}: the current look is marked and in view, and the arrows move along the line`, async () => {
      await page.goto(base + "/categories/tiles/bricklane/", { waitUntil: "load" });
      const current = page.locator('.tl-looks [aria-current="page"]');
      assert.equal(await current.getAttribute("data-look"), "bricklane");
      const box = await current.boundingBox();
      assert.ok(box.x >= 0 && box.x + box.width <= width);
      await current.focus();
      await page.keyboard.press("ArrowRight");
      assert.equal(await page.evaluate(() => document.activeElement.dataset.look), "all");
      await page.keyboard.press("End");
      assert.equal(await page.evaluate(() => document.activeElement.dataset.look), "bricklane");
      assert.equal(await page.locator(".tl-opener").count(), 0, "a look with no room opens on its heading");
      if (!touch) {
        const expand = page.locator(".tl-expand");
        await expand.click();
        assert.equal(await expand.getAttribute("aria-expanded"), "true");
        assert.ok(await page.locator(".tl-looks").evaluate((line) => line.scrollWidth <= line.clientWidth));
        await page.keyboard.press("Escape");
        assert.equal(await expand.getAttribute("aria-expanded"), "false");
      }
    });
    await step(`${width}: a look with one room has no controls`, async () => {
      await page.goto(base + "/categories/tiles/patterned/", { waitUntil: "load" });
      assert.equal((await rooms(page)).ids.length, 1);
      assert.ok(await page.locator(".tl-steps").isHidden(), "one room has no controls");
    });
    await step(`${width}: an exact code opens on its card, with no opener before it`, async () => {
      await page.goto(base + "/categories/tiles/?q=787177", { waitUntil: "load" });
      assert.deepEqual(await cards(page), ["florim-sensiterre"]);
      assert.equal(await page.locator(".tl-opener").count(), 0);
    });
    assert.deepEqual(errors, []);
    await context.close();
  }

  await step("no sideways overflow at 320, 360, 390, 768 and 1440 px, in both languages and views, with the filters open", async () => {
    const page = await browser.newPage();
    for (const width of [320, 360, 390, 768, 1440]) {
      await page.setViewportSize({ width, height: 800 });
      for (const path of ["/categories/tiles/", "/en/categories/tiles/", "/categories/tiles/terracotta/?view=materials", "/en/categories/tiles/?choose=colour", "/categories/tiles/page/2/"]) {
        await page.goto(base + path, { waitUntil: "domcontentloaded" });
        assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), `${width} ${path}`);
        const steps = page.locator(".tl-steps:visible");
        if (await steps.count()) {
          const [credit, controls] = [await page.locator(".tl-room[data-current] .tl-credit").boundingBox(), await steps.boundingBox()];
          assert.ok(credit.x + credit.width <= controls.x + 1, `${width} ${path}: the credit ends before the controls`);
        }
      }
    }
    await page.close();
  });

  await step("without script: one linked room, the filters as a form, the views and the next page as links", async () => {
    const context = await browser.newContext({ javaScriptEnabled: false, reducedMotion: "reduce", viewport: { width: 390, height: 844 } });
    const page = await context.newPage();
    await page.goto(base + "/categories/tiles/");
    assert.equal(await page.locator(".tl-room:visible").count(), 1);
    assert.ok(await page.locator(".tl-steps").isHidden());
    await page.locator(".tl-filter").click();
    await page.locator('.tl-panel input[value="Florim"]').check();
    await page.locator('.tl-panel input[name="surface"]').first().check();
    await page.locator(".tl-confirm button").click();
    assert.match(page.url(), /maker=Florim&surface=/);
    assert.equal(await page.locator("[data-chip]").count(), 2);
    await page.locator('[data-view="materials"]').click();
    assert.match(page.url(), /maker=Florim&surface=[^&]+&view=materials/);
    await page.locator(".td-page a").click();
    assert.match(page.url(), /\/categories\/tiles\/page\/2\/\?maker=Florim&surface=[^&]+&view=materials/);
    assert.ok((await cards(page)).length > 0);
    await context.close();
  });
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
