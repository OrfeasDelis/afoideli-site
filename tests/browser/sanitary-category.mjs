// The sanitary category and its fixtures' pages (D-222) in a real browser: the opener, the toolbar, the filters' draft,
// the palette, the addresses, Back, the keyboard and the page without script, in both languages on a phone and a desktop.
// Usage: node tests/browser/sanitary-category.mjs [base]; needs playwright and the whole catalogue (`npm run site`).
import assert from "node:assert/strict";
import { createRequire } from "node:module";
const from = (path) => createRequire(path)("playwright");
let playwright;
try { playwright = from(import.meta.url); } catch { playwright = from("/home/claude/.npm-global/lib/node_modules/"); }

const base = (process.argv[2] || "http://localhost:8088").replace(/\/$/, "");
const browser = await playwright.chromium.launch({ executablePath: process.env.CHROMIUM_PATH || undefined, args: (process.env.CHROMIUM_ARGS || "").split(" ").filter(Boolean) });
const errors = [];
const words = {
  el: { green: "Πράσινο", hung: "Κρεμαστές λεκάνες", all: "Όλα", baths: "Μπανιέρες" },
  en: { green: "Green", hung: "Wall-hung WCs", all: "All", baths: "Bathtubs" },
};
const ids = (page, list) => page.locator(`#${list} article`).evaluateAll((cards) => cards.map((card) => card.dataset.id));
const settled = (page) => page.waitForFunction(() => !document.querySelector(".list[aria-busy]") && document.querySelector(".sw-category.ready"));
const room = (page) => page.locator(".feature .slide:visible").getAttribute("data-hero");

