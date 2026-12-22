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
  // The card's one code is the chosen finish's, with the built-in part.
  assert.match(await model.locator(".no-ref").innerText(), / \+ 4400M111A$/);
  await model.locator(".no-save").click();
  const tap = await list();
  assert.match(tap.href, /\?fin=matt-black$/);
  assert.match(tap.name, /4400M111A/);
  // The card is one link, to the product in the finish chosen (D-218).
  assert.match(await model.locator("a").getAttribute("href"), /\?fin=matt-black$/);
  assert.equal(await model.locator("a").count(), 1);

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

  // The chosen Kry article has its own photo. Its saved colour chip uses the white swatch. In v2 (D-180) the size rows
  // are those of the chosen surface: the Kry surface is chosen first.
  await page.goto(prefix + "/collections/ceramica-sant-agostino-lunaris/", { waitUntil: "domcontentloaded" });
  const range = page.locator(".tc-range.is-ready");
  await range.locator('.finish-picker label:has(input[name="surface"][value="kry"])').click();
  // Every code is under a closed fold (D-211).
  await range.locator(".tc-codes > summary").click();
  await range.locator('label:has(input[name="article"][value="CSALUNWK12"])').click();
  const sample = await range.locator(".tc-slab:has(input:checked) img").evaluate(img => img.src);
  const article = await range.locator('input[name="article"]:checked').getAttribute("data-picture");
  assert.ok(article && article !== sample);
  await range.locator(".tc-save").click();
  const tile = await list();
  assert.equal(tile.id, "ceramica-sant-agostino-lunaris-CSALUNWK12");
  assert.match(tile.href, /\?col=white&sur=kry&cod=CSALUNWK12$/);
  assert.equal(tile.image, article);
  await page.locator(".header-count").locator("..").click();
  const chip = page.locator('#list-drawer a[href*="cod=CSALUNWK12"] .shortlist-samples img');
  await chip.waitFor();
  assert.equal(await chip.evaluate(img => img.src), sample);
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
