// The surface categories, wellness and the categories on request in a browser (D-223): the views, the choices, Back,
// a reload, the language switch, the uses of a collection's models, the menu, and the request's subject to the mail the
// site hands over. Phone and desktop.
//   node tests/browser/catalogue-category.mjs --base=http://localhost:8088 [--mail=<site>/wp-content/afd-mail-capture.jsonl]
// Needs playwright (NODE_PATH, or PLAYWRIGHT=<module>), and a site with the catalogue imported.
import { createRequire } from "node:module";
import { existsSync, readFileSync } from "node:fs";
const require = createRequire(import.meta.url);
const { chromium } = require(process.env.PLAYWRIGHT || "playwright");
const arg = (name, fallback) => process.argv.find((a) => a.startsWith(`--${name}=`))?.slice(name.length + 3) ?? fallback;
const base = arg("base", "http://localhost:8088");
const mail = arg("mail", "");
let failed = 0, passed = 0;
const check = (what, ok, detail = "") => { ok ? passed++ : failed++; if (!ok) console.log(`FAIL ${what} ${detail}`); };
const FOURTEEN = ["tiles", "natural-materials", "parquet", "wall-panels", "sanitary", "taps", "furniture", "accessories", "mirrors", "enclosures", "kitchens", "shading", "wellness", "radiators"];

