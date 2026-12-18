// The 34 pictures named by the records outside public/media (brand logos, category, landing and showroom pictures) live
// twice, on purpose (D-117): under public/, where the records name them and `npm run content:check` finds them
// (integrity rule 4), and under the theme's assets/img/, where WordPress serves them. Neither copy can go without
// changing one of the two readers, so the two are held identical here: a picture changed in one place fails the run
// until it is copied to the other.
import { createHash } from "node:crypto";
import { readdirSync, readFileSync } from "node:fs";
import { join, relative } from "node:path";
import { describe, expect, it } from "vitest";

const ROOT = join(import.meta.dirname, "..", "..");
const PUBLIC = join(ROOT, "public");
const THEME = join(ROOT, "web/wp-content/themes/afoideli/assets/img");

/**
 * Every file under a folder, by its path relative to it, with its SHA-256; public/media (the picture store's) and
 * public/media-widths (its pictures' widths, D-121) left out.
 */
function files(folder: string): Record<string, string> {
  const out: Record<string, string> = {};
  for (const entry of readdirSync(folder, { recursive: true, withFileTypes: true })) {
    if (!entry.isFile()) continue;
    const path = join(entry.parentPath, entry.name);
    const key = relative(folder, path).split("\\").join("/");
    if (key.startsWith("media/") || key.startsWith("media-widths/")) continue;
    out[key] = createHash("sha256").update(readFileSync(path)).digest("hex");
  }
  return out;
}

describe("public/ and the theme's assets/img/", () => {
  it("hold the same pictures, byte for byte", () => {
    expect(files(THEME)).toEqual(files(PUBLIC));
  });
});
