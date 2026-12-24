// The sanitary collection page (D-222) in a real browser: its photographs, tabs, filters, samples by material, the colour a
// category sends, Back, the language, what its plus saves, its files, the keyboard and a visit without script.
// Usage: node tests/browser/sanitary-collection.mjs [base]; needs playwright and the whole catalogue (`npm run site`).
import assert from "node:assert/strict";
import { createRequire } from "node:module";
let chromium;
try {
  ({ chromium } = createRequire(import.meta.url)("playwright"));
} catch {
  ({ chromium } = createRequire("/home/claude/.npm-global/lib/node_modules/")("playwright"));
}

const base = process.argv[2] || "http://localhost:8088";
const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH || undefined, args: (process.env.CHROMIUM_ARGS || "").split(" ").filter(Boolean) });
const errors = [];
const cards = (page) => page.locator("#product-list [data-product]");
const settled = async (page, total) => {
  await page.waitForFunction((total) => !document.querySelector("#product-list[aria-busy]") && document.querySelectorAll("#product-list [data-product]").length === total, total, { timeout: 15000 }).catch(async () => {
    assert.fail(`${page.url()}: ${await cards(page).count()} cards, expected ${total}`);
  });
};
const hash = (page) => new URL(page.url()).hash;
const itaca = "/collections/ceramica-cielo-itaca/";
const cabinet = "ceramica-cielo-itaca-washbasin-suspended-cabinet-128";

