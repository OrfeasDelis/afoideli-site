// The parquet pilot's record is what the digest's mapping gives (D-190): Original Parquet Impregnati's collected.json and
// its sidecar, mapped by scripts/lib/digest without the maker's original pictures (they are on the owner's computer),
// each picture's pixel size taken from the picture list at the path the digest plans for it. The collection record must
// come out byte for byte as it is in content/: a record edited by hand, or a mapping changed without the record being
// written again, fails here.
import { readFileSync } from "node:fs";
import { join } from "node:path";
import { describe, expect, it } from "vitest";
import { CollectionSchema } from "../../../lib/content/schemas/records.ts";
import { contextOf, picturePath } from "../../../scripts/lib/digest/context.ts";
import { digestCollection } from "../../../scripts/lib/digest/digest.ts";
import { unmeasured, withPixelSizes } from "../../../scripts/lib/digest/measure.ts";
import { parseBrandSidecar, parseCollected, parseSiteSidecar } from "../../../scripts/lib/digest/schemas.ts";
import { sharePictures } from "../../../scripts/lib/digest/share.ts";

const ROOT = join(import.meta.dirname, "..", "..", "..");
const FOLDER = "scraping/ORIGINAL-PARQUET/IMPREGNATI";
const BRAND_FOLDER = "scraping/ORIGINAL-PARQUET";

const json = (path: string): unknown => JSON.parse(readFileSync(join(ROOT, path), "utf8"));
const text = (value: unknown): string => `${JSON.stringify(value, null, 2)}\n`;

interface ListedPicture {
  readonly path: string;
  readonly width: number;
  readonly height: number;
}

function digestPilot() {
  const collected = parseCollected(json(`${FOLDER}/data/collected.json`), `${FOLDER}/data/collected.json`);
  const site = parseSiteSidecar(json(`${FOLDER}/data/site.json`), `${FOLDER}/data/site.json`);
  const brand = parseBrandSidecar(json(`${BRAND_FOLDER}/brand.json`), `${BRAND_FOLDER}/brand.json`);
  const listed = (json("generated/media-manifest.json") as { files: ListedPicture[] }).files;
  const byPath = new Map(listed.map((file) => [file.path, file]));
  const folders = [...new Set(listed.filter((file) => file.path.startsWith(`/media/${brand.slug}/`)).map((file) => file.path.split("/")[3] ?? ""))];
  const ctx = contextOf({ folder: FOLDER, brandFolder: BRAND_FOLDER, collected, site, brand, taxonomy: [], families: {}, documentTexts: {} });
  const sizes = Object.fromEntries(
    unmeasured(collected).flatMap((file) => {
      const found = folders.map((folder) => byPath.get(picturePath(ctx, file, folder))).find((entry) => entry !== undefined);
      return found === undefined ? [] : [[file, { width: found.width, height: found.height }] as const];
    }),
  );
  const taxonomy = (json("content/taxonomy/categories.json") as { id: string; subs?: { id: string }[] }[]).map((category) => ({ id: category.id, subs: (category.subs ?? []).map((sub) => ({ id: sub.id })) }));
  const families = Object.fromEntries((json("scraping/schemas/categories.json") as { id: string; specs: { key: string; el: string; en: string }[] }[]).map((category) => [category.id, category.specs.map(({ key, el, en }) => ({ key, el, en }))]));
  const mapped = digestCollection({ folder: FOLDER, brandFolder: BRAND_FOLDER, collected: withPixelSizes(collected, sizes), site, brand, taxonomy, families, documentTexts: {} });
  return { mapped, shared: sharePictures(mapped, {}, `${FOLDER}/data/collected.json`), byPath };
}

describe("the parquet pilot, Original Parquet Impregnati", () => {
  const { mapped, shared, byPath } = digestPilot();

  it("plans only pictures the picture list holds", () => {
    expect(mapped.pictures.filter((job) => !byPath.has(job.to)).map((job) => job.to)).toEqual([]);
  });

  it("gives the collection record as it is in content/", () => {
    const collection = CollectionSchema.parse(shared.collection);
    expect(text(collection)).toBe(readFileSync(join(ROOT, "content/collections/original-parquet-impregnati.json"), "utf8"));
  });
});
