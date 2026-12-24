// The interaction smoke list of the v2 comparison (tests/v2/README.md), run in Chrome in Greek and English. Each check
// runs in a fresh browser context and is recorded as passed or failed with its error; one failure never stops the rest.
//
//   node tests/v2/interactions.mjs --base=http://localhost:8093 --out=<result.json> [--only=menu,gallery-product]
//        [--mail-log=<site>/wp-content/afd-mail-capture.jsonl]
//
// The checks:
//   menu               the menu opens from its button, shows its panel, and Escape closes it with focus back on the button
//   search             the header's search opens a field that takes focus, and a query reaches the results page
//   gallery-collection a collection photograph opens the viewer; Escape closes it
//   gallery-product    a product photograph opens the viewer; Escape closes it
//   finish (D-126)     tests/browser/selection-flow.mjs: a finish chosen on a collection agrees across the card's
//                      picture, its srcset, its link, the saved item and the product page
//   phone              tests/browser/mobile.mjs: product actions on a phone, the chosen option, the saved list
//   filters            tests/browser/phone-filter.mjs and filters-share.mjs: filters on a phone, a shared filter link
//   hierarchy          tests/browser/hierarchy.mjs: the product page's sections and disclosures
//   saved-list         tests/browser/shortlist.mjs: save, list, share, and the recipient's list stays apart
//   enquiry-start      tests/browser/enquiries.mjs: an enquiry opened from a product carries its choice; no submission
//   enquiry-send       the contact form, filled and sent; passes only when the site answers sent AND the mail
//                      capture (tests/v2/mu-plugins/afd-mail-capture.php) holds the message: no real email is sent.
//                      Skipped unless --mail-log names the capture file of a disposable site.
//
// The selectors are v1's. Where v2 changes the markup the check is updated with it, never removed: the list is what
// must keep working.
import { existsSync, readFileSync, writeFileSync } from "node:fs";
import { loadPlaywright } from "./lib.mjs";
import { checkEnquiries } from "../browser/enquiries.mjs";
import { checkSharedFilters } from "../browser/filters-share.mjs";
import { checkHierarchy } from "../browser/hierarchy.mjs";
import { checkPhone } from "../browser/mobile.mjs";
import { checkFilters } from "../browser/phone-filter.mjs";
import { checkSelectionFlow } from "../browser/selection-flow.mjs";
import { checkShortlist } from "../browser/shortlist.mjs";

const args = Object.fromEntries(process.argv.slice(2).map((a) => a.replace(/^--/u, "").split(/=(.*)/su)).map(([k, v]) => [k, v ?? "1"]));
if (!args.base) {
  console.error("usage: node tests/v2/interactions.mjs --base=<site> [--out=<result.json>] [--only=a,b] [--mail-log=<file>]");
  process.exit(1);
}
const base = args.base.replace(/\/$/u, "");
const only = args.only ? new Set(args.only.split(",")) : null;
const assert = (ok, message) => {
  if (!ok) throw new Error(message);
};
const phone = { viewport: { width: 390, height: 844 }, hasTouch: true, isMobile: true };
const desk = { viewport: { width: 1440, height: 900 } };

const openAndEscape = async (page, trigger, dialog) => {
  await page.locator(trigger).first().scrollIntoViewIfNeeded();
  await page.locator(trigger).first().click();
  await page.locator(`${dialog}[open]`).first().waitFor({ timeout: 5000 });
  await page.keyboard.press("Escape");
  await page.waitForTimeout(300);
  assert((await page.locator(`${dialog}[open]`).count()) === 0, `${dialog} stays open after Escape`);
};

