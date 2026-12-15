// The owner's Greek terms for taps (D-073, point 5; D-074): «Φίλτρο» for the aerator, «Εντοιχισμένος μηχανισμός» for
// the built-in part and «Πλακέτα» for the plate. "Αερατερ = φιλτρο / Σωμα εντοιχισμου = εντοιχισμενος μηχανισμος /
// Πλακα = πλακετα", in his words on the tap product's design.
//
// The Greek of a digested tap collection comes from its sidecar's glossary and copy (scraping/<BRAND>/<COLLECTION>/
// data/site.json); the Greek of Fantini Nostromo and of the taps kept by hand is the records' own. The digest cannot be
// run end to end here (it reads the makers' pictures, which are not in the repository), so this script changes the
// wording at both places: the Greek strings of the four tap sidecars, and the Greek half of every { el, en } pair of
// the tap records (products and collections whose `category` is `taps`). The maker's original English is never
// touched, and nothing outside the taps is (an accessory's «πλακέτα καζανακίου» is already the word).
//
// The cartridge («Φυσίγγιο») and the waste («Βαλβίδα εκκένωσης») stay as they are: the proposal's «Μηχανισμός
// ανάμειξης» and «Βαλβίδα νιπτήρα» are the designer's suggestions, not the owner's words.
//
// Its limits, before it is run again (on a new tap collection, or after a digest):
//   - It replaces words, not meanings. «πλάκα», «πλάκας» and «πλάκες» become «πλακέτα», «πλακέτας», «πλακέτες» wherever
//     they stand in the Greek of a tap record or a tap sidecar, whether or not the text speaks of the tap's cover plate
//     (a «πλάκα» of a wall or a worktop in a tap's alternative text would change too). Read the diff.
//   - It knows only the forms the records held on 15 December 2026: «Εντοιχιζόμενο τμήμα» (with a capital or not) and
//     «το εντοιχιζόμενο τμήμα» (lower-case article only: «Το εντοιχιζόμενο τμήμα» at the start of a sentence becomes
//     «Το εντοιχισμένος μηχανισμός», wrong), «αερατέρ» / «Αερατέρ». Genitives and plurals («του εντοιχιζόμενου
//     τμήματος», «εντοιχιζόμενα τμήματα», «των πλακών») are not handled and stay as they are; nor is any other article
//     or adjective that would have to agree with the masculine «μηχανισμός».
//   - It reads only `category: taps` records and the four sidecars named below: a new tap collection's sidecar must be
//     added to TAP_SIDECARS, or written with the owner's terms from the start, which is better.
//   - The cartridge and the waste are not its business (see above).
//
// Usage: node scripts/tap-greek-terms.ts            rewrite, and print the counts
//        node scripts/tap-greek-terms.ts --check    change nothing; fail when a file would change
import { existsSync, readdirSync, readFileSync, writeFileSync } from "node:fs";
import { join } from "node:path";
import { pathToFileURL } from "node:url";

const ROOT = join(import.meta.dirname, "..");

/** The four digested tap collections' sidecars. Fantini Nostromo and Zucchetti Octo X are kept by hand in content/. */
export const TAP_SIDECARS = [
  "scraping/FIMA/SLIDE/data/site.json",
  "scraping/FIMA/SNAP/data/site.json",
  "scraping/TREEMME/AURELIA/data/site.json",
  "scraping/ZUCCHETTI/VELOCE/data/site.json",
] as const;

/**
 * The replacements, in order. The built-in part changes gender (neuter «τμήμα» to masculine «μηχανισμός»), so its
 * article is taken with it where the records print one; «αερατέρ» and «φίλτρο» are both neuter, «πλάκα» and «πλακέτα»
 * both feminine, so their articles and adjectives stand.
 */
