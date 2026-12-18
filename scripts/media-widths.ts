// npm run media:widths: the smaller copies of the pictures of the list (D-121), by the rule of the theme's
// inc/pictures.json (scripts/lib/media/widths.ts), made from the pictures of public/media into public/media-widths/,
// and the check that the picture store holds every one before the pages that ask for them are merged.
//
//   npm run media:widths                    makes the copies this disk lacks; leaves every one it has (run it again
//                                           at any time: it makes only what is missing)
//   npm run media:widths -- --dry-run       says what it would make; makes nothing
//   npm run media:widths -- --check-store   asks the store for every copy, at its public address, and fails listing
//                                           those it does not hold (no token: the store is public); writes nothing
//   --base=https://<store id>.public.blob.vercel-storage.com   the store, when MEDIA_BASE_URL does not name it
//   --concurrency=<1-16>                    pictures at a time (4 by default; 8 for --check-store)
//
// A copy is resized from its picture to the rule's width, its height in the same proportion, in the picture's own
// format and the rule's quality; one that would not come out smaller in bytes than its picture is made again at a lower
// quality, down to 50, and else is the picture's own bytes (named in the report). A width of the rule's `always` that
// is not smaller than the picture is the picture's own bytes. Nothing is ever enlarged, replaced or deleted: a copy is
// written under a hidden name and given its own only when no file has it. The list (generated/media-manifest.json) is
// not changed: the copies are worked out from it. The exit code is 0 when all is well, 1 on any failure or, with
// --check-store, when the store lacks a copy.
import { existsSync, readFileSync, statSync } from "node:fs";
import { link, mkdir, rm, writeFile } from "node:fs/promises";
import { dirname, join } from "node:path";
import { pathToFileURL } from "node:url";
import { randomBytes } from "node:crypto";
import { MEDIA_MANIFEST_PATH, readMediaManifest, type MediaManifest } from "../lib/content/sources/media-manifest.ts";
import { mediaBaseProblem, parseMediaBase } from "../lib/media-base.ts";
import { eachLimited } from "./lib/media/upload.ts";
import { encoderOf, readWidthsRule, widthFileOnDisk, widthFiles, type WidthFile, type WidthsRule } from "./lib/media/widths.ts";

export const ROOT = join(import.meta.dirname, "..");

const USAGE =
  "usage: npm run media:widths [-- --dry-run | --check-store] [--base=https://<store id>.public.blob.vercel-storage.com] [--concurrency=<1-16>]";

export interface WidthsArgs {
  readonly dryRun: boolean;
  readonly checkStore: boolean;
  readonly base: string | null;
  readonly concurrency: number | null;
}

export function parseWidthsArgs(argv: readonly string[]): WidthsArgs {
  let dryRun = false;
  let checkStore = false;
  let base: string | null = null;
  let concurrency: number | null = null;
  for (const arg of argv) {
    if (arg === "--dry-run") dryRun = true;
    else if (arg === "--check-store") checkStore = true;
    else if (arg.startsWith("--base=")) base = arg.slice("--base=".length);
    else if (/^--concurrency=\d+$/u.test(arg)) concurrency = Number(arg.slice("--concurrency=".length));
    else throw new Error(`unknown argument ${arg}`);
  }
  if (dryRun && checkStore) throw new Error("--dry-run and --check-store cannot go together");
  if (concurrency !== null && (concurrency < 1 || concurrency > 16)) throw new Error("--concurrency must be 1 to 16");
  return { dryRun, checkStore, base, concurrency };
}

/** Every copy the rule gives the pictures of the list, in the list's order. */
export function allWidthFiles(rule: WidthsRule, manifest: MediaManifest): WidthFile[] {
  return manifest.files.flatMap((entry) => widthFiles(rule, entry));
}

const mb = (bytes: number): string => `${(bytes / 1e6).toLocaleString("en-US", { maximumFractionDigits: 1, minimumFractionDigits: 1 })} MB`;
const count = (n: number): string => n.toLocaleString("en-US");

