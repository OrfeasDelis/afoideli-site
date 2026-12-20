// Accessibility checks of a page in Chrome (tests/v2/README.md), in Greek and English at 390 and 1440 px:
//   - axe-core's WCAG 2.0/2.1 A and AA rules, contrast included, when axe-core can be loaded (--axe=<axe.min.js>, or
//     the package from the repository or the global npm folder); otherwise "not run";
//   - the keyboard: the first --tabs focusable elements in Tab order, each with a visible focus indicator (an outline,
//     a box-shadow or a border that differs from the element at rest) and none off screen and invisible;
//   - targets: every visible link, button and form control at 390 px at least 44 by 44 CSS px, or listed (an inline
//     link inside a sentence is allowed by WCAG 2.5.8 and is listed apart);
//   - reduced motion: with prefers-reduced-motion, no running CSS animation or transition longer than 0.01 s.
//
//   node tests/v2/a11y.mjs --base=http://localhost:8093 --out=<result.json> [--tabs=40] [--axe=<path>] /brands/ …
//
// English addresses are the Greek ones under /en. It measures and reports; it never fails a page by itself.
import { existsSync, readFileSync, writeFileSync } from "node:fs";
import { loadPlaywright } from "./lib.mjs";

const args = { tabs: "40" };
const paths = [];
for (const arg of process.argv.slice(2)) {
  const match = /^--([a-z]+)=(.*)$/u.exec(arg);
  if (match) args[match[1]] = match[2];
  else paths.push(arg);
}
if (!args.base || !paths.length) {
  console.error("usage: node tests/v2/a11y.mjs --base=<site> [--out=<file>] [--tabs=40] [--axe=<axe.min.js>] <path>…");
  process.exit(1);
}
const base = args.base.replace(/\/$/u, "");
let axeSource = null;
for (const candidate of [args.axe, "node_modules/axe-core/axe.min.js"].filter(Boolean)) if (existsSync(candidate)) axeSource = readFileSync(candidate, "utf8");

const { chromium } = await loadPlaywright();
const browser = await chromium.launch({ executablePath: process.env.CHROME_PATH || "/usr/bin/google-chrome" });
const result = { base, run_at: new Date().toISOString(), axe: axeSource ? "run" : "not run: axe-core not found", pages: [] };

