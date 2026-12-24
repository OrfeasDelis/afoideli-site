// The sanitary product page (D-222) in a real browser: the stage, the choice, the optional piece, the request, in both
// languages on a phone and a desktop, with the keyboard, Back, and script off. No form is submitted.
// Usage: node tests/browser/sanitary-product.mjs [base]; needs playwright and the sanitary catalogue (`npm run site`).
import assert from "node:assert/strict";
import { execSync } from "node:child_process";
import { createRequire } from "node:module";

function playwright() {
  try {
    return createRequire(import.meta.url)("playwright");
  } catch {
    return createRequire(`${execSync("npm root -g", { encoding: "utf8" }).trim()}/`)("playwright");
  }
}
const { chromium } = playwright();
const base = (process.argv[2] || "http://localhost:8088").replace(/\/$/u, "");
const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH || undefined, args: (process.env.CHROMIUM_ARGS || "").split(" ").filter(Boolean) });
const errors = [];
const vanity = "/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128";
const wc = "/products/ceramica-cielo-itaca-wall-hung-rimless";
const app = "/products/ceramica-flaminia-app-ap118";
const seat = "ceramica-flaminia-app-qkcw09";

for (const prefix of ["", "/en"]) for (const width of [390, 1440]) {
  const en = prefix === "/en";
  const phone = width < 761;
  const context = await browser.newContext({ viewport: { width, height: phone ? 844 : 900 }, hasTouch: phone, isMobile: phone, reducedMotion: "reduce" });
  const page = await context.newPage();
  page.on("pageerror", (error) => errors.push(`${page.url()}: ${error.message}`));
  const open = async (path) => {
    await page.goto(base + prefix + path, { waitUntil: "load" });
    await page.locator(".sw-product.is-ready").waitFor();
    assert(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), `${page.url()} is wider than the screen`);
    assert.equal(await page.locator("h1").count(), 1);
  };
  const query = () => new URL(page.url()).search;
  const mode = () => page.locator(".stage").getAttribute("data-mode");
  const caption = () => page.locator(".caption [role=status]").innerText();
  const pick = (key, id) => page.locator(`label:has(input[name="${key}"][value="${id}"])`).click();
  const attached = async (hrefs) => {
    const want = hrefs.map((href) => prefix + href).sort();
    try {
      await page.waitForFunction((want) => JSON.stringify([...document.querySelectorAll("#enquiry input[name=item]")].map((item) => JSON.parse(item.value).href).sort()) === JSON.stringify(want), want, { timeout: 5000 });
    } catch {
      assert.deepEqual(await page.locator("#enquiry input[name=item]").evaluateAll((items) => items.map((item) => item.value)), want);
    }
  };

  // The photographed pair, then a pair no photograph proves, then one part left open.
  await open(vanity + "/");
  assert.equal(await mode(), "room");
  assert.equal(await caption(), "Avena / Rovere sbiancato");
  assert.equal(await page.locator(".elevation").isVisible(), false);
  assert.equal(await page.locator(".finish-picker:visible").count(), 1, "one palette open at a time");
  await pick("bas", "ceramic-ag");
  assert.equal(query(), "?bas=ceramic-ag&cab=wooden-cabinet-rs");
  assert.equal(await mode(), "try");
  assert.equal(await caption(), en ? "Illustrative preview" : "Ενδεικτική απεικόνιση");
  assert.equal(await page.locator(".trace img").count(), 4, "the basin and the three doors");
  await page.locator(".enlarge").click();
  assert.match(await page.locator("#viewer .light-bottom").innerText(), en ? /^Illustrative preview · Agave/ : /^Ενδεικτική απεικόνιση · Agave/);
  assert.equal(await page.locator("#viewer .trace").count(), 2);
  await page.keyboard.press("ArrowRight");
  assert.equal(await page.locator("#viewer .trace").count(), 0, "the original stands beside the illustration");
  await page.keyboard.press("Escape");
  assert(await page.locator(".enlarge").evaluate((node) => node === document.activeElement), "focus returns");
  await page.locator('.mode [data-mode="product"]').click();
  assert.equal(await mode(), "product");
  assert.equal(await caption(), en ? "Reference photograph" : "Ενδεικτική φωτογραφία");
  assert.equal(await page.locator(".caption .dot").count(), 2);
  const saved = () => page.evaluate(() => window.AFD.saved.items());
  await page.locator(".sp-save").click();
  const pair = (await saved()).at(-1);
  assert.equal(pair.id, "ceramica-cielo-itaca-washbasin-floor-cabinet-128-ceramic-ag-wooden-cabinet-rs");
  assert.equal(pair.href, `${prefix}${vanity}?bas=ceramic-ag&cab=wooden-cabinet-rs`);
  assert.match(pair.image, /mobile-lungo-terra-dx/, "saved with a photograph, not the illustration");
  assert.match(await page.locator(`.others .product-card a`).first().getAttribute("href"), /\?bas=ceramic-ag&cab=wooden-cabinet-rs$/);
  assert.match(await page.locator("header .fh-lang").first().getAttribute("href"), /\?bas=ceramic-ag&cab=wooden-cabinet-rs$/);
  // The keyboard: the other part, then its radios by the arrows.
  await page.locator('.part[data-part="cab"]').focus();
  await page.keyboard.press("Enter");
  assert.equal(await page.locator("#palette-bas").isVisible(), false);
  await page.locator('input[name="cab"]:checked').focus();
  await page.keyboard.press("ArrowLeft");
  assert.doesNotMatch(query(), /cab=wooden-cabinet-rs/);
  for (const label of await page.locator(".finish-picker:visible .real-grid label").all()) assert((await label.boundingBox()).height >= 44);

  await open(vanity + "/?bas=ceramic-av&sel=part");
  assert.equal(await page.locator('input[name="cab"]:checked').count(), 0);
  assert.equal(await page.locator("#palette-cab").isVisible(), true, "the undecided part stands open");
  assert.equal(await page.locator('[data-mode="try"]:visible').count(), 0);
  assert.equal(await page.locator("#badlink").isVisible(), false);
  await page.locator("[data-request]").click();
  await attached([vanity + "?bas=ceramic-av&sel=part"]);
  // The choice changes behind the open request, which follows it.
  await pick("cab", "wooden-cabinet-rs");
  await attached([vanity + "?bas=ceramic-av&cab=wooden-cabinet-rs"]);
  for (const address of ["?bas=nothing&cab=wooden-cabinet-rt", "?bas=ceramic-ag&bas=ceramic-av&cab=wooden-cabinet-rt", "?bas[]=ceramic-ag&cab=wooden-cabinet-rt", "?fin=ceramic-ag&cab=wooden-cabinet-rt"]) {
    await open(vanity + "/" + address);
    assert.equal(await page.locator("#badlink").isVisible(), true, address);
    assert.equal(await page.locator('input[name="cab"]:checked').getAttribute("value"), "wooden-cabinet-rt", "the valid part is kept");
  }
  await page.locator("#dimensions summary").click();
  assert.match(await page.locator("#dimensions").innerText(), en ? /Cabinet dimensions[\s\S]*128 × 33\.5 × 85 cm/ : /Διαστάσεις επίπλου[\s\S]*128 × 33,5 × 85 cm/);
  assert.equal(await page.locator(".configurations a").count(), 3);

  // A piece of one part. Its tracing waits for the owner's approval: photographs and samples only.
  await open(wc + "/");
  assert.equal(await caption(), "Lino");
  await pick("fin", "terre-ag");
  assert.equal(await caption(), "Agave");
  await page.waitForFunction(() => /8034-itaca-2/.test(document.querySelector("#picture img").src));
  await pick("fin", "essential-fu");
  assert.equal(query(), "?fin=essential-fu");
  assert.equal(await mode(), "product");
  assert.equal(await page.locator('.elevation, [data-mode="try"]').count(), 0);
  assert.match(await caption(), en ? /^Reference/ : /^Ενδεικτική φωτογραφία/);
  await page.locator('.stage [data-move="1"]').click();
  assert.equal(await mode(), "room");
  await page.goto(base + prefix + app + "/");
  await page.goBack();
  await page.locator(".sw-product.is-ready").waitFor();
  assert.equal(await page.locator('input[name="fin"]:checked').getAttribute("value"), "essential-fu", "Back returns to the choice");

  // One finish, no dimensions, two optional seats, each its own line; the files asked for beside them.
  await open(app + "/");
  assert.equal(await page.locator("#dimensions, .stage-ui, .thumbnav, .finish-picker").count(), 0);
  const caution = await page.locator(".caution").boundingBox();
  assert(caution.y < (await page.locator("[data-request]").boundingBox()).y, "the maker's caution stands before the request");
  await page.locator("#options summary").click();
  assert.equal(await page.locator("input[name=opt]").count(), 2);
  await page.locator(`.pieces label:has(input[value="${seat}"])`).click();
  assert.equal(query(), `?fin=white-glossy&opt=${seat}&opf=white-glossy`);
  await page.locator(".piece-save").click();
  assert.equal((await saved()).at(-1).id, `${seat}-white-glossy`, "the seat is saved as itself");
  await page.locator(".sp-save").click();
  assert.equal((await saved()).at(-1).id, "ceramica-flaminia-app-ap118-white-glossy", "and the WC without it");
  await page.locator("#files summary").click();
  await page.locator("#files a[data-doc]").first().click();
  const wcLine = app + "?fin=white-glossy";
  const file = app + "?doc=" + (await page.locator("#files a[data-doc]").first().getAttribute("data-doc"));
  await attached([wcLine, `/products/${seat}?fin=white-glossy`, file]);
  assert.equal(await page.locator("#enquiry textarea[name=message]").inputValue(), "", "the visitor's message is his own");
  if (!(await page.locator("#options").evaluate((fold) => fold.open))) await page.locator("#options summary").click();
  await page.locator("[data-remove]").click();
  await attached([wcLine, file]);
  assert.equal(query(), "?fin=white-glossy");
  await page.locator("#files summary").click();
  await page.locator("[data-undoc]:visible").click();
  await attached([wcLine]);
  await open(`${app}/?opt=${seat}&opf=nothing`);
  assert.equal(await page.locator("#badlink").isVisible(), true);
  assert.equal(await page.locator("input[name=opt]:checked").getAttribute("value"), seat);
  await open(`${app}/?opt=ceramica-cielo-itaca-oval-washbasin`);
  assert.equal(await page.locator("#badlink").isVisible(), true);
  assert.equal(await page.locator("input[name=opt]:checked").count(), 0);
  await context.close();

  // Script off: the choice is a form, every palette is open, every photograph a link.
  const plain = await browser.newContext({ viewport: { width, height: 900 }, javaScriptEnabled: false });
  const still = await plain.newPage();
  await still.goto(base + prefix + vanity + "/");
  assert.equal(await still.locator(".finish-picker:visible").count(), 2);
  assert.equal(await still.locator(".stage-ui:visible").count(), 0);
  await still.locator('label:has(input[value="ceramic-ag"])').click();
  await still.locator(".apply").click();
  assert.match(still.url(), /\?bas=ceramic-ag&cab=wooden-cabinet-rs$/);
  assert.equal(await still.locator(".elevation .trace img").count(), 4);
  assert.equal(await still.locator(".elevation").isVisible(), true);
  await plain.close();
  console.log(en ? "en" : "el", width, "passed");
}
assert.deepEqual(errors, []);
await browser.close();
