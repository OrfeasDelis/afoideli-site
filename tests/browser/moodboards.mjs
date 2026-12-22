// The Moodboards page in a browser (D-146, docs/design/pages/MOODBOARDS.md), on an imported review site. No form is
// submitted. Each check starts from empty storage.
//
//   node tests/browser/moodboards.mjs http://localhost:8092 [--shots=<folder>] [--reference=<folder>]
//
// It checks: the first HTML without script (one H1, one batch of cards as links, a next-page link, no board); the same
// collection placed twice in two finishes (Florim Earthtech in Desert Flakes and Carbon Ground), kept through a reload
// and a change of language, each layer's finish changed on its own; a mixed board whose list and quote take only its
// exact products; a saved choice the catalogue no longer holds, flagged and kept with the other layers untouched; a
// board arranged with the keyboard alone; and screenshots at 350, 390, 768 and 1440 px in both languages.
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
const layers = async (page, b = null) => {
  const state = await boards(page);
  return state ? state.boards[b ?? state.active].layers : [];
};

/** Adds the first matching finish found by the picker's search. */
async function addBySearch(page, words) {
  await page.locator(".mb-tools .mb-btn--dark").click();
  const dialog = page.locator("dialog.mb-dialog--picker");
  await dialog.locator("input[type=search]").fill(words);
  const first = dialog.locator(".mb-grid > li > .mb-pick").first();
  await first.waitFor({ timeout: 15000 });
  await page.waitForTimeout(400);
  await dialog.locator(".mb-grid > li > .mb-pick").first().click();
  await dialog.waitFor({ state: "detached" });
}

