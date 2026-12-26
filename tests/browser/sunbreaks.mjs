// Sunbreaks (D-228) in a real browser: the grid, its views and filters, each collection by model and finish, the way back,
// the saved list, the board, the request's draft, the search and the pages without script. Nothing is sent.
// Usage: node tests/browser/sunbreaks.mjs [base]; needs playwright and the whole catalogue (`npm run site`).
import assert from "node:assert/strict";
import { createRequire } from "node:module";
const { chromium } = createRequire(import.meta.url)("playwright");

const base = process.argv[2] || "http://localhost:8088";
const proxy = process.env.HTTPS_PROXY && { server: process.env.HTTPS_PROXY, bypass: "localhost,127.0.0.1" };
const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH || undefined, proxy: proxy || undefined, args: proxy ? ["--ignore-certificate-errors"] : [] });
const errors = [];
let done = 0;
const ok = (value, text) => { assert.ok(value, text); done++; };
const same = (a, b, text) => { assert.deepEqual(a, b, text); done++; };
const context = (width, more = {}) => browser.newContext({ viewport: { width, height: width < 800 ? 844 : 900 }, reducedMotion: "reduce", ...more });
const open = async (from, path) => {
  const page = await from.newPage();
  page.on("pageerror", (error) => errors.push(`${path}: ${error.message}`));
  await page.goto(base + path, { waitUntil: "load" });
  return page;
};
const text = async (page, selector) => (await page.locator(selector).first().innerText()).replace(/\u00a0/g, " ").trim();
const cards = (page) => page.locator("#collections article:visible").evaluateAll((all) => all.map((card) => card.dataset.id));
const swap = (page, act) => Promise.all([page.waitForResponse((r) => r.url().includes("/categories/shading")), act()]).then(() => page.waitForFunction(() => !document.querySelector("main.sb").hasAttribute("aria-busy")));
const query = (page) => Object.fromEntries(new URL(page.url()).searchParams);
const ORDER = ["mutina-emisferi", "wow-design-icon", "wow-design-reef"];

// ---- Every width, both languages: the first screen is the grid, and nothing is wider than the window.
for (const width of [320, 390, 760, 761, 1050, 1051, 1440]) {
  const at = await context(width);
  for (const prefix of ["", "/en"]) {
    const page = await open(at, `${prefix}/categories/shading/`);
    same(await cards(page), ORDER, `${width}${prefix}: the collections in order`);
    same(await page.locator(".td-grid").evaluate((grid) => getComputedStyle(grid).gridTemplateColumns.split(" ").length), width > 1050 ? 3 : 2, `${width}: the columns`);
    const frame = await page.locator(".td-picture").first().boundingBox();
    ok(Math.abs(frame.width / frame.height - 0.8) < 0.01 && frame.y < 420, `${width}: a 4:5 picture in the first screen`);
    same(await page.locator("h1").count(), 1, "one h1");
    same(await page.locator(".tl-opener, .td-makers, #products, main .tc-save, main .mb-add").count(), 0, "no opener, makers, products or plus");
    for (const path of ["/categories/shading/?choose=filters", "/collections/mutina-emisferi/", "/collections/wow-design-icon/?from=shading", "/collections/wow-design-reef/?cod=136498"]) {
      await page.goto(base + prefix + path, { waitUntil: "load" });
      ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), `${width} ${prefix}${path}: no sideways scroll`);
    }
    await page.close();
  }
  await at.close();
}

