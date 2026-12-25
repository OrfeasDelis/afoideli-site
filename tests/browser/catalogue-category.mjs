// The surface categories, wellness and the categories on request in a browser (D-223): the views, the choices, Back,
// a reload, the language switch, the uses of a collection's models, the menu, and the request's subject to the mail the
// site hands over. Phone and desktop.
//   node tests/browser/catalogue-category.mjs --base=http://localhost:8088 [--mail=<site>/wp-content/afd-mail-capture.jsonl]
// Needs playwright (NODE_PATH, or PLAYWRIGHT=<module>), and a site with the catalogue imported.
import { createRequire } from "node:module";
import { existsSync, readFileSync } from "node:fs";
const require = createRequire(import.meta.url);
const { chromium } = require(process.env.PLAYWRIGHT || "playwright");
const arg = (name, fallback) => process.argv.find((a) => a.startsWith(`--${name}=`))?.slice(name.length + 3) ?? fallback;
const base = arg("base", "http://localhost:8088");
const mail = arg("mail", "");
let failed = 0, passed = 0;
const check = (what, ok, detail = "") => { ok ? passed++ : failed++; if (!ok) console.log(`FAIL ${what} ${detail}`); };
const FOURTEEN = ["tiles", "natural-materials", "parquet", "wall-panels", "sanitary", "taps", "furniture", "accessories", "mirrors", "enclosures", "kitchens", "shading", "wellness", "radiators"];