export async function checkMoodboards(base, options = {}) {
  const { chromium } = playwright();
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH || "/usr/bin/google-chrome" });
  try {
    // ------------------------------------------------------------------------------------- no script
    await step("the first HTML, without script: one H1, one batch of plain links, the next page, no board", async () => {
      const context = await browser.newContext({ javaScriptEnabled: false });
      const page = await context.newPage();
      for (const prefix of ["", "/en"]) {
        const response = await page.goto(`${base}${prefix}/moodboards/`);
        assert.equal(response.status(), 200);
        assert.equal(await page.locator("h1").count(), 1);
        assert.equal(await page.locator(".mb-card a.mb-card-link").count(), 24);
        assert.equal(await page.locator("[data-mb-next]").count(), 1);
        assert.equal(await page.locator(".mb-piece").count(), 0);
        assert.equal(await page.locator("[data-mb-noscript]").isVisible(), true);
        const next = await page.locator("[data-mb-next]").getAttribute("href");
        const second = await page.goto(next);
        assert.equal(second.status(), 200);
        assert(await page.locator(".mb-card").count() > 0);
        // The plain form filters on the server.
        await page.goto(`${base}${prefix}/moodboards/?brand=fantini`);
        const brands = await page.locator(".mb-card-brand").allTextContents();
        assert(brands.length > 0 && brands.every((b) => /fantini/i.test(b)), brands.join("|"));
        assert.equal(await page.locator('meta[name="robots"][content*="noindex"]').count(), 1);
      }
      await context.close();
    });

    const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();
    const errors = [];
    page.on("pageerror", (error) => errors.push(String(error)));
    await page.goto(`${base}/moodboards/`);
    await page.evaluate(() => localStorage.clear());
    await page.reload();
    await page.locator(".mb-panel .mb-tabs").waitFor();

    // ------------------------------------------------------------------------- one range, two finishes
    await step("Florim Earthtech placed twice, in Desert Flakes and Carbon Ground: two layers, independent", async () => {
      await addBySearch(page, "earthtech desert flakes");
      await addBySearch(page, "earthtech carbon ground");
      let now = await layers(page);
      assert.equal(now.length, 2);
      assert.deepEqual(now.map((l) => l.entry.id), ["florim-earthtech", "florim-earthtech"]);
      assert.notEqual(now[0].id, now[1].id);
      assert.match(now[0].choice.label, /desert.flakes/i);
      assert.match(now[1].choice.label, /carbon.ground/i);
      await page.reload();
      await page.locator(".mb-piece").first().waitFor();
      assert.equal(await page.locator(".mb-piece").count(), 2);
      await page.goto(`${base}/en/moodboards/`);
      await page.locator(".mb-piece").first().waitFor();
      now = await layers(page);
      assert.equal(now.length, 2);
      assert.match(now[0].choice.label, /desert.flakes/i);
      // Each layer's finish changes alone.
      const second = now[1].id;
      await page.locator(`.mb-piece[data-layer="${second}"]`).focus();
      await page.keyboard.press("F2");
      const finishes = page.locator("dialog.mb-dialog--finishes");
      await finishes.locator(".mb-grid .mb-pick").first().waitFor({ timeout: 15000 });
      const picked = await finishes.locator(".mb-grid .mb-pick strong").first().textContent();
      await finishes.locator(".mb-grid .mb-pick").first().click();
      now = await layers(page);
      assert.equal(now.find((l) => l.id === second).choice.label, picked);
      assert.match(now.find((l) => l.id !== second).choice.label, /desert.flakes/i);
      assert.notEqual(picked, "Carbon_Ground");
    });

    // ------------------------------------------------------------------------------ keyboard alone
    await step("a layer arranged with the keyboard alone: move, resize, restack, undo", async () => {
      const before = await layers(page);
      const id = before[0].id;
      await page.locator(`.mb-piece[data-layer="${id}"]`).focus();
      for (let i = 0; i < 3; i++) await page.keyboard.press("ArrowRight");
      await page.keyboard.press("ArrowDown");
      const moved = (await layers(page)).find((l) => l.id === id);
      await page.keyboard.press("+");
      await page.keyboard.press("]");
      const after = (await layers(page)).find((l) => l.id === id);
      const start = before.find((l) => l.id === id);
      assert(moved.x > start.x && moved.y > start.y, `moved ${JSON.stringify([start.x, start.y, moved.x, moved.y])}`);
      assert(after.w > start.w, "resized");
      assert(after.z > start.z || before.length === 1, "restacked");
      assert.match(await page.locator(".mb-panel [role=status]").textContent(), /\S/);
      await page.keyboard.press("Control+z");
      const undone = (await layers(page)).find((l) => l.id === id);
      assert.notDeepEqual([undone.x, undone.y, undone.w, undone.z], [after.x, after.y, after.w, after.z]);
      // Every action has a button of its own, reachable with Tab.
      assert(await page.locator(".mb-dock button").count() >= 10);
    });

    // ------------------------------------------------------------------------ focus is not selection
    await step("Tab passes over the other layers to the dock with the selection kept; focus stays after Pin, Undo, Remove", async () => {
      const before = await layers(page);
      const first = before[0];
      await page.locator(`.mb-piece[data-layer="${first.id}"]`).focus();
      await page.keyboard.press("Space");
      // Tab past every later layer to the dock's Duplicate.
      let guard = 0;
      while ((await page.evaluate(() => document.activeElement?.getAttribute("data-act"))) !== "copy" && guard++ < 40) await page.keyboard.press("Tab");
      await page.keyboard.press("Enter");
      const after = await layers(page);
      const copy = after.find((l) => !before.some((b) => b.id === l.id));
      assert(copy, "a copy was made");
      assert.equal(copy.entry.id, first.entry.id, "the dock duplicated the layer selected, not the last one tabbed over");
      // Pin from the dock: focus stays on Pin.
      guard = 0;
      while ((await page.evaluate(() => document.activeElement?.getAttribute("data-act"))) !== "pin" && guard++ < 40) await page.keyboard.press("Tab");
      await page.keyboard.press("Enter");
      assert.equal(await page.evaluate(() => document.activeElement?.getAttribute("data-act")), "pin");
      assert.equal((await layers(page)).find((l) => l.id === copy.id).pinned, true, "the selected copy is pinned");
      await page.keyboard.press("Enter");
      // Undo with focus on the copy: the copy goes, focus lands on a control, not the page.
      await page.locator(`.mb-piece[data-layer="${copy.id}"]`).focus();
      await page.keyboard.press("Control+z");
      await page.keyboard.press("Control+z");
      await page.keyboard.press("Control+z");
      assert.equal((await layers(page)).some((l) => l.id === copy.id), false);
      assert.notEqual(await page.evaluate(() => document.activeElement?.tagName), "BODY");
      // Redo brings it back; remove it with Delete: focus lands on a control.
      const again = page.locator(".mb-caption .mb-tool").nth(1);
      await again.click();
      await again.click();
      const back = (await layers(page)).find((l) => l.id === copy.id);
      if (back) {
        await page.locator(`.mb-piece[data-layer="${copy.id}"]`).focus();
        await page.keyboard.press("Delete");
        assert.notEqual(await page.evaluate(() => document.activeElement?.tagName), "BODY");
      }
      assert.equal(await page.locator(".mb-caption .mb-tool--wide").getAttribute("aria-label") !== null, true, "Arrange keeps its name when its text is hidden");
    });

    // --------------------------------------------------------------- no size or code on any surface
    await step("no size and no article code on the board, in the rows, the finish dialog or Compare (tap, tile, sanitary)", async () => {
      const measure = /\d+(?:[.,]\d+)?\s*["″]?\s*[x×]\s*\d+|\d+(?:[.,]\d+)?\s*(?:mm|cm)(?![\p{L}\p{N}])|(?:^|\s)(?=[\p{L}\p{N}.\-\/]*(?:\p{N}[^\p{N}\s]*){3})[\p{L}\p{N}.\-\/]{4,}/u;
      await addBySearch(page, "nostromo matt gun metal");
      await addBySearch(page, "teseo");
      const texts = [];
      texts.push(...(await page.locator(".mb-piece").evaluateAll((els) => els.map((el) => el.getAttribute("aria-label") || ""))));
      texts.push(...(await page.locator(".mb-layer").allTextContents()));
      for (const which of ["nostromo", "earthtech", "teseo"]) {
        const id = (await layers(page)).find((l) => l.entry.id.includes(which))?.id;
        if (!id) continue;
        await page.locator(`.mb-piece[data-layer="${id}"]`).focus();
        await page.keyboard.press("F2");
        const dialog = page.locator("dialog.mb-dialog--finishes");
        await dialog.locator(".mb-grid .mb-pick, .mb-note").first().waitFor({ timeout: 15000 });
        await page.waitForTimeout(300);
        texts.push(...(await dialog.locator(".mb-pick").evaluateAll((els) => els.map((el) => `${el.getAttribute("aria-label")} ${el.textContent}`))));
        await page.keyboard.press("Escape");
      }
      // Compare is offered once both boards hold something (D-218): board B holds board A's materials for a moment.
      assert.equal(await page.locator(".mb-tabs .mb-link").isVisible(), false);
      const fill = (from) => page.evaluate(([key, b]) => {
        const all = JSON.parse(localStorage.getItem(key));
        all.boards[1].layers = b === null ? [] : all.boards[b].layers;
        localStorage.setItem(key, JSON.stringify(all));
      }, [KEY, from]);
      await fill(0);
      await page.reload();
      await page.locator(".mb-tabs .mb-link").click();
      texts.push(await page.locator("dialog.mb-dialog--compare").textContent());
      texts.push(...(await page.locator("dialog.mb-dialog--compare [aria-label]").evaluateAll((els) => els.map((el) => el.getAttribute("aria-label")))));
      await page.keyboard.press("Escape");
      await fill(null);
      await page.reload();
      const bad = texts.filter((t) => measure.test(t));
      assert.deepEqual(bad, []);
    });

    // ------------------------------------------------------------------------------- a mixed board
    await step("a mixed board: only its exact products enter the list and the quote", async () => {
      await page.locator(".mb-tabs .mb-tab").nth(1).click();
      await addBySearch(page, "nostromo chrome");
      // A photo-only collection: its labelled photograph, a visual reference.
      await page.locator(".mb-tools .mb-btn--dark").click();
      const dialog = page.locator("dialog.mb-dialog--picker");
      await dialog.locator("input[type=search]").fill("collage");
      await dialog.locator(".mb-grid > li > .mb-pick").first().waitFor();
      await page.waitForTimeout(400);
      await dialog.locator(".mb-grid > li > .mb-pick").first().click();
      await dialog.locator(".mb-grid .mb-pick").first().waitFor();
      await dialog.locator(".mb-grid .mb-pick").first().click();
      const board = await layers(page, 1);
      assert.equal(board.length, 2);
      const exact = board.filter((l) => l.choice.exact);
      assert.equal(exact.length, 1);
      assert.equal(board.find((l) => !l.choice.exact).choice.type, "collection-photo");
      // One of the board's materials is a product, the other a photograph: the actions are there, with the one line that says so.
      assert.equal(await page.locator(".mb-actions").isVisible(), true);
      assert.equal(await page.locator(".mb-actions + .mb-note").isVisible(), true);
      await page.evaluate(() => window.AFD.saved.store.load());
      const listBefore = await page.evaluate(() => window.AFD.saved.items().map((i) => i.id));
      await page.locator(".mb-actions button.mb-btn").click();
      const listAfter = await page.evaluate(() => window.AFD.saved.items().map((i) => i.id));
      const added = listAfter.filter((id) => !listBefore.includes(id));
      assert.deepEqual(added, [exact[0].choice.ref.save]);
      // A photograph is the ordinary case and wears no badge (D-218).
      assert.equal(await page.locator(".mb-piece--collection-photo .mb-badge").count(), 0);
      const quote = await page.locator(".mb-actions a.mb-btn").getAttribute("href");
      assert.match(quote, /\/contact\/?\?type=project&quote=1$/);
    });

    // ------------------------------------------------------------------------------------- retired
    await step("a saved choice the catalogue no longer holds: flagged, kept, nothing substituted", async () => {
      const state = await boards(page);
      const kept = JSON.parse(JSON.stringify(state.boards[0].layers));
      const ghost = JSON.parse(JSON.stringify(kept[0]));
      ghost.id = "deadbeefcafe";
      ghost.entry = { ...ghost.entry, id: "zz-retired-collection", name: "Retired" };
      ghost.key = `zz-retired-collection|${ghost.choice.id}`;
      state.boards[0].layers.push(ghost);
      state.active = 0;
      await page.evaluate(([key, value]) => localStorage.setItem(key, JSON.stringify(value)), [KEY, state]);
      await page.reload();
      await page.locator(".mb-piece.is-retired").waitFor({ timeout: 15000 });
      const now = await layers(page, 0);
      const flagged = now.find((l) => l.id === "deadbeefcafe");
      assert.equal(flagged.retired, true);
      assert.equal(flagged.choice.id, ghost.choice.id);
      for (const layer of kept) {
        const same = now.find((l) => l.id === layer.id);
        assert.equal(same.retired, false);
        assert.deepEqual([same.x, same.y, same.w, same.choice.id], [layer.x, layer.y, layer.w, layer.choice.id]);
      }
      assert.match(await page.locator(".mb-status--retired").first().textContent(), /\S/);
    });

    assert.deepEqual(errors, []);
    await context.close();

    // -------------------------------------------------------------------------------- screenshots
    if (options.shots) {
      mkdirSync(options.shots, { recursive: true });
      await step("screenshots at 350, 390, 768 and 1440 px in both languages", async () => {
        for (const lang of ["el", "en"]) {
          for (const width of [350, 390, 768, 1440]) {
            const shot = await browser.newContext({ viewport: { width, height: width >= 768 ? 900 : 844 } });
            const p = await shot.newPage();
            await p.goto(`${base}${lang === "en" ? "/en" : ""}/moodboards/`);
            await p.evaluate(([key, value]) => localStorage.setItem(key, JSON.stringify(value)), [KEY, options.board]);
            await p.reload();
            await p.locator(".mb-piece").first().waitFor();
            // As the reference: the first material open, with its finishes in its row.
            await p.locator(".mb-layer-head").last().click();
            await p.locator(".mb-swatch").first().waitFor({ timeout: 15000 }).catch(() => {});
            await p.evaluate(() => window.scrollTo(0, 0));
            await p.waitForLoadState("networkidle");
            await p.screenshot({ path: join(options.shots, `moodboards--${lang}--${width}.png`) });
            await shot.close();
          }
        }
      });
    }
  } finally {
    await browser.close();
  }
  return results;
}