const desk = await context(1440);
// ---- The views and the filters.
{
  const page = await open(desk, "/en/categories/shading/");
  await swap(page, () => page.locator("[data-view=models]").click());
  same([await cards(page), query(page)], [ORDER, { view: "models" }], "models keep the order and say so in the address");
  same(await page.locator(".sb-piece img").count(), 3, "a whole module on each card");
  await swap(page, () => page.goBack());
  same(await page.locator(".sb-piece").count(), 0, "Back returns to the settings");

  await page.locator(".tl-filter").click();
  await page.locator(".tl-panel").waitFor();
  await swap(page, () => page.getByLabel("Cotto", { exact: true }).check());
  await swap(page, () => page.getByLabel("6 × 20 × 10 cm").check());
  await page.waitForFunction(() => document.querySelector(".tl-panel output").textContent === "(1)");
  await swap(page, () => page.locator(".tl-panel button").click());
  same([await cards(page), new URL(page.url()).search], [["wow-design-icon"], "?colour=cotto&size=6x20x10"], "Cotto and 6 × 20 × 10 leave Icon");
  same(new URL(await page.locator("#collections h3 a").getAttribute("href")).search, "?from=shading&cod=133255", "and its card names UPN INOUT 133255");
  same(new URL(await page.locator(".fh-lang").first().getAttribute("href")).search, "?colour=cotto&size=6x20x10", "the other language keeps the filters");
  await page.reload();
  same(await cards(page), ["wow-design-icon"], "a reload keeps them");

  await page.locator("#collections h3 a").click();
  await page.locator("main.pk.is-ready").waitFor();
  same([await text(page, ".pk-piece[aria-checked=true] > span"), await text(page, ".pk-variants:not([hidden]) .pk-tone"), await text(page, ".pk-variants:not([hidden]) .pk-article"), await text(page, "#sizes .pk-value")], ["UPN INOUT", "Cotto", "Code 133255", "6 × 20 × 10 cm"], "the page opens on that variant");
  ok((await page.locator(".pk-img").last().getAttribute("src")).endsWith("/133255.webp"), "with its own photograph");
  same(await page.locator(".pk-crumb a").evaluateAll((all) => all.map((a) => new URL(a.href).pathname)), ["/en/", "/en/categories/shading/"], "and leads back to Sunbreaks");
  await page.locator(".pk-piece", { hasText: "IPN INOUT" }).click();
  same([await text(page, ".pk-variants:not([hidden]) .pk-tone"), await text(page, ".pk-variants:not([hidden]) .pk-article"), await text(page, "#sizes .pk-value"), query(page)], ["Cotto", "Code 133254", "10 × 20 × 10 cm", { from: "shading", cod: "133254" }], "IPN INOUT keeps Cotto: 133254");
  await page.waitForFunction(() => [...document.querySelectorAll(".pk-img")].at(-1).src.endsWith("/133254.webp"));
  await page.goBack();
  await page.waitForFunction(() => document.querySelectorAll("#collections article").length === 1);
  same(new URL(page.url()).search, "?colour=cotto&size=6x20x10", "Back returns to the filtered grid");

  await page.goto(`${base}/en/categories/shading/?colour=beige&size=6x20x10`);
  same([await cards(page), await text(page, ".td-empty")], [[], "No collections for this selection. Clear all"], "two choices of no one variant leave nothing");
  await swap(page, () => page.locator(".td-empty a").click());
  same([await cards(page), new URL(page.url()).search], [ORDER, ""], "Clear all brings all back");
  await page.locator(".tl-filter").focus();
  await page.keyboard.press("Enter");
  await page.locator(".tl-panel").waitFor();
  await page.keyboard.press("Escape");
  same(await page.evaluate(() => [document.querySelector("#filters").childElementCount, document.activeElement.className]), [0, "tl-filter"], "Escape closes the filters and returns to their button");
  await page.close();
}

// ---- Icon from Tiles: its own category, one address, and no change by looking at rooms.
{
  const page = await open(desk, "/en/collections/wow-design-icon/");
  same(await page.locator(".pk-crumb a").evaluateAll((all) => all.map((a) => new URL(a.href).pathname)), ["/en/", "/en/categories/tiles/"], "Tiles stay its own category");
  const before = query(page);
  await page.locator(".pk-stage [data-mode=room]").click();
  ok(/IPN INOUT · Cotto.*UPN INOUT · Cotto/s.test(await text(page, ".pk-caption")), "a room names both profiles in Cotto");
  same(await text(page, ".pk-variants:not([hidden]) .pk-note"), "Setting image pending for IPN INOUT · Sand", "and what has no room is said");
  await page.locator(".pk-turn [data-step='1']").click();
  same([await text(page, ".pk-variants:not([hidden]) .pk-tone"), before, query(page).cod], ["Sand", {}, "132080"], "the choice stays Sand");
  await page.locator(".pk-caption a", { hasText: "UPN INOUT" }).click();
  same(query(page).cod, "133255", "a room's own link chooses what it names");
  await page.locator(".pk-chip[aria-checked=true]:visible").focus();
  await page.keyboard.press("ArrowLeft");
  same([await text(page, ".pk-variants:not([hidden]) .pk-tone"), await page.locator(".pk-chip[aria-checked=true]:visible").count()], ["Sand", 1], "the arrows choose a finish");
  same(await page.locator(".pk-fold[open]").count(), 0, "the folds stay closed");
  await page.locator(".pk-enlarge").click();
  ok(await page.locator(".pk-viewer[open] .pk-whole").isVisible(), "the picture enlarges");
  await page.keyboard.press("Escape");
  same(await page.locator(".pk-product:visible").count(), 0, "no product link that would lead back here");

  // Each article is a list entry of its own; the board takes the exact one.
  await page.evaluate(() => localStorage.clear());
  await page.goto(`${base}/en/collections/wow-design-icon/?cod=132080`);
  await page.locator(".pk-save").click();
  await page.locator(".pk-chip:visible", { hasText: "Cotto" }).click();
  await page.locator(".pk-save").click();
  await page.goto(`${base}/en/collections/mutina-emisferi/?fin=brown`);
  same([await text(page, ".pk-variants:not([hidden]) .pk-tone"), await text(page, ".pk-variants:not([hidden]) .pk-article")], ["Brown", ""], "?fin= opens the finish; no code is made up");
  await page.locator(".pk-save").click();
  await page.locator(".pk-chip:visible", { hasText: "Light Blue" }).click();
  await page.locator(".pk-save").click();
  same(await page.evaluate(() => window.AFD.saved.items().map((item) => [item.id, item.href])), [
    ["wow-design-icon-ipn-inout-132080", "/en/collections/wow-design-icon?cod=132080"], ["wow-design-icon-ipn-inout-133254", "/en/collections/wow-design-icon?cod=133254"],
    ["mutina-emisferi-element-brown", "/en/products/mutina-emisferi-element?fin=brown"], ["mutina-emisferi-element-light-blue", "/en/products/mutina-emisferi-element?fin=light-blue"],
  ], "four articles, four entries");
  same(new URL(await page.locator(".pk-product").getAttribute("href")).search, "?fin=light-blue", "the product's page in the chosen finish");
  await page.locator(".pk-product").click();
  await page.waitForLoadState("load");
  same([new URL(page.url()).pathname.replace(/\/$/, ""), await text(page, ".ps-current")], ["/en/products/mutina-emisferi-element", "Light Blue"], "opens there and stays there");
  await page.close();
}

