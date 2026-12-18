// The picture widths (D-121): npm run media:widths (scripts/lib/media/widths.ts) and the theme (inc/pictures.php) read
// one rule, inc/pictures.json. For every picture of the list, the widths the theme's srcset names are exactly those the
// script makes, and a picture whose width the page does not know names only widths every picture has. A copy is made
// from a picture as the rule says: its width, its proportions, its format, never larger in bytes.
import { spawnSync } from "node:child_process";
import { mkdtempSync, readFileSync, rmSync, writeFileSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import sharp from "sharp";
import { afterAll, describe, expect, it } from "vitest";
import { parseMediaManifest } from "@/lib/content/sources/media-manifest";
import { madeWidths, readWidthsRule, widthAddress, widthFiles } from "../../../scripts/lib/media/widths.ts";
import { makeCopy } from "../../../scripts/media-widths.ts";

const ROOT = join(import.meta.dirname, "..", "..", "..");
const rule = readWidthsRule(ROOT);
const manifest = parseMediaManifest(readFileSync(join(ROOT, "generated/media-manifest.json"), "utf8"));
const made: string[] = [];
afterAll(() => {
  while (made.length) rmSync(made.pop() as string, { recursive: true, force: true });
});

/** The theme's srcset for each [path, width], from PHP, by the theme's own file. */
function phpSrcsets(pictures: readonly (readonly [string, number])[]): string[] {
  const dir = mkdtempSync(join(tmpdir(), "widths-"));
  made.push(dir);
  const input = join(dir, "in.json");
  writeFileSync(input, JSON.stringify(pictures));
  const code = `require ${JSON.stringify(join(ROOT, "web/wp-content/themes/afoideli/inc/pictures.php"))}; $o = array(); foreach ( json_decode( file_get_contents( ${JSON.stringify(input)} ), true ) as $p ) { $o[] = afoideli_picture_srcset( $p[0], 'B' . $p[0], $p[1] ); } echo json_encode( $o );`;
  const run = spawnSync("php", ["-r", code], { encoding: "utf8", maxBuffer: 64 * 1024 * 1024 });
  if (run.error || run.status !== 0) throw new Error(`PHP 8 is needed for this test (the GitHub check has it): ${run.error?.message ?? run.stderr}`);
  return JSON.parse(run.stdout) as string[];
}

/** The addresses a srcset names, less the picture itself. */
const named = (srcset: string, path: string): string[] =>
  srcset === "" ? [] : srcset.split(", ").map((part) => part.split(" ")[0]!.slice(1)).filter((address) => address !== path);

describe("the picture widths", () => {
  it("the theme names, for every picture of the list, exactly the widths the script makes", () => {
    const pictures = manifest.files.filter((entry) => entry.width !== null).map((entry) => [entry.path, entry.width as number] as const);
    const srcsets = phpSrcsets(pictures);
    const differ: string[] = [];
    pictures.forEach(([path, width], i) => {
      const entry = manifest.files.find((e) => e.path === path)!;
      const resized = widthFiles(rule, entry).filter((file) => file.kind === "resized").map((file) => file.path);
      if (JSON.stringify(named(srcsets[i]!, path)) !== JSON.stringify(resized)) differ.push(`${path} (${width} px)`);
    });
    expect(differ).toEqual([]);
    expect(pictures.length).toBe(manifest.files.length);
  });

  it("where the page does not know a picture's width, it names only widths every picture has", () => {
    const sample = manifest.files.filter((_, i) => i % 37 === 0);
    const srcsets = phpSrcsets(sample.map((entry) => [entry.path, 0] as const));
    sample.forEach((entry, i) => {
      const files = new Set(widthFiles(rule, entry).map((file) => file.path));
      for (const address of named(srcsets[i]!, entry.path)) expect(files.has(address), `${address} of ${entry.path}`).toBe(true);
      expect(srcsets[i]!.endsWith(`${entry.path} ${rule.unknownWidth}w`)).toBe(true);
    });
  });

  it("names every width by the rule, and never enlarges", () => {
    expect(widthAddress("/media/a/b.c.webp", 640)).toBe("/media/a/b.c.w640.webp");
    expect(madeWidths(rule, 1600)).toEqual([320, 640, 960, 1280]);
    expect(madeWidths(rule, 500)).toEqual([320]);
    for (const entry of manifest.files) {
      for (const file of widthFiles(rule, entry)) {
        expect(file.width <= (entry.width as number)).toBe(true);
        if (file.kind === "copy") expect(rule.always).toContain(Number(/\.w(\d+)\./u.exec(file.path)![1]));
      }
    }
    // No picture of the list is itself named like a width, so a width can never take a picture's place.
    expect(manifest.files.filter((entry) => /\.w\d+\.[a-z0-9]+$/iu.test(entry.path))).toEqual([]);
  });

  it("makes a copy at its width, in proportion and format, smaller than its picture", async () => {
    const picture = new Uint8Array(await sharp({ create: { width: 1000, height: 1250, channels: 3, background: { r: 120, g: 90, b: 60 } } }).webp({ quality: 95 }).toBuffer());
    const entry = { path: "/media/t/p.webp", bytes: picture.length, width: 1000, height: 1250, sha256: "x", rights: [] };
    const files = widthFiles(rule, entry);
    expect(files.map((f) => [f.path, f.kind])).toEqual([
      ["/media/t/p.w320.webp", "resized"],
      ["/media/t/p.w640.webp", "resized"],
    ]);
    const { bytes } = await makeCopy(rule, files[1]!, picture);
    const meta = await sharp(bytes).metadata();
    expect([meta.format, meta.width, meta.height]).toEqual(["webp", 640, 800]);
    expect(bytes.length).toBeLessThan(picture.length);
    const small = { ...entry, width: 300, height: 300 };
    const copies = widthFiles(rule, small);
    expect(copies.map((f) => f.kind)).toEqual(["copy", "copy"]);
    expect((await makeCopy(rule, copies[0]!, picture)).bytes).toBe(picture);
  });
});
