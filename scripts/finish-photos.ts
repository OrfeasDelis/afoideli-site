// Gives a tap product's finishes their own photographs (the finish collection rule of docs/locks/tap-product.md; D-075),
// for a product whose record is kept by hand, as Fantini Nostromo's are. A digested collection gets them from its
// collected data and sidecar (`products[].images[]`, `finishImages[]`) through `npm run digest` instead.
//
// Usage: node scripts/finish-photos.ts <product id> <folder> [--dry-run]
//
// <folder> holds the maker's photographs, each named after the finish it shows: `<finish id>.jpg` (or .jpeg, .png,
// .webp), for example `matt-british-gold-pvd.jpg`. For each finish of the product that has no photograph of its own and
// a file in the folder, the script:
//   - writes the picture into public/media/<brand>/<product id>/<name>-<finish id>.webp, at most 1200 px a side;
//   - adds it to the record's `gallery`, with the alternative text and caption written as the record's first gallery
//     picture writes them («<name>, <type>, φινίρισμα <finish>»; caption «<code>: <finish>»), and the rights of the
//     owner's statement of 2026-11-20, as the record's other pictures;
//   - sets the finish's `image` to that picture's place in `gallery`.
// It never replaces a finish's photograph, never gives one file to two finishes and never touches a finish without a
// file. It prints what it did. A person must still look at every picture and confirm it shows the finish it is named
// after: the file name is all the script knows. Then: npm run media:manifest, npm run check, upload-images.bat.
import { existsSync, mkdirSync, readFileSync, writeFileSync } from "node:fs";
import { join } from "node:path";
import { pathToFileURL } from "node:url";
import sharp from "sharp";
import { OWNER_RIGHTS_STATEMENT, photoRights } from "./lib/rights.ts";

const ROOT = join(import.meta.dirname, "..");
const KINDS = [".jpg", ".jpeg", ".png", ".webp"] as const;

type L10n = { el: string; en: string };
type Picture = { src: string; width: number; height: number; alt: L10n; caption?: L10n; rights: string; rightsSource?: string };
type Finish = { id: string; name: string | L10n; note?: L10n | string; image?: number; separate?: boolean };
type Product = { id: string; name: string; brand: string; type?: L10n; finishes?: Finish[]; gallery?: Picture[] };

const text = (value: string | L10n | undefined, lang: "el" | "en"): string => (typeof value === "string" ? value : value?.[lang] ?? "");
const lowerFirst = (value: string): string => value.charAt(0).toLocaleLowerCase(value === value.toUpperCase() ? "en" : "el") + value.slice(1);
const fileName = (value: string): string => value.toLowerCase().replace(/[^a-z0-9]+/gu, "-").replace(/^-|-$/gu, "");

export interface Added {
  readonly finish: string;
  readonly file: string;
  readonly src: string;
  readonly width: number;
  readonly height: number;
}

/** Adds the photographs of `folder` to the product; returns what was (or, with dryRun, would be) added. */
export async function addFinishPhotos(id: string, folder: string, dryRun = false, root = ROOT): Promise<readonly Added[]> {
  const recordFile = join(root, "content", "products", `${id}.json`);
  if (!existsSync(recordFile)) throw new Error(`no product record ${id}`);
  const product = JSON.parse(readFileSync(recordFile, "utf8")) as Product;
  const gallery = product.gallery ?? [];
  const added: Added[] = [];
  const typeEl = lowerFirst(text(product.type, "el"));
  const typeEn = lowerFirst(text(product.type, "en"));
  for (const finish of product.finishes ?? []) {
    if (finish.separate === true) continue;
    if (typeof finish.image === "number" && gallery[finish.image] !== undefined) continue;
    const source = KINDS.map((kind) => join(folder, `${finish.id}${kind}`)).find((path) => existsSync(path));
    if (source === undefined) continue;
    const src = `/media/${product.brand}/${product.id}/${fileName(product.name)}-${finish.id}.webp`;
    const target = join(root, "public", src);
    const image = sharp(readFileSync(source)).resize({ width: 1200, height: 1200, fit: "inside", withoutEnlargement: true }).webp({ quality: 82 });
    const { data, info } = await image.toBuffer({ resolveWithObject: true });
    if (!dryRun) {
      mkdirSync(join(target, ".."), { recursive: true });
      writeFileSync(target, data);
    }
    const nameEl = text(finish.name, "el");
    const nameEn = text(finish.name, "en");
    const code = text(finish.note, "el");
    gallery.push({
      src,
      width: info.width,
      height: info.height,
      alt: {
        el: [product.name, typeEl, `φινίρισμα ${nameEl}`].filter(Boolean).join(", "),
        en: [product.name, typeEn, `${nameEn} finish`].filter(Boolean).join(", "),
      },
      ...(code !== "" ? { caption: { el: `${code}: ${nameEl}`, en: `${text(finish.note, "en")}: ${nameEn}` } } : {}),
      ...photoRights(OWNER_RIGHTS_STATEMENT),
    } as Picture);
    finish.image = gallery.length - 1;
    added.push({ finish: finish.id, file: source, src, width: info.width, height: info.height });
  }
  if (!dryRun && added.length > 0) {
    product.gallery = gallery;
    writeFileSync(recordFile, `${JSON.stringify(product, null, 2)}\n`, "utf8");
  }
  return added;
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const [id, folder] = process.argv.slice(2).filter((arg) => !arg.startsWith("--"));
  if (id === undefined || folder === undefined) {
    console.error("usage: node scripts/finish-photos.ts <product id> <folder> [--dry-run]");
    process.exit(1);
  }
  const dryRun = process.argv.includes("--dry-run");
  const added = await addFinishPhotos(id, folder, dryRun);
  for (const a of added) console.log(`${a.finish}: ${a.file} -> public${a.src} (${a.width}x${a.height})`);
  console.log(`finish-photos: ${added.length} photograph(s) ${dryRun ? "would be" : ""} added to ${id}. Look at each one: does it show the finish it is named after?`);
}