// ---- Reef: depth changes the photograph, the code, the size and the standard.
{
  const page = await open(desk, "/collections/wow-design-reef/?from=shading");
  await page.locator("#files summary").click();
  const norm = () => page.locator(".pk-tests:visible small").allInnerTexts();
  ok((await norm()).some((n) => n.includes("10545-3:2018")) && !(await norm()).some((n) => n.includes("10545-3:1997")), "Reef has its own edition of the standard");
  await page.locator(".pk-piece", { hasText: "Reef Narrow" }).click();
  same([query(page).cod, await text(page, "#sizes .pk-value")], ["136498", "11,2 × 11,2 × 4,5 cm"], "Reef Narrow is 136498, 4,5 deep");
  await page.locator("#files summary").click().catch(() => {});
  if (!(await page.locator("#files[open]").count())) await page.locator("#files summary").click();
  ok((await norm()).some((n) => n.includes("10545-3:1997")) && !(await norm()).some((n) => n.includes("10545-3:2018")), "and Reef Narrow the other");
  await page.waitForFunction(() => [...document.querySelectorAll(".pk-img")].at(-1).src.endsWith("/136498.webp"));
  const other = new URL(await page.locator(".fh-lang").first().getAttribute("href"));
  same(other.search, "?from=shading&cod=136498", "the other language keeps the choice and the way back");
  await page.goto(other.href);
  same(await text(page, ".pk-variants:not([hidden]) .pk-article"), "Code 136498", "there too");
  await page.goto(`${base}/products/wow-design-reef-reef-narrow/`);
  same([new URL(page.url()).pathname.replace(/\/$/, ""), query(page).cod], ["/collections/wow-design-reef", "136498"], "the product's address leads to its choice");
  await page.goto(`${base}/collections/wow-design-reef/?cod=999999`);
  ok(await page.locator(".pk-invalid").isVisible(), "an unknown code is said");
  await page.close();
}

// ---- The request: the exact article and paper, and the visitor's own words kept. Nothing is sent.
{
  const page = await open(desk, "/collections/wow-design-icon/?cod=133255");
  const attached = (href) => page.waitForFunction((want) => [...document.querySelectorAll("#enquiry input[name=item]")].some((item) => JSON.parse(item.value).href === want), href, { timeout: 5000 });
  await page.locator(".pk-request").click();
  await attached("/collections/wow-design-icon?cod=133255");
  await page.locator("#enquiry textarea[name=message]").fill("Για δύο ανοίγματα, 240 cm.");
  await page.locator("#files summary").click();
  await page.locator(".pk-askone").first().click();
  await page.waitForFunction(() => [...document.querySelectorAll("#enquiry input[name=item]")].some((item) => JSON.parse(item.value).href.includes("?doc=")));
  ok((await page.locator("#enquiry textarea[name=message]").inputValue()).includes("Για δύο ανοίγματα, 240 cm."), "the visitor's words stay");
  await page.goto(`${base}/collections/mutina-emisferi/?col=brown`);
  await page.locator(".pk-request").click();
  await attached("/collections/mutina-emisferi?dec=mutina-emisferi-element&fin=brown");
  done += 3;
  await page.close();
}

