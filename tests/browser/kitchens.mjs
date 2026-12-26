// The kitchens in a real browser (D-230 to D-232): the Kitchens page, a model and a variation. Usage: node tests/browser/kitchens.mjs [base]; needs playwright and
// a site holding the kitchens (`npm run site`). No enquiry is sent.
import assert from "node:assert/strict";
import { createRequire } from "node:module";
const { chromium } = createRequire(import.meta.url)("playwright");

const base = (process.argv[2] || "http://localhost:8088").replace(/\/$/, "");
const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH || undefined });
const errors = [];
const LIST = "afoideli:saved-list:pilots:3c1019b8";
const NUMBERED = /Poetica[\s\u00a0]+\d/;
const visit = async (context, path) => {
  const page = await context.newPage();
  page.on("pageerror", (error) => errors.push(`${path}: ${error.message}`));
  await page.goto(base + path, { waitUntil: "load" });
  return page;
};
const fresh = (options = {}) => browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: "reduce", ...options });
const shown = (page) => page.locator(".k-card:visible").count();
const spoken = (page) => page.locator(".ad-shortlist__item").evaluateAll((rows) => rows.map((row) => row.innerText.replace(/\s*\n\s*/g, " | ")));

// ------------------------------------------------------------------------------------------------- a model: the layouts
{
  const context = await fresh();
  const page = await visit(context, "/collections/scavolini-poetica/");
  assert.equal(await shown(page), 9);
  for (const [layout, count] of [["island", 2], ["linear", 3], ["corner", 3], ["u", 1], ["all", 9]]) {
    await page.locator(`.k-filter label:has(input[value=${layout}])`).click();
    assert.equal(await shown(page), count, layout);
    assert.equal(await page.locator(".k-total").innerText(), String(count));
    assert.equal(await page.locator(".k-browse-invite").isVisible(), count % 2 === 1);
    assert.equal(new URL(page.url()).searchParams.get("layout"), layout === "all" ? null : layout);
  }
  await page.goBack();
  assert.equal(await shown(page), 1, "Back returns to the layout before");
  for (const href of await page.locator("a[hreflang=en]").evaluateAll((links) => links.map((link) => link.href))) assert.match(href, /\/en\/collections\/scavolini-poetica\/\?layout=u#rooms$/);
  // By keyboard: one stop, arrows between the choices.
  await page.locator(".k-filter input:checked").focus();
  await page.keyboard.press("ArrowLeft");
  assert.equal(await page.locator(".k-filter input:checked").inputValue(), "corner");
  // An older address of a kitchen opens on it, whatever the layout asked for.
  await page.goto(`${base}/collections/scavolini-poetica/?layout=corner#scavolini-poetica-7`);
  assert(await page.locator("#scavolini-poetica-7").isVisible());
  // The invitation opens the band on a showroom visit, at either showroom.
  await page.locator(".k-browse-invite a").click();
  await page.waitForFunction(() => document.querySelector("#enquiry input[name=type]:checked")?.value === "showroom");
  assert.deepEqual(await page.locator("#enquiry select[name=showroom] option").evaluateAll((options) => options.map((option) => option.value)), ["peristeri", "kolonaki", "any"]);
  await page.waitForFunction(() => document.querySelector("#enquiry").contains(document.activeElement));
  await context.close();
}

// ------------------------------------------------------------------------------------------------- the saved list
{
  const context = await fresh();
  const page = await visit(context, "/collections/scavolini-poetica/");
  for (const id of ["1", "6"]) await page.locator(`#scavolini-poetica-${id} .k-save`).click();
  assert.equal(await page.locator(".k-save[aria-pressed=true]").count(), 2);
  await page.goto(`${base}/en/collections/scavolini-poetica/?layout=island#rooms`);
  assert.equal(await page.locator(".k-save[aria-pressed=true]:visible").count(), 2, "both are kept in the other language");
  await page.locator(".fh-saved").click();
  await page.locator(".ad-shortlist__item", { hasText: "Island · Pecan Ash · Space Black" }).waitFor();
  await page.locator(".ad-shortlist__item", { hasText: "Island · Steel Stopsol · Fusion White" }).waitFor();
  assert.equal(await page.locator(".ad-shortlist__item").count(), 2);
  const labels = await page.locator(".ad-shortlist__item > button").evaluateAll((buttons) => buttons.map((button) => button.getAttribute("aria-label")));
  assert.equal(new Set(labels).size, 2, "each is taken out by a name of its own");
  await page.locator(".ad-shortlist__item", { hasText: "Space Black" }).locator(":scope > button").click();
  assert.deepEqual(await page.evaluate((key) => JSON.parse(localStorage.getItem(key)).map((item) => item.id), LIST), ["scavolini-poetica-6"]);
  await context.close();
}

// A list kept before D-230, with the maker's numbers: shown without them, in the page's language; what is stored is left alone.
{
  const context = await fresh();
  const old = [
    { id: "scavolini-poetica-3-1", kind: "model", name: "Poetica 3.1 · Corner", brand: "Scavolini · Poetica", href: "/en/products/scavolini-poetica-3-1" },
    { id: "scavolini-poetica-2", kind: "model", name: "Poetica 2", brand: "Scavolini", href: "/collections/scavolini-poetica#scavolini-poetica-2" },
  ];
  await context.addInitScript(([key, value]) => localStorage.setItem(key, value), [LIST, JSON.stringify(old)]);
  for (const answers of [false, true]) {
    if (!answers) await context.route("**/afd/v1/kitchens*", (route) => route.abort());
    else await context.unroute("**/afd/v1/kitchens*");
    const page = await visit(context, "/");
    await page.locator(".fh-saved").click();
    await page.locator(".ad-shortlist__item").nth(1).waitFor();
    if (answers) await page.locator(".ad-shortlist__item", { hasText: "Γωνιακή · Dust · Pietra Avorio Abitum" }).waitFor();
    const rows = await spoken(page);
    assert(rows.every((row) => !NUMBERED.test(row) && /Poetica/.test(row)), rows.join(" / "));
    assert.equal(await page.evaluate((key) => localStorage.getItem(key), LIST), JSON.stringify(old));
    await page.close();
  }
  await context.close();
}

// ------------------------------------------------------------------------------------------------- the Kitchens page
{
  const context = await fresh({ hasTouch: true });
  const page = await visit(context, "/categories/kitchens/");
  const at = () => page.evaluate(() => {
    const slides = [...document.querySelectorAll(".k-slide")];
    const credits = [...document.querySelectorAll(".k-credits a")];
    const open = slides.filter((slide) => !slide.inert);
    const named = credits.filter((credit) => !credit.inert);
    return { index: slides.indexOf(open[0]), open: open.length, same: named.length === 1 && named[0].href === open[0].href, counter: document.querySelector(".k-counter span").textContent };
  });
  assert.deepEqual(await at(), { index: 0, open: 1, same: true, counter: "01" });
  assert.equal(await page.evaluate(() => Math.round(document.querySelector(".k-cover").getBoundingClientRect().height)), 900, "the cover is as high as the window");
  await page.waitForTimeout(6500);
  assert.equal((await at()).index, 0, "it never turns by itself");
  await page.locator("[data-step='1']").click();
  assert.deepEqual(await at(), { index: 1, open: 1, same: true, counter: "02" });
  await page.keyboard.press("ArrowRight");
  await page.keyboard.press("ArrowRight");
  await page.keyboard.press("ArrowRight");
  assert.equal((await at()).index, 0, "the last leads to the first");
  await page.keyboard.press("ArrowLeft");
  assert.equal((await at()).index, 3);
  const swipe = (dx, dy) => page.evaluate(([x, y]) => {
    const cover = document.querySelector(".k-cover");
    const touch = (cx, cy) => new Touch({ identifier: 1, target: cover, clientX: cx, clientY: cy });
    cover.dispatchEvent(new TouchEvent("touchstart", { touches: [touch(600, 400)], changedTouches: [touch(600, 400)], bubbles: true }));
    cover.dispatchEvent(new TouchEvent("touchend", { touches: [], changedTouches: [touch(600 + x, 400 + y)], bubbles: true }));
  }, [dx, dy]);
  await swipe(-120, 10);
  assert.equal((await at()).index, 0, "a swipe turns it");
  await swipe(-60, 200);
  assert.equal((await at()).index, 0, "scrolling does not");
  // The credit opens the kitchen of the photograph.
  await page.locator("[data-step='1']").click();
  const credited = await page.locator(".k-credits a.is-active").getAttribute("href");
  await page.locator(".k-credits a.is-active").click();
  await page.waitForLoadState();
  assert.equal(page.url(), credited);
  assert.equal(await page.locator("main").getAttribute("data-page"), "variation");
  // The layouts.
  await page.goto(`${base}/categories/kitchens/`);
  for (const layout of ["linear", "corner", "u", "island", "corner"]) {
    await page.locator(`.k-layout label:has(input[value=${layout}])`).click();
    assert.equal(await page.locator(".k-examples figure:visible").count(), 1);
    assert.equal(await page.locator(".k-examples figure:visible").getAttribute("data-example"), layout);
  }
  assert.match(page.url(), /\?plan=corner#plans$/);
  for (const href of await page.locator("a[hreflang=en]").evaluateAll((links) => links.map((link) => link.href))) assert.match(href, /\/en\/categories\/kitchens\/\?plan=corner#plans$/);
  await page.goBack();
  assert.equal(await page.locator(".k-examples figure:visible").getAttribute("data-example"), "island");
  await page.goForward();
  await page.locator(".k-examples figure:visible .k-link").click();
  await page.waitForLoadState();
  assert.match(page.url(), /\/collections\/scavolini-poetica\/\?layout=corner#rooms$/);
  assert.equal(await shown(page), 3);
  await context.close();
}

// ------------------------------------------------------------------------------------------------- a variation
{
  const context = await fresh();
  const page = await visit(context, "/products/scavolini-poetica-1/");
  assert.equal(await page.evaluate(() => { const img = document.querySelector(".k-scene img"); return Math.abs(img.clientWidth / img.clientHeight - img.getAttribute("width") / img.getAttribute("height")) < 0.01; }), true, "the photograph is not cropped");
  const zoomed = () => page.locator(".k-scene").evaluate((scene) => scene.classList.contains("is-zoom"));
  const second = page.locator(".k-dot").nth(1);
  const [part, material] = (await second.getAttribute("aria-label")).split(/ · (.*)/);
  await second.focus();
  await page.keyboard.press("Enter");
  assert(await zoomed());
  assert.equal(await page.locator("[data-tip]:visible").count(), 1);
  assert.equal(await page.locator("[data-tip]:visible strong").innerText(), material);
  assert.equal((await page.locator("[data-tip]:visible .k-label").textContent()).trim(), part);
  assert.equal(await page.evaluate(() => document.activeElement.className), "k-clear");
  await page.keyboard.press("Escape");
  assert.equal(await zoomed(), false);
  assert(await second.evaluate((dot) => dot === document.activeElement), "focus returns to the point");
  await second.click();
  await page.locator(".k-clear").click();
  assert.equal(await zoomed(), false);
  assert.equal(await page.locator(".k-inspect p").isVisible(), true);
  // The whole photograph on the screen.
  await page.locator("[data-expand]").click();
  assert.equal(await page.locator("dialog.k-full").evaluate((dialog) => dialog.open), true);
  await page.waitForFunction(() => document.querySelector(".k-full img").naturalWidth > 0);
  await page.keyboard.press("Escape");
  assert.equal(await page.locator("dialog.k-full").evaluate((dialog) => dialog.open), false);
  assert(await page.locator("[data-expand]").evaluate((button) => button === document.activeElement), "and to the button that opened it");
  // Its appointment asks about this kitchen.
  await page.locator(".k-actions a").click();
  await page.waitForFunction(() => document.querySelector("#enquiry input[name=type]:checked")?.value === "showroom");
  assert.equal(await page.locator("#enquiry input[name=item]").first().inputValue(), '{"kind":"page"}');
  // Around the nine and back.
  for (let i = 0; i < 9; i += 1) {
    assert.equal(await page.locator(".k-siblings span").innerText(), `${i + 1} / 9`);
    await page.locator(".k-siblings a").nth(1).click();
    await page.waitForLoadState();
  }
  assert.match(page.url(), /scavolini-poetica-1\/$/);
  await context.close();
}

// Save both islands on their own pages, change the language, take one out, and look at what the other's request carries.
{
  const context = await fresh();
  const page = await visit(context, "/products/scavolini-poetica-1/");
  await page.locator(".k-title .k-save").click();
  await page.goto(`${base}/products/scavolini-poetica-6/`);
  await page.locator(".k-title .k-save").click();
  await page.goto(`${base}/en/products/scavolini-poetica-6/`);
  await page.locator(".k-title .k-save[aria-pressed=true]").waitFor();
  await page.locator(".fh-saved").click();
  await page.locator(".ad-shortlist__item", { hasText: "Island · Pecan Ash · Space Black" }).locator(":scope > button").click();
  await page.locator(".ad-shortlist__item", { hasText: "Island · Steel Stopsol · Fusion White" }).waitFor();
  assert.equal(await page.locator(".ad-shortlist__item").count(), 1);
  assert.deepEqual(await page.evaluate((key) => JSON.parse(localStorage.getItem(key)).map((item) => [item.id, new URL(item.href, location.href).pathname.replace(/^\/en|\/$/g, "")]), LIST), [["scavolini-poetica-6", "/products/scavolini-poetica-6"]]);
  assert((await spoken(page)).every((row) => !NUMBERED.test(row)));
  await context.close();
}

// A photograph whose file fails: the pending frame, and nothing to touch on it.
{
  const context = await fresh();
  await context.route(/scavolini-poetica-3-1\/room|poetica-3-1.*room/, (route) => route.abort());
  const page = await visit(context, "/products/scavolini-poetica-3-1/");
  await page.locator(".k-scene .k-empty, .k-scene .ad-media--empty").first().waitFor();
  assert.equal(await page.locator(".k-dot, .k-inspect, [data-expand]").count(), 0);
  await context.close();
}

// ------------------------------------------------------------------------------------------------- without script, and the widths
{
  const context = await fresh({ javaScriptEnabled: false });
  const page = await visit(context, "/collections/scavolini-poetica/");
  assert.equal(await shown(page), 9);
  assert.equal(await page.locator("fieldset.k-filter").isVisible(), false);
  await page.locator("nav.k-filter a", { hasText: "Γωνιακή" }).click();
  assert.equal(await shown(page), 3);
  assert.equal(await page.locator(".k-save:visible").count(), 0);
  await page.goto(`${base}/categories/kitchens/`);
  assert.equal(await page.locator(".k-examples figure:visible").count(), 4, "every layout is printed");
  assert.equal(await page.locator(".k-plan-word:visible").count(), 4);
  assert.equal(await page.locator(".k-pager:visible, .k-layout:visible").count(), 0);
  await page.goto(`${base}/products/scavolini-poetica-1/`);
  assert.equal(await page.locator(".k-dot:visible, .k-inspect:visible, [data-expand]:visible, .k-save:visible").count(), 0);
  assert(await page.locator(".k-title p", { hasText: "Pecan Ash · Space Black" }).isVisible());
  await context.close();
}
for (const width of [320, 390, 768, 1024, 1440, 1920]) {
  const context = await fresh({ viewport: { width, height: 800 } });
  for (const path of ["/categories/kitchens/", "/collections/scavolini-poetica/", "/products/scavolini-poetica-3-1/"].flatMap((one) => [one, `/en${one}`])) {
    const page = await visit(context, path);
    assert.equal(await page.evaluate(() => document.documentElement.scrollWidth - innerWidth), 0, `${path} at ${width}`);
    const small = await page.locator(".k :is(a, button):visible, .k label:visible").evaluateAll((nodes) => nodes.filter((node) => node.getBoundingClientRect().height < 43.5).map((node) => node.outerHTML.slice(0, 90)));
    assert.deepEqual(small, [], `${path} at ${width}: targets under 44 px`);
    await page.close();
  }
  await context.close();
}

assert.deepEqual(errors, []);
console.log("kitchens: passed");
await browser.close();
