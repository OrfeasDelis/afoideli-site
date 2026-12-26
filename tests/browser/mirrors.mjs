// The mirrors (D-233) in a real browser: the published catalogue, then the invented mirrors of tests/fixtures/mirrors.mjs on
// the same disposable site, imported from a temporary copy of content/. None is ever in content/ or on a public site.
// Usage: node tests/browser/mirrors.mjs <site folder> [base] [folder for screenshots]; needs playwright and wp.
import assert from "node:assert/strict";
import { execFileSync } from "node:child_process";
import { cpSync, mkdirSync, mkdtempSync, readFileSync, writeFileSync } from "node:fs";
import { createRequire } from "node:module";
import { tmpdir } from "node:os";
import { join } from "node:path";
import { mirrorRecords } from "../fixtures/mirrors.mjs";
const { chromium } = createRequire(import.meta.url)("playwright");

const [site, base = "http://localhost:8088", shots] = process.argv.slice(2);
if (!site) throw new Error("usage: node tests/browser/mirrors.mjs <site folder> [base] [folder for screenshots]");
const root = join(import.meta.dirname, "../..");
const copy = mkdtempSync(join(tmpdir(), "afd-mirrors-"));
const record = (path) => JSON.parse(readFileSync(join(root, "content", path), "utf8"));
const wp = (...args) => execFileSync("wp", ["--allow-root", `--path=${site}`, "afd", ...args], { encoding: "utf8", stdio: ["ignore", "pipe", "pipe"], maxBuffer: 1 << 26 });
if (shots) mkdirSync(shots, { recursive: true });

const WIDTHS = [320, 390, 760, 761, 1050, 1051, 1440];
const proxy = process.env.HTTPS_PROXY ? { server: process.env.HTTPS_PROXY, bypass: "localhost" } : undefined;
const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH || undefined, proxy });
const errors = [];
const open = async (path, width = 1440, options = {}) => {
  const context = await browser.newContext({ viewport: { width, height: width < 761 ? 844 : 900 }, reducedMotion: "reduce", ignoreHTTPSErrors: true, ...options });
  const page = await context.newPage();
  page.on("pageerror", (error) => errors.push(`${path}: ${error.message}`));
  await page.goto(base + path, { waitUntil: "load" });
  return page;
};
const ids = (page) => page.locator("#collections article").evaluateAll((cards) => cards.map((card) => card.dataset.id));
const query = (page) => decodeURIComponent(new URL(page.url()).search);
const settled = (page, search) => page.waitForFunction((search) => decodeURIComponent(location.search) === search && !document.querySelector("main[aria-busy]"), search);
const wide = (page) => page.evaluate(() => document.documentElement.scrollWidth - innerWidth);
const columns = (page) => page.locator(".td-grid").evaluate((grid) => getComputedStyle(grid).gridTemplateColumns.split(" ").length);
const shoot = async (page, name, options = {}) => { if (shots) { await page.waitForTimeout(700); await page.screenshot({ path: join(shots, `${name}.jpg`), type: "jpeg", quality: 82, ...options }); } };

