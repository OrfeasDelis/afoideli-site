// «Add to board» from a maker's collection previews (D-165), in a browser, on an imported review site. No form is
// submitted.
//
//   node tests/browser/moodboards-brand.mjs http://localhost:8092 [--shots=<folder>]
//
// Each card of /brands/<slug>/ offers the action for its index entry's default choice, said exact or a visual reference
// before adding: to board A and to board B; the two same-named Marble ranges of two makers as two entries; a maker of
// several categories; a photo-only collection's labelled photograph; cards drawn later; reload and the other language;
// nothing in the saved list, no board data sent, no editor script; 350 px, keyboard; absent without script.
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

export async function checkBrand(base, options = {}) {
  const { chromium } = playwright();
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH || "/usr/bin/google-chrome" });
  const card = (page, id) => page.locator(`.maker-range > li[data-collection="${id}"]`);
  /** Opens a card's action, waits for its note, adds to a board; returns the note's text. */
  async function addCard(page, id, board) {
    const action = card(page, id).locator(".mb-add");
    await action.scrollIntoViewIfNeeded();
    await action.click();
    const panel = card(page, id).locator(".mb-add-panel");
    await panel.locator(".mb-add-boards button").first().waitFor({ timeout: 15000 });
    const note = await panel.locator(".mb-add-note").textContent();
    await panel.locator(".mb-add-boards button").nth(board).click();
    await panel.locator(".mb-add-view").waitFor();
    assert.match(await panel.locator("[role=status]").textContent(), /\S/);
    return note;
  }
  const saved = (page) => page.evaluate(() => (window.AFD.saved && window.AFD.saved.items ? window.AFD.saved.items().length : 0));
  try {
    await step("without script the action is absent", async () => {
      const context = await browser.newContext({ javaScriptEnabled: false });
      const page = await context.newPage();
      for (const path of ["/brands/florim/", "/en/brands/fima/", "/brands/effe/"]) {
        await page.goto(base + path);
        assert.equal(await page.locator(".mb-add").count(), 0);
        assert(await page.locator(".maker-range > li[data-collection] > a, a.maker-slide[data-collection]").count() > 0);
      }
      await context.close();
    });

    const context = await browser.newContext({ viewport: { width: 1280, height: 900 } });
    const page = await context.newPage();
    const errors = [];
    const asked = [];
    page.on("pageerror", (error) => errors.push(String(error)));
    page.on("request", (request) => { if (request.url().includes("/wp-json/")) asked.push(request); });
    await page.goto(`${base}/moodboards/`);
    await page.evaluate(() => localStorage.clear());

    await step("a maker's page loads the action, not the editor; each card keeps its link and has no save", async () => {
      await page.goto(`${base}/brands/florim/`);
      const scripts = await page.locator("script[src]").evaluateAll((list) => list.map((s) => new URL(s.src).pathname));
      assert(scripts.some((s) => s.endsWith("/moodboards-add.js")));
      assert(!scripts.some((s) => s.endsWith("/moodboards.js")), "the editor is not loaded");
      const cards = page.locator(".maker-range > li[data-collection]");
      assert.equal(await cards.locator(".mb-add").count(), await cards.count());
      assert.equal(await cards.locator('[data-afd="SaveToggle"], .site-savebtn').count(), 0);
    });

    await step("a preview to board A, said before adding; nothing enters the saved list", async () => {
      await page.goto(`${base}/brands/florim/#q=marble`);
      await card(page, "florim-marble").locator(".mb-add").waitFor();
      const note = await addCard(page, "florim-marble", 0);
      assert.match(note, /\S/);
      const layer = (await all(page, 0)).at(-1);
      assert.equal(layer.entry.id, "florim-marble");
      assert.equal(layer.choice.type, "tile-sample");
      assert.equal(await saved(page), 0);
    });

    await step("the other Marble, of another maker, to board B: a different entry", async () => {
      await page.goto(`${base}/brands/wow-design/#q=marble`);
      await card(page, "wow-design-marble").locator(".mb-add").waitFor();
      await addCard(page, "wow-design-marble", 1);
      const a = (await all(page, 0)).map((l) => l.entry.id);
      const b = (await all(page, 1)).map((l) => l.entry.id);
      assert(a.includes("florim-marble") && b.includes("wow-design-marble"));
      assert.notEqual(a.at(-1), b.at(-1));
    });

    await step("a maker of several categories: a card after choosing a category, as the server answers it", async () => {
      await page.goto(`${base}/brands/ceramica-cielo/`);
      const category = page.locator(".maker-categories button[value]:not([value=''])").first();
      if (await category.count()) await category.click();
      const first = page.locator(".maker-range > li[data-collection]").first();
      const id = await first.getAttribute("data-collection");
      const answer = await (await page.request.get(`${base}/wp-json/afd/v1/moodboards/selection?lang=el&collection=${id}&preview=1`)).json();
      const note = await addCard(page, id, 0);
      const layer = (await all(page, 0)).at(-1);
      assert.equal(layer.entry.id, id);
      assert.equal(layer.choice.id, answer.choices[0].id);
      assert.equal(layer.choice.exact, answer.exact);
      assert.match(note, answer.exact ? /συγκεκριμένο προϊόν/ : /οπτική αναφορά/);
    });

    await step("a collection other than tiles opens on its labelled collection photograph, said to be a visual reference (D-166)", async () => {
      for (const [path, id] of [["/brands/ceramica-cielo/#q=itaca", "ceramica-cielo-itaca"], ["/en/brands/ceramica-flaminia/", "ceramica-flaminia-app"], ["/brands/fantini/", "fantini-nostromo"]]) {
        await page.goto(`${base}${path}`);
        const holder = page.locator(`.maker-range > li[data-collection="${id}"] .mb-add, .mb-add-room .mb-add`).first();
        await holder.waitFor();
        const inCard = await card(page, id).count();
        let note;
        if (inCard) {
          note = await addCard(page, id, 1);
        } else {
          await holder.click();
          const panel = page.locator(".mb-add-room .mb-add-panel");
          await panel.locator(".mb-add-boards button").first().waitFor();
          note = await panel.locator(".mb-add-note").textContent();
          await panel.locator(".mb-add-boards button").nth(1).click();
          await panel.locator(".mb-add-view").waitFor();
        }
        assert.match(note, /αναφορά|reference/i, `${id}: ${note}`);
        const layer = (await all(page, 1)).at(-1);
        assert.equal(layer.entry.id, id);
        assert.equal(layer.choice.id, "cover");
        assert.equal(layer.choice.type, "collection-photo");
        assert.equal(layer.choice.labelled, true);
        assert.equal(layer.choice.exact, false);
      }
      // A tile collection is unchanged: its field tile's sample.
      await page.goto(`${base}/brands/florim/#q=marble`);
      await card(page, "florim-marble").locator(".mb-add").waitFor();
      await addCard(page, "florim-marble", 1);
      assert.equal((await all(page, 1)).at(-1).choice.type, "tile-sample");
      assert.equal(await saved(page), 0);
    });

    await step("a photo-only collection: its labelled collection photograph, as a visual reference", async () => {
      await page.goto(`${base}/en/brands/fima/`);
      const note = await addCard(page, "fima-slide", 1);
      assert.match(note, /reference/i);
      const layer = (await all(page, 1)).at(-1);
      assert.equal(layer.choice.type, "collection-photo");
      assert.equal(layer.choice.labelled, true);
      assert.equal(layer.choice.exact, false);
    });

    await step("cards the page draws later («More») get the action too", async () => {
      await page.goto(`${base}/brands/florim/`);
      const before = await page.locator(".maker-range > li[data-collection]").count();
      await page.locator(".maker-next button").click();
      await page.waitForFunction((n) => document.querySelectorAll(".maker-range > li[data-collection]").length > n, before);
      const cards = page.locator(".maker-range > li[data-collection]");
      await page.waitForFunction(() => [...document.querySelectorAll(".maker-range > li[data-collection]")].every((li) => li.querySelector(".mb-add")));
      const last = await cards.last().getAttribute("data-collection");
      await addCard(page, last, 0);
      assert.equal((await all(page, 0)).at(-1).entry.id, last);
    });

    await step("reload and the other language keep both boards; no board data was sent", async () => {
      const before = await boards(page);
      await page.goto(`${base}/en/moodboards/`);
      await page.locator(".mb-piece").first().waitFor();
      const after = await boards(page);
      assert.deepEqual(after.boards.map((b) => b.layers.map((l) => l.id)), before.boards.map((b) => b.layers.map((l) => l.id)));
      assert.equal(await page.locator(".mb-piece.is-retired").count(), 0);
      await page.goto(`${base}/brands/florim/`);
      assert.equal(await saved(page), 0);
      for (const request of asked.filter((r) => r.url().includes("/moodboards/selection"))) {
        const keys = [...new URL(request.url()).searchParams.keys()].sort();
        assert.deepEqual(keys, ["collection", "lang", "preview", "sel", "v"], request.url());
        assert.equal(request.method(), "GET");
        assert.equal(request.postData(), null);
      }
    });

    await step("a maker of one collection: the action for its room; at 350 px reachable, 44 px, keyboard, announced", async () => {
      await page.setViewportSize({ width: 350, height: 800 });
      await page.goto(`${base}/brands/effe/`);
      assert.equal(await page.locator(".maker-range").count(), 0);
      const room = await page.locator(".maker-slide[data-collection]").first().getAttribute("data-collection");
      const action = page.locator(".mb-add-room .mb-add");
      await action.scrollIntoViewIfNeeded();
      const box = await action.boundingBox();
      assert(box && box.height >= 44 && box.x >= 0 && box.x + box.width <= 350, JSON.stringify(box));
      assert.match(await action.getAttribute("aria-label"), /·/);
      await action.focus();
      await page.keyboard.press("Enter");
      await page.locator(".mb-add-room .mb-add-boards button").first().waitFor();
      assert.equal(await page.evaluate(() => document.activeElement?.closest(".mb-add-boards") !== null), true);
      await page.keyboard.press("Enter");
      await page.locator(".mb-add-room .mb-add-view").waitFor();
      assert.match(await page.locator(".mb-add-room .mb-add-status").textContent(), /σύνθεση/);
      assert.equal((await all(page, 0)).at(-1).entry.id, room);
      if (options.shots) {
        mkdirSync(options.shots, { recursive: true });
        await page.screenshot({ path: join(options.shots, "brand-add-to-board--el--350.png") });
      }
      await page.goto(`${base}/brands/florim/#q=marble`);
      const cardAction = card(page, "florim-marble").locator(".mb-add");
      await cardAction.scrollIntoViewIfNeeded();
      const cardBox = await cardAction.boundingBox();
      assert(cardBox && cardBox.height >= 44 && cardBox.x + cardBox.width <= 350, JSON.stringify(cardBox));
      assert.equal(await saved(page), 0);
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
  const out = await checkBrand(base, { shots: args.shots });
  for (const [mark, name] of out) console.log(`${mark} ${name}`);
  const failed = out.filter(([mark]) => mark === "FAIL").length;
  console.log(`moodboards brand: ${out.length - failed} of ${out.length} passed`);
  process.exit(failed ? 1 : 0);
}