/** The bytes of one copy: resized, at lower qualities where it would not be smaller than its picture, else the picture. */
export async function makeCopy(rule: WidthsRule, file: WidthFile, original: Uint8Array): Promise<{ bytes: Uint8Array; fallback: boolean }> {
  if (file.kind === "copy") return { bytes: original, fallback: false };
  const sharp = (await import("sharp")).default;
  const encoder = encoderOf(rule, file.source);
  const start = typeof encoder.options.quality === "number" ? encoder.options.quality : null;
  const qualities = start === null ? [null] : [start, ...[70, 60, 50].filter((q) => q < start)];
  for (const quality of qualities) {
    const options = quality === null ? encoder.options : { ...encoder.options, quality };
    const out = await sharp(original).resize({ width: file.width, height: file.height, fit: "fill" }).toFormat(encoder.format, options).toBuffer();
    if (out.length < original.length) return { bytes: new Uint8Array(out), fallback: false };
  }
  return { bytes: original, fallback: true };
}

/** Writes a new file under a hidden name, then gives it its own where no file has it; false when one already had it. */
async function place(target: string, bytes: Uint8Array): Promise<boolean> {
  await mkdir(dirname(target), { recursive: true });
  const temporary = join(dirname(target), `.${randomBytes(6).toString("hex")}.part`);
  await writeFile(temporary, bytes, { flag: "wx" });
  try {
    await link(temporary, target);
    return true;
  } catch (error) {
    if ((error as { code?: unknown }).code === "EEXIST") return false;
    throw error;
  } finally {
    await rm(temporary, { force: true });
  }
}

export interface MakeReport {
  readonly pictures: number;
  readonly expected: number;
  readonly expectedResized: number;
  readonly expectedCopies: number;
  readonly present: number;
  readonly made: number;
  readonly madeBytes: number;
  readonly fallbacks: readonly string[];
  readonly missingPictures: readonly string[];
  readonly failed: readonly string[];
  readonly totalBytes: number;
}

export async function makeWidths(root: string, publicDir: string, args: WidthsArgs, log: (line: string) => void): Promise<MakeReport> {
  const rule = readWidthsRule(root);
  const manifest = await readMediaManifest(join(root, MEDIA_MANIFEST_PATH));
  const files = allWidthFiles(rule, manifest);
  const bySource = new Map<string, WidthFile[]>();
  for (const file of files) bySource.set(file.source, [...(bySource.get(file.source) ?? []), file]);
  let present = 0;
  let made = 0;
  let madeBytes = 0;
  let totalBytes = 0;
  const fallbacks: string[] = [];
  const missingPictures: string[] = [];
  const failed: string[] = [];
  let done = 0;
  await eachLimited([...bySource.entries()], args.concurrency ?? 4, async ([source, copies]) => {
    const missing = copies.filter((copy) => {
      const target = widthFileOnDisk(publicDir, copy.path);
      if (existsSync(target)) {
        present += 1;
        totalBytes += statSync(target).size;
        return false;
      }
      return true;
    });
    if (missing.length > 0) {
      const picture = join(publicDir, ...source.split("/").filter(Boolean));
      if (!existsSync(picture)) missingPictures.push(source);
      else if (!args.dryRun) {
        const original = new Uint8Array(readFileSync(picture));
        for (const copy of missing) {
          try {
            const { bytes, fallback } = await makeCopy(rule, copy, original);
            if (fallback) fallbacks.push(copy.path);
            if (await place(widthFileOnDisk(publicDir, copy.path), bytes)) {
              made += 1;
              madeBytes += bytes.length;
              totalBytes += bytes.length;
            } else present += 1;
          } catch (error) {
            failed.push(`${copy.path}: ${error instanceof Error ? error.message : String(error)}`);
          }
        }
      } else made += missing.length;
    }
    done += 1;
    if (done % 500 === 0) log(`  ${count(done)} of ${count(bySource.size)} pictures`);
  }, () => false);
  return {
    pictures: bySource.size,
    expected: files.length,
    expectedResized: files.filter((f) => f.kind === "resized").length,
    expectedCopies: files.filter((f) => f.kind === "copy").length,
    present,
    made,
    madeBytes,
    fallbacks,
    missingPictures,
    failed,
    totalBytes,
  };
}

/** Asks the store for every copy at its public address (HEAD): those it answers 200 for, and those it does not. */
export async function checkStore(
  root: string,
  base: string,
  concurrency: number,
  ask: (url: string) => Promise<number>,
  log: (line: string) => void,
): Promise<{ checked: number; missing: string[]; failed: string[] }> {
  const rule = readWidthsRule(root);
  const manifest = await readMediaManifest(join(root, MEDIA_MANIFEST_PATH));
  const files = allWidthFiles(rule, manifest);
  const missing: string[] = [];
  const failed: string[] = [];
  let done = 0;
  await eachLimited(files, concurrency, async (file) => {
    let status = 0;
    for (let attempt = 0; attempt < 3; attempt++) {
      try {
        status = await ask(base + file.path);
      } catch {
        status = 0;
      }
      if (status === 200 || status === 404) break;
      await new Promise((done) => setTimeout(done, 500 * (attempt + 1)));
    }
    if (status === 404) missing.push(file.path);
    else if (status !== 200) failed.push(`${file.path}: ${status === 0 ? "no answer" : `answered ${status}`}`);
    done += 1;
    if (done % 1000 === 0) log(`  ${count(done)} of ${count(files.length)} asked`);
  }, () => false);
  missing.sort();
  failed.sort();
  return { checked: files.length, missing, failed };
}

