// node tests/browser/tile-configurator.mjs http://localhost:8090
// The tile collection's picker (docs/design/pages/TILE_COLLECTION.md, "Tiles: one picker (D-221)"), in both languages:
// one selection behind the picture, the address, the list and the request; tiles, decors and special pieces; the sizes
// as shapes; the views; the keyboard; Back, reload, the language and links the record does not hold; no overflow.
import assert from "node:assert/strict";
import { createRequire } from "node:module";

const { chromium } = createRequire(import.meta.url)("playwright");
const base = new URL(process.argv[2] || "http://localhost:8090").href.replace(/\/$/, "");
const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
const errors = [];
let steps = 0;
const step = async (name, run) => {
  try { await run(); steps++; } catch (error) { console.log("FAIL", name); throw error; }
};
const PILOT = "/collections/florim-sensiterre/";

try {
  for (const lang of ["", "/en"]) {
    for (const [width, height] of [[390, 844], [1440, 900]]) {
      const at = `${lang || "/el"} ${width}`;
      const context = await browser.newContext({ viewport: { width, height }, reducedMotion: "reduce", hasTouch: width < 700 });
      const page = await context.newPage();
      page.on("pageerror", (error) => errors.push(`${at}: ${error}`));
      const open = async (path) => { await page.goto(base + lang + path, { waitUntil: "load" }); await page.locator("main.pk.is-ready").waitFor(); };
      const query = () => Object.fromEntries(new URL(page.url()).searchParams);
      const picture = () => page.locator(".pk-img").last().evaluate((img) => new URL(img.src).pathname);
      const picked = (box) => page.locator(`${box} [aria-checked="true"]:visible`);
      const settle = (file) => page.waitForFunction((part) => { const all = document.querySelectorAll(".pk-img"); return all.length === 1 && all[0].src.includes(part); }, file);

      await step(`${at}: it opens in a room, on the tile the room names, with its address untouched`, async () => {
        await open(PILOT);
        assert.equal(page.url(), base + lang + PILOT);
        assert.equal(await picked(".pk-swatches").getAttribute("data-label"), "Sabbia");
        assert.equal(await page.locator('[data-mode="room"]').getAttribute("aria-pressed"), "true");
        assert.equal(await page.locator("#sizes").evaluate((fold) => fold.open), false);
        assert.match(await page.locator("#sizes .pk-value").innerText(), /120×120.cm · 9.mm/);
      });

      await step(`${at}: eight sizes as shapes, true to their proportions, the hexagon by name; none changes the picture`, async () => {
        await page.locator("#sizes > summary").click();
        const sizes = page.locator(".pk-size");
        assert.equal(await sizes.count(), 8);
        const drawn = await sizes.evaluateAll((all) => all.map((node) => { const box = node.querySelector(".pk-shape > *").getBoundingClientRect(); return [node.getAttribute("aria-label"), box.width / box.height, Math.min(box.width, box.height)]; }));
        const of = (part) => drawn.find(([label]) => label.includes(part));
        assert.ok(Math.abs(of("120×120")[1] - 1) < 0.06 && Math.abs(of("60×120")[1] - 2) < 0.12 && Math.abs(of("30×60")[1] - 2) < 0.12);
        assert.ok(drawn.every(([, , least]) => least >= 4));
        assert.match(of("22×20")[0], lang ? /^Hexagon/ : /^Εξάγωνο/);
        const before = await picture();
        for (let index = 1; index < 8; index++) {
          await sizes.nth(index).click();
          assert.equal(await picture(), before, "a size keeps the picture");
          assert.equal(await sizes.nth(index).getAttribute("aria-checked"), "true");
          assert.equal(await sizes.nth(index).evaluate((node) => node === document.activeElement), true, "the focus stays on the size");
        }
        assert.ok(query().cod && query().col === "sabbia");
      });

      await step(`${at}: a texture and a colour keep the size where it exists, change the picture, and say what changed`, async () => {
        await open(PILOT);
        await page.locator(".pk-textures a:visible", { hasText: "Grana" }).click();
        assert.equal(query().col, "sabbia-grana");
        await settle("782417");
        assert.match(await page.locator("#sizes .pk-value").innerText(), /120×120/);
        await page.locator('.pk-swatch[data-label="Carbone"]').click();
        assert.equal(query().col, "carbone-grana", "the texture is kept");
        await page.locator('.pk-swatch[data-label="Sabbia"]').click();
        await page.locator(".pk-textures a:visible", { hasText: "Cannettato" }).click();
        assert.match(await page.locator("#sizes .pk-value").innerText(), /60×120/);
        assert.match(await page.locator('.pk-group[data-kind="tile"] .pk-note').innerText(), /60×120/);
      });

      await step(`${at}: Cubo 781841: its cut-out, its three colours in order, its room and its example`, async () => {
        await open(`${PILOT}?cod=781841`);
        assert.equal(await picked(".pk-tabs").getAttribute("data-to"), "decor");
        assert.equal(await page.locator('.pk-variants:visible .pk-tone').innerText(), "Rosato / Amaranto / Carbone");
        await settle("781841");
        assert.equal(await page.locator(".pk-variants:visible .pk-chip:visible").count(), 2);
        assert.equal(await picked(".pk-chips").locator("img").count(), 3);
        assert.equal(await page.locator("#sizes").isVisible(), false);
        await page.locator('[data-mode="room"]').click();
        assert.match(await page.locator(".pk-caption").innerText(), /Cubo/);
        await page.locator('[data-mode="laid"]').click();
        await settle("laid-");
        assert.match(await page.locator(".pk-caption").innerText(), lang ? /Example colour.*p\. \d+/ : /Ενδεικτική απόχρωση.*σελ\. \d+/);
        await page.locator(".pk-variants:visible .pk-chip:visible").first().click();
        await settle("781840");
        assert.deepEqual(query(), { cod: "781840" });
      });

      await step(`${at}: Intreccio: four ordered pairs; a pair changes the picture, the list and the request`, async () => {
        await open(`${PILOT}?cod=781838`);
        const chips = page.locator(".pk-variants:visible .pk-chip:visible");
        assert.equal(await chips.count(), 4);
        const names = await chips.evaluateAll((all) => all.map((node) => node.dataset.tone));
        assert.ok(names.includes("Rosato / Amaranto") && names.includes("Amaranto / Rosato"), "the order tells two articles apart");
        await page.locator('.pk-variants:visible .pk-chip[data-tone="Amaranto / Rosato"]').click();
        await settle("781839");
        await page.locator(".pk-save").click();
        const saved = await page.evaluate(() => window.AFD.saved.items().at(-1));
        assert.equal(saved.id, "florim-sensiterre-intreccio-781839");
        assert.match(saved.href, /\/collections\/florim-sensiterre\?cod=781839$/);
        assert.equal(await page.locator(".pk-save").getAttribute("aria-pressed"), "true");
        await page.locator('.pk-variants:visible .pk-chip[data-tone="Rosato / Amaranto"]').click();
        assert.equal(await page.locator(".pk-save").getAttribute("aria-pressed"), "false");
        assert.equal(await page.evaluate(() => document.querySelector("#range").dataset.query), "?cod=781838");
      });

      await step(`${at}: Tavella e listello: Matte and Mix apart, the colour kept, the small sample not enlarged`, async () => {
        await open(`${PILOT}?cod=781821`);
        assert.equal(await picked(".pk-finishes").innerText(), "Mix");
        assert.equal(await page.locator(".pk-stage").getAttribute("data-look"), "small");
        const shown = await page.locator(".pk-img").evaluate((img) => [img.naturalWidth, img.getAttribute("srcset"), getComputedStyle(img).objectFit]);
        assert.ok(shown[0] <= 100 && shown[1] === null && ["none", "scale-down"].includes(shown[2]), JSON.stringify(shown));
        await page.locator(".pk-enlarge").click({ force: true });
        assert.equal(await page.locator(".pk-viewer").evaluate((node) => node.open), false);
        assert.ok(await page.locator(".pk-variants:visible .pk-note").isVisible());
        await page.locator(".pk-finishes:visible a", { hasText: "Matte" }).click();
        assert.equal(await page.locator(".pk-variants:visible .pk-tone").innerText(), "Mattone");
        assert.deepEqual(query(), { cod: "781817" });
        await settle("781817");
      });

      await step(`${at}: a piece: its drawing, its article, a question only`, async () => {
        await open(`${PILOT}?cod=781869`);
        assert.equal(await page.locator(".pk-stage").getAttribute("data-look"), "drawing");
        assert.match(await page.locator(".pk-variants:visible .pk-detail").innerText(), /781869/);
        assert.equal(await page.locator(".pk-save").isVisible(), false);
        assert.equal(await page.locator(".pk-board").isVisible(), false);
        await page.locator(".pk-request").click();
        await page.waitForFunction(() => document.querySelector("#enquiry input[name=item]"));
        assert.match(await page.locator("#enquiry input[name=item]").inputValue(), /collections\/florim-sensiterre\?cod=781869"/);
        assert.equal(await page.locator("#enquiry input[name=type]:checked").inputValue(), "info");
      });

      await step(`${at}: each kind keeps its last choice, and the tile comes back as it was left`, async () => {
        await open(PILOT);
        await page.locator('.pk-swatch[data-label="Mattone"]').click();
        const tile = page.url();
        await page.locator('.pk-tabs [data-to="decor"]').click();
        await page.locator('.pk-piece[data-design="florim-sensiterre-spina"]').click();
        assert.equal(await page.locator(".pk-variants:visible .pk-tone").innerText(), "Mattone", "the colour carries over");
        await page.locator('.pk-variants:visible .pk-chip[data-tone="Carbone"]').click();
        await page.locator('.pk-piece[data-design="florim-sensiterre-cubo"]').click();
        await page.locator('.pk-piece[data-design="florim-sensiterre-spina"]').click();
        assert.equal(await page.locator(".pk-variants:visible .pk-tone").innerText(), "Carbone");
        await page.locator('.pk-tabs [data-to="piece"]').click();
        await page.locator('.pk-tabs [data-to="decor"]').click();
        assert.equal(await picked('.pk-pieces[data-kind="decor"]').getAttribute("data-design"), "florim-sensiterre-spina");
        await page.locator('.pk-tabs [data-to="tile"]').click();
        assert.equal(page.url(), tile);
      });

      await step(`${at}: arrows, Space and the whole-screen view by keyboard; Escape gives the focus back`, async () => {
        await open(PILOT);
        await picked(".pk-swatches").focus();
        await page.keyboard.press("ArrowRight");
        assert.equal(await picked(".pk-swatches").getAttribute("data-label"), "Rosato");
        assert.equal(await page.evaluate(() => document.activeElement.dataset.label), "Rosato");
        assert.equal(await page.locator('.pk-swatches [tabindex="0"]').count(), 1, "one tab stop");
        await page.locator(".pk-enlarge").focus();
        await page.keyboard.press("Enter");
        assert.equal(await page.locator(".pk-viewer").evaluate((node) => node.open), true);
        await page.keyboard.press("Escape");
        assert.equal(await page.evaluate(() => document.activeElement.className), "pk-enlarge");
        const shot = page.locator(".pk-shot").nth(2);
        await shot.focus();
        await page.keyboard.press("Enter");
        assert.match(await page.locator(".pk-viewtop span").innerText(), /3 \/ \d+/);
        await page.keyboard.press("ArrowRight");
        assert.match(await page.locator(".pk-viewtop span").innerText(), /4 \/ \d+/);
        assert.match(await page.locator(".pk-viewfoot").innerText(), lang ? /Catalogue · p\. \d+/ : /Κατάλογος · σελ\. \d+/);
        await page.keyboard.press("Escape");
        assert.equal(await shot.evaluate((node) => node === document.activeElement), true);
      });

      await step(`${at}: an article in a photograph's words is chosen in place`, async () => {
        await open(PILOT);
        await page.locator(".pk-enlarge").click();
        await page.locator('.pk-viewshown a[data-code="781828"]').click();
        assert.equal(await page.locator(".pk-viewer").evaluate((node) => node.open), false);
        assert.deepEqual(query(), { cod: "781828" });
        assert.equal(await picked(".pk-tabs").getAttribute("data-to"), "decor");
      });

      await step(`${at}: reload, the other language and Back keep the choice`, async () => {
        await open(`${PILOT}?cod=781841`);
        await page.reload({ waitUntil: "load" });
        await page.locator("main.pk.is-ready").waitFor();
        assert.deepEqual(query(), { cod: "781841" });
        const other = await page.locator(".fh-lang").first().getAttribute("href");
        assert.match(other, /\?cod=781841#range$/);
        await page.locator(".pk-request").click();
        await page.waitForFunction(() => location.hash === "#enquiry");
        await page.goBack();
        assert.equal(new URL(page.url()).hash, "");
        assert.equal(await page.locator(".pk-variants:visible .pk-tone").innerText(), "Rosato / Amaranto / Carbone");
      });

      await step(`${at}: a code wins over other words of the address; an unknown one is said`, async () => {
        await open(`${PILOT}?col=cotone&sur=matte&cod=781549`);
        assert.equal(await picked(".pk-swatches").getAttribute("data-label"), "Sabbia");
        assert.match(await page.locator("#sizes .pk-value").innerText(), /60×120.cm · 20.mm/);
        assert.equal(await page.locator(".pk-invalid").isVisible(), false);
        await open(`${PILOT}?cod=nothing`);
        assert.equal(await page.locator(".pk-invalid").isVisible(), true);
        await page.locator('.pk-swatch[data-label="Cotone"]').click();
        assert.equal(await page.locator(".pk-invalid").isVisible(), false);
      });

      await step(`${at}: the paperwork: one question, several documents, the exact article`, async () => {
        await open(`${PILOT}?cod=781841`);
        await page.locator("#files > summary").click();
        await page.locator(".pk-askfiles").click();
        const papers = page.locator(".pk-papers");
        await papers.locator("button[type=submit]").click();
        assert.equal(await papers.locator(".pk-papersnote").isVisible(), true, "nothing chosen is said");
        await papers.locator('input[value="leed"]').check();
        await papers.locator('input[value="dop"]').check();
        await papers.locator("textarea").fill("For a hotel");
        await papers.locator("button[type=submit]").click();
        await page.waitForFunction(() => document.querySelectorAll("#enquiry input[name=item]").length === 3);
        const items = await page.locator("#enquiry input[name=item]").evaluateAll((all) => all.map((node) => JSON.parse(node.value).href.split("?")[1]));
        assert.deepEqual(items, ["cod=781841", "doc=dop", "doc=leed"]);
        assert.equal(await page.locator("#enquiry textarea[name=message]").inputValue(), "For a hotel");
        // A later request for the piece alone replaces them and keeps the message.
        await page.locator(".pk-request").click();
        await page.waitForFunction(() => document.querySelectorAll("#enquiry input[name=item]").length === 1);
        assert.equal(await page.locator("#enquiry textarea[name=message]").inputValue(), "For a hotel");
      });

      if (width < 700) await step(`${at}: a swipe turns the photograph; the picture and the colours are seen together`, async () => {
        await open(PILOT);
        const swipe = (from, to) => page.locator(".pk-stage").evaluate((node, [a, b]) => {
          const touch = (x) => new Touch({ identifier: 1, target: node, clientX: x, clientY: 200 });
          node.dispatchEvent(new TouchEvent("touchstart", { touches: [touch(a)], changedTouches: [touch(a)], bubbles: true }));
          node.dispatchEvent(new TouchEvent("touchend", { touches: [], changedTouches: [touch(b)], bubbles: true }));
        }, [from, to]);
        const before = await picture();
        await swipe(300, 80);
        await page.waitForFunction((old) => { const all = document.querySelectorAll(".pk-img"); return all.length === 1 && new URL(all[0].src).pathname !== old; }, before);
        await page.locator('.pk-tabs [data-to="decor"]').click();
        await page.waitForTimeout(200);
        const box = await page.evaluate(() => ({ top: document.querySelector(".pk-stage").getBoundingClientRect().bottom, low: [...document.querySelectorAll(".pk-chips")].find((n) => n.offsetParent).getBoundingClientRect().bottom, view: innerHeight }));
        assert.ok(box.top > 150 && box.low <= box.view, JSON.stringify(box));
      });
      await context.close();
      console.log("ok", at);
    }
  }

  // Records unlike the pilot: what they lack is left out, and each printed kind of a size stands once.
  {
    const page = await browser.newPage({ viewport: { width: 1440, height: 900 }, reducedMotion: "reduce" });
    page.on("pageerror", (error) => errors.push(String(error)));
    const open = async (path) => { await page.goto(base + path, { waitUntil: "load" }); await page.locator("main.pk.is-ready").waitFor(); };
    await step("Glam Luxe: several surfaces and thicknesses of one size, each once", async () => {
      await open("/en/collections/florim-glam-luxe/?panel=sizes");
      assert.equal(await page.locator("#sizes").evaluate((fold) => fold.open), true);
      const kinds = await page.locator(".pk-kinds button").allInnerTexts();
      assert.ok(kinds.length >= 4 && new Set(kinds).size === kinds.length, kinds.join(" | "));
      await page.locator(".pk-kinds button").nth(1).click();
      assert.equal(await page.locator(".pk-kinds button").nth(1).getAttribute("aria-checked"), "true");
    });
    await step("I Filati: 34 named colours and a finder", async () => {
      await open("/en/collections/florim-i-filati/");
      assert.equal(await page.locator(".pk-swatch").count(), 34);
      assert.equal(await page.locator(".pk-tabs").count(), 0);
      await page.locator(".pk-find input").fill("granata");
      const left = await page.locator(".pk-swatch:visible .pk-name").allInnerTexts();
      assert.ok(left.length > 0 && left.length < 34 && left.every((name) => /granata/i.test(name)));
      await page.keyboard.press("Enter");
      assert.match(await page.locator(".pk-tone").first().innerText(), /granata/i);
      await page.locator(".pk-find input").fill("zzz");
      assert.equal(await page.locator(".pk-nomatch").isVisible(), true);
    });
    await step("Lunaris: a surface with a photograph of its own is a choice of its own", async () => {
      await open("/collections/ceramica-sant-agostino-lunaris/");
      await page.locator('.pk-surfaces [data-sur="kry"]').click();
      await page.waitForFunction(() => /kry/i.test([...document.querySelectorAll(".pk-img")].at(-1).src));
      assert.match(page.url(), /sur=kry/);
    });
    await step("WOW Icon is chosen by model (D-228), Kronos Crush has no colours: no empty control", async () => {
      await open("/collections/wow-design-icon/");
      assert.equal(await page.locator(".pk-tabs, .pk-swatches").count(), 0);
      assert.equal(await page.locator(".pk-piece:visible").count(), 2);
      await open("/collections/kronos-crush/");
      assert.equal(await page.locator(".pk-swatches, .pk-tabs, #sizes").count(), 0);
      await page.locator(".pk-request").click();
      await page.waitForFunction(() => { const field = document.querySelector("#enquiry input[name=details]"); return field && !field.disabled && /Kronos/.test(field.value); });
    });
    await step("a decor's own address, with its finish or without, and one without a code, lead to the choice", async () => {
      for (const [from, to] of [["/products/florim-sensiterre-cubo/?cod=781841", "/collections/florim-sensiterre/?cod=781841"], ["/en/products/florim-sensiterre-cubo/", "/en/collections/florim-sensiterre/?cod=781840"], ["/products/mutina-faces-figures-eyes/", "/collections/mutina-faces-figures/?dec=mutina-faces-figures-eyes&fin=chalk-matt"]]) {
        await page.goto(base + from, { waitUntil: "load" });
        assert.equal(page.url(), base + to);
        assert.equal(await page.locator('.pk-tabs [data-to="decor"]').getAttribute("aria-checked"), "true");
      }
    });
    await step("the former fragments still land", async () => {
      await open(`${PILOT}#sizes`);
      assert.equal(await page.locator("#sizes").evaluate((fold) => fold.open), true);
      await open("/collections/kronos-rocks/#products");
      assert.equal(await page.locator('.pk-tabs [data-to="decor"]').getAttribute("aria-checked"), "true");
      await open("/collections/kronos-crush/#documents");
      assert.equal(await page.locator("#files").evaluate((fold) => fold.open), true);
    });
    await page.close();
  }

  // Nothing overflows, and every control is 44 px on touch.
  for (const width of [320, 360, 390, 768, 1440]) {
    const context = await browser.newContext({ viewport: { width, height: 800 }, reducedMotion: "reduce" });
    const page = await context.newPage();
    for (const lang of ["", "/en"]) {
      for (const path of [`${PILOT}?panel=sizes`, `${PILOT}?cod=781821`, `${PILOT}?cod=781869`, "/collections/florim-i-filati/?panel=sizes", "/collections/florim-glam-luxe/?panel=sizes", "/collections/kronos-pierre-vive/?panel=sizes", "/collections/wow-design-icon/"]) {
        await page.goto(base + lang + path, { waitUntil: "load" });
        await page.locator("main.pk.is-ready").waitFor();
        const wide = await page.evaluate(() => document.documentElement.scrollWidth - innerWidth);
        assert.ok(wide <= 0, `${lang}${path} overflows by ${wide} at ${width}`);
        if (width > 400) continue;
        const small = await page.locator(".pk-configure :is(a, button, summary):visible").evaluateAll((all) => all.filter((node) => {
          const box = node.getBoundingClientRect();
          return box.height < 43.5 && !node.closest(".pk-brand, .pk-crumb") && !node.matches(".pk-chip, .pk-swatch");
        }).map((node) => node.className || node.textContent.trim()));
        assert.deepEqual(small, [], `${lang}${path} at ${width}`);
      }
    }
    await context.close();
  }
  steps++;
  console.log("ok widths");

  // Without script: the choice asked for, and every other as a link.
  {
    const context = await browser.newContext({ javaScriptEnabled: false, reducedMotion: "reduce", viewport: { width: 1440, height: 900 } });
    const page = await context.newPage();
    await page.goto(`${base}${PILOT}?cod=781841`);
    assert.match(await page.locator(".pk-img").getAttribute("src"), /781841/);
    await page.locator('.pk-variants:visible a[href="?cod=781840"]').click();
    assert.match(page.url(), /\?cod=781840$/);
    await page.locator('.pk-tabs [data-to="tile"]').click();
    await page.locator("#sizes > summary").click();
    assert.equal(await page.locator("#sizes a:visible").count(), 8);
    await page.locator('.pk-swatch[data-label="Carbone"]').click();
    assert.match(page.url(), /\?col=carbone$/);
    assert.equal(await page.locator(".pk-swatches [aria-current]").getAttribute("data-label"), "Carbone");
    steps++;
    await context.close();
    console.log("ok without script");
  }
  assert.deepEqual(errors, []);
  console.log(`tile-configurator: ${steps} steps passed`);
} finally {
  await browser.close();
}
