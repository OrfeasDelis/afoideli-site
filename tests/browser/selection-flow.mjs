// Optional on an imported review site. Use a fresh browser context per language.
// node tests/browser/selection-flow.mjs http://localhost:8090
import assert from "node:assert/strict";
import { createRequire } from "node:module";
import { pathToFileURL } from "node:url";

// An old srcset can keep the previous finish on screen even when src is correct.
async function checkCardPhoto(image, file) {
  await image.scrollIntoViewIfNeeded();
  const { src, srcset, sizes, currentSrc } = await image.evaluate(async img => {
    await img.decode();
    return { src: img.src, srcset: img.srcset, sizes: img.sizes, currentSrc: img.currentSrc };
  });
  assert.equal(new URL(src).pathname.split("/").pop(), file);
  assert.match(srcset, /\s320w\b/);
  assert.ok(sizes);
  const candidates = srcset.split(",").map(entry => entry.trim().split(/\s+/)[0]);
  for (const candidate of candidates) {
    assert.equal(new URL(candidate, src).href.replace(/\.w\d+\.webp$/, ".webp"), src);
  }
  assert.ok(candidates.some(url => new URL(url, src).href === currentSrc), "Displayed photo must match the finish");
  return { src, srcset, sizes };
}

export async function checkSelectionFlow(page, prefix) {
  const product = "ceramica-cielo-itaca-washbasin-suspended-cabinet-128";
  const list = () => page.evaluate(() => window.AFD.saved.items().at(-1));
  await page.goto(prefix + "/collections/ceramica-cielo-itaca/#finish=ceramic%3Aagave", { waitUntil: "domcontentloaded" });
  await page.locator('.ic-grid:not([aria-busy]) a[href*="fin=terre-ag"]').first().waitFor();
  assert.equal(await page.locator(".ic-picks select").count(), 0);
  const card = page.locator("#" + product);
  if (!(await card.isVisible())) await page.locator(".ic-bottom [data-more]").click();
  const link = card.locator("h3 a");
  await link.waitFor();
  assert.match(await link.getAttribute("href"), /\?bas=ceramic-ag&sel=part$/);
  await card.locator(".ad-savebtn").click();
  const selection = await list();
  assert.equal(selection.id, product + "-part-bas-ceramic-ag");
  assert.match(selection.href, /\?bas=ceramic-ag&sel=part$/);
  await link.click();
  await page.locator("main.sp.sp-ready").waitFor();
  assert.equal(await page.locator('input[name="basin"]:checked').inputValue(), "ceramic-ag");
  assert.equal(await page.locator('input[name="cabinet"]:checked').count(), 0);
  assert.equal(await page.locator(".sp-save").getAttribute("aria-pressed"), "true");
  await page.locator('.sp-option:has(input[name="cabinet"])').first().click();
  const pair = new URL(page.url()).searchParams;
  assert.equal(pair.get("bas"), "ceramic-ag");
  assert(pair.get("cab"));
  assert.equal(pair.has("sel"), false);
  await page.goBack();
  await page.locator("#" + product + ' h3 a[href*="bas=ceramic-ag"]').waitFor();

  // Past the first eight of its group: its address opens the group.
  await page.goto(prefix + "/collections/fantini-nostromo/?fin=matt-black#fantini-nostromo-5002e010b-4400m111a", { waitUntil: "domcontentloaded" });
  const model = page.locator("#fantini-nostromo-5002e010b-4400m111a");
  await model.locator(".no-save").click();
  const tap = await list();
  assert.match(tap.href, /\?fin=matt-black$/);
  assert.match(tap.name, /4400M111A/);
  await model.locator(".no-open").click();
  await page.locator('#quick [name="variant"]').selectOption("chrome");
  assert.match(await page.locator("#quick .no-quicklink").getAttribute("href"), /\?fin=chrome$/);

  await page.goto(prefix + "/collections/zucchetti-octo-x/", { waitUntil: "domcontentloaded" });
  const octo = page.locator("#zucchetti-zox5760");
  const photo = octo.locator(".no-product img");
  const original = await checkCardPhoto(photo, "zox5760-x.webp");
  // v2 (D-182, D-183): the finishes' small row at the head of the models; the card's whole link carries the choice.
  await page.locator('.no-finishes label:has(input[value="xp21"])').click();
  assert.match(await octo.locator(".no-product").getAttribute("href"), /\?fin=xp21$/);
  await checkCardPhoto(photo, "zox5760-xp21.webp");
  await page.locator(".no-clear").click();
  assert.doesNotMatch(await octo.locator(".no-product").getAttribute("href"), /[?&]fin=/);
  assert.deepEqual(await checkCardPhoto(photo, "zox5760-x.webp"), original);

  // The chosen Kry article has its own photo. Its saved colour chip uses the white swatch (D-221: the picker).
  await page.goto(prefix + "/collections/ceramica-sant-agostino-lunaris/", { waitUntil: "domcontentloaded" });
  await page.locator("main.pk.is-ready").waitFor();
  await page.locator('.pk-surfaces [data-sur="kry"]').click();
  const own = () => page.locator(".pk-img").last().evaluate(img => new URL(img.src).pathname);
  await page.waitForFunction(() => /kry/i.test([...document.querySelectorAll(".pk-img")].at(-1).src));
  if (!/cod=CSALUNWK12/.test(page.url())) {
    await page.locator("#sizes > summary").click();
    await page.locator('.pk-size[data-key="60x120"]').click();
  }
  const sample = await page.locator('.pk-textures [aria-checked="true"]').getAttribute("data-src");
  const article = await own();
  assert.ok(article && !sample.endsWith(article));
  await page.locator(".pk-save").click();
  const tile = await list();
  assert.equal(tile.id, "ceramica-sant-agostino-lunaris-CSALUNWK12");
  assert.match(tile.href, /\?col=white&sur=kry&cod=CSALUNWK12$/);
  assert.equal(tile.image, article);
  await page.locator(".header-count").locator("..").click();
  const chip = page.locator('#list-drawer a[href*="cod=CSALUNWK12"] .shortlist-samples img');
  await chip.waitFor();
  assert.equal(await chip.evaluate(img => img.src), new URL(sample, page.url()).href);

  // A decor is saved as its exact article, on the collection's page.
  await page.goto(prefix + "/collections/florim-sensiterre/?cod=781841", { waitUntil: "domcontentloaded" });
  await page.locator("main.pk.is-ready").waitFor();
  await page.locator(".pk-save").click();
  const decor = await list();
  assert.equal(decor.id, "florim-sensiterre-cubo-781841");
  assert.match(decor.href, /\/collections\/florim-sensiterre\?cod=781841$/);
  assert.match(decor.name, /^Cubo 781841$/);
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const base = new URL(process.argv[2]).href.replace(/\/$/, "");
  const { chromium } = createRequire(import.meta.url)("playwright");
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    for (const prefix of [base, base + "/en"]) {
      const page = await browser.newPage({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
      await checkSelectionFlow(page, prefix);
      await page.context().close();
    }
  } finally {
    await browser.close();
  }
}