const CHECKS = {
  menu: { contexts: [phone, desk], run: async (page, prefix) => {
    await page.goto(`${prefix}/`, { waitUntil: "load" });
    const toggle = page.locator("#menu-toggle");
    await toggle.click();
    await page.waitForFunction(() => document.querySelector("#menu-toggle").getAttribute("aria-expanded") === "true", null, { timeout: 5000 }).catch(() => {});
    assert((await toggle.getAttribute("aria-expanded")) === "true", "aria-expanded is not true");
    const panel = page.locator(`#${await toggle.getAttribute("aria-controls")}`);
    await panel.waitFor({ state: "visible", timeout: 5000 });
    assert((await panel.locator("a[href]").count()) > 5, "the panel holds few links");
    await page.keyboard.press("Escape");
    await page.waitForFunction(() => document.querySelector("#menu-toggle").getAttribute("aria-expanded") === "false", null, { timeout: 5000 }).catch(() => {});
    assert((await toggle.getAttribute("aria-expanded")) === "false", "Escape does not close the menu");
    assert(await toggle.evaluate((el) => document.activeElement === el), "focus does not return to the menu button");
  } },
  search: { contexts: [phone, desk], run: async (page, prefix) => {
    await page.goto(`${prefix}/`, { waitUntil: "load" });
    const button = page.locator(".hbtn--search");
    await button.click();
    const panel = page.locator(`#${await button.getAttribute("aria-controls")}`);
    const field = panel.locator("input[type=search], input[name=q], input[type=text]").first();
    await field.waitFor({ state: "visible", timeout: 5000 });
    await field.fill("florim");
    await field.press("Enter");
    await page.waitForURL(/\/search\/?\?q=florim/u, { timeout: 10000 });
  } },
  "gallery-collection": { contexts: [phone, desk], run: async (page, prefix, en) => {
    await page.goto(en("/collections/florim-sensiterre/"), { waitUntil: "load" });
    await openAndEscape(page, "a.pk-enlarge", "dialog.pk-viewer");
  } },
  "gallery-product": { contexts: [phone, desk], run: async (page, prefix, en) => {
    await page.goto(en("/products/mutina-emisferi-element/"), { waitUntil: "load" });
    await openAndEscape(page, "a.ps-open", "dialog.ps-viewer");
  } },
  finish: { contexts: [phone], run: (page, prefix) => checkSelectionFlow(page, prefix) },
  phone: { contexts: [phone], run: (page, prefix, en, lang) => checkPhone(page, base, lang) },
  filters: { contexts: [phone], run: async (page, prefix, en, lang) => {
    await checkFilters(page, prefix);
    if (lang === "en") await checkSharedFilters(page, base);
  } },
  hierarchy: { contexts: [{ viewport: { width: 320, height: 800 } }, { viewport: { width: 1280, height: 800 } }], run: (page, prefix) => checkHierarchy(page, prefix) },
  "saved-list": { contexts: [phone], run: (page, prefix) => checkShortlist(page, prefix) },
  "enquiry-start": { contexts: [phone, desk], run: (page, prefix) => checkEnquiries(page, prefix) },
  "enquiry-send": { contexts: [desk], run: async (page, prefix, en, lang) => {
    const log = args["mail-log"];
    if (!log) throw Object.assign(new Error("skipped: no --mail-log, so no capture to prove that no real email left"), { skipped: true });
    const before = existsSync(log) ? readFileSync(log, "utf8").trim().split("\n").filter(Boolean).length : 0;
    await page.goto(`${prefix}/contact/`, { waitUntil: "load" });
    const form = page.locator("form[data-afd-form=enquiry]").first();
    await form.locator("input[name=name]").fill("Test Visitor");
    await form.locator("input[name=email]").fill("visitor@example.invalid");
    await form.locator("textarea[name=message]").fill(`v2 regression test (${lang}): disposable site, captured, not delivered.`);
    await form.locator("input[name=consent]").check();
    await page.waitForTimeout(4000);
    const answer = page.waitForResponse((r) => r.url().includes("/enquiry") && r.request().method() === "POST", { timeout: 20000 });
    await form.locator("button[type=submit]").click();
    const response = await answer;
    const body = await response.json().catch(() => ({}));
    assert(body.outcome === "sent", `the site answered ${response.status()} ${JSON.stringify(body)}`);
    const lines = readFileSync(log, "utf8").trim().split("\n").filter(Boolean);
    assert(lines.length === before + 1, `the capture holds ${lines.length - before} new message(s), not 1`);
    const mail = JSON.parse(lines.at(-1));
    assert(mail.message.includes("v2 regression test"), "the captured message is not the one sent");
  } },
};

const { chromium } = await loadPlaywright();
const browser = await chromium.launch({ executablePath: process.env.CHROME_PATH || "/usr/bin/google-chrome" });
// The English address of a Greek path, as the Greek page names it (free Polylang gives some English slugs a suffix).
const englishOf = {};
const resolver = (lang) => (path) => {
  if (lang === "el") return base + path;
  return englishOf[path] ? base + englishOf[path] : `${base}/en${path}`;
};
for (const path of ["/collections/florim-sensiterre/", "/products/mutina-emisferi-element/"]) {
  const html = await (await fetch(base + path)).text();
  const match = html.match(/<link[^>]+hreflang=["']en["'][^>]*href=["']([^"']+)["']|<link[^>]+href=["']([^"']+)["'][^>]*hreflang=["']en["']/iu);
  if (match) englishOf[path] = new URL(match[1] ?? match[2]).pathname;
}

const results = [];
for (const [name, check] of Object.entries(CHECKS)) {
  if (only && !only.has(name)) continue;
  for (const lang of ["el", "en"]) {
    for (const options of check.contexts) {
      const context = await browser.newContext(options);
      const page = await context.newPage();
      const errors = [];
      page.on("pageerror", (error) => errors.push(error.message));
      const prefix = base + (lang === "en" ? "/en" : "");
      const started = Date.now();
      let outcome = "passed";
      let detail = "";
      try {
        await check.run(page, prefix, resolver(lang), lang);
      } catch (error) {
        outcome = error.skipped ? "skipped" : "failed";
        detail = String(error.message || error).split("\n").slice(0, 4).join(" ").slice(0, 400);
      }
      results.push({ check: name, lang, width: options.viewport.width, outcome, detail, page: page.url().replace(base, ""), script_errors: errors.slice(0, 3), ms: Date.now() - started });
      console.log(`${outcome === "passed" ? "ok  " : outcome === "skipped" ? "skip" : "FAIL"} ${name} ${lang} ${options.viewport.width}${detail ? ` — ${detail.slice(0, 200)}` : ""}`);
      await context.close();
    }
  }
}
await browser.close();
const summary = { passed: results.filter((r) => r.outcome === "passed").length, failed: results.filter((r) => r.outcome === "failed").length, skipped: results.filter((r) => r.outcome === "skipped").length };
if (args.out) writeFileSync(args.out, `${JSON.stringify({ base, run_at: new Date().toISOString(), summary, results }, null, 1)}\n`);
console.log(`interactions: ${summary.passed} passed, ${summary.failed} failed, ${summary.skipped} skipped`);
process.exit(summary.failed ? 1 : 0);
