// Bathroom accessories on the tiles' page (D-229), in a real browser: the opener, the line, the filters, the views, Back,
// the languages, a failed request, the keyboard and touch, no script, the hooks' journey to an article and the list, and
// the widths. Usage: node tests/browser/accessories.mjs [base]; needs playwright and the whole catalogue (`npm run site`).
import assert from "node:assert/strict";
import { createRequire } from "node:module";
const { chromium } = createRequire(import.meta.url)("playwright");

const base = process.argv[2] || "http://localhost:8088";
const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH || undefined });
const errors = [];
const HOME = "/categories/accessories/", EN = "/en/categories/accessories/";
const open = async (path, { width = 1440, height = 900, ...more } = {}) => {
  const context = await browser.newContext({ viewport: { width, height }, reducedMotion: "reduce", ...more });
  const page = await context.newPage();
  page.on("pageerror", (error) => errors.push(`${path}: ${error.message}`));
  await page.goto(base + path, { waitUntil: "load" });
  return page;
};
const texts = (page, selector) => page.locator(selector).allInnerTexts();
const count = (page, selector) => page.locator(selector).count();
const cards = (page, section, n) => page.waitForFunction(([section, n]) => document.querySelectorAll(`#${section} article`).length === n, [section, n], { timeout: 8000 });
const room = (page) => page.locator(".tl-room[data-current] b").innerText();
const idle = (page) => page.waitForFunction(() => !document.querySelector("main").hasAttribute("aria-busy"));
const current = (page) => page.locator(".tl-looks [aria-current]").getAttribute("data-look");
const LINES = ["all", "basin", "towels", "hooks", "wc", "storage", "handles", "wastes"];