// ---- As published: one photograph, its credit and its links, at every width.
wp("import");
for (const lang of ["", "/en"]) for (const width of WIDTHS) {
  const page = await open(`${lang}/categories/mirrors/`, width);
  assert.ok(await wide(page) <= 0, `${lang} ${width}: no sideways scroll`);
  assert.equal(await page.locator("main button, main .td-card, main .tl-bar").count(), 0, "nothing to choose");
  assert.equal(await page.locator("main .tl-room").count(), 1);
  if (width === 1440 || width === 390) await shoot(page, `sparse-${width}${lang ? "-en" : "-el"}`, { fullPage: true });
  await page.close();
}
{
  const page = await open("/en/categories/mirrors/", 390, { hasTouch: true, isMobile: true });
  await page.locator('a[href$="#references"]').tap();
  await page.waitForURL(/antonio-lupi-collage\/#references$/);
  assert.equal(await page.locator(".tc-code-list a").count(), 21);
  await page.locator(".tc-code-list a", { hasText: "COLLAGE353W" }).tap();
  await page.waitForURL(/\?cod=COLLAGE353W#references$/);
  assert.equal(await page.locator(".tc-code-chosen b").innerText(), "COLLAGE353W");
  assert.equal(await wide(page) <= 0, true);
  assert.match(await page.locator(".fh-lang").first().getAttribute("href"), /\/collections\/antonio-lupi-collage\/\?cod=COLLAGE353W/);
  await shoot(page, "codes-390-en");
  await page.goBack(); await page.goBack();
  await page.waitForURL(/\/en\/categories\/mirrors\/$/);
  await page.close();
}

// ---- With the invented mirrors.
cpSync(join(root, "content"), join(copy, "content"), { recursive: true });
cpSync(join(root, "schema"), join(copy, "schema"), { recursive: true });
const pictures = ["antonio-lupi-collage", "ceramica-cielo-teseo", "antonio-lupi-street", "ceramica-cielo-ares"].map((id) => record(`collections/${id}.json`).media.hero).filter((picture) => picture?.rights === "cleared");
for (const [file, value] of Object.entries(mirrorRecords({ maker: record("brands/antonio-lupi.json"), pictures }))) writeFileSync(join(copy, "content", file), JSON.stringify(value));

try {
  assert.match(wp("import", `--dir=${join(copy, "content")}`), / 0 failed/);

  for (const lang of ["", "/en"]) for (const width of WIDTHS) for (const [view, wanted] of [["", width > 1050 ? 3 : 2], ["?view=products", width > 1050 ? 4 : 2], ["?choose=filters&view=products", 0]]) {
    const page = await open(`${lang}/categories/mirrors/${view}`, width);
    assert.ok(await wide(page) <= 0, `${lang} ${width} ${view}: no sideways scroll`);
    if (wanted > 0) {
      assert.equal(await columns(page), wanted, `${width} ${view}: columns`);
      const box = await page.locator(".td-picture").first().boundingBox();
      assert.ok(Math.abs(box.width / box.height - (view ? 1 : 0.8)) < 0.01, `${width} ${view}: shape of a card`);
    } else {
      const small = await page.locator(".tl-panel label, .tl-panel button, .tl-panel a").evaluateAll((all) => all.filter((one) => one.getBoundingClientRect().height < 43.5).length);
      assert.equal(small, 0, `${width}: every choice can be pressed`);
    }
    // The line is measured again once the fonts are here.
    await page.waitForFunction(() => { const rail = document.querySelector(".tl-looks"); return document.querySelector(".tl-expand").checkVisibility() === rail.scrollWidth > rail.clientWidth; }, undefined, { timeout: 8000 });
    if ([390, 1440].includes(width)) await shoot(page, `full-${view ? (view.includes("choose") ? "filters" : "models") : "collections"}-${width}${lang ? "-en" : "-el"}`);
    await page.close();
  }

  // The opener: arrows, keys and swipe, never by itself.
  {
    const page = await open("/categories/mirrors/", 390, { hasTouch: true, isMobile: true });
    const at = () => page.locator(".tl-at").textContent();
    const name = () => page.locator(".tl-room[data-current] b").textContent();
    const first = await name();
    await page.waitForTimeout(2500);
    assert.equal(await at(), "01", "no autoplay");
    await page.locator('[data-move="1"]').tap();
    await page.waitForFunction(() => document.querySelector(".tl-at").textContent === "02");
    assert.notEqual(await name(), first);
    await page.locator('[data-move="1"]').press("ArrowLeft");
    await page.waitForFunction(() => document.querySelector(".tl-at").textContent === "01");
    await page.locator(".tl-opener").evaluate((opener) => {
      const touch = (x) => new Touch({ identifier: 1, target: opener, clientX: x, clientY: 200 });
      opener.dispatchEvent(new TouchEvent("touchstart", { touches: [touch(300)], changedTouches: [touch(300)], bubbles: true }));
      opener.dispatchEvent(new TouchEvent("touchend", { touches: [], changedTouches: [touch(100)], bubbles: true }));
    });
    await page.waitForFunction(() => document.querySelector(".tl-at").textContent === "02");
    // Leaving and coming back finds the same photograph.
    const second = await name();
    await page.locator("#collections h3 a").first().click();
    await page.waitForURL(/\/collections\//);
    await page.goBack();
    await page.waitForFunction((second) => document.querySelector(".tl-room[data-current] b")?.textContent === second, second);
    await page.close();
  }

  // The line, by keys; the filters, live, undone, applied, kept and taken out.
  {
    const page = await open("/en/categories/mirrors/");
    await page.locator('.tl-looks [data-look="all"]').focus();
    await page.keyboard.press("End");
    assert.equal(await page.evaluate(() => document.activeElement.dataset.look), "decorative");
    await page.keyboard.press("Home");
    await page.keyboard.press("ArrowRight");
    await page.keyboard.press("Enter");
    await page.waitForURL(/\?line=wall&view=products#browse$/);
    assert.equal(await page.locator('.tl-looks [aria-current="page"]').textContent(), "Wall mirrors");
    await page.locator(".tl-filter").click();
    const shown = () => page.locator(".tl-panel output").innerText();
    await page.waitForSelector(".tl-panel");
    const before = await shown();
    await page.getByLabel("Round").check();
    await page.waitForFunction((before) => document.querySelector(".tl-panel output").textContent !== before, before);
    assert.equal(await shown(), "(2)");
    assert.equal(await page.getByLabel("Metal").isDisabled(), true, "a choice nothing meets");
    await page.locator("[data-reset]").click();
    await page.waitForFunction((before) => document.querySelector(".tl-panel output").textContent === before, before);
    await page.keyboard.press("Escape");
    assert.equal(await page.locator(".tl-panel").count(), 0);
    assert.equal(await page.evaluate(() => document.activeElement.className), "tl-filter");
    assert.equal(query(page), "?line=wall&view=products", "Escape changes nothing");
    await page.locator(".tl-filter").click();
    await page.getByLabel("Round").check();
    await page.getByLabel("With LED").check();
    await page.waitForFunction(() => document.querySelector(".tl-panel output").textContent === "(2)");
    await page.locator(".tl-panel button[type=submit]").click();
    await settled(page, "?line=wall&view=products&shape=round&light=led");
    assert.deepEqual((await ids(page)).sort(), ["zz-mirror-orbit-orbit-m", "zz-mirror-split-split-m"]);
    await page.locator('[data-view="collections"]').click();
    await settled(page, "?line=wall&shape=round&light=led&view=collections");
    assert.deepEqual((await ids(page)).sort(), ["zz-mirror-orbit", "zz-mirror-split"]);
    // The other language, on the same selection; then back, step by step.
    await page.locator(".fh-lang").first().click();
    await page.waitForURL(/8\d+\/categories\/mirrors\/\?line=wall&shape=round&light=led&view=collections/);
    assert.equal(await page.locator('.tl-looks [aria-current="page"]').textContent(), "Τοίχου");
    assert.equal((await ids(page)).length, 2);
    await page.goBack();
    await page.waitForURL(/\/en\//);
    await page.goBack();
    await settled(page, "?line=wall&view=products&shape=round&light=led");
    await page.waitForFunction(() => document.querySelector("#collections article")?.dataset.id.endsWith("-m"));
    await page.locator("[data-chip]").first().click();
    await settled(page, "?line=wall&light=led&view=products");
    await page.close();
  }

  // One model of a collection left: its own photograph stands for the collection.
  {
    const page = await open("/categories/mirrors/?shape=oval&view=products");
    const own = await page.locator('[data-id^="zz-mirror-duo"] img').getAttribute("src");
    await page.goto(`${base}/categories/mirrors/?shape=oval&view=collections`);
    assert.equal(await page.locator('[data-id="zz-mirror-duo"] img').getAttribute("src"), own);
    await page.close();
  }

  // The next page, and Back to the place; a request that fails, and the way on.
  {
    const page = await open("/categories/mirrors/?view=products");
    await page.locator(".td-page a").click();
    await page.waitForFunction(() => document.querySelectorAll("#collections article").length > 24);
    const all = await ids(page);
    assert.equal(new Set(all).size, all.length);
    const last = page.locator("#collections h3 a").last();
    await last.scrollIntoViewIfNeeded();
    await page.waitForTimeout(400);
    const y = await page.evaluate(() => scrollY);
    await last.click();
    await page.waitForURL(/\/(?:products|collections)\//);
    await page.goBack();
    await page.waitForFunction((n) => document.querySelectorAll("#collections article").length === n, all.length);
    await page.waitForFunction((y) => Math.abs(scrollY - y) < 60, y);

    const held = await ids(page);
    await page.route("**/categories/mirrors/**", (route) => route.abort());
    await page.locator('[data-view="collections"]').click();
    await page.waitForSelector(".td-error:not([hidden])");
    assert.deepEqual(await ids(page), held, "a failure keeps the page");
    await page.unroute("**/categories/mirrors/**");
    await page.locator(".td-error a").click();
    await page.waitForFunction(() => document.querySelector('[data-view="collections"]').hasAttribute("aria-current"));
    assert.equal(await page.locator(".td-error").isVisible(), false);
    await page.close();
  }

  // The menu's kinds, and nothing found.
  {
    const page = await open("/");
    await page.locator("#menu-toggle").click();
    const row = page.locator(".fm-row", { has: page.locator(".fm-cat", { hasText: "Καθρέπτες" }) });
    // Every fold stands open from 1,051 px (core.js).
    if (!(await row.locator("details").evaluate((fold) => fold.open))) await row.locator("summary").click();
    await row.locator("li").last().waitFor({ state: "visible" });
    assert.deepEqual(await row.locator("li").allTextContents(), ["Τοίχου", "Οροφής", "Με ερμάριο", "Με ράφι", "Διακοσμητικοί"]);
    await shoot(page, "full-menu-1440-el");
    await row.locator("li a", { hasText: "Με ερμάριο" }).click();
    await page.waitForURL(/\/categories\/mirrors\/\?line=cabinet&view=products#browse$/);
    assert.deepEqual(await ids(page), ["zz-mirror-duo-duo-box-m"]);
    await page.goto(`${base}/categories/mirrors/?light=led&width=wide`);
    assert.equal(await page.locator(".td-empty").isVisible(), true);
    await page.locator(".td-empty a").click();
    await page.waitForURL(/\?view=products#browse$/);
    assert.equal((await ids(page)).length, 24);
    await page.close();
  }

  // Without script: a photograph, the line, the form and the later page all work.
  {
    const page = await open("/en/categories/mirrors/", 390, { javaScriptEnabled: false });
    assert.equal(await page.locator(".tl-room").isVisible(), true);
    await page.locator('[data-look="wall"]').click();
    await page.locator(".tl-filter").click();
    await page.getByLabel("Oval").check();
    await page.locator(".tl-panel button[type=submit]").click();
    assert.deepEqual(await ids(page), ["zz-mirror-duo-duo-plain-m"]);
    assert.match(query(page), /line=wall&view=products&shape=oval/);
    await page.goto(`${base}/en/categories/mirrors/`);
    await page.locator(".td-page a").click();
    assert.ok((await ids(page)).length > 0);
    await page.close();
  }
  assert.deepEqual(errors, []);
  console.log("mirrors: the published and the populated page hold");
} finally {
  // The site is left as it is published.
  wp("retire", "--max=120");
  wp("import");
  await browser.close();
}
