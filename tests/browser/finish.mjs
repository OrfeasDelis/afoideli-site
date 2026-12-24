// The finish and motion layer (D-214) on an imported review site.
// CHROMIUM_PATH=… node tests/browser/finish.mjs http://localhost:8088
import assert from "node:assert/strict";
import { createRequire } from "node:module";
import { pathToFileURL } from "node:url";

const OPENERS = ["/collections/florim-sensiterre/", "/collections/fantini-nostromo/", "/collections/ceramica-cielo-enjoy/",
  "/collections/euval-matheria/", "/collections/original-parquet-impregnati/", "/collections/mutina-emisferi/",
  "/collections/scavolini-poetica/", "/collections/tubes-terre/", "/brands/mutina/",
  "/products/fantini-nostromo-5002e013b-4400m111a/", "/products/mutina-emisferi-element/",
  "/categories/sanitary/", "/products/ceramica-cielo-itaca-wall-hung-rimless/", "/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128/"];
const waiting = page => page.locator(".mv-wait").count();
const named = page => page.evaluate(() => [...document.querySelectorAll("img")]
  .filter(img => img.offsetWidth > 0 && getComputedStyle(img).viewTransitionName === "afd-photo").length);

export async function checkFinish(browser, base) {
  const context = await browser.newContext({ viewport: { width: 1280, height: 800 } });
  const page = await context.newPage();
  const errors = [];
  page.on("pageerror", error => errors.push(error.message));

  // A photograph below the first screen waits, and is laid once it is in view.
  for (const path of ["/", "/en/", "/categories/tiles/", "/collections/"]) {
    await page.goto(base + path);
    assert(await waiting(page) > 0, path);
    for (let y = 0; y < await page.evaluate(() => document.documentElement.scrollHeight); y += 500) {
      await page.evaluate(to => scrollTo(0, to), y);
      await page.waitForTimeout(120);
    }
    await page.waitForFunction(() => document.querySelectorAll(".mv-wait").length === 0, null, { timeout: 15000 });
  }

  // The opener's name stands once on a page, or the browser gives the move up.
  for (const path of OPENERS) {
    await page.goto(base + path, { waitUntil: "domcontentloaded" });
    assert.equal(await named(page), 1, path);
  }

  // A new colour and a gallery's next photograph: the copy of the old one goes when the new one is laid.
  // The tiles' picker lays its own picture, in the same way.
  await page.goto(base + "/collections/florim-sensiterre/");
  await page.locator(".pk-swatch").nth(4).click();
  await page.waitForFunction(() => { const all = document.querySelectorAll(".pk-img"); return all.length === 1 && all[0].src.includes("781534"); });
  await page.goto(base + "/collections/original-parquet-impregnati/");
  await page.locator(".tc-sample").scrollIntoViewIfNeeded();
  await page.locator(".tc-slab:not(:has(input:checked))").first().click();
  await page.waitForSelector(".tc-sample .mv-old", { state: "attached" });
  await page.waitForFunction(() => document.querySelector(".mv-old") === null);
  assert.equal(await page.locator(".tc-sample img").count(), 1);
  await page.goto(base + "/collections/scavolini-poetica/");
  await page.locator(".s-counter button").nth(1).click();
  await page.waitForSelector(".s-view .mv-old", { state: "attached" });
  await page.waitForFunction(() => document.querySelector(".mv-old") === null);

  // The photograph tapped leads to the opener.
  await context.addInitScript(() => addEventListener("pagereveal", ({ viewTransition: move }) => {
    move?.ready.then(() => {
      window.moved = document.getAnimations().map(item => item.effect.pseudoElement).filter(name => /afd-photo/.test(name || ""));
    }, () => {});
  }));
  await page.goto(base + "/categories/taps/");
  await page.locator("#collections .ad-card__name a").first().click();
  await page.waitForURL(/\/collections\//);
  await page.waitForFunction(() => window.moved?.includes("::view-transition-new(afd-photo)") && window.moved.includes("::view-transition-old(afd-photo)"));
  assert.deepEqual(errors, []);
  await context.close();

  // Under reduced motion, and without script, no photograph waits.
  for (const options of [{ reducedMotion: "reduce" }, { javaScriptEnabled: false }]) {
    const calm = await browser.newContext({ viewport: { width: 1280, height: 800 }, ...options });
    const still = await calm.newPage();
    for (const path of ["/", "/categories/tiles/"]) {
      await still.goto(base + path);
      assert.equal(await waiting(still), 0, path);
    }
    await calm.close();
  }
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const require = createRequire(import.meta.url);
  const { chromium } = require("playwright");
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    await checkFinish(browser, new URL(process.argv[2]).href.replace(/\/$/u, ""));
    console.log("ok: finish");
  } finally {
    await browser.close();
  }
}
