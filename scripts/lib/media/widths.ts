// The picture widths (D-121): the smaller copies of every picture of the list, as the rule of the theme's
// inc/pictures.json gives them, the one file the theme (inc/pictures.php, which prints them as srcset) and this module
// both read. What is made, under which name, from which picture; the folder they are kept in on this disk; and how one
// is made. npm run media:widths (scripts/media-widths.ts) makes the missing ones, npm run media:upload sends them, and
// the check of the store asks for each.
//
// On this disk the widths are kept apart from the pictures, in public/media-widths/, by the same path under media/:
// public/media-widths/x/y.w640.webp is the store's media/x/y.w640.webp, beside its picture media/x/y.webp. So
// public/media and the list (generated/media-manifest.json) keep their meaning: the list stays the list of record of
// the pictures, and the widths are worked out from it and never listed.
import { readFileSync } from "node:fs";
import { join } from "node:path";
import type { ManifestEntry } from "../../../lib/content/sources/media-manifest.ts";

/** The rule's file, from the project's root. */
export const WIDTHS_RULE_PATH = "web/wp-content/themes/afoideli/inc/pictures.json";

/** The folder of public/ the widths are kept in on this disk. */
export const WIDTHS_FOLDER = "media-widths";

export interface WidthsRule {
  readonly widths: readonly number[];
  readonly smaller: number;
  readonly always: readonly number[];
  readonly unknownWidth: number;
  readonly quality: Readonly<Record<string, number>>;
}

/** The rule, as the theme reads it. */
export function readWidthsRule(root: string): WidthsRule {
  const data = JSON.parse(readFileSync(join(root, WIDTHS_RULE_PATH), "utf8")) as Record<string, unknown>;
  const numbers = (value: unknown, name: string): number[] => {
    if (!Array.isArray(value) || value.some((n) => !Number.isInteger(n) || (n as number) <= 0)) throw new Error(`${WIDTHS_RULE_PATH}: ${name} must be a list of whole numbers`);
    return value as number[];
  };
  const smaller = data.smaller;
  if (typeof smaller !== "number" || smaller <= 0 || smaller >= 1) throw new Error(`${WIDTHS_RULE_PATH}: smaller must be between 0 and 1`);
  const quality = data.quality as Record<string, number>;
  return { widths: numbers(data.widths, "widths"), smaller, always: numbers(data.always, "always"), unknownWidth: Number(data.unknownWidth), quality };
}

/** The widths made from a picture of this width by resizing it: those at most `smaller` times its width. */
export function madeWidths(rule: WidthsRule, width: number): number[] {
  return rule.widths.filter((candidate) => width > 0 && candidate <= rule.smaller * width);
}

/** A width's address: `.w<width>` inserted before the picture's extension. */
export function widthAddress(path: string, width: number): string {
  return path.replace(/\.([A-Za-z0-9]+)$/u, `.w${width}.$1`);
}

/** Whether a picture of the list has widths: a picture (not a document) whose pixel size the list gives. */
export function hasWidths(entry: ManifestEntry): boolean {
  return entry.width !== null && entry.height !== null && /\.(webp|jpe?g|png)$/iu.test(entry.path);
}

/** One smaller copy of a picture: its address, its width and height, and whether it is resized or the picture's own bytes. */
export interface WidthFile {
  readonly path: string;
  readonly source: string;
  readonly width: number;
  readonly height: number;
  readonly kind: "resized" | "copy";
}

/** Every copy the rule gives a picture of the list: the widths made from it, then those of `always` it is not made in. */
export function widthFiles(rule: WidthsRule, entry: ManifestEntry): WidthFile[] {
  if (!hasWidths(entry)) return [];
  const width = entry.width as number;
  const height = entry.height as number;
  const made = madeWidths(rule, width);
  const files: WidthFile[] = made.map((w) => ({ path: widthAddress(entry.path, w), source: entry.path, width: w, height: Math.round((height * w) / width), kind: "resized" }));
  for (const w of rule.always) {
    if (!made.includes(w)) files.push({ path: widthAddress(entry.path, w), source: entry.path, width, height, kind: "copy" });
  }
  return files;
}

/** The place of a copy on this disk, under public/media-widths/. */
export function widthFileOnDisk(publicDir: string, path: string): string {
  return join(publicDir, WIDTHS_FOLDER, ...path.slice("/media/".length).split("/"));
}

/** The format sharp writes a copy in, and its options: the picture's own format, at the rule's quality. */
export function encoderOf(rule: WidthsRule, path: string): { format: "webp" | "jpeg" | "png"; options: Record<string, unknown> } {
  const ext = path.slice(path.lastIndexOf(".") + 1).toLowerCase();
  if (ext === "webp") return { format: "webp", options: { quality: rule.quality.webp ?? 80, effort: 4 } };
  if (ext === "png") return { format: "png", options: { compressionLevel: 9 } };
  return { format: "jpeg", options: { quality: rule.quality[ext] ?? rule.quality.jpg ?? 82, mozjpeg: true } };
}