const browser = await chromium.launch(process.env.CHROMIUM ? { executablePath: process.env.CHROMIUM } : {});
for (const width of [320, 360, 390, 768, 1440]) {
  const context = await browser.newContext({ viewport: { width, height: width < 700 ? 780 : 900 }, ignoreHTTPSErrors: true, hasTouch: width < 800, reducedMotion: "reduce" });
  const page = await context.newPage();
  const errors = [];
  page.on("pageerror", (error) => errors.push(String(error)));
  const go = (path) => page.goto(base + path, { waitUntil: "load" });
  const settled = () => page.waitForFunction(() => !document.querySelector("#browse")?.hasAttribute("aria-busy"));
  const at = (what) => `${width}px ${what}`;

  // The home's fourteen cards and the menu
  await go("/en/");
  const cards = await page.$$eval(".hv-family", (list) => list.map((a) => ({ id: new URL(a.href).pathname.split("/").filter(Boolean).pop(), w: a.getBoundingClientRect().width, h: a.getBoundingClientRect().height, x: a.getBoundingClientRect().x })));
  check(at("home: the fourteen in their order"), cards.map((c) => c.id).join() === FOURTEEN.join(), cards.map((c) => c.id).join());
  check(at("home: every card is the same size"), cards.every((c) => Math.abs(c.w - cards[0].w) < 1.5 && Math.abs(c.h - cards[0].h) < 1.5));
  if (width > 760) check(at("home: the last two stand in the middle"), Math.abs(cards[12].x + (cards[13].x + cards[13].w) - (cards[0].x + cards[2].x + cards[2].w)) < 2);
  for (const from of ["/en/", "/en/collections/euval-matheria/", "/en/products/4design-arch-s6p10-sp/"]) {
    await go(from);
    await page.click("#menu-toggle");
    const rows = await page.$$eval("#menu-panel .fm-cat", (list) => list.map((a) => ({ id: new URL(a.href).pathname.split("/").filter(Boolean).pop(), h: a.getBoundingClientRect().height })));
    check(at(`menu from ${from}: fourteen once each, the floors and walls first, 44px to tap`), rows.length === 14 && new Set(rows.map((r) => r.id)).size === 14 && rows.slice(0, 4).map((r) => r.id).join() === FOURTEEN.slice(0, 4).join() && rows.every((r) => r.h >= 44), JSON.stringify(rows));
  }
  await page.keyboard.press("Escape");
  check(at("menu: Escape closes it and gives the focus back"), await page.evaluate(() => !document.querySelector("#menu-panel").open && document.activeElement.id === "menu-toggle"));

  // Colours, compare
  await go("/en/categories/natural-materials/");
  check(at("terrazzo: no overflow"), await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
  await page.click(".cs-modes a:nth-child(2)"); await settled();
  await page.selectOption('[name="a"]', "koren"); await settled();
  await page.selectOption('[name="b"]', "takai"); await settled();
  const pair = () => page.$$eval(".cs-side b", (list) => list.map((b) => b.textContent).join());
  check(at("compare: KOREN beside TAKAI, the address says so"), (await pair()) === "KOREN,TAKAI" && /view=compare&a=koren&b=takai/.test(page.url()), page.url());
  check(at("compare: their own values"), await page.$$eval(".cs-table tbody tr:nth-child(2) td:not(.cs-need)", (list) => list.map((td) => td.textContent).join("|")) === "16,3 cm³/ 50 cm²|14,8 cm³/ 50 cm²");
  await page.reload(); check(at("compare: a reload keeps the pair"), (await pair()) === "KOREN,TAKAI");
  const greek = await page.getAttribute(".header .fh-lang", "href");
  check(at("compare: the language link keeps the pair"), /\/categories\/natural-materials\/\?view=compare&a=koren&b=takai/.test(greek) && !/\/en\//.test(greek), greek);
  await page.goBack(); await settled();
  check(at("compare: Back takes the last choice away"), (await pair()) !== "KOREN,TAKAI");
  await go("/en/categories/natural-materials/?view=compare&a=koren&b=takai");
  await page.click(".cs-side"); await page.waitForURL(/col=koren/);
  check(at("a side leads to its mix"), (await page.textContent("#tone-title")).trim() === "KOREN");

  // Formats
  await go("/en/categories/parquet/?view=formats");
  await page.selectOption('[name="size"]', "tre-formati-260-90-190"); await settled();
  check(at("parquet: no Noce Scuro in Tre Formati, Standard Prime"), !(await page.textContent(".cs-palette")).includes("Noce Scuro") && await page.$$eval(".cs-palette .cs-shade", (l) => l.length) === 8);
  await page.selectOption('[name="grade"]', "rustic-select"); await settled();
  check(at("parquet: its Rustic Select code"), (await page.textContent(".cs-palette")).includes("TR/RO/U/RX"));
  await page.click('.cs-shade[href*="TR%2FRO%2FU%2FRX"]'); await page.waitForURL(/cod=/);
  const chosen = () => page.$eval('[name="article"]:checked', (input) => input.value);
  check(at("parquet: the article opens chosen on its collection"), (await chosen()) === "TR/RO/U/RX");
  await go("/en/collections/original-parquet-impregnati/?cod=DT%2FRO%2F2%2FSX#range");
  await page.locator('[name="surface"][value="rustic-select"]').check({ force: true });
  check(at("parquet: Noce Miele, Doghe Toscane 190, Rustic Select is DT/RO/2/RX"), (await chosen()) === "DT/RO/2/RX" && page.url().includes("DT%2FRO%2F2%2FRX"), page.url());

  const grade = (id) => page.$eval(`[name="surface"][value="${id}"]`, (input) => input.disabled);
  await go("/en/collections/original-parquet-impregnati/?cod=DT%2FRO%2FU%2FSX#range");
  await page.locator('[name="size"][value^="tre-formati"]').check({ force: true });
  check(at("parquet: Noce Scuro in Tre Formati goes to Rustic Select, says so and offers no other"), (await chosen()) === "TR/RO/U/RX" && (await grade("standard-prime")) && await page.isVisible(".tc-changed"));
  await go("/en/collections/original-parquet-impregnati/?col=milano-eleganza#range");
  check(at("parquet: Milano Eleganza has no French or Hungarian herringbone"), await page.$$eval('[name="size"]', (l) => l.filter((i) => /francese|ungherese/.test(i.value)).every((i) => i.closest("label").hidden || !i.checkVisibility())));

  // Designs
  await go("/categories/wall-panels/");
  await page.click(".cs-bar .cs-modes a:nth-child(2)"); await settled();
  await page.click("#browse .td-page a"); await page.waitForFunction(() => document.querySelectorAll(".cs-design").length === 48);
  await page.waitForTimeout(80);
  await page.locator(".cs-design").nth(40).scrollIntoViewIfNeeded(); await page.waitForTimeout(350);
  const where = await page.evaluate(() => scrollY);
  const id = await page.locator(".cs-design").nth(40).getAttribute("data-id");
  await page.locator(".cs-design").nth(40).click(); await page.waitForURL(/\/products\//);
  await page.goBack(); await page.waitForFunction(() => document.querySelectorAll(".cs-design").length === 48, null, { timeout: 8000 }).catch(() => {});
  await page.waitForTimeout(500);
  check(at("designs: Back finds the second page and the place"), await page.$$eval(".cs-design", (l) => l.length) === 48 && Math.abs(await page.evaluate(() => scrollY) - where) < 200, `${id} ${where} ${await page.evaluate(() => scrollY)}`);
  await page.selectOption('[name="set"]', "Arch"); await settled();
  check(at("designs: 18 of Arch"), (await page.textContent(".cs-found")).trim() === "18 από 18 σχέδια", await page.textContent(".cs-found"));
  await page.locator('.cs-form [name="q"]').pressSequentially("S6P10 SP", { delay: 40 });
  await page.waitForFunction(() => document.querySelectorAll(".cs-design").length === 1, null, { timeout: 8000 }).catch(() => {});
  check(at("designs: S6P10 SP is one, and the field keeps the text and the focus"), await page.$$eval(".cs-design h3 span", (l) => l.map((s) => s.textContent).join()) === "ARCH S6P10 SP" && await page.evaluate(() => document.activeElement.name === "q" && document.activeElement.value === "S6P10 SP"));
  await page.selectOption('[name="set"]', ""); await settled();
  await go(`/en/categories/wall-panels/?line=${encodeURIComponent("Decorative lines")}`);
  const lines = (await page.textContent(".cs-found")).trim();
  check(at("designs: an old filter's address still answers"), /^24 of (\d+) designs$/.test(lines) && !lines.includes("88"), lines);
  await page.click(".header .fh-lang, .fb-footer-lang a[lang]", { timeout: 2000 }).catch(async () => go(new URL(await page.getAttribute(".header .fh-lang", "href")).href.slice(base.length)));
  await page.waitForLoadState("load");
  check(at("designs: the filter goes to the other language"), !page.url().includes("/en/") && (await page.textContent(".cs-found")).match(/από (\d+)/)?.[1] === lines.match(/of (\d+)/)[1], page.url());

  // Wellness
  await go("/en/categories/wellness/");
  const uses = await page.$$eval(".cu-card", (list) => list.map((a) => [a.dataset.use, Math.round(a.getBoundingClientRect().width), Math.round(a.getBoundingClientRect().y)]));
  check(at("wellness: four cards of one width before the models"), uses.map((u) => u[0]).join() === "hammams,saunas,outdoor-spa,hydromassage-bathtubs" && new Set(uses.map((u) => u[1])).size === 1 && await page.evaluate(() => document.querySelector(".cu-grid").compareDocumentPosition(document.querySelector("#products")) & 4) > 0);
  await page.locator(".cu-card").nth(1).click({ position: { x: 8, y: 8 } }); await page.waitForURL(/saunas/);
  check(at("saunas: the collection before the models"), await page.evaluate(() => Boolean(document.querySelector("#collections").compareDocumentPosition(document.querySelector("#products")) & 4)) && await page.$$eval(".cu-models article", (l) => l.map((a) => a.dataset.id).join()) === "effe-yoku-s,effe-yoku-sh,effe-yoku-spa");
  await page.click(".cu-set"); await page.waitForURL(/effe-yoku/);
  const shown = () => page.$$eval("#products .ad-card:not([hidden]) h3", (l) => l.map((h) => h.textContent.trim()).join());
  check(at("Yoku opens on its saunas"), (await shown()) === "Yoku S,Yoku SH,Yoku Spa" && page.url().includes("use=saunas"), await shown());
  await page.click('.tc-uses [data-use="hammams"]');
  check(at("Yoku: hammams"), (await shown()) === "Yoku H,Yoku SH,Yoku Spa");
  check(at("Yoku: the language link keeps the use"), (await page.getAttribute(".header .fh-lang", "href")).includes("use=hammams"));
  await page.reload(); check(at("Yoku: a reload keeps it"), (await shown()) === "Yoku H,Yoku SH,Yoku Spa");
  await page.goBack(); await page.waitForTimeout(100); check(at("Yoku: Back is the saunas"), (await shown()) === "Yoku S,Yoku SH,Yoku Spa", await shown());
  check(at("no script error"), errors.length === 0, errors.join(" | "));
  await context.close();
}

// The subject reaches the mail
if (mail) {
  const context = await browser.newContext({ viewport: { width: 390, height: 844 }, ignoreHTTPSErrors: true });
  const page = await context.newPage();
  await page.goto(base + "/en/categories/wellness/outdoor-spa/", { waitUntil: "load" });
  await page.click(".ce-ask"); await page.waitForURL(/contact/);
  await page.waitForTimeout(800);
  check("Contact carries the use asked about", (await page.$eval('form [name="category"]', (input) => input.value)) === "wellness/outdoor-spa");
  await page.fill('[name="name"]', "Test"); await page.fill('[name="email"]', "test@example.com");
  await page.locator('[name="consent"]').check({ force: true });
  await page.waitForTimeout(3500);
  await page.click('form[data-afd="LiveEnquiryForm"] [type="submit"]'); await page.waitForTimeout(3000);
  const last = existsSync(mail) ? readFileSync(mail, "utf8").trim().split("\n").pop() : "";
  check("the mail says Wellness and the use", /Wellness · /.test(JSON.stringify(JSON.parse(last || "{}")).replace(/\\\\u([0-9a-f]{4})/g, (_, h) => String.fromCharCode(parseInt(h, 16)))), last.slice(0, 400));
  await context.close();
}
await browser.close();
console.log(`${passed} passed, ${failed} failed`);
process.exit(failed ? 1 : 0);
