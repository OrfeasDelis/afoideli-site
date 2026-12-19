// Compares a later crawl (tests/v2/crawl.mjs) with the v1 fixture and reports what v2 lost: addresses that are missing
// or answer differently, changed canonicals and language alternates, changed titles, descriptions and robots, lost
// headings (a heading text that no longer appears at any level, or a page whose number of h1 changed) and lost
// JSON-LD types. Addresses v2 adds are listed, not counted as failures.
//
//   node tests/v2/parity.mjs --before=tests/v2/fixtures/v1-crawl.json --after=<crawl.json> [--out=<report.json>]
//        [--fail-on=missing,status,redirect,canonical,alternates,lostHeadings,jsonld]
//
// It exits 1 when any of the --fail-on lists is not empty (default: missing, status, canonical, alternates,
// lostHeadings). Titles and descriptions are reported only: v2 may rewrite them by the owner's decision.
import { readFileSync, writeFileSync } from "node:fs";
import { gunzipSync } from "node:zlib";
import { compareCrawls } from "./lib.mjs";

const args = Object.fromEntries(process.argv.slice(2).map((a) => a.replace(/^--/u, "").split(/=(.*)/su)).map(([k, v]) => [k, v ?? "1"]));
if (!args.before || !args.after) {
  console.error("usage: node tests/v2/parity.mjs --before=<fixture> --after=<crawl.json> [--out=<report.json>] [--fail-on=a,b]");
  process.exit(1);
}
const load = (file) => {
  const raw = readFileSync(file);
  return JSON.parse((file.endsWith(".gz") ? gunzipSync(raw) : raw).toString("utf8"));
};
const before = load(args.before);
const after = load(args.after);
const report = compareCrawls(before, after);
const failOn = (args["fail-on"] ?? "missing,status,canonical,alternates,lostHeadings").split(",").filter(Boolean);
const summary = Object.fromEntries(Object.entries(report).map(([key, list]) => [key, list.length]));
if (args.out) writeFileSync(args.out, `${JSON.stringify({ before: before.label ?? args.before, after: after.label ?? args.after, summary, report }, null, 1)}\n`);
console.log(`parity: ${Object.keys(before.pages).length} addresses before, ${Object.keys(after.pages).length} after`);
for (const [key, count] of Object.entries(summary)) {
  const mark = count && failOn.includes(key) ? "FAIL" : count ? "note" : "ok  ";
  console.log(`${mark} ${key}: ${count}`);
  for (const item of report[key].slice(0, 5)) console.log(`       ${typeof item === "string" ? item : JSON.stringify(item).slice(0, 220)}`);
}
const failed = failOn.filter((key) => report[key]?.length);
process.exit(failed.length ? 1 : 0);
