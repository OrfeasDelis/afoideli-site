// The kitchens in a real browser (D-230): a model's page. Usage: node tests/browser/kitchens.mjs [base]; needs playwright and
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

// ------------------------------------------------------------------------------------------------- without script, and the widths
{
  const context = await fresh({ javaScriptEnabled: false });
  const page = await visit(context, "/collections/scavolini-poetica/");
  assert.equal(await shown(page), 9);
  assert.equal(await page.locator("fieldset.k-filter").isVisible(), false);
  await page.locator("nav.k-filter a", { hasText: "Γωνιακή" }).click();
  assert.equal(await shown(page), 3);
  assert.equal(await page.locator(".k-save:visible").count(), 0);
  await context.close();
}
for (const width of [320, 390, 768, 1024, 1440, 1920]) {
  const context = await fresh({ viewport: { width, height: 800 } });
  for (const path of ["/collections/scavolini-poetica/", "/en/collections/scavolini-poetica/"]) {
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
