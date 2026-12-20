// «Add to board» on the product pages (D-161), in a browser, on an imported review site. No form is submitted.
//
//   node tests/browser/moodboards-add.mjs http://localhost:8092 [--shots=<folder>]
//
// From each family (a tile product sheet, a tile collection's article, a tap product, a sanitary product): the current
// choice added to board A and to board B as the page names it (D-126: the board's reference is the page's address and
// saved item); after a finish change, the new finish; a selection that is not one article added as a visual reference,
// said before adding; the parts of a sanitary product as one product's parts; reload and the other language keep it;
// a mixed board quotes only its exact products; the action works at 350 px; without script it is absent.
import assert from "node:assert/strict";
import { execSync } from "node:child_process";
import { mkdirSync } from "node:fs";
import { createRequire } from "node:module";
import { join } from "node:path";

const KEY = "afoideli:moodboards:1";
function playwright() {
  try {
    return createRequire(import.meta.url)("playwright");
  } catch {
    return createRequire(`${execSync("npm root -g", { encoding: "utf8" }).trim()}/`)("playwright");
  }
}
const results = [];
async function step(name, run) {
  try {
    await run();
    results.push(["ok  ", name]);
  } catch (error) {
    results.push(["FAIL", `${name} — ${String(error?.message || error).split("\n")[0].slice(0, 300)}`]);
  }
}
const boards = (page) => page.evaluate((key) => JSON.parse(localStorage.getItem(key) || "null"), KEY);
const all = async (page, b) => ((await boards(page))?.boards[b].layers) || [];

/** Opens the action, waits for its note, adds to a board; returns the note's text. */
async function addTo(page, board) {
  const action = page.locator(".mb-add").first();
  await action.scrollIntoViewIfNeeded();
  // A panel left open from an earlier addition closes first: the action asks again for the page's current choice.
  if ((await action.getAttribute("aria-expanded")) === "true") await action.click();
  await action.click();
  const panel = page.locator(".mb-add-panel").first();
  await panel.locator(".mb-add-boards button").first().waitFor({ timeout: 15000 });
  const note = await panel.locator(".mb-add-note").textContent();
  await panel.locator(".mb-add-boards button").nth(board).click();
  await panel.locator(".mb-add-view").waitFor();
  assert.match(await panel.locator("[role=status]").textContent(), /\S/);
  return note;
}