if (import.meta.url === `file://${process.argv[1]}`) {
  const base = (process.argv[2] || "http://localhost:8092").replace(/\/$/u, "");
  const args = Object.fromEntries(process.argv.slice(3).map((arg) => arg.replace(/^--/u, "").split("=")));
  // The screenshots' board: three materials, as the reference shows, from the index itself.
  const ask = async (path) => (await fetch(`${base}/wp-json/afd/v1/moodboards${path}`)).json();
  let board = null;
  if (args.shots) {
    const pick = async (q) => {
      const page = await ask(`?lang=en&q=${encodeURIComponent(q)}&limit=1`);
      const entry = page.entries[0];
      return { entry: { id: entry.id, name: entry.name, brandName: entry.brandName, href: entry.href }, choice: entry.match };
    };
    const items = [await pick("lunaris ocean"), await pick("itaca"), await pick("nostromo matt gun metal")].filter((item) => item.choice);
    const place = [[6, 12, 56, 1], [42, 34, 44, 2], [52, 4, 32, 3]];
    board = { v: 1, active: 0, boards: [{ layers: items.map((item, i) => ({ id: `shot${i}abcdef`, key: `${item.entry.id}|${item.choice.id}`, ...item, x: place[i][0], y: place[i][1], w: place[i][2], z: place[i][3], pinned: false, retired: false })) }, { layers: [] }] };
  }
  const out = await checkMoodboards(base, { shots: args.shots, board });
  for (const [mark, name] of out) console.log(`${mark} ${name}`);
  const failed = out.filter(([mark]) => mark === "FAIL").length;
  console.log(`moodboards browser: ${out.length - failed} of ${out.length} passed`);
  process.exit(failed ? 1 : 0);
}
