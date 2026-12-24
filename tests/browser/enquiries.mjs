// Optional smoke test on an imported review site. No form is submitted.
// node tests/browser/enquiries.mjs http://localhost:8090
import assert from "node:assert/strict";
import { createRequire } from "node:module";
import { pathToFileURL } from "node:url";

const examples = [
  ["ceramica-cielo-itaca-washbasin-suspended-cabinet-128", "a.solid[data-request]", "info", "bas", "#files a[data-doc]"],
  ["fantini-nostromo-5002e804wf", ".tp-ask", "info", "fin", ".tp-files-ask"],
  // A tile decor's address leads to its choice on the collection's page (D-221).
  ["florim-sensiterre-cubo", ".pk-request", "samples", "cod"],
];

export async function checkEnquiries(page, prefix) {
  const form = page.locator("form[data-afd=LiveEnquiryForm]");
  const options = form.locator("fieldset.ad-fieldset");
  const change = form.locator(".ad-intent button");
  const selected = form.locator("input[name=type]:checked");
  const draft = form.locator("textarea[name=message]");
  const chips = form.locator(".site-enquiry__about, .ad-chiprow, .ad-chip--context");
  for (const [slug, button, type, part, files] of examples) {
    await page.goto(prefix + "/products/" + slug + "/", { waitUntil: "domcontentloaded" });
    await page.locator(button).first().click();
    await change.waitFor();
    assert.equal(await options.isVisible(), false);
    assert.equal(await selected.inputValue(), type);
    assert.equal(await draft.inputValue(), "");
    assert.equal(await chips.count(), 0);
    const item = JSON.parse(await form.locator("input[name=item]").inputValue());
    assert.equal(item.kind, "choice");
    assert(new URL(item.href, page.url()).searchParams.has(part));
    await draft.fill("A personal note");
    if (files) {
      const file = page.locator(files).first();
      for (const node of await file.locator("xpath=ancestor::details[not(@open)]").all()) await node.locator(":scope > summary").click();
      await file.click();
      // A sanitary product's file is an address the server names (D-222); another's still travels as a detail.
      const key = await file.getAttribute("data-doc");
      if (key) await form.locator(`input[name=item][value*="?doc=${key}"]`).waitFor({ state: "attached" });
      else {
        await form.locator("input[name=details]:enabled").waitFor({ state: "attached" });
        assert(await form.locator("input[name=details]").inputValue());
      }
      assert.equal(await chips.count(), 0);
      assert.deepEqual(JSON.parse(await form.locator("input[name=item]").first().inputValue()), item);
    }
    await change.click();
    assert(await selected.evaluate(el => el === document.activeElement));
    await options.locator("label:has(input[value=showroom])").click();
    await change.waitFor();
    assert.equal(await selected.inputValue(), "showroom");
    assert.equal(await draft.inputValue(), "A personal note");
  }
  await page.goto(prefix + "/collections/ceramica-sant-agostino-lunaris/");
  assert.equal(await chips.count(), 0);
  assert.equal(await form.locator("input[name=item]").count(), 0);
  const tile = page.locator(".pk-request");
  await tile.click();
  await change.waitFor();
  const choice = JSON.parse(await form.locator("input[name=item]").inputValue());
  assert.equal(choice.kind, "choice");
  for (const key of ["col", "sur", "cod"]) assert(new URL(choice.href, page.url()).searchParams.get(key));
  assert.equal(await chips.count(), 0);
  await page.goto(prefix + "/contact/?type=samples#enquiry");
  assert.equal(await chips.count(), 0);
  await change.waitFor();
  assert.equal(await selected.inputValue(), "samples");
  await change.click();
  await page.keyboard.press("ArrowRight");
  assert(await options.isVisible());
  await page.keyboard.press("Space");
  await change.waitFor();
  assert.equal(await selected.inputValue(), "project");
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const { chromium } = createRequire(import.meta.url)("playwright");
  const base = new URL(process.argv[2]).href.replace(/\/$/u, "");
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    for (const prefix of [base, base + "/en"]) {
      for (const width of [390, 1440]) {
        const page = await browser.newPage({ viewport: { width, height: 844 }, hasTouch: width < 761, isMobile: width < 761 });
        await checkEnquiries(page, prefix);
        await page.context().close();
      }
    }
  } finally {
    await browser.close();
  }
}