// ---- The opener stands in its order, turns by arrow, key and swipe, never by itself; the collections come first.
{
  const page = await open(HOME, { hasTouch: true });
  assert.equal(await room(page), "CRYSTAL");
  assert.deepEqual(await texts(page, "#collections h3"), ["BROWNIE", "CRYSTAL", "STONE"]);
  assert.equal(await count(page, "#collections .mb-add, #collections button"), 0, "a collection is not saved");
  assert.equal(await count(page, "h1"), 1);
  assert.deepEqual(await page.locator(".tl-looks a").evaluateAll((all) => all.map((a) => a.dataset.look)), LINES);
  await page.locator('[data-move="1"]').click();
  await page.waitForFunction(() => document.querySelector(".tl-room[data-current] b").textContent === "STONE");
  await page.locator('[data-move="1"]').focus();
  await page.keyboard.press("ArrowRight");
  await page.waitForFunction(() => document.querySelector(".tl-room[data-current] b").textContent === "BROWNIE");
  await page.evaluate(() => {
    const box = document.querySelector(".tl-opener"), touch = (x) => new Touch({ identifier: 1, target: box, clientX: x, clientY: 300 });
    box.dispatchEvent(new TouchEvent("touchstart", { touches: [touch(200)], changedTouches: [touch(200)], bubbles: true }));
    box.dispatchEvent(new TouchEvent("touchend", { touches: [], changedTouches: [touch(400)], bubbles: true }));
  });
  await page.waitForFunction(() => document.querySelector(".tl-room[data-current] b").textContent === "STONE");
  await page.waitForTimeout(2500);
  assert.equal(await room(page), "STONE", "no autoplay");

  // A group shows its products in place; the slide stays; Back returns the collections and that slide.
  await page.locator('.tl-looks [data-look="hooks"]').click();
  await cards(page, "products", 2);
  assert.match(page.url(), /\?line=hooks&view=products#browse$/);
  assert.equal(await current(page), "hooks");
  assert.equal(await page.evaluate(() => document.activeElement.dataset.look), "hooks");
  assert.equal(await page.locator('.fm-sub [data-line="hooks"]').getAttribute("aria-current"), "page", "the menu marks it too");
  assert.equal(await room(page), "STONE");
  await page.locator('[data-move="1"]').evaluate((b) => b.click());
  await page.waitForFunction(() => document.querySelector(".tl-room[data-current] b").textContent === "BROWNIE");
  // Every hook stands alone: «Συλλογές» leads to all the collections.
  await page.locator('[data-view="collections"]').click();
  await cards(page, "collections", 3);
  assert.equal(await current(page), "all");
  await page.goBack();
  await cards(page, "products", 2);
  await page.goBack();
  await cards(page, "collections", 3);
  await page.waitForFunction(() => document.querySelector(".tl-room[data-current] b").textContent === "STONE");
  assert.equal(await count(page, ".fm-sub [data-line][aria-current]"), 0);
  await page.context().close();
}

// ---- 24 and 5; Back from a product restores the pages, the place and the slide.
{
  const page = await open(HOME);
  await page.locator('[data-move="-1"]').click();
  await page.waitForFunction(() => document.querySelector(".tl-room[data-current] b").textContent === "BROWNIE");
  await page.locator('.ac-on [data-view="products"]').click();
  await cards(page, "products", 24);
  await page.locator(".td-page a").click();
  await cards(page, "products", 29);
  assert.equal(new Set(await page.locator("#products article").evaluateAll((all) => all.map((card) => card.dataset.id))).size, 29);
  assert.equal(await page.locator("#products article").nth(24).locator("h3 a").evaluate((a) => a === document.activeElement), true, "the focus is on the first new one");
  assert.equal(await page.evaluate(() => performance.getEntriesByType("resource").some((entry) => /\/wp-json\//.test(entry.name))), false);
  const last = page.locator("#products article").nth(27).locator("h3 a");
  await last.scrollIntoViewIfNeeded();
  await page.waitForTimeout(400);
  const y = await page.evaluate(() => scrollY);
  await last.click();
  await page.waitForURL(/\/products\//);
  await page.goBack({ waitUntil: "load" });
  await cards(page, "products", 29);
  await page.waitForFunction((y) => Math.abs(scrollY - y) < 40, y, { timeout: 5000 });
  assert.equal(await room(page), "BROWNIE");
  await page.context().close();
}

// ---- The filters: a count that follows, impossible choices, Escape, removal, an empty selection and the way out.
{
  const page = await open(EN);
  const n = (value) => page.locator(`.tl-panel input[value="${value}"]`).evaluate((input) => Number(input.parentElement.querySelector("small").textContent));
  const apply = () => page.locator(".tl-panel output").innerText();
  await page.locator(".tl-filter").click();
  await page.waitForSelector(".tl-panel");
  assert.deepEqual(await texts(page, ".tl-group legend"), ["Product type", "Colour and finish", "Collection", "Brand"]);
  assert.deepEqual([await n("paper"), await n("black"), await n("gold"), await n("clear"), await n("zucchetti"), await count(page, ".ac-kind input"), await count(page, ".ac-finish input")], [4, 27, 20, 3, 19, 14, 17]);
  await page.locator('input[value="clear"]').check();
  await page.waitForFunction(() => /\(3\)/.test(document.querySelector(".tl-panel output").textContent));
  assert.equal(await page.locator('input[value="zucchetti"]').isDisabled(), true, "no Zucchetti piece is clear");
  assert.equal(await page.locator('input[value="gold"]').isDisabled(), false, "its own group is not narrowed");
  assert.equal(await n("gold"), 20);
  await page.locator('input[value="amber"]').check();
  await page.waitForTimeout(500); await idle(page);
  assert.equal(await apply(), "(3)", "any of a group, each product once");
  await page.keyboard.press("Escape");
  assert.equal(await count(page, ".tl-panel"), 0);
  assert.equal(await page.evaluate(() => document.activeElement.className), "tl-filter");
  assert.equal(new URL(page.url()).search, "", "nothing was applied");
  await page.locator(".tl-filter").click();
  await page.waitForSelector(".tl-panel");
  await page.locator('input[value="gold"]').check();
  await page.locator('input[value="hooks"]').check();
  await page.waitForFunction(() => /\(2\)/.test(document.querySelector(".tl-panel output").textContent));
  await page.locator(".tl-confirm button").click();
  await cards(page, "products", 2);
  assert.deepEqual((await texts(page, ".tl-applied [data-chip]")).map((text) => text.trim()), ["Hooks", "Gold"]);
  assert.match(await page.locator(".tl-filter").innerText(), /\(2\)/);
  assert.deepEqual(await texts(page, "#products .ac-match"), ["PVD Brushed British Gold", "PVD Brushed British Gold"]);
  await page.locator("[data-chip]").first().click();
  await cards(page, "products", 20);
  await page.locator(".tl-clear").click();
  await cards(page, "products", 24);
  // The line stays when the panel is cleared; its one type is not asked for.
  await page.locator('.tl-looks [data-look="wc"]').click();
  await cards(page, "products", 9);
  await page.locator(".tl-filter").click();
  await page.waitForSelector(".tl-panel");
  assert.deepEqual(await page.locator(".ac-kind input").evaluateAll((all) => all.map((input) => input.value)), ["paper", "brushes", "plates"]);
  await page.locator('input[value="paper"]').check();
  await page.waitForFunction(() => /\(4\)/.test(document.querySelector(".tl-panel output").textContent));
  await page.locator("[data-reset]").click();
  await page.waitForFunction(() => /\(9\)/.test(document.querySelector(".tl-panel output").textContent));
  await page.keyboard.press("Escape");
  await page.goto(`${base}${EN}?line=hooks&set=decor-walther-stone&view=products`);
  assert.equal(await page.locator(".td-empty").isVisible(), true);
  await page.locator("[data-chip]").click();
  await cards(page, "products", 2);
  await page.context().close();
}

// ---- A range that holds a match; the other language keeps the choice, the view and the slide.
{
  const page = await open(`${HOME}?finish=clear`);
  await page.locator('[data-view="collections"]').click();
  await cards(page, "collections", 1);
  assert.deepEqual(await texts(page, "#collections h3"), ["CRYSTAL"]);
  assert.match(page.url(), /finish=clear&view=collections/);
  await page.locator('[data-move="1"]').click();
  await page.waitForFunction(() => document.querySelector(".tl-room[data-current] b").textContent === "STONE");
  await page.locator(".fh .fh-lang").first().click();
  await page.waitForURL(/\/en\/categories\/accessories\/\?finish=clear&view=collections/);
  assert.equal(await count(page, "#collections article"), 1);
  assert.equal(await room(page), "STONE");
  assert.match(await page.locator("[data-chip]").innerText(), /Clear/);
  await page.context().close();
}

// ---- Hooks, gold, ZAF150: the exact article, then another; the list and the request hold what is chosen.
{
  const page = await open(`${EN}?line=hooks&view=products`);
  await page.locator(".tl-filter").click();
  await page.locator('input[value="gold"]').check();
  await page.waitForFunction(() => /\(2\)/.test(document.querySelector(".tl-panel output").textContent));
  await page.locator(".tl-confirm button").click();
  await page.waitForSelector("#products .ac-match");
  const card = page.locator('[data-id="zucchetti-zaf150"]');
  assert.match(await card.locator("img").getAttribute("src"), /zaf150-xp31\.webp$/);
  assert.equal(await card.locator(".ac-generic").count(), 0);
  await card.locator("h3 a").click();
  await page.waitForURL(/\/products\/zucchetti-zaf150[^/]*\/\?cod=ZAF150\.XP31#sheet$/);
  assert.equal(await page.locator(".ps-code").innerText(), "ZAF150.XP31");
  assert.match(await page.locator(".ps-piece img").getAttribute("src"), /zaf150-xp31\.webp$/);
  await page.locator(".ps-choice", { hasText: "Brushed stainless steel" }).click();
  assert.equal(await page.locator(".ps-code").innerText(), "ZAF150.X");
  assert.match(await page.locator(".ps-piece img").getAttribute("src"), /zaf150-x\.webp$/);
  assert.match(page.url(), /\?cod=ZAF150\.X#sheet$/);
  assert.equal(await page.locator(".ps-generic").isVisible(), false);
  await page.waitForFunction(() => { const link = document.querySelector("a[data-request], .ps-ask, a[href*='#enquiry'][href*='cod=']"); return link && /cod=ZAF150\.X#enquiry/.test(link.href); });
  await page.locator("button:visible", { hasText: /shortlist|Save to list/ }).first().click();
  await page.waitForFunction(() => Object.values(localStorage).some((value) => value.includes("zucchetti-zaf150-ZAF150.X\"") && value.includes("zaf150-x.webp")));
  // A finish without a photograph shows the model's, and says so; the list never takes another finish's picture for it.
  await page.goto(`${base}/products/zucchetti-zaf126/?cod=ZAF126.XP21#sheet`);
  assert.equal(await page.locator(".ps-generic").innerText(), "Φωτογραφία μοντέλου");
  assert.equal(await page.locator(".ps-code").innerText(), "ZAF126.XP21");
  await page.locator(".ps-choice", { hasText: "Matt Chocolate PVD" }).click();
  assert.equal(await page.locator(".ps-generic").isVisible(), false);
  await page.locator(".ps-choice", { hasText: "PVD Brushed Chocolate" }).click();
  assert.equal(await page.locator(".ps-generic").isVisible(), true);
  // On a card, where the finish has no photograph of its own.
  await page.goto(`${base}${EN}?set=decor-walther-stone&finish=steel&view=products`);
  assert.deepEqual(await texts(page, '[data-id="decor-walther-accessories-stone-hte"] .ac-facts p'), ["STONE HTE", "Matte White / Brushed stainless steel / 30 cm", "Model photo"]);
  assert.match(await page.locator('[data-id="decor-walther-accessories-stone-hte"] h3 a').getAttribute("href"), /\?cod=0975055#sheet$/);
  await page.context().close();
}

// ---- A request that fails keeps the page and is tried again; a picture that fails says so in its place.
{
  const page = await open(HOME);
  await page.route("**/categories/accessories/?line=wc**", (route) => route.abort());
  await page.locator('.tl-looks [data-look="wc"]').click();
  await page.waitForSelector(".td-error:visible");
  assert.equal(await count(page, "#collections article"), 3);
  assert.equal(await current(page), "all");
  await page.unroute("**/categories/accessories/?line=wc**");
  await page.locator(".td-error a").click();
  await cards(page, "products", 9);
  assert.equal(await page.locator(".td-error").isVisible(), false);
  await page.route(/zaf150-x/, (route) => route.abort());
  await page.goto(`${base}${HOME}?line=hooks`);
  await page.waitForSelector('[data-id="zucchetti-zaf150"] .ad-media--empty .ad-media__msg:visible');
  await page.context().close();
}

// ---- The menu: accessories unfolds into the line's groups; the fourteen categories stay.
for (const [path, first] of [[HOME, "Νιπτήρας"], [EN, "Basin"]]) {
  const page = await open(path, { width: 390, height: 844 });
  assert.equal(await count(page, ".fm-cat"), 14);
  await page.locator('[aria-controls="menu-panel"], #menu-toggle').first().click();
  const fold = page.locator(".fm-row", { has: page.locator('.fm-cat[href*="/categories/accessories"]') }).locator(".fm-sub");
  await fold.locator("summary").click();
  assert.deepEqual(await fold.locator("a").evaluateAll((all) => all.map((a) => a.dataset.line)), LINES.slice(1));
  assert.equal(await fold.locator("a").first().innerText(), first);
  await fold.locator('[data-line="storage"]').click();
  await page.waitForURL(/\?line=storage&view=products#browse$/);
  assert.equal(await count(page, "#products article"), 4);
  assert.equal(await page.locator('.fm-sub [data-line="storage"]').getAttribute("aria-current"), "page");
  await page.context().close();
}

// ---- The keyboard along the line; the whole line on one tap.
{
  const page = await open(HOME, { width: 390, height: 844 });
  assert.equal(await page.locator(".tl-expand").isVisible(), true);
  await page.locator(".tl-expand").click();
  assert.equal(await page.locator('.tl-looks [data-look="wastes"]').evaluate((a) => a.getBoundingClientRect().right <= innerWidth), true);
  await page.keyboard.press("Escape");
  assert.equal(await page.locator(".tl-expand").getAttribute("aria-expanded"), "false");
  await page.locator('.tl-looks [data-look="all"]').focus();
  await page.keyboard.press("End");
  assert.equal(await page.evaluate(() => document.activeElement.dataset.look), "wastes");
  await page.keyboard.press("Enter");
  await cards(page, "products", 2);
  await page.context().close();
}

// ---- Without script: a photograph, the groups, the filters as a form, every product by plain links.
{
  const page = await open(HOME, { javaScriptEnabled: false });
  assert.equal(await page.locator(".tl-room img").isVisible(), true);
  await page.locator('.ac-on a').click();
  const seen = await page.locator("#products article").evaluateAll((all) => all.map((card) => card.dataset.id));
  await page.locator(".td-page a").click();
  seen.push(...await page.locator("#products article").evaluateAll((all) => all.map((card) => card.dataset.id)));
  assert.equal(new Set(seen).size, 29);
  await page.goto(`${base}${HOME}`);
  await page.locator(".tl-filter").click();
  await page.locator('input[value="gold"]').check();
  await page.locator('input[value="hooks"]').check();
  await page.locator(".tl-confirm button").click();
  assert.equal(await count(page, "#products article"), 2);
  await page.context().close();
}

// ---- The widths: nothing overflows; two collections across to 1050 px, then three; two products, then four; targets are large.
for (const path of [HOME, EN]) {
  for (const width of [320, 360, 390, 430, 600, 760, 761, 1024, 1050, 1051, 1440, 1920]) {
    const page = await open(path, { width });
    const across = (selector) => page.locator(selector).evaluateAll((all) => all.filter((card) => Math.abs(card.getBoundingClientRect().top - all[0].getBoundingClientRect().top) < 2).length);
    const fits = async (what) => assert.ok((await page.evaluate(() => document.documentElement.scrollWidth - innerWidth)) <= 0, `${path} ${what} overflows at ${width}`);
    await fits("collections");
    assert.equal(await across("#collections article"), width > 1050 ? 3 : 2, `${path} ${width}`);
    const ratio = await page.locator("#collections .td-picture").first().evaluate((box) => box.offsetWidth / box.offsetHeight);
    assert.ok(Math.abs(ratio - .8) < .01, `4:5 at ${width}, ${ratio}`);
    await page.goto(`${base}${path}?view=products&choose=filters`);
    await fits("products and filters");
    assert.equal(await across("#products article"), width > 1050 ? 4 : 2, `${path} ${width}`);
    const square = await page.locator("#products .td-picture").first().evaluate((box) => box.offsetWidth / box.offsetHeight);
    assert.ok(Math.abs(square - 1) < .01, `1:1 at ${width}, ${square}`);
    const small = await page.locator(".tl-group label, .tl-tools a, .tl-looks a, .tl-confirm a, .tl-confirm button").evaluateAll((all) => all.filter((node) => node.getBoundingClientRect().height < 43.5).map((node) => node.textContent));
    assert.deepEqual(small, [], `small targets at ${width}`);
    await page.context().close();
  }
}

assert.deepEqual(errors, []);
await browser.close();
console.log("accessories: ok");