export async function main(argv: readonly string[] = process.argv.slice(2), env: Readonly<Record<string, string | undefined>> = process.env): Promise<number> {
  let args: WidthsArgs;
  try {
    args = parseWidthsArgs(argv);
  } catch (error) {
    console.error(`media:widths: ${error instanceof Error ? error.message : String(error)}\n${USAGE}`);
    return 1;
  }
  try {
    if (args.checkStore) {
      let base: string | null;
      if (args.base !== null) {
        const problem = mediaBaseProblem(args.base.trim());
        if (problem !== null) throw new Error(`--base ${problem}`);
        base = args.base.trim();
      } else base = parseMediaBase(env.MEDIA_BASE_URL);
      if (base === null) base = JSON.parse(readFileSync(join(ROOT, "web/wp-content/themes/afoideli/data/manifest.json"), "utf8")).mediaBase ?? null;
      if (base === null || base === "") throw new Error("name the store with --base=https://… or MEDIA_BASE_URL");
      console.log(`media:widths --check-store, at ${base}`);
      const result = await checkStore(ROOT, base, args.concurrency ?? 8, async (url) => (await fetch(url, { method: "HEAD", signal: AbortSignal.timeout(60_000) })).status, (line) => console.log(line));
      console.log(`  widths the rule gives the list: ${count(result.checked)}`);
      console.log(`  held by the store: ${count(result.checked - result.missing.length - result.failed.length)}`);
      console.log(`  missing from the store: ${count(result.missing.length)}`);
      for (const path of result.missing.slice(0, 50)) console.log(`    ${path}`);
      if (result.missing.length > 50) console.log(`    … and ${count(result.missing.length - 50)} more`);
      console.log(`  not answered: ${count(result.failed.length)}`);
      for (const line of result.failed.slice(0, 20)) console.log(`    ${line}`);
      const ok = result.missing.length === 0 && result.failed.length === 0;
      console.log(ok ? "  The store holds every width: the pages may ask for them." : "  The store does not hold every width: do not merge the pages that ask for them yet.");
      return ok ? 0 : 1;
    }
    console.log(args.dryRun ? "media:widths, a dry run: nothing is made" : "media:widths");
    const report = await makeWidths(ROOT, join(ROOT, "public"), args, (line) => console.log(line));
    console.log(`  pictures of the list with widths: ${count(report.pictures)}`);
    console.log(`  widths the rule gives them: ${count(report.expected)} (${count(report.expectedResized)} resized, ${count(report.expectedCopies)} the picture's own bytes)`);
    console.log(`  already on this disk: ${count(report.present)}`);
    console.log(`  ${args.dryRun ? "would be made" : "made now"}: ${count(report.made)}${args.dryRun ? "" : `, ${mb(report.madeBytes)}`}`);
    if (!args.dryRun) console.log(`  all the widths on this disk: ${mb(report.totalBytes)}, in public/media-widths`);
    if (report.fallbacks.length > 0) {
      console.log(`  not smaller than their picture at any quality, so the picture's own bytes: ${count(report.fallbacks.length)}`);
      for (const path of report.fallbacks.slice(0, 20)) console.log(`    ${path}`);
    }
    if (report.missingPictures.length > 0) {
      console.log(`  pictures of the list not on this disk (run npm run media:pull): ${count(report.missingPictures.length)}`);
      for (const path of report.missingPictures.slice(0, 20)) console.log(`    ${path}`);
    }
    if (report.failed.length > 0) {
      console.log(`  failed: ${count(report.failed.length)}`);
      for (const line of report.failed.slice(0, 20)) console.log(`    ${line}`);
    }
    return report.failed.length > 0 || report.missingPictures.length > 0 ? 1 : 0;
  } catch (error) {
    console.error(`media:widths: ${error instanceof Error ? error.message : String(error)}`);
    return 1;
  }
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  process.exitCode = await main();
}