export async function checkAdd(base, options = {}) {
  const { chromium } = playwright();
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH || "/usr/bin/google-chrome" });
  try {
    await step("without script the action is absent", async () => {
      const context = await browser.newContext({ javaScriptEnabled: false });
      const page = await context.newPage();
      for (const path of ["/products/fantini-nostromo-24028436/", "/products/wow-design-aqua-aqua-decor/?cod=132904", "/collections/florim-sensiterre/"]) {
        await page.goto(base + path);
        assert.equal(await page.locator(".mb-add").count(), 0);
        assert.equal(await page.locator(".board-open:visible").count(), 0);
      }
      await context.close();
    });

    const context = await browser.newContext({ viewport: { width: 1280, height: 900 } });
    const page = await context.newPage();
    const errors = [];
    page.on("pageerror", (error) => errors.push(String(error)));
    await page.goto(`${base}/moodboards/`);
    await page.evaluate(() => localStorage.clear());

    await step("a tap product: the chosen finish to board A, as the page names it; after a finish change, the new one to board B", async () => {
      await page.goto(`${base}/products/fantini-nostromo-24028436/`);
      const finishes = page.locator('input[name="fin"]');
      await finishes.nth(1).evaluate((input) => input.closest("label")?.click() ?? input.click());
      await page.waitForFunction(() => /fin=/.test(location.search));
      const first = new URL(page.url());
      const note = await addTo(page, 0);
      assert.match(note, /\S/);
      const a = await all(page, 0);
      assert.equal(a.length, 1);
      assert.equal(a[0].choice.exact, true);
      assert.equal(a[0].choice.ref.href, first.pathname.replace(/\/$/u, "") + first.search);
      await finishes.nth(2).evaluate((input) => input.closest("label")?.click() ?? input.click());
      await page.waitForFunction((before) => location.search !== before, first.search);
      const second = new URL(page.url());
      await addTo(page, 1);
      const b = await all(page, 1);
      assert.equal(b.length, 1);
      assert.equal(b[0].choice.ref.href, second.pathname.replace(/\/$/u, "") + second.search);
      assert.notEqual(b[0].choice.id, a[0].choice.id);
      assert.equal((await all(page, 0))[0].choice.id, a[0].choice.id, "board A keeps its finish");
    });

    await step("a tile product sheet: its article to board A, with its code as its page saves it", async () => {
      await page.goto(`${base}/products/wow-design-aqua-aqua-decor/?cod=132904`);
      await addTo(page, 0);
      const layer = (await all(page, 0)).at(-1);
      assert.equal(layer.choice.exact, true);
      assert.equal(layer.choice.ref.code, "132904");
      assert.equal(layer.choice.ref.save, "wow-design-aqua-aqua-decor-132904");
    });

    await step("a tile collection's chosen article to board B", async () => {
      await page.goto(`${base}/collections/florim-sensiterre/`);
      const article = page.locator('#range input[name="article"]').first();
      await article.evaluate((input) => input.closest("label")?.click() ?? input.click());
      await page.waitForFunction(() => /cod=/.test(location.search));
      const code = new URL(page.url()).searchParams.get("cod");
      // v2 (D-180): the tile collection's own action at the tile picture, on the same selection route.
      assert.equal(await page.locator(".mb-add").count(), 0, "no second board action in the actions row");
      await page.locator(".board-open").click();
      const dialog = page.locator(".board-dialog");
      await dialog.locator(".board-pair button").first().waitFor({ timeout: 15000 });
      assert.equal(await dialog.locator(".reference").isHidden(), true, "an exact article is not called a visual reference");
      await dialog.locator('.board-pair button[data-board="1"]').click();
      await dialog.locator(".board-link").waitFor();
      await page.keyboard.press("Escape");
      const layer = (await all(page, 1)).at(-1);
      assert.equal(layer.entry.id, "florim-sensiterre");
      assert.equal(layer.choice.exact, true);
      assert.equal(layer.choice.ref.code, code);
      const here = new URL(page.url());
      assert.equal(layer.choice.ref.href, here.pathname.replace(/\/$/u, "") + here.search, "the article as the collection page saves it");
    });

    await step("a sanitary product: one part is a visual reference, said before adding; every part is one product's parts", async () => {
      const path = "/products/ceramica-cielo-teseo-140-ceramic-shelf-with-basins/";
      await page.goto(base + path);
      const keys = await page.locator("[data-key]").evaluateAll((sections) => sections.filter((s) => s.querySelector("input[type=radio]")).map((s) => [s.dataset.key, s.querySelector("input[type=radio]:not(:checked)")?.value || s.querySelector("input[type=radio]").value]));
      assert(keys.length >= 2, `parts: ${JSON.stringify(keys)}`);
      // One part chosen (the page's own partial address).
      await page.goto(`${base}${path}?${keys[0][0]}=${keys[0][1]}&sel=part`);
      const note = await addTo(page, 0);
      assert.match(note, /αναφορ|reference/i);
      const partial = (await all(page, 0)).at(-1);
      assert.equal(partial.choice.exact, false);
      assert.equal(partial.combo, null);
      await page.goto(`${base}${path}?${keys.map(([k, v]) => `${k}=${v}`).join("&")}`);
      await addTo(page, 1);
      const parts = (await all(page, 1)).filter((l) => l.combo);
      assert.equal(parts.length, keys.length);
      assert.equal(new Set(parts.map((l) => l.combo.id)).size, 1);
      const url = new URL(page.url());
      assert.equal(parts[0].combo.ref.href, url.pathname.replace(/\/$/u, "") + url.search.replace(/[?&]sel=part/u, ""));
    });

    await step("a sanitary product's selection is what its page saves: a washbasin with its lacquered cabinet, a WC in one finish, a part missing", async () => {
      // The page's own Save, read from the saved list, then taken back out.
      const pageSave = async () => {
        await page.evaluate(() => localStorage.removeItem(window.AFD.lib.savedList.SAVED_LIST_KEY));
        await page.reload();
        await page.locator(".sp-save").first().click();
        const ids = await page.evaluate(() => window.AFD.saved.items().map((i) => i.id));
        await page.evaluate(() => localStorage.removeItem(window.AFD.lib.savedList.SAVED_LIST_KEY));
        await page.reload();
        assert.equal(ids.length, 1, `saved: ${JSON.stringify(ids)}`);
        return ids[0];
      };
      const itaca = "/products/ceramica-cielo-itaca-washbasin-suspended-cabinet-128";
      await page.goto(`${base}${itaca}?bas=ceramic-fu&cab=lacquered-cabinet-tl`);
      const whole = await pageSave();
      const note = await addTo(page, 1);
      assert.match(note, /Όλα τα μέρη|Every part/);
      const parts = (await all(page, 1)).filter((l) => l.combo && l.combo.ref.save === whole);
      assert.equal(parts.length, 2, `the board's parts carry the page's saved item ${whole}`);
      assert.equal(parts[0].combo.ref.href, `${itaca}?bas=ceramic-fu&cab=lacquered-cabinet-tl`);
      // A part missing: the page saves some parts, the board places a visual reference.
      await page.goto(`${base}${itaca}?bas=ceramic-fu&sel=part`);
      assert.match(await pageSave(), /-part-bas-ceramic-fu$/u);
      const partial = await addTo(page, 1);
      assert.match(partial, /Δεν έχουν επιλεγεί όλα|Not every part/);
      assert.equal((await all(page, 1)).at(-1).choice.exact, false);
      // A WC in one finish: the product, exact, the same saved item as its page's.
      const wc = "/en/products/ceramica-cielo-itaca-wall-hung-rimless";
      await page.goto(`${base}${wc}?fin=essential-fu`);
      const wcSave = await pageSave();
      const wcNote = await addTo(page, 0);
      assert.doesNotMatch(wcNote, /part|reference/i);
      const layer = (await all(page, 0)).at(-1);
      assert.equal(layer.choice.exact, true);
      assert.equal(layer.choice.ref.save, wcSave);
      assert.equal(layer.choice.ref.href, `${wc}?fin=essential-fu`);
    });

    await step("reload and the other language keep both boards; a mixed board quotes only its exact products", async () => {
      const before = await boards(page);
      await page.goto(`${base}/en/moodboards/`);
      await page.locator(".mb-piece").first().waitFor();
      const after = await boards(page);
      assert.deepEqual(after.boards.map((b) => b.layers.map((l) => l.id)), before.boards.map((b) => b.layers.map((l) => l.id)));
      assert.equal(await page.locator(".mb-piece.is-retired").count(), 0);
      // Board A: two exact products and one reference.
      await page.locator(".mb-tabs .mb-tab").nth(0).click();
      const a = after.boards[0].layers;
      const exact = [...new Set(a.filter((l) => l.choice.exact).map((l) => l.choice.ref.save))];
      await page.evaluate(() => localStorage.removeItem(window.AFD.lib.savedList.SAVED_LIST_KEY));
      await page.reload();
      await page.locator(".mb-piece").first().waitFor();
      await page.locator(".mb-actions .mb-btn--dark").click();
      const saved = await page.evaluate(() => window.AFD.saved.items().map((i) => i.id));
      assert.deepEqual(saved.sort(), exact.sort(), JSON.stringify([saved, exact]));
      assert.match(await page.locator(".mb-scope").textContent(), /\S/);
      // Board B: the parts make one item.
      await page.locator(".mb-tabs .mb-tab").nth(1).click();
      await page.locator(".mb-actions .mb-btn--dark").click();
      const items = await page.evaluate(() => window.AFD.saved.items().map((i) => i.id));
      const combo = after.boards[1].layers.find((l) => l.combo)?.combo.ref.save;
      assert(items.includes(combo), "the parts saved as one item");
      assert.equal(items.filter((id) => id === combo).length, 1);
    });

    await step("the action at 350 px: reachable, 44 px, keyboard", async () => {
      await page.setViewportSize({ width: 350, height: 800 });
      await page.goto(`${base}/products/fantini-nostromo-24028436/`);
      const action = page.locator(".mb-add").first();
      await action.scrollIntoViewIfNeeded();
      const box = await action.boundingBox();
      assert(box && box.height >= 44 && box.x >= 0 && box.x + box.width <= 350, JSON.stringify(box));
      await action.focus();
      await page.keyboard.press("Enter");
      await page.locator(".mb-add-boards button").first().waitFor();
      assert.equal(await page.evaluate(() => document.activeElement?.closest(".mb-add-boards") !== null), true);
      if (options.shots) {
        mkdirSync(options.shots, { recursive: true });
        await page.screenshot({ path: join(options.shots, "add-to-board--el--350.png") });
      }
    });

    assert.deepEqual(errors, []);
    await context.close();
  } finally {
    await browser.close();
  }
  return results;
}

if (import.meta.url === `file://${process.argv[1]}`) {
  const base = (process.argv[2] || "http://localhost:8092").replace(/\/$/u, "");
  const args = Object.fromEntries(process.argv.slice(3).map((arg) => arg.replace(/^--/u, "").split("=")));
  const out = await checkAdd(base, { shots: args.shots });
  for (const [mark, name] of out) console.log(`${mark} ${name}`);
  const failed = out.filter(([mark]) => mark === "FAIL").length;
  console.log(`moodboards add: ${out.length - failed} of ${out.length} passed`);
  process.exit(failed ? 1 : 0);
}
