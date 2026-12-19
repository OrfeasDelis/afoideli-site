// Optional smoke test on an imported review site. Each language uses a fresh context.
// node tests/browser/shortlist.mjs http://localhost:8090
// No form is submitted. The recipient of a shared list never acquires the sender's saved items.
import assert from "node:assert/strict";
import { createRequire } from "node:module";
import { pathToFileURL } from "node:url";

export async function checkShortlist(page, prefix) {
  const product = prefix + "/products/ceramica-cielo-itaca-washbasin-suspended-cabinet-128/";
  const go = address => page.goto(address, { waitUntil: "domcontentloaded" });
  const drawer = page.locator("#list-drawer");
  const save = page.locator(".mobile-actions > button");
  const open = () => page.locator(".header-count").locator("..").click();
  const saved = () => page.evaluate(() => window.AFD.saved.items().map(item => item.href));

  await go(product);
  // A pre-existing collection or obsolete trim must not reappear beside real choices.
  await page.evaluate(() => {
    localStorage.setItem(window.AFD.lib.savedList.SAVED_LIST_KEY, JSON.stringify([
      { id: "florim-ardoise", kind: "collection", href: "/collections/florim-ardoise", brand: "Florim", name: "Ardoise" },
      { id: "old", kind: "model", href: "/en/products/florim-ardoise-step", brand: "Florim", name: "Step" },
    ]));
  });
  await page.reload({ waitUntil: "domcontentloaded" });
  assert.deepEqual(await saved(), []);
  await save.click();
  const [original] = await saved();
  await open();
  assert.equal(await drawer.locator(".shortlist-samples img").count(), 2);
  await drawer.locator(".shortlist-tools button").first().click();
  await drawer.locator(".shortlist-info select").selectOption({ index: 1 });
  await drawer.locator(".shortlist-editor input").fill("Room A");
  await drawer.locator(".shortlist-editor button[type=submit]").click();
  await drawer.locator(".shortlist-group button").click();
  await drawer.locator(".shortlist-editor input").fill("Guest bathroom");
  await drawer.locator(".shortlist-editor button[type=submit]").click();
  await drawer.locator(".shortlist-tools button").last().click();
  const address = await drawer.locator(".shortlist-output input").inputValue();
  const payload = JSON.parse(Buffer.from(new URL(address).hash.slice("#shortlist=".length), "base64url").toString("utf8"));
  assert.equal(payload.length, 1);
  assert.equal(payload[0][0], original);
  assert(!JSON.stringify(payload).includes("Guest bathroom"));

  const recipient = await page.context().browser().newPage();
  try {
    await recipient.goto(address, { waitUntil: "domcontentloaded" });
    const shared = recipient.locator("#list-drawer");
    await shared.waitFor();
    assert.equal(await shared.locator(".shortlist-samples img").count(), 2);
    assert.equal(await shared.locator(".ad-shortlist__item button").count(), 0);
    assert.equal(await shared.locator(".ad-drawer__foot").isVisible(), false);
    assert.equal(await recipient.evaluate(() => window.AFD.saved.items().length), 0);
    payload.push(["/collections/florim-ardoise", "Florim", "Ardoise", "", "", [], 0]);
    const old = address.split("#")[0] + "#shortlist=" + Buffer.from(JSON.stringify(payload)).toString("base64url");
    await recipient.goto(old);
    await recipient.reload({ waitUntil: "domcontentloaded" });
    await shared.waitFor();
    assert.equal(await shared.locator(".ad-shortlist__item").count(), 1);
    payload[0][0] = "//example.invalid";
    await recipient.goto(address.split("#")[0] + "#shortlist=" + Buffer.from(JSON.stringify(payload)).toString("base64url"));
    await recipient.reload({ waitUntil: "domcontentloaded" });
    assert.equal(await shared.isVisible(), false);
  } finally {
    await recipient.context().close();
  }

  for (const keep of [false, true]) {
    await drawer.locator(".shortlist-info a.shortlist-action").first().click();
    await save.locator(".shortlist-updating").waitFor();
    await page.locator('.sp-option:has(input[name=basin]:enabled:not(:checked))').first().click();
    await save.click();
    await page.locator(".shortlist-edit button").nth(keep ? 1 : 0).click();
    assert.equal((await saved()).length, keep ? 2 : 1);
    if (!keep) assert.notEqual((await saved())[0], original);
    await open();
    assert.equal(await drawer.locator(".shortlist-group h3").innerText(), "Guest bathroom");
  }
  await drawer.locator(".ad-drawer__foot a").click();
  await page.waitForURL(/\/contact\/?\?type=project&quote=1#enquiry$/);
  const form = page.locator("form[data-afd=LiveEnquiryForm]");
  const attached = form.locator("input[name=item]");
  await attached.first().waitFor({ state: "attached" });
  const items = await attached.evaluateAll(inputs => inputs.map(input => JSON.parse(input.value)));
  assert.deepEqual(items.map(item => item.href), await saved());
  assert(items.every(item => item.kind === "saved" && item.group === "Guest bathroom"));
  assert.equal(await form.locator(".ad-chiprow").count(), 0);
  await form.locator(".ad-intent button").click();
  await form.locator("label:has(input[value=showroom])").click();
  await attached.first().waitFor({ state: "detached" });
  await go(prefix + "/contact/");
  await page.waitForFunction(() => window.AFD.enquiry.ready);
  assert.equal(await attached.count(), 0);
  assert.equal((await saved()).length, 2);
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const base = new URL(process.argv[2]).href.replace(/\/$/, "");
  const { chromium } = createRequire(import.meta.url)("playwright");
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    for (const language of ["el", "en"]) {
      const page = await browser.newPage({ viewport: { width: 390, height: 844 }, hasTouch: true, isMobile: true });
      await checkShortlist(page, base + (language === "en" ? "/en" : ""));
      await page.context().close();
    }
  } finally {
    await browser.close();
  }
}