for (const lang of ["el", "en"]) {
  const prefix = lang === "en" ? "/en" : "";
  const word = words[lang];
  for (const width of [390, 1440]) {
    const context = await browser.newContext({ viewport: { width, height: 844 }, reducedMotion: "reduce" });
    const page = await context.newPage();
    page.on("pageerror", (error) => errors.push(`${lang} ${width}: ${error.message}`));
    const say = (text) => `${lang} ${width}: ${text}`;
    const asked = [];
    page.on("request", (request) => asked.push(request.url()));
    const open = async (path) => { asked.length = 0; await page.goto(base + prefix + path, { waitUntil: "load" }); await settled(page); };

    // ---- the category: collections, one room asked for, no choice before a panel is opened
    await open("/categories/sanitary/");
    assert.equal(await page.locator("h1").count(), 1);
    assert.equal(await page.locator("#collections").isVisible(), true, say("opens on Collections"));
    assert.equal(await page.locator("#products").isVisible(), false);
    assert.equal(await page.locator(".feature .slide").count(), 4);
    assert.equal(await page.locator(".feature .slide img[src]").count(), 1, say("one photograph is asked for"));
    assert.equal(asked.filter((url) => url.includes("/wp-json/afd/v1/listing/")).length, 0, say("nothing is fetched before it is asked"));
    assert.equal(await page.locator("#filters input[type=checkbox], #palette .palette-options button").count(), 0);
    assert.ok((await page.locator(".looks a").allInnerTexts()).every((text) => text !== word.baths), say("no tab for an empty fixture"));
    assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), true, say("nothing overflows"));
    assert.equal(await page.locator(".collection-card .plus-btn").count(), 0);
    for (const box of await page.locator(".catalog-bar :is(a, button):visible").evaluateAll((all) => all.map((node) => node.getBoundingClientRect().height))) assert.ok(box >= 44, say(`a control is ${box}px high`));
    const rows = new Set(await page.locator(".catalog-bar :is(a, button):visible").evaluateAll((all) => all.map((node) => Math.round((node.getBoundingClientRect().top + node.getBoundingClientRect().bottom) / 40))));
    assert.ok(rows.size <= (width === 390 ? 2 : 1), say(`the toolbar has ${rows.size} rows`));

    // ---- the opener: the arrows, another first room on the next visit
    const first = await room(page);
    await page.locator(".feature [data-move='1']").click();
    await page.waitForFunction((id) => document.querySelector(".feature .slide:not([hidden])").dataset.hero !== id, first);
    const second = await room(page);
    await page.locator("#collections h3 a").first().click();
    await page.waitForURL(/\/collections\//);
    await page.goBack();
    await settled(page);
    assert.equal(await room(page), second, say("Back shows the same room"));
    await open("/categories/sanitary/");
    assert.notEqual(await room(page), first, say("a new visit begins with another room"));

    // ---- the views, 24 at a time, Back to the same place
    await page.locator("[data-view=product]").click();
    assert.equal(await page.locator("[data-view=product]").getAttribute("aria-pressed"), "true");
    assert.match(page.url(), /#view=product$/);
    assert.equal((await ids(page, "products")).length, 24);
    await page.locator("#products .more a").click();
    await page.waitForFunction(() => document.querySelectorAll("#products article").length === 48);
    assert.equal(await page.evaluate(() => [...document.querySelectorAll("#products article")].indexOf(document.activeElement.closest("article"))), 24, say("focus on the first new card"));
    const whole = await ids(page, "products");
    assert.equal(new Set(whole).size, 48);
    await page.locator("#products article").nth(30).locator("h3 a").focus();
    const place = await page.evaluate(() => scrollY);
    await page.keyboard.press("Enter");
    await page.waitForURL(/\/products\//);
    await page.goBack();
    await settled(page);
    await page.waitForFunction((y) => document.querySelectorAll("#products article").length === 48 && Math.abs(scrollY - y) < 60, place);

    // ---- a fixture opens on its products, whatever was open before
    await page.locator(".looks a").nth(1).click();
    await page.waitForURL(/\/wc\//);
    await settled(page);
    assert.equal(await page.locator("#products").isVisible(), true, say("a fixture opens on Products"));
    const wcs = await ids(page, "products");
    await page.locator("[data-view=collection]").click();
    await page.locator(".looks a").first().click();
    await page.waitForURL(/\/sanitary\/(?:#.*)?$/);
    await settled(page);
    assert.equal(await page.locator("#collections").isVisible(), true, say("All opens on Collections"));

    // ---- the filters are a draft with a live number; Escape leaves it and returns the focus
    await open("/categories/sanitary/wc/");
    await page.locator("#openfilters").focus();
    await page.keyboard.press("Enter");
    const hung = page.locator("[data-group=line] label", { hasText: word.hung });
    await hung.waitFor();
    await page.waitForFunction((n) => document.querySelector("#filters .total").textContent === `(${n})`, wcs.length);
    await hung.locator("input").focus();
    await page.keyboard.press("Space");
    await page.waitForFunction((n) => /^\(\d+\)$/.test(document.querySelector("#filters .total").textContent) && document.querySelector("#filters .total").textContent !== `(${n})`, wcs.length);
    const promised = Number((await page.locator("#filters .total").innerText()).replace(/\D/g, ""));
    assert.equal((await ids(page, "products")).length, wcs.length, say("the draft changes no card"));
    await page.keyboard.press("Escape");
    assert.equal(await page.locator("#filters").isVisible(), false);
    assert.equal(await page.evaluate(() => document.activeElement.id), "openfilters");
    await page.keyboard.press("Enter");
    assert.equal(await hung.locator("input").isChecked(), false, say("what was left was not kept"));
    await hung.click();
    const before = await room(page);
    await page.locator("#filters [type=submit]").click();
    await page.waitForFunction((n) => document.querySelectorAll("#products article").length === n, promised);
    assert.equal(await page.locator("[data-filter-count]").innerText(), "1");
    assert.match(page.url(), /#view=product&line=\d+$/);
    assert.equal(await room(page), before, say("filtering does not change the photograph"));

    // ---- the palette: one family, the makers' samples, the colour goes with the visitor
    await page.locator("#openpalette").click();
    const green = page.locator(".palette-options button", { hasText: word.green });
    await green.click();
    await page.waitForFunction(() => document.querySelectorAll(".applied div button").length === 2);
    await settled(page);
    assert.equal(await green.getAttribute("aria-pressed"), "true");
    assert.match(await green.locator("img").getAttribute("src"), /\/media\//);
    assert.ok(await page.locator("#products .selected-dots img").count() > 0);
    // A finish goes with a link only where its card names it.
    for (const card of await page.locator("#products article").evaluateAll((all) => all.map((node) => [new URL(node.querySelector("h3 a").href).search, node.querySelector(".card-spec").textContent.trim(), node.querySelectorAll(".selected-dots .dot").length]))) {
      assert.equal(card[0] !== "", card[1] !== "", say(card.join(" | ")));
      if (card[0]) assert.equal(card[2], 1);
    }
    assert.ok((await page.locator("#collections h3 a").evaluateAll((all) => all.map((link) => link.hash))).every((hash) => /^#colour=green&fit=wc(-wall)?$/.test(hash)));
    // The language link carries the translated choice.
    const other = await page.locator(".fb-footer-lang a[lang]").evaluateAll((all) => all.find((link) => link.lang !== document.documentElement.lang.slice(0, 2)).href);
    const shown = await ids(page, "products");
    const shared = page.url();
    const kept = await page.locator(".looks a").first().getAttribute("href");
    assert.match(kept, /#view=collection&finish=\d+$/, say("a tab keeps the colour and leaves the type"));

    // ---- an address with a filter opens on a room that holds it
    const visitor = await browser.newContext({ viewport: { width, height: 844 }, reducedMotion: "reduce" });
    const guest = await visitor.newPage();
    for (const address of [shared, other]) {
      await guest.goto(address, { waitUntil: "load" });
      await guest.waitForFunction((n) => document.querySelectorAll("#products article").length === n && !document.querySelector(".list[aria-busy]"), shown.length);
      assert.deepEqual(await ids(guest, "products"), shown, say("the shared address gives the same pieces"));
      const holding = await ids(guest, "collections");
      assert.ok((await guest.locator(".feature .slide").evaluateAll((all) => all.map((slide) => slide.dataset.hero))).every((id) => holding.includes(id)), say("only rooms that match"));
    }
    await visitor.close();

    // ---- clear, then a code
    await page.locator(".applied [data-clear]").click();
    await page.waitForFunction((n) => document.querySelectorAll("#products article").length === n, wcs.length);
    assert.equal(await page.locator(".applied").isVisible(), false);
    await open("/categories/sanitary/");
    await page.locator("#openfilters").click();
    await page.locator("#query").fill("ITVSK");
    await page.waitForFunction(() => document.querySelector("#filters .total").textContent === "(1)");
    await page.keyboard.press("Enter");
    await page.waitForFunction(() => document.querySelectorAll("#products article").length === 1);
    assert.deepEqual(await ids(page, "products"), ["ceramica-cielo-itaca-wall-hung-rimless"], say("a code finds its piece, in Products"));
    assert.equal(await page.locator("#products").isVisible(), true);

    // ---- the plus saves the piece
    await page.locator("#products .plus-btn").click();
    assert.equal(await page.evaluate(() => window.AFD.saved.items().at(-1).id), "ceramica-cielo-itaca-wall-hung-rimless");

    await context.close();

    // ---- without script: both lists, plain links on, one room with its link, no control that does nothing
    const plain = await browser.newContext({ viewport: { width, height: 844 }, javaScriptEnabled: false });
    const bare = await plain.newPage();
    await bare.goto(`${base}${prefix}/categories/sanitary/`, { waitUntil: "load" });
    assert.equal(await bare.locator("#collections h3 a").first().isVisible(), true);
    assert.equal(await bare.locator("#products h3 a").first().isVisible(), true);
    assert.equal(await bare.locator(".catalog-bar .view").isVisible(), false);
    assert.equal(await bare.locator(".feature .slide:visible").count(), 1);
    await bare.locator("#products .more a").click();
    assert.match(bare.url(), /\/products\/page\/2\/$/);
    assert.ok((await bare.locator("#products article").count()) > 0);
    await bare.goto(`${base}${prefix}/categories/sanitary/baths/`, { waitUntil: "load" });
    assert.equal(await bare.locator("h1").innerText(), word.baths);
    assert.match(await bare.locator(".empty-range a").getAttribute("href"), /\/categories\/sanitary\/$/);
    assert.match(await bare.locator("meta[name=robots]").getAttribute("content"), /noindex/);
    await plain.close();
    console.log(`ok ${lang} ${width}`);
  }
}
assert.deepEqual(errors, []);
await browser.close();