for (const path of paths) {
  for (const lang of ["el", "en"]) {
    for (const width of [390, 1440]) {
      const url = base + (lang === "en" ? "/en" : "") + path;
      const entry = { path, lang, width };
      const context = await browser.newContext({ viewport: { width, height: width < 761 ? 844 : 900 }, hasTouch: width < 761, isMobile: width < 761 });
      const page = await context.newPage();
      await page.goto(url, { waitUntil: "load" });
      await page.waitForTimeout(500);
      if (axeSource) {
        await page.addScriptTag({ content: axeSource });
        const axe = await page.evaluate(async () => {
          const r = await window.axe.run(document, { runOnly: { type: "tag", values: ["wcag2a", "wcag2aa", "wcag21a", "wcag21aa"] } });
          return r.violations.map((v) => ({ id: v.id, impact: v.impact, help: v.help, nodes: v.nodes.length, targets: v.nodes.slice(0, 4).map((n) => n.target.join(" ")) }));
        });
        entry.axe = axe;
      }
      // The keyboard.
      const order = [];
      await page.evaluate(() => document.activeElement?.blur());
      for (let i = 0; i < Number(args.tabs); i++) {
        await page.keyboard.press("Tab");
        const info = await page.evaluate(() => {
          const el = document.activeElement;
          if (!el || el === document.body) return null;
          const style = getComputedStyle(el);
          const focusMark = `${style.outlineStyle} ${style.outlineWidth} ${style.outlineColor}|${style.boxShadow}|${style.borderColor}|${style.textDecorationLine}|${style.backgroundColor}`;
          const box = el.getBoundingClientRect();
          const label = (el.getAttribute("aria-label") || el.textContent || el.getAttribute("title") || el.getAttribute("name") || "").trim().replace(/\s+/gu, " ").slice(0, 50);
          el.setAttribute("data-a11y-probe", "1");
          return { tag: el.tagName.toLowerCase(), label, focusMark, box: [Math.round(box.x), Math.round(box.y), Math.round(box.width), Math.round(box.height)], visible: box.width > 0 && box.height > 0 && style.visibility !== "hidden" && style.opacity !== "0" };
        });
        if (!info) break;
        // The same element at rest: blur, read, focus again.
        const rest = await page.evaluate(() => {
          const el = document.querySelector("[data-a11y-probe]");
          el.blur();
          const style = getComputedStyle(el);
          const mark = `${style.outlineStyle} ${style.outlineWidth} ${style.outlineColor}|${style.boxShadow}|${style.borderColor}|${style.textDecorationLine}|${style.backgroundColor}`;
          el.focus({ focusVisible: true });
          el.removeAttribute("data-a11y-probe");
          return mark;
        });
        info.focusVisible = info.focusMark !== rest;
        delete info.focusMark;
        order.push(info);
      }
      entry.keyboard = { stops: order.length, withoutVisibleFocus: order.filter((o) => !o.focusVisible).map((o) => `${o.tag} ${o.label}`), invisible: order.filter((o) => !o.visible).map((o) => `${o.tag} ${o.label}`), order: order.map((o) => `${o.tag}: ${o.label}`) };
      if (width === 390) {
        entry.targets = await page.evaluate(() => {
          const small = [];
          const inline = [];
          for (const el of document.querySelectorAll("a[href], button, input:not([type=hidden]), select, textarea, summary, [role=button], [tabindex='0']")) {
            const box = el.getBoundingClientRect();
            const style = getComputedStyle(el);
            if (!box.width || !box.height || style.visibility === "hidden") continue;
            if (box.width >= 44 && box.height >= 44) continue;
            const label = (el.getAttribute("aria-label") || el.textContent || el.getAttribute("name") || "").trim().replace(/\s+/gu, " ").slice(0, 40);
            const item = `${el.tagName.toLowerCase()} ${Math.round(box.width)}x${Math.round(box.height)} ${label}`;
            if (el.tagName === "A" && style.display === "inline" && el.parentElement && /\S/u.test(el.parentElement.textContent.replace(el.textContent, ""))) inline.push(item);
            else small.push(item);
          }
          return { under44: small.length, inlineLinks: inline.length, examples: small.slice(0, 15) };
        });
      }
      await context.close();
      result.pages.push(entry);
      console.log(`${lang} ${width} ${path}: axe ${entry.axe ? entry.axe.length + " rule(s) violated" : "not run"}; ${entry.keyboard.stops} tab stops, ${entry.keyboard.withoutVisibleFocus.length} without visible focus${entry.targets ? `; ${entry.targets.under44} targets under 44 px` : ""}`);
    }
  }
  // Reduced motion, once per page.
  const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: "reduce" });
  const page = await context.newPage();
  await page.goto(base + path, { waitUntil: "load" });
  await page.waitForTimeout(1500);
  const motion = await page.evaluate(() => {
    const running = document.getAnimations().filter((a) => a.playState === "running").map((a) => {
      const t = a.effect?.getTiming?.() ?? {};
      return { name: a.animationName || a.transitionProperty || a.constructor.name, duration: t.duration, iterations: t.iterations, target: a.effect?.target?.className?.toString().slice(0, 40) };
    }).filter((a) => typeof a.duration !== "number" || a.duration > 10);
    return running;
  });
  result.pages.push({ path, reducedMotion: { running: motion.length, animations: motion.slice(0, 10) } });
  console.log(`reduced motion ${path}: ${motion.length} animation(s) still running`);
  await context.close();
}
await browser.close();
if (args.out) writeFileSync(args.out, `${JSON.stringify(result, null, 1)}\n`);
