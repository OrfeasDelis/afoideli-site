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

// Each shortcut describes the actual checked option, even after a language or viewport change.
async function checkPartLinks(page) {
  const links = page.locator(".mobile-actions .sp-finish-links a");
  assert.equal(await links.count(), 2);
  for (const part of ["basin", "cabinet"]) {
    const link = page.locator(`.sp-finish-links a[href="#part-${part}"]`);
    const current = page.locator(`.sp-option:has(input[name=${part}]:checked)`);
    const name = await current.locator(".sp-name").textContent();
    assert.equal(await link.locator(".sp-link-value").textContent(), name);
    const sample = current.locator(".sp-sample:not([hidden]) img");
    if (await sample.count()) assert.equal(await link.locator("img").getAttribute("src"), await sample.getAttribute("src"));
    const hit = await link.boundingBox();
    assert(hit && hit.height >= 44 && hit.width >= 44);
    const before = page.url();
    await link.tap();
    assert.equal(page.url(), before);
    assert(await current.locator("input").evaluate(radio => {
      const box = radio.getBoundingClientRect();
      const top = document.querySelector("header.header").getBoundingClientRect().bottom;
      const bottom = document.querySelector(".mobile-actions").getBoundingClientRect().top;
      return document.activeElement === radio && box.top >= top - 1 && box.bottom <= bottom + 1;
    }));
  }
}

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
  const list = page.locator("header button.fh-saved");
  const drawer = page.locator("#list-drawer");
  for (const [id, option, key] of examples) {
    await go("/products/" + id + "/");
    await button.waitFor();
    for (const control of [button, page.locator(".mobile-actions > a")]) {
      const box = await control.boundingBox();
      assert(box && box.width >= 44 && box.height >= 44 && box.y + box.height <= page.viewportSize().height + 1);
    }
    const before = await saved();
    assert.equal(await page.locator(".mobile-actions > .mobile-selection").count(), 0);
    const initial = await button.getAttribute("aria-description");
    if (key === "bas") await checkPartLinks(page);
    if (key === "cod") {
      const choices = page.locator(".ps-choice");
      assert.equal(await choices.count(), 2);
      assert(await choices.evaluateAll(options => options.every(option =>
        option.querySelector(".ps-thumbnail img")?.getAttribute("src") === option.querySelector("input").dataset.photo
      )));
    }
    const label = async () => (await button.innerText()).replace(/\s+/g, " ").trim();
    assert.equal(await label(), lang === "en" ? "Add to list" : "Προσθήκη στη λίστα");
    await button.tap();
    assert.equal(await button.getAttribute("aria-pressed"), "true");
    assert.equal(await label(), lang === "en" ? "In your list" : "Στη λίστα");
    const view = page.getByRole("button", { name: lang === "en" ? "View list" : "Προβολή λίστας", exact: true });
    const badge = list.locator(".header-count");
    assert.equal(await badge.innerText(), String(before.length + 1));
    const hit = await view.boundingBox();
    assert(hit && hit.height >= 44 && hit.width >= 44);
    await width();
    await view.tap();
    const last = drawer.locator(".ad-shortlist__choice").last();
    const selected = await page.evaluate(() => window.AFD.saved.items().at(-1));
    assert(selected.sel && selected.href);
    assert.equal(await last.locator(".ad-shortlist__selection").textContent(), selected.sel);
    assert.equal(await last.getAttribute("href"), await page.evaluate(path => window.AFD.url(path), selected.href));
    assert(await view.isHidden());
    await page.keyboard.press("Escape");
    assert(await button.evaluate(node => node === document.activeElement));
    await page.locator(option).first().tap();
    assert.notEqual(await button.getAttribute("aria-description"), initial);
    if (key === "bas") await checkPartLinks(page);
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
  assert.equal(await page.locator(".mobile-selection").count(), 0);
  assert(pair.every(reference => reference.trim()));
  await page.emulateMedia({ reducedMotion: "reduce" });
  await go("/categories/tiles/");
  assert.equal(await button.count(), 0);
  // v2 (D-185): no Save plus on a collection; the product's plus on its picture.
  assert.equal(await page.locator(".td-card:not(.td-product) .td-save").count(), 0);
  await page.locator('[data-kind="products"]').tap();
  const card = page.locator(".td-product:visible .td-save").first();
  const mark = card.locator("svg path");
  const plus = await mark.getAttribute("d");
  await card.tap();
  assert.equal(await card.getAttribute("aria-pressed"), "true");
  assert.notEqual(await mark.getAttribute("d"), plus);
  assert(await card.locator("svg").evaluate(node => getComputedStyle(node).animationName === "none"));
  await card.tap();
  assert.equal(await mark.getAttribute("d"), plus);
  assert.equal((await saved()).length, examples.length);
  // The v2 menu (D-131): a modal dialog, opened without animation under reduced motion, closed by its button.
  await page.emulateMedia({ reducedMotion: "reduce" });
  await page.locator("#menu-toggle").tap();
  const exit = page.locator("#menu-panel .fm-x");
  await exit.waitFor();
  assert.equal(await page.locator("#menu-panel").evaluate(node => node.open && getComputedStyle(node).animationName), "none");
  assert((await exit.boundingBox()).width >= 44);
  await width();
  await exit.tap();
  assert.equal(await page.locator("#menu-panel").evaluate(node => node.open), false);
  await page.emulateMedia({ reducedMotion: "no-preference" });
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
  await page.waitForURL(url => /\/contact\/?$/.test(url.pathname) && url.hash === "#enquiry"
    && url.searchParams.get("type") === "project" && url.searchParams.get("quote") === "1");
  await page.locator('#enquiry input[name="type"][value="project"]:checked').waitFor({ state: "attached" });
  await page.locator("#enquiry input[name=item]").first().waitFor({ state: "attached" });
  assert.equal(await page.locator("#enquiry input[name=item]").count(), examples.length);
  assert.equal(await page.locator("#enquiry .ad-chiprow").count(), 0);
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