const RULES: readonly (readonly [RegExp, string])[] = [
  [/(?<!\p{L})το εντοιχιζόμενο τμήμα(?!\p{L})/gu, "ο εντοιχισμένος μηχανισμός"],
  [/(?<!\p{L})Εντοιχιζόμενο τμήμα(?!\p{L})/gu, "Εντοιχισμένος μηχανισμός"],
  [/(?<!\p{L})εντοιχιζόμενο τμήμα(?!\p{L})/gu, "εντοιχισμένος μηχανισμός"],
  [/(?<!\p{L})Αερατέρ(?!\p{L})/gu, "Φίλτρο"],
  [/(?<!\p{L})αερατέρ(?!\p{L})/gu, "φίλτρο"],
  [/(?<!\p{L})Πλάκα(?!\p{L})/gu, "Πλακέτα"],
  [/(?<!\p{L})πλάκα(?!\p{L})/gu, "πλακέτα"],
  [/(?<!\p{L})πλάκας(?!\p{L})/gu, "πλακέτας"],
  [/(?<!\p{L})Πλάκες(?!\p{L})/gu, "Πλακέτες"],
  [/(?<!\p{L})πλάκες(?!\p{L})/gu, "πλακέτες"],
];

const GREEK = /\p{Script=Greek}/u;

/** A Greek text with the owner's terms. */
export function withOwnerTerms(text: string): string {
  return RULES.reduce((out, [pattern, word]) => out.replace(pattern, word), text);
}

type Json = null | boolean | number | string | Json[] | { [key: string]: Json };

/** The Greek of every { el, en } pair, anywhere in a record; nothing else. */
function inPairs(value: Json, count: { n: number }): Json {
  if (Array.isArray(value)) return value.map((item) => inPairs(item, count));
  if (value === null || typeof value !== "object") return value;
  const isPair = typeof value.el === "string" && "en" in value;
  const out: { [key: string]: Json } = {};
  for (const [key, item] of Object.entries(value)) {
    if (isPair && key === "el" && typeof item === "string") {
      const changed = withOwnerTerms(item);
      if (changed !== item) count.n++;
      out[key] = changed;
    } else {
      out[key] = inPairs(item, count);
    }
  }
  return out;
}

/** Every Greek string of a sidecar (the glossary's values, the copy's el); never a key, never an English string. */
function inGreekStrings(value: Json, count: { n: number }): Json {
  if (Array.isArray(value)) return value.map((item) => inGreekStrings(item, count));
  if (typeof value === "string") {
    if (!GREEK.test(value)) return value;
    const changed = withOwnerTerms(value);
    if (changed !== value) count.n++;
    return changed;
  }
  if (value === null || typeof value !== "object") return value;
  const out: { [key: string]: Json } = {};
  for (const [key, item] of Object.entries(value)) out[key] = inGreekStrings(item, count);
  return out;
}

export interface Rewrite {
  readonly file: string;
  readonly strings: number;
}

/** The files that change, with the number of strings changed in each. Writes them unless `check`. */
export function rewriteTapTerms(root = ROOT, check = false): readonly Rewrite[] {
  const done: Rewrite[] = [];
  const write = (file: string, before: string, after: Json, strings: number) => {
    const text = `${JSON.stringify(after, null, 2)}\n`;
    if (text === before) return;
    if (!check) writeFileSync(join(root, file), text, "utf8");
    done.push({ file, strings });
  };
  for (const folder of ["collections", "products"] as const) {
    const dir = join(root, "content", folder);
    for (const name of readdirSync(dir).filter((n) => n.endsWith(".json")).sort()) {
      const file = `content/${folder}/${name}`;
      const before = readFileSync(join(root, file), "utf8");
      const record = JSON.parse(before) as { category?: string };
      if (record.category !== "taps") continue;
      const count = { n: 0 };
      write(file, before, inPairs(record as Json, count), count.n);
    }
  }
  for (const file of TAP_SIDECARS) {
    if (!existsSync(join(root, file))) continue;
    const before = readFileSync(join(root, file), "utf8");
    const count = { n: 0 };
    write(file, before, inGreekStrings(JSON.parse(before) as Json, count), count.n);
  }
  return done;
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const check = process.argv.includes("--check");
  const files = rewriteTapTerms(ROOT, check);
  for (const { file, strings } of files) console.log(`${file}: ${strings} Greek string(s)`);
  const total = files.reduce((n, f) => n + f.strings, 0);
  console.log(`tap-greek-terms: ${files.length} file(s), ${total} Greek string(s) ${check ? "would change" : "changed"}`);
  if (check && files.length > 0) process.exitCode = 1;
}