const browser = await chromium.launch(process.env.CHROMIUM ? { executablePath: process.env.CHROMIUM } : {});
for (const width of [320, 360, 390, 768, 1440]) {
  const context = await browser.newContext({ viewport: { width, height: width < 700 ? 780 : 900 }, ignoreHTTPSErrors: true, hasTouch: width < 800, reducedMotion: "reduce" });
  const page = await context.newPage();
  const errors = [];
  page.on("pageerror", (error) => errors.push(String(error)));
  const go = (path) => page.goto(base + path, { waitUntil: "load" });
  const settled = async () => { await page.waitForFunction(() => !document.querySelector("#browse")?.hasAttribute("aria-busy")); await page.waitForTimeout(60); };
  const at = (what) => `${width}px ${what}`;

  // The home's fourteen cards and the menu
  await go("/en/");
  const cards = await page.$$eval(".hv-family", (list) => list.map((a) => ({ id: new URL(a.href).pathname.split("/").filter(Boolean).pop(), w: a.getBoundingClientRect().width, h: a.getBoundingClientRect().height, x: a.getBoundingClientRect().x })));
  check(at("home: the fourteen in their order"), cards.map((c) => c.id).join() === FOURTEEN.join(), cards.map((c) => c.id).join());
  check(at("home: every card is the same size"), cards.every((c) => Math.abs(c.w - cards[0].w) < 1.5 && Math.abs(c.h - cards[0].h) < 1.5));
  if (width > 760) check(at("home: the last two stand in the middle"), Math.abs(cards[12].x + (cards[13].x + cards[13].w) - (cards[0].x + cards[2].x + cards[2].w)) < 2);
  for (const from of ["/en/", "/en/collections/euval-matheria/", "/en/products/4design-arch-s6p10-sp/"]) {
    await go(from);
    await page.click("#menu-toggle");
    const rows = await page.$$eval("#menu-panel .fm-cat", (list) => list.map((a) => ({ id: new URL(a.href).pathname.split("/").filter(Boolean).pop(), h: a.getBoundingClientRect().height })));
    check(at(`menu from ${from}: fourteen once each, the floors and walls first, 44px to tap`), rows.length === 14 && new Set(rows.map((r) => r.id)).size === 14 && rows.slice(0, 4).map((r) => r.id).join() === FOURTEEN.slice(0, 4).join() && rows.every((r) => r.h >= 44), JSON.stringify(rows));
  }
  await page.keyboard.press("Escape");
  check(at("menu: Escape closes it and gives the focus back"), await page.evaluate(() => !document.querySelector("#menu-panel").open && document.activeElement.id === "menu-toggle"));

  // Natural materials (D-224): the cards, the range, the close view, two mixes
  const MASTER = "/categories/natural-materials/", RANGE = MASTER + "natural-terrazzo/";
  const boxes = (selector) => page.$$eval(selector, (list) => list.map((el) => { const r = el.getBoundingClientRect(); return { x: Math.round(r.x), y: Math.round(r.y), w: Math.round(r.width), h: Math.round(r.height) }; }));
  const flat = () => page.evaluate(() => document.documentElement.scrollWidth <= innerWidth);
  await go("/en" + MASTER);
  check(at("natural materials: no overflow"), await flat());
  check(at("natural materials: one Terrazzo card, one focus stop, its words on it white"), await page.$$eval(".cm-materials .cu-card", (list) => list.length === 1 && !list[0].querySelector("a, button") && [...list[0].querySelectorAll("h2, span")].every((el) => getComputedStyle(el).color === "rgb(255, 255, 255)")));
  const credit = () => page.$eval(".tl-room[data-current] .tl-credit", (el) => el.textContent.trim());
  const opened = await credit();
  check(at("natural materials: the opener says a collection and its maker, no colour"), /Euval$/.test(opened) && !/\d/.test(opened), opened);
  await page.click(".tl-steps [data-move='1']"); await page.waitForFunction((was) => document.querySelector(".tl-room[data-current] .tl-credit").textContent.trim() !== was, opened);
  await page.click(".cm-materials .cu-card"); await page.waitForURL(/natural-terrazzo/);
  check(at("terrazzo: no overflow"), await flat());
  const sets = await boxes(".cm-collections .td-card");
  check(at("terrazzo: its collections, two or three across"), sets.length >= 5 && sets.filter((card) => card.y === sets[0].y).length === (width > 1050 ? 3 : 2), JSON.stringify(sets));
  await page.click(".cm-collections .td-card >> nth=0"); await page.waitForURL(/\/collections\//); await page.goBack();
  await page.click(".cm-views a:nth-child(2)"); await page.waitForURL(/view=colours/); await settled();
  check(at("range: no overflow"), await flat());
  const columns = (await boxes('.cm-range[data-set="euval-matheria"] .cs-shade')).reduce((n, box, _, list) => n + (box.y === list[0].y), 0);
  check(at("range: two, three or four across"), columns === (width > 1050 ? 4 : width > 760 ? 3 : 2), String(columns));
  if (await page.$(".cm-series")) {
    await page.evaluate(() => scrollTo(0, document.querySelector('[data-set="euval-matheria"]').offsetTop + 300)); await page.waitForTimeout(80);
    check(at("range: the collections stay in reach"), await page.$eval(".cm-series", (el) => { const r = el.getBoundingClientRect(); return r.top >= document.querySelector(".header").getBoundingClientRect().bottom - 2 && r.bottom < innerHeight; }));
    await page.click('.cm-series a[href*="of=euval-matheria"]'); await page.waitForURL(/of=euval-matheria/); await settled();
    check(at("range: one collection, from its top, the focus kept"), await page.$$eval(".cm-range", (l) => l.map((s) => s.dataset.set).join()) === "euval-matheria" && await page.evaluate(() => document.querySelector(".cm-range h2").getBoundingClientRect().top > 0 && document.activeElement.matches(".cm-series a")));
  } else await go("/en" + RANGE + "?of=euval-matheria");
  const kept = page.url();
  const mavel = page.locator('.cm-range[data-set="euval-matheria"] [data-col="mavel"]');
  await mavel.scrollIntoViewIfNeeded(); await page.waitForTimeout(250);
  const y = await page.evaluate(() => scrollY);
  await mavel.focus(); await page.keyboard.press("Enter");
  const view = () => page.evaluate(() => { const p = document.querySelector(".cm-panel"); return !p.open ? "closed" : [p.querySelector("h2").textContent, p.querySelector(".cs-desc").textContent.slice(0, 12), new URL(p.querySelector(".cm-ask").href).searchParams.get("items"), new URL(p.querySelector(".cm-compare").href).searchParams.get("a"), new URL(location.href).searchParams.get("col")].join("|"); });
  check(at("close view: MAVEL, its words, its request, its comparison and its address agree"), (await view()) === "82.60 MAVEL|Bright white|euval-matheria.mavel|mavel|mavel", await view());
  await page.click(".cm-panel [data-step='1']");
  check(at("close view: next is NUREK"), (await view()).startsWith("83.00 NUREK|") && (await view()).endsWith("|euval-matheria.nurek|nurek|nurek"), await view());
  await page.keyboard.press("ArrowRight"); await page.keyboard.press("ArrowRight"); await page.keyboard.press("ArrowRight");
  check(at("close view: goes round its own collection"), (await view()).startsWith("82.10 SIVAK|"), await view());
  check(at("close view: the language link keeps it"), /in=euval-matheria&col=sivak/.test(await page.getAttribute(".header .fh-lang", "href")));
  check(at("close view: fits the screen"), await page.$eval(".cm-panel", (p) => p.scrollWidth <= p.clientWidth && p.getBoundingClientRect().right <= innerWidth + 1));
  await page.keyboard.press("Escape"); await page.waitForTimeout(150);
  const back = () => page.evaluate(() => [document.querySelector(".cm-panel").open, document.activeElement?.dataset?.col, scrollY]);
  check(at("close view: Escape returns to the colour, the place and the collection"), JSON.stringify((await back()).slice(0, 2)) === '[false,"mavel"]' && Math.abs((await back())[2] - y) < 3 && page.url() === kept, `${await back()} ${y} ${page.url()}`);
  await mavel.click(); await page.waitForTimeout(80); await page.goBack(); await page.waitForTimeout(150);
  check(at("close view: Back does too, and asks the server nothing"), JSON.stringify((await back()).slice(0, 2)) === '[false,"mavel"]' && page.url() === kept);
  await page.goForward(); await page.waitForTimeout(150); check(at("close view: Forward opens it again"), (await view()).startsWith("82.60 MAVEL"));
  await page.reload(); await page.waitForTimeout(200); check(at("close view: a reload keeps it"), (await view()).startsWith("82.60 MAVEL"), await view());
  await page.click(".cm-close"); await page.waitForTimeout(200); check(at("close view: its button closes it"), (await view()) === "closed");

  await go("/en" + RANGE + "?view=compare&of=euval-matheria&a=koren&b=takai");
  const pair = () => page.$$eval(".cm-form select", (list) => list.map((field) => field.selectedOptions[0].textContent).join());
  const cell = (row) => page.$$eval(`.cs-table tbody tr:nth-child(${row}) td`, (list) => list.map((td) => td.textContent).join("|"));
  const closed = () => page.$eval(".cm-technical", (el) => !el.open);
  check(at("compare: side by side, no overflow"), await flat() && (await boxes(".cs-side")).every((box, _, list) => box.y === list[0].y && box.w > 0));
  check(at("compare: the table starts closed, and holds its values"), await closed() && (await cell(2)) === "16,3 cm³/ 50 cm²|14,8 cm³/ 50 cm²", await cell(2));
  await page.selectOption('[name="b"]', "euval-matheria.medas"); await settled();
  check(at("compare: a mix changed while it is closed leaves it closed, with the new values"), await closed() && (await cell(2)) === "16,3 cm³/ 50 cm²|14,5 cm³/ 50 cm²" && (await pair()) === "83.10 KOREN,82.30 MEDAS", await cell(2));
  await page.focus(".cm-technical summary"); await page.keyboard.press("Enter"); check(at("compare: Enter opens it"), !(await closed()));
  await page.keyboard.press("Space"); check(at("compare: Space closes it"), await closed());
  await page.click(".cm-technical summary"); await page.waitForTimeout(60);
  check(at("compare: the open table fits"), await flat());
  await page.focus('[name="a"]'); await page.selectOption('[name="a"]', "euval-matheria.argor"); await settled();
  check(at("compare: a mix changed while it is open leaves it open, and the focus on its field"), !(await closed()) && (await cell(2)) === "17,5 cm³/ 50 cm²|14,5 cm³/ 50 cm²" && await page.evaluate(() => document.activeElement.name === "a"));
  check(at("compare: the address, the request and the language link name the pair in its order"), page.url().endsWith("?view=compare&of=euval-matheria&a=argor&b=medas") && (await page.getAttribute(".cm-ask", "href")).includes("items=euval-matheria.argor,euval-matheria.medas#enquiry") && (await page.getAttribute(".header .fh-lang", "href")).includes("a=argor&b=medas"), page.url());
  check(at("compare: a mix cannot stand on both sides"), await page.$eval('[name="b"] option[value="euval-matheria.argor"]', (option) => option.disabled));
  await page.reload(); check(at("compare: a reload keeps the pair"), (await pair()) === "82.50 ARGOR,82.30 MEDAS");
  await page.goBack(); await settled(); await page.waitForTimeout(80); check(at("compare: Back takes the last choice away"), (await pair()) === "83.10 KOREN,82.30 MEDAS", await pair());
  if (await page.$('[name="a"] option[value="euval-fragmenta.kreos"]')) {
    await go(RANGE + "?view=compare&of=euval-fragmenta&a=kreos&with=euval-matheria&b=koren");
    const rows = () => page.$$eval(".cs-table tbody tr", (list) => list.map((tr) => [...tr.querySelectorAll("td")].map((td) => td.textContent).join("|")).join(" / "));
    check(at("compare: KREOS beside KOREN by the three measurements of EN 13748-1"), (await rows()).replace(/\u00a0/g, " ") === "8,0 N/mm²|7,7 N/mm² / 17,3 cm³/ 50 cm²|16,3 cm³/ 50 cm² / 3,3 %|3,7 %", await rows());
    await page.goto(await page.getAttribute(".header .fh-lang", "href")); check(at("compare: the pair crosses to English in its order"), (await pair()) === "82.90 KREOS,83.10 KOREN" && page.url().includes("/en/"));
  }
  await go("/en" + MASTER + "?view=compare&a=koren&b=takai");
  check(at("compare: an address of D-223 still opens its pair"), (await pair()) === "83.10 KOREN,83.20 TAKAI", await pair());
  await page.click(".cs-side"); await page.waitForURL(/col=koren/);
  const tone = async () => (await page.textContent(".pk-tone")).trim();
  check(at("a side leads to its mix"), (await tone()) === "KOREN");
  await page.click('.pk-swatch[data-label="TAKAI"]');
  check(at("collection: TAKAI: its code, its picture whole in the frame, its address and its comparison"), (await tone()) === "TAKAI" && (await page.textContent(".pk-mix")).startsWith("83.20 · ") && page.url().includes("col=takai") && (await page.getAttribute(".pk-compare", "href")).includes("a=takai"));
  await page.waitForTimeout(400); check(at("collection: the colour fills the frame"), await page.$eval(".pk-stage", (el) => !el.dataset.look && /takai/i.test(el.querySelector(".pk-img:last-child").currentSrc)));
  await page.click("#files summary"); await page.click(".pk-askfiles");
  check(at("collection: two papers to ask for"), await page.$$eval(".pk-papers input[name=doc]", (l) => l.length) === 2);
  await page.keyboard.press("Escape"); check(at("collection: no overflow"), await flat());

  // A picture that cannot be loaded keeps its name, its code and its place
  await page.route(/82-60-mavel[^?]*\.webp/, (route) => route.abort());
  await go("/en" + RANGE + "?of=euval-matheria"); await mavel.scrollIntoViewIfNeeded(); await page.waitForTimeout(500);
  check(at("a failed picture says so, with its name and code"), /Image pending/.test(await mavel.textContent()) && /MAVEL\s*82\.60/.test(await mavel.textContent()), await mavel.textContent());
  await mavel.click(); check(at("a failed picture: the close view says so, and still asks for it"), /Image pending/.test(await page.textContent(".cm-panel")) && (await view()).includes("euval-matheria.mavel"));
  await go("/en" + RANGE + "?view=compare&of=euval-matheria&a=mavel&b=koren"); await page.waitForTimeout(300);
  check(at("a failed picture: the comparison too"), /Image pending/.test(await page.textContent(".cs-side >> nth=0")) && (await page.getAttribute(".cm-ask", "href")).includes("euval-matheria.mavel"));
  await page.unroute(/82-60-mavel[^?]*\.webp/);

  // Formats
  await go("/en/categories/parquet/?view=formats");
  await page.selectOption('[name="size"]', "tre-formati-260-90-190"); await settled();
  check(at("parquet: no Noce Scuro in Tre Formati, Standard Prime"), !(await page.textContent(".cs-palette")).includes("Noce Scuro") && await page.$$eval(".cs-palette .cs-shade", (l) => l.length) === 8);
  await page.selectOption('[name="grade"]', "rustic-select"); await settled();
  check(at("parquet: its Rustic Select code"), (await page.textContent(".cs-palette")).includes("TR/RO/U/RX"));
  await page.click('.cs-shade[href*="TR%2FRO%2FU%2FRX"]'); await page.waitForURL(/cod=/);
  const chosen = () => page.$eval(".pk-code", (el) => el.textContent.trim());
  check(at("parquet: the article opens chosen on its collection"), (await chosen()) === "TR/RO/U/RX");

  // Parquet (D-227): the maker, its three views, and a colour as its grain or in its room
  const WOOD = "/en/collections/original-parquet-impregnati/";
  await go("/en/categories/parquet/");
  check(at("parquet: one card for its one maker, no overflow"), await flat() && await page.$$eval(".cm-materials .cu-card", (l) => l.length === 1 && /Original Parquet\s*1 collection · 9 colours/.test(l[0].textContent)));
  await page.click(".cm-materials .cu-card"); await page.waitForURL(/\/categories\/parquet\/original-parquet/);
  check(at("maker: its collections open, one alone at full width"), await flat() && await page.$$eval(".cm-one", (l) => l.length === 1) && (await page.textContent(".cm-views [aria-current]")) === "Collections");
  await page.click(".cm-views a:nth-child(2)"); await page.waitForURL(/view=colours/); await settled();
  const strips = await boxes(".cs-shade");
  check(at("maker: nine whole strips, one across on a phone"), await flat() && strips.length === 9 && strips.filter((b) => b.y === strips[0].y).length === (width > 760 ? 2 : 1));
  await page.click(".cm-views a:nth-child(3)"); await page.waitForURL(/view=settings/); await settled();
  check(at("maker: only rooms, none pending"), await flat() && await page.$$eval(".cs-shade", (l) => l.length > 0 && l.every((a) => a.querySelector("img") && a.search.includes("mode=settings"))));
  await page.click(".cs-shade >> nth=0"); await page.waitForURL(/mode=settings/);
  check(at("parquet: a room opens in its room"), (await page.getAttribute(".pk-stage", "data-shows")) === "room" && (await page.textContent(".pk-tone")).trim() === "Noce Miele");
  await go(WOOD);
  check(at("parquet: opens on Noce Miele in its room, DT/RO/2/SX"), await flat() && (await chosen()) === "DT/RO/2/SX" && (await page.getAttribute(".pk-stage", "data-shows")) === "room" && (await page.textContent(".pk-caption")) === "1 / 9");
  if (width === 390) check(at("parquet: the sample button is on the first screen of 844px"), (await boxes(".pk-request"))[0].y + 54 <= 844);
  // A colour without a room keeps its own strip and is never lent another's; its room comes back with the colour.
  const withRoom = await page.$$eval(".pk-rail [data-col]", (l) => l.map((a) => a.dataset.col));
  for (const id of await page.$$eval(".pk-textures [data-col]", (l) => l.map((a) => a.dataset.col))) {
    await page.click(`.pk-swatch[data-tone="${id}"]`);
    const seen = await page.evaluate(() => ({ mode: document.querySelector(".pk-stage").dataset.shows, room: document.querySelector('.pk-mode [data-mode="room"]').hidden }));
    check(at(`parquet: ${id} in its own picture`), withRoom.includes(id) ? seen.mode === "room" && !seen.room : seen.mode === "item" && seen.room, JSON.stringify(seen));
  }
  await go(WOOD); await page.click('.pk-mode [data-mode="item"]'); await page.waitForSelector('.pk-stage[data-look="strip"]');
  check(at("parquet: the grain is chosen, its colour stays"), (await page.getAttribute(".pk-stage", "data-look")) === "strip" && (await page.textContent(".pk-caption")) === "1 / 9");
  await page.click('.pk-turn [data-step="1"]');
  check(at("parquet: the arrow chooses the next colour"), (await page.textContent(".pk-tone")).trim() === "Noce Chiaro" && page.url().includes("col=noce-chiaro") && (await chosen()) === "DT/RO/H/SX");
  const pattern = (name) => page.locator(".pk-sizes, .pk-rows").first().locator(".pk-row", { hasText: name });
  const grade = (name) => page.locator(".pk-rows--grades .pk-row", { hasText: name });
  await go(WOOD + "?cod=DT%2FRO%2FU%2FSX"); await page.click("#sizes summary");
  check(at("parquet: seven patterns and two grades"), await page.$$eval(".pk-rows:not(.pk-rows--grades) .pk-row", (l) => l.length) === 7 && await page.$$eval(".pk-rows--grades .pk-row", (l) => l.length) === 2);
  await pattern("Tre Formati").click();
  check(at("parquet: Noce Scuro in Tre Formati goes to Rustic Select, says so and offers no other"), (await chosen()) === "TR/RO/U/RX" && (await grade("Standard Prime").getAttribute("aria-disabled")) === "true" && await page.isVisible(".pk-group[data-kind=tile] .pk-note"));
  await page.click('.pk-swatch[data-tone="noce-miele"]');
  check(at("parquet: another colour keeps the pattern and the grade, without a word"), (await chosen()) === "TR/RO/2/RX" && !(await page.isVisible(".pk-group[data-kind=tile] .pk-note")));
  await pattern("Spina Francese").click(); await page.click('.pk-swatch[data-tone="milano-eleganza"]');
  check(at("parquet: Milano Eleganza has no French or Hungarian herringbone, and the change is said"), /\/MIL\//.test(await chosen()) && (await pattern("Spina Francese").getAttribute("aria-disabled")) === "true" && (await pattern("Spina Ungherese").getAttribute("aria-disabled")) === "true" && await page.isVisible(".pk-group[data-kind=tile] .pk-note"));
  check(at("parquet: no overflow with a fold open"), await flat());
  await page.click(".pk-enlarge"); check(at("parquet: the whole strip in the viewer"), await page.isVisible(".pk-viewer .pk-whole")); await page.keyboard.press("Escape");
  await page.click("#files summary"); await page.click(".pk-askone >> nth=0");
  await page.waitForURL(/#enquiry/);
  const subjects = await page.$$eval("#enquiry input", (l) => l.map((i) => i.value).join(" "));
  check(at("parquet: a paper is asked for with the choice"), /doc=impregnati-technical-specifications/.test(subjects) && /milano-eleganza/.test(subjects), subjects);

  // Designs
  await go("/categories/wall-panels/");
  await page.click(".cs-bar .cs-modes a:nth-child(2)"); await settled();
  await page.click("#browse .td-page a"); await page.waitForFunction(() => document.querySelectorAll(".cs-design").length === 48);
  await page.waitForTimeout(80);
  await page.locator(".cs-design").nth(40).scrollIntoViewIfNeeded(); await page.waitForTimeout(350);
  const where = await page.evaluate(() => scrollY);
  const id = await page.locator(".cs-design").nth(40).getAttribute("data-id");
  await page.locator(".cs-design").nth(40).click(); await page.waitForURL(/\/products\//);
  await page.goBack(); await page.waitForFunction(() => document.querySelectorAll(".cs-design").length === 48, null, { timeout: 8000 }).catch(() => {});
  await page.waitForTimeout(500);
  check(at("designs: Back finds the second page and the place"), await page.$$eval(".cs-design", (l) => l.length) === 48 && Math.abs(await page.evaluate(() => scrollY) - where) < 200, `${id} ${where} ${await page.evaluate(() => scrollY)}`);
  await page.selectOption('[name="set"]', "Arch"); await settled();
  check(at("designs: 18 of Arch"), (await page.textContent(".cs-found")).trim() === "18 από 18 σχέδια", await page.textContent(".cs-found"));
  await page.locator('.cs-form [name="q"]').pressSequentially("S6P10 SP", { delay: 40 });
  await page.waitForFunction(() => document.querySelectorAll(".cs-design").length === 1, null, { timeout: 8000 }).catch(() => {});
  check(at("designs: S6P10 SP is one, and the field keeps the text and the focus"), await page.$$eval(".cs-design h3 span", (l) => l.map((s) => s.textContent).join()) === "ARCH S6P10 SP" && await page.evaluate(() => document.activeElement.name === "q" && document.activeElement.value === "S6P10 SP"));
  await page.selectOption('[name="set"]', ""); await settled();
  await go(`/en/categories/wall-panels/?line=${encodeURIComponent("Decorative lines")}`);
  const lines = (await page.textContent(".cs-found")).trim();
  check(at("designs: an old filter's address still answers"), /^24 of (\d+) designs$/.test(lines) && !lines.includes("88"), lines);
  await page.click(".header .fh-lang, .fb-footer-lang a[lang]", { timeout: 2000 }).catch(async () => go(new URL(await page.getAttribute(".header .fh-lang", "href")).href.slice(base.length)));
  await page.waitForLoadState("load");
  check(at("designs: the filter goes to the other language"), !page.url().includes("/en/") && (await page.textContent(".cs-found")).match(/από (\d+)/)?.[1] === lines.match(/of (\d+)/)[1], page.url());

  // Wellness
  await go("/en/categories/wellness/");
  const uses = await page.$$eval(".cu-card", (list) => list.map((a) => [a.dataset.use, Math.round(a.getBoundingClientRect().width), Math.round(a.getBoundingClientRect().y)]));
  check(at("wellness: four cards of one width before the models"), uses.map((u) => u[0]).join() === "hammams,saunas,outdoor-spa,hydromassage-bathtubs" && new Set(uses.map((u) => u[1])).size === 1 && await page.evaluate(() => document.querySelector(".cu-grid").compareDocumentPosition(document.querySelector("#products")) & 4) > 0);
  await page.locator(".cu-card").nth(1).click({ position: { x: 8, y: 8 } }); await page.waitForURL(/saunas/);
  check(at("saunas: the collection before the models"), await page.evaluate(() => Boolean(document.querySelector("#collections").compareDocumentPosition(document.querySelector("#products")) & 4)) && await page.$$eval(".cu-models article", (l) => l.map((a) => a.dataset.id).join()) === "effe-yoku-s,effe-yoku-sh,effe-yoku-spa");
  await page.click(".cu-set"); await page.waitForURL(/effe-yoku/);
  const shown = () => page.$$eval("#products .ad-card:not([hidden]) h3", (l) => l.map((h) => h.textContent.trim()).join());
  check(at("Yoku opens on its saunas"), (await shown()) === "Yoku S,Yoku SH,Yoku Spa" && page.url().includes("use=saunas"), await shown());
  await page.click('.tc-uses [data-use="hammams"]');
  check(at("Yoku: hammams"), (await shown()) === "Yoku H,Yoku SH,Yoku Spa");
  check(at("Yoku: the language link keeps the use"), (await page.getAttribute(".header .fh-lang", "href")).includes("use=hammams"));
  await page.reload(); check(at("Yoku: a reload keeps it"), (await shown()) === "Yoku H,Yoku SH,Yoku Spa");
  await page.goBack(); await page.waitForTimeout(100); check(at("Yoku: Back is the saunas"), (await shown()) === "Yoku S,Yoku SH,Yoku Spa", await shown());
  check(at("no script error"), errors.length === 0, errors.join(" | "));
  await context.close();
}

// A page without script: every colour is a link to itself, the form changes the pair, the table opens
{
  const context = await browser.newContext({ viewport: { width: 390, height: 844 }, ignoreHTTPSErrors: true, javaScriptEnabled: false });
  const page = await context.newPage();
  await page.goto(base + "/en/categories/natural-materials/natural-terrazzo/?view=compare&of=euval-matheria&a=koren&b=takai");
  await page.click(".cm-technical summary"); check("without script the table opens", await page.isVisible(".cs-table tbody tr"));
  await page.selectOption('[name="b"]', "euval-matheria.medas"); await page.click(".cm-form .cs-send"); await page.waitForLoadState("load");
  check("without script the form changes the pair", (await page.textContent(".cs-table thead")).includes("82.30 MEDAS"), page.url());
  await page.goto(base + "/en/categories/natural-materials/natural-terrazzo/?of=euval-matheria");
  await page.click('[data-col="mavel"]'); await page.waitForLoadState("load");
  check("without script a colour opens on its collection", page.url().includes("/collections/euval-matheria/?col=mavel") && (await page.textContent(".pk-tone")).trim() === "MAVEL", page.url());
  await context.close();
}

// The samples reach the mail: one from a close view, two from a comparison whose table is closed (D-224)
if (mail) {
  const words = (line) => JSON.stringify(JSON.parse(line || "{}")).replace(/\\u([0-9a-f]{4})/g, (_, h) => String.fromCharCode(parseInt(h, 16))).replace(/\\\//g, "/");
  for (const [path, open, named] of [
    ["/categories/natural-materials/natural-terrazzo/?of=euval-matheria&in=euval-matheria&col=mavel", ".cm-panel .cm-ask", [["Euval Matheria · 82.60 MAVEL", "/collections/euval-matheria?col=mavel"]]],
    ["/en/categories/natural-materials/natural-terrazzo/?view=compare&of=euval-matheria&a=koren&b=takai", ".cs-compare .cm-ask", [["Euval Matheria · 83.10 KOREN", "/collections/euval-matheria?col=koren"], ["Euval Matheria · 83.20 TAKAI", "/collections/euval-matheria?col=takai"]]],
  ]) {
    const context = await browser.newContext({ viewport: { width: 390, height: 844 }, ignoreHTTPSErrors: true });
    const page = await context.newPage();
    await page.goto(base + path, { waitUntil: "load" });
    if (path.includes("compare")) check("samples: asked with the table closed", await page.$eval(".cm-technical", (el) => !el.open));
    await page.click(open); await page.waitForURL(/contact/); await page.waitForTimeout(800);
    check(`samples: Contact lists ${named.length}`, (await page.textContent(".ad-asked")) === named.map(([name]) => name).join(""));
    await page.fill('[name="name"]', "Test"); await page.fill('[name="email"]', "test@example.com");
    await page.locator('[name="consent"]').check({ force: true }); await page.waitForTimeout(3500);
    await page.click('form[data-afd="LiveEnquiryForm"] [type="submit"]'); await page.waitForTimeout(3000);
    const last = words(existsSync(mail) ? readFileSync(mail, "utf8").trim().split("\n").pop() : "");
    check(`samples: the mail names ${named.length} by maker, collection, code, name and address, in the page's language`, named.every(([name, href]) => last.includes(name) && last.includes(href)) && /Δείγματα/.test(last) && (last.match(/\?col=/g) || []).length === named.length && last.includes(path.startsWith("/en") ? "/en/contact" : "/contact"), last.slice(0, 700));
    await context.close();
  }
}

// The subject reaches the mail
if (mail) {
  const context = await browser.newContext({ viewport: { width: 390, height: 844 }, ignoreHTTPSErrors: true });
  const page = await context.newPage();
  await page.goto(base + "/en/categories/wellness/outdoor-spa/", { waitUntil: "load" });
  await page.click(".ce-ask"); await page.waitForURL(/contact/);
  await page.waitForTimeout(800);
  check("Contact carries the use asked about", (await page.$eval('form [name="category"]', (input) => input.value)) === "wellness/outdoor-spa");
  await page.fill('[name="name"]', "Test"); await page.fill('[name="email"]', "test@example.com");
  await page.locator('[name="consent"]').check({ force: true });
  await page.waitForTimeout(3500);
  await page.click('form[data-afd="LiveEnquiryForm"] [type="submit"]'); await page.waitForTimeout(3000);
  const last = existsSync(mail) ? readFileSync(mail, "utf8").trim().split("\n").pop() : "";
  check("the mail says Wellness and the use", /Wellness · /.test(JSON.stringify(JSON.parse(last || "{}")).replace(/\\\\u([0-9a-f]{4})/g, (_, h) => String.fromCharCode(parseInt(h, 16)))), last.slice(0, 400));
  await context.close();
}
await browser.close();
console.log(`${passed} passed, ${failed} failed`);
process.exit(failed ? 1 : 0);