// ---- The board, the search, the menu, the home, the footer and the makers.
{
  const page = await open(desk, "/en/collections/wow-design-reef/?cod=136498");
  await page.locator(".mb-add").click();
  await page.locator(".mb-add-boards button").first().click();
  await page.waitForFunction(() => (localStorage.getItem("afoideli:moodboards:1") || "").includes("wow-design-reef-reef-narrow"));
  await page.goto(`${base}/en/collections/mutina-emisferi/?fin=light-blue`);
  await page.locator(".mb-add").click();
  await page.locator(".mb-add-boards button").first().click();
  await page.waitForFunction(() => { const kept = localStorage.getItem("afoideli:moodboards:1") || ""; return kept.includes("mutina-emisferi-element:light-blue") && kept.includes("wow-design-reef-reef-narrow"); });
  done += 2;
  for (const [word, code] of [["136498", "136498"], ["133255", "133255"]]) {
    await page.goto(`${base}/search/?q=${word}`);
    const found = await page.locator("main a[href*='/collections/']").evaluateAll((all) => [...new Set(all.map((a) => new URL(a.href).search))]);
    same(found, [`?cod=${code}`], `the search finds ${word}, once`);
  }
  await page.goto(`${base}/search/?q=${encodeURIComponent("σκίαστρα")}`);
  const listed = await page.locator("main a[href*='/collections/']").evaluateAll((all) => all.map((a) => new URL(a.href).pathname.replace(/\/$/, "").split("/").pop()));
  for (const id of ORDER) ok(listed.includes(id) && new Set(listed).size >= 3, `the word for the category finds ${id}`);
  await page.goto(`${base}/`);
  ok(await page.locator("a[href$='/categories/shading/']").count() >= 3, "the home, the menu and the footer lead to the category itself");
  for (const [maker, ids] of [["mutina", ["mutina-emisferi"]], ["wow-design", ["wow-design-icon", "wow-design-reef"]]]) {
    await page.goto("about:blank");
    await page.goto(`${base}/brands/${maker}/#category=shading`);
    await page.waitForFunction(() => document.querySelector("li[data-collection]") && document.querySelectorAll("li[data-collection]").length < 4);
    same((await page.locator("li[data-collection]").evaluateAll((all) => [...new Set(all.map((a) => a.dataset.collection))])).sort(), ids, `${maker}'s page finds its sunbreaks`);
  }
  await page.close();
}

// ---- A phone, by touch.
{
  const phone = await context(390, { hasTouch: true, isMobile: true });
  const page = await open(phone, "/collections/wow-design-icon/?from=shading&cod=132080");
  await page.locator("main.pk.is-ready").waitFor();
  const swipe = (dx) => page.locator(".pk-stage").evaluate((stage, by) => {
    const touch = (x) => new Touch({ identifier: 1, target: stage, clientX: x, clientY: 300 });
    stage.dispatchEvent(new TouchEvent("touchstart", { touches: [touch(200)], changedTouches: [touch(200)], bubbles: true }));
    stage.dispatchEvent(new TouchEvent("touchend", { touches: [], changedTouches: [touch(200 + by)], bubbles: true }));
  }, dx);
  await swipe(-120);
  same(query(page).cod, "133254", "a swipe goes to the next finish");
  await swipe(-120);
  same(query(page).cod, "132081", "then to the next model");
  const small = await page.locator(".pk-config a:visible, .pk-config button:visible, .pk-config summary:visible").evaluateAll((all) => all.filter((node) => node.getBoundingClientRect().height < 43.5).map((node) => node.className));
  same(small, [], "every control is 44 px high");
  await phone.close();
}

// ---- Without script: the filters, the grid and every variant.
{
  const bare = await context(390, { javaScriptEnabled: false });
  const page = await open(bare, "/en/categories/shading/");
  await page.locator(".tl-filter").click();
  await page.getByLabel("Cotto", { exact: true }).check();
  await page.getByLabel("6 × 20 × 10 cm").check();
  await page.locator(".tl-panel button").click();
  same(await cards(page), ["wow-design-icon"], "the form answers");
  await page.locator("#collections h3 a").click();
  same((await page.locator(".pk-chip:visible").count()), 2, "the model's finishes are links");
  await page.locator(".pk-piece", { hasText: "IPN INOUT" }).click();
  ok(await page.locator(".pk-variants:visible .pk-heading", { hasText: "IPN INOUT" }).count() === 0 && (await text(page, ".pk-variants:visible .pk-article")).startsWith("Code 13"), "a model is a link too");
  await page.locator("#files summary").click();
  ok(await page.locator(".pk-tests:visible").count() === 1, "the tests stand in the page");
  await bare.close();
}

await browser.close();
same(errors, [], "no script error");
console.log(`sunbreaks: ${done} checks, all pass`);