for (const width of [390, 1440]) for (const lang of ["el", "en"]) {
  const prefix = lang === "en" ? "/en" : "";
  const say = (el, en) => (lang === "en" ? en : el);
  const context = await browser.newContext({ viewport: { width, height: 900 }, reducedMotion: "reduce", hasTouch: width < 700 });
  const page = await context.newPage();
  page.on("pageerror", (error) => errors.push(`${lang} ${width} ${page.url()}: ${error.message}`));
  const go = async (path) => {
    // A second address of the same page is a new visit.
    await page.goto("about:blank");
    await page.goto(base + prefix + path, { waitUntil: "load" });
  };

  // ---- the page as it opens
  await go(itaca);
  await settled(page, 18);
  assert.equal(await page.locator("h1").count(), 1);
  assert.ok((await page.evaluate(() => document.documentElement.scrollWidth)) <= width, `no overflow at ${width}`);
  assert.equal(await page.locator(".feature").evaluate((element) => Math.round(element.getBoundingClientRect().top + scrollY)), 0);
  assert.equal(await page.locator(".plus-btn:visible").count(), 18, "every product can be saved");
  assert.equal(await page.locator(".sw .plus-btn").count(), 18, "and only a product");
  assert.deepEqual(await page.locator(".looks a").allInnerTexts(), say(["Όλα", "Λεκάνες", "Μπιντέ", "Νιπτήρες", "Συμπληρωματικά"], ["All", "WCs", "Bidets", "Washbasins", "Accessories"]));

  // ---- its photographs: the next, the viewer, Escape, the focus
  await page.locator(".feature [data-move='1']").click();
  await page.waitForFunction(() => !document.querySelectorAll(".feature .slide")[1].hidden);
  await page.locator(".feature .slide:not([hidden])").focus();
  await page.keyboard.press("Enter");
  assert.equal(await page.locator("#viewer").evaluate((dialog) => dialog.open), true);
  assert.match(await page.locator("#viewer .light-top span").innerText(), /^02 \/ 04$/);
  await page.keyboard.press("Escape");
  assert.equal(await page.evaluate(() => document.activeElement.classList.contains("slide")), true);

  // ---- a tab: the fittings without a category of their own stand under the accessories; Back undoes it
  await page.locator('.looks [data-kind="extra"]').click();
  await settled(page, 5);
  assert.equal(await page.locator('[data-product*="-fitting"]').count(), 4);
  assert.equal(hash(page), "#fit=extra");
  await page.locator('.looks [data-kind="wc"]').click();
  await settled(page, 2);
  await page.goBack();
  await settled(page, 5);
  assert.equal(await page.locator(".looks [aria-current]").getAttribute("data-kind"), "extra");
  await page.goBack();
  await settled(page, 18);
  assert.equal(hash(page), "");

  // ---- the filters, by keyboard: Escape gives the focus back; the number before they are applied; the chip takes one away
  await page.locator("#openfilters").focus();
  await page.keyboard.press("Enter");
  assert.equal(await page.locator("#filters").isVisible(), true);
  await page.keyboard.press("Escape");
  assert.equal(await page.locator("#filters").isVisible(), false);
  assert.equal(await page.evaluate(() => document.activeElement.id), "openfilters");
  await page.keyboard.press("Enter");
  await page.locator('#filters [value="wc-wall"]').check();
  await page.locator('#filters [value="basin-top"]').check();
  await page.waitForFunction(() => document.querySelector("#filters .total").textContent === "(2)");
  await page.locator("#filters [type=submit]").click();
  await settled(page, 2);
  assert.equal(hash(page), "#fit=wc-wall,basin-top");
  assert.equal(await page.locator("#activecount").innerText(), "2");
  await page.locator(".applied > div button").first().click();
  await settled(page, 1);
  await page.locator(".applied [data-clear]").click();
  await settled(page, 18);
  await page.locator("#openfilters").click();
  await page.locator('[name="code"]').fill("it-vsk");
  await page.keyboard.press("Enter");
  await settled(page, 1);
  assert.equal(await cards(page).getAttribute("data-product"), "ceramica-cielo-itaca-wall-hung-rimless");

  // ---- the samples: one name on two materials is two; each goes to its own part
  await go(itaca);
  await page.locator("#openpalette").click();
  const two = page.locator('[data-finish$=":agave"]');
  assert.deepEqual(await two.evaluateAll((all) => all.map((one) => one.getAttribute("aria-label"))), say(["Κεραμικό · Agave", "Λάκα · Agave"], ["Ceramic · Agave", "Lacquer · Agave"]));
  await two.nth(1).focus();
  assert.equal(await page.locator(".p-head span").innerText(), say("Λάκα · Agave", "Lacquer · Agave"));
  await page.keyboard.press("Enter");
  await settled(page, 7);
  assert.equal(hash(page), "#finish=lacquer:agave");
  const link = page.locator(`[data-product="${cabinet}"] h3 a`);
  assert.match(await link.getAttribute("href"), /\?cab=lacquered-cabinet-ag&sel=part$/);
  assert.equal(await page.locator(`[data-product="${cabinet}"] .card-spec`).innerText(), "Agave");
  await two.first().click();
  await settled(page, 13);
  assert.match(await link.getAttribute("href"), /\?bas=ceramic-ag&sel=part$/);
  // Its own photograph only where the record ties one.
  assert.match(await page.locator('[data-product="ceramica-cielo-itaca-wall-hung-rimless"] .setting').getAttribute("src"), /\/ceramica-cielo-itaca-wall-hung-rimless\//);
  // The samples a tab cannot have are not offered.
  let possible = [];
  await page.locator('.looks [data-kind="extra"]').click();
  await Promise.all([
    page.waitForResponse(async (response) => {
      if (!/group=finish/.test(response.url())) return false;
      possible = (await response.json()).group.choices.map((choice) => choice.id);
      return true;
    }),
    page.locator("#openpalette").click(),
  ]);
  // A preview on SQLite cannot answer which finishes a selection leaves: every sample then stays open.
  if (possible.length) await page.waitForFunction(() => document.querySelector('[data-finish="ceramic:talco"]').disabled);
  else assert.equal(await page.locator("[data-finish]:disabled").count(), 0);
  await page.goBack();
  await settled(page, 13);

  // ---- the plus saves the choice, the part left open named
  await page.locator(`[data-product="${cabinet}"] .plus-btn`).click();
  const saved = await page.evaluate(() => window.AFD.saved.items().at(-1));
  assert.equal(saved.id, cabinet + "-part-bas-ceramic-ag");
  assert.equal(saved.href, `${prefix}/products/${cabinet}?bas=ceramic-ag&sel=part`);
  assert.equal(saved.sel, say("Agave · Επιλέξτε φινίρισμα επίπλου", "Agave · Choose cabinet finish"));
  assert.equal(await page.locator(`[data-product="${cabinet}"] .plus-btn`).getAttribute("aria-pressed"), "true");

  // ---- the language keeps it; Back from a product too
  const other = page.locator("a.fh-lang:visible, .fb-footer-lang a[lang]:not([aria-current])").first();
  assert.match(await other.getAttribute("href"), /#finish=ceramic:agave$/);
  await link.click();
  await page.waitForURL(/\/products\//);
  await page.goBack();
  await settled(page, 13);
  assert.equal(await page.locator('[data-finish="ceramic:agave"]').getAttribute("aria-pressed"), "true");

  // ---- the colour a category sends, until an exact sample takes its place
  await go(itaca + "#fit=wc-wall&colour=green");
  await settled(page, 1);
  assert.deepEqual((await page.locator(".applied > div button").allInnerTexts()).map((text) => text.replace(/\s*×$/, "")), say(["Κρεμαστή λεκάνη", "Πράσινο"], ["Wall-hung WC", "Green"]));
  assert.ok((await page.locator(".selected-dots .dot").count()) > 1, "the card shows its greens");
  assert.doesNotMatch(await page.locator("#product-list h3 a").getAttribute("href"), /\?/);
  await page.locator("#openpalette").click();
  await page.locator('[data-finish="ceramic:lino"]').click();
  await page.waitForFunction(() => location.hash === "#fit=wc-wall&finish=ceramic:lino");
  await page.waitForFunction(() => document.querySelector(".card-spec").textContent === "Lino");
  await page.goBack();
  await page.waitForFunction(() => /colour=green$/.test(location.hash) && document.querySelector(".card-spec").textContent === "");

  // ---- the older address holds; unknown and repeated values are left out
  await go(itaca + "#fit=basin-furniture&finish=ceramic%3Aagave");
  await settled(page, 6);
  await go(itaca + "#fit=nothing&colour=mauve&finish=ceramic:agave&finish=ceramic:lino");
  await settled(page, 18);
  assert.equal(await page.locator(".applied").isVisible(), false);

  // ---- a request that fails says so and can be tried again
  await page.route("**/listing/sanitary-collection**", (route) => route.abort());
  await page.locator('.looks [data-kind="wc"]').click();
  await page.locator(".trouble button").waitFor();
  await page.unroute("**/listing/sanitary-collection**");
  await page.locator(".trouble button").click();
  await settled(page, 2);
  assert.equal(await page.locator(".trouble").isVisible(), false);

  // ---- a file is asked for by its name, apart from the message
  await page.locator("[data-ask]").first().click();
  await page.waitForFunction(() => window.AFD.enquiry.forms[0].state.context.length === 1);
  const form = await page.evaluate(() => { const { type, context } = window.AFD.enquiry.forms[0].state; return { type, context, message: document.querySelector("#enquiry textarea").value }; });
  assert.equal(form.type, "info");
  assert.equal(form.context[0].kind, "note");
  assert.match(form.context[0].label, /News 2024/);
  assert.equal(form.message, "");

  // ---- the others: both shelf models are washbasins; a finish's own code finds it
  await go("/collections/ceramica-cielo-teseo/#fit=basin");
  await settled(page, 8);
  assert.equal(await page.locator('[data-product*="ceramic-shelf-with-basins"]').count(), 2);
  await go("/collections/ceramica-flaminia-app/#code=AP118GARG");
  await settled(page, 1);
  assert.match(await page.locator("#product-list h3 a").getAttribute("href"), /\?fin=argilla-matt$/);
  assert.match(await page.evaluate(() => JSON.parse(document.querySelector("[data-save]").dataset.save).item.sel), /^AP118GARG · /);
  assert.ok((await page.evaluate(() => document.documentElement.scrollWidth)) <= width);
  await context.close();

  // ---- without script
  const plain = await browser.newContext({ viewport: { width, height: 900 }, javaScriptEnabled: false });
  const still = await plain.newPage();
  await still.goto(base + prefix + itaca);
  assert.equal(await cards(still).count(), 18);
  assert.equal(await still.locator(".slide:visible").count(), 1);
  assert.equal(await still.locator(".looks, .view, .plus-btn, #filters, #palette").filter({ visible: true }).count(), 0, "nothing that needs the script");
  assert.equal(await still.locator('.series-foot a[href="#enquiry"]').count(), 1);
  await plain.close();
}

assert.deepEqual(errors, []);
await browser.close();
console.log("sanitary-collection: ok");
