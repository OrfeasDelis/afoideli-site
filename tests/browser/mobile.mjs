// Optional browser smoke test on an imported review site. Uses Playwright and its Chromium installation.
// node tests/browser/mobile.mjs http://localhost:8090
// Uses fresh browser contexts. No form is submitted and no saved list survives the test.
import assert from "node:assert/strict";
import { createRequire } from "node:module";
import { pathToFileURL } from "node:url";
import { checkFilters } from "./phone-filter.mjs";

const examples = [
  ["ceramica-cielo-itaca-washbasin-suspended-cabinet-128", ".sp-option:has(input[name=basin]:not(:checked))", "bas"],
  ["fantini-nostromo-5002e804wf", ".tp-choice:has(input:enabled:not(:checked))", "fin"],
  ["florim-sensiterre-cubo", ".ps-choice:has(input:not(:checked))", "cod"],
];

export async function checkPhone(page, base, lang) {
  const prefix = base + (lang === "en" ? "/en" : "");
  const errors = [];
  page.on("pageerror", error => errors.push(error.message));
  const saved = () => page.evaluate(() => window.AFD.saved.items().map(item => item.href));
  const width = async () => assert(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), page.url());
  const go = async path => {
    await page.goto(prefix + path, { waitUntil: "domcontentloaded" });
    await page.evaluate(() => document.fonts.ready);
    await width();
  };
  const button = page.locator(".mobile-actions > button");
  const list = page.locator(".header-cluster button[aria-haspopup=dialog]:not(.hbtn--search)");
  const drawer = page.locator("#list-drawer");
  for (const [id, option, key] of examples) {
    await go("/products/" + id + "/");
    await button.waitFor();
    for (const control of [button, page.locator(".mobile-actions > a")]) {
      const box = await control.boundingBox();
      assert(box && box.width >= 44 && box.height >= 44 && box.y + box.height <= page.viewportSize().height + 1);
    }
    const before = await saved();
    const line = page.locator(".mobile-selection");
    const initial = await line.innerText();
    const label = async () => (await button.innerText()).replace(/\s+/g, " ").trim();
    assert.equal(await label(), lang === "en" ? "Add to list" : "Προσθήκη στη λίστα");
    await button.tap();
    assert.equal(await button.getAttribute("aria-pressed"), "true");
    assert.equal(await label(), lang === "en" ? "In your list" : "Στη λίστα");
    await page.locator(option).first().tap();
    assert.notEqual(await line.innerText(), initial);
    assert.equal(await button.getAttribute("aria-pressed"), "false");
    const query = new URL(page.url()).searchParams;
    assert(query.has(key));
    await button.tap();
    const choices = await saved();
    assert.equal(choices.length, before.length + 2);
    assert.equal(new URL(choices.at(-1), base).searchParams.get(key), query.get(key));
    await page.reload({ waitUntil: "domcontentloaded" });
    const phone = page.viewportSize();
    await page.setViewportSize({ width: 761, height: phone.height });
    await button.waitFor({ state: "detached" });
    await page.setViewportSize(phone);
    await button.waitFor();
    assert.deepEqual(await saved(), choices);
    assert.equal(await button.count(), 1);
    assert.equal(await button.getAttribute("aria-pressed"), "true");
    await list.tap();
    await drawer.locator(".ad-shortlist__item button").last().tap();
    await page.keyboard.press("Escape");
    assert(await list.evaluate(node => node === document.activeElement));
    assert.equal(await button.getAttribute("aria-pressed"), "false");
    await page.locator(".mobile-actions > a").tap();
    await page.locator("#enquiry textarea").waitFor();
    assert.equal(new URL(page.url()).hash, "#enquiry");
    // An action can still be behind the header on short sheets. It must leave the form clear.
    assert(await button.evaluate(node => {
      const row = node.closest(".mobile-actions").getBoundingClientRect();
      const form = document.querySelector("#enquiry").getBoundingClientRect();
      return row.bottom <= form.top + 1 && form.top < innerHeight && row.bottom < innerHeight / 2;
    }));
  }

  await go("/products/fantini-nostromo-5002e010b-4400m111a/");
  const pair = await page.locator(".tp-outer dd, .tp-built dd").allTextContents();
  assert.equal(pair.length, 2);
  assert((await page.locator(".mobile-selection").innerText()).includes(pair.join(" + ")));
  await page.emulateMedia({ reducedMotion: "reduce" });
  await go("/categories/tiles/");
  assert.equal(await button.count(), 0);
  await page.locator("#menu-toggle").tap();
  const exit = page.locator(".menu-panel .exit");
  await exit.waitFor();
  assert.equal(await page.locator(".menu-panel").evaluate(node => getComputedStyle(node).transitionDuration), "0s");
  assert((await exit.boundingBox()).width >= 44);
  await width();
  await exit.tap();
  await page.locator(".hbtn--search").tap();
  const search = page.locator("#header-search");
  await search.fill("Florim");
  await page.locator(".home-search [role=option]").first().waitFor();
  await search.fill("Itaca");
  assert.doesNotMatch(await page.locator(".home-search").innerText(), /Florim/i);
  await page.keyboard.press("Escape");
  assert.equal(await search.inputValue(), "");
  await page.keyboard.press("Escape");
  assert.equal(await search.count(), 0);

  await list.tap();
  const send = drawer.locator(".ad-drawer__foot a");
  await send.tap();
  await page.waitForURL(/\/contact\/?#enquiry$/);
  await page.locator(".ad-chip--context").first().waitFor();
  assert.equal(await page.locator(".ad-chip--context").count(), examples.length);
  await checkFilters(page, prefix);
  assert.deepEqual(errors, []);
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const base = new URL(process.argv[2]).href.replace(/\/$/, "");
  const { chromium } = createRequire(import.meta.url)("playwright");
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    for (const lang of ["el", "en"]) {
      for (const [width, height] of [[320, 568], [390, 844]]) {
        const page = await browser.newPage({ viewport: { width, height }, hasTouch: true, isMobile: true });
        await checkPhone(page, base, lang);
        await page.context().close();
        console.log(lang, width, "passed");
      }
    }
  } finally {
    await browser.close();
  }
}
