// Gives a tap product's finishes their own photographs (the finish collection rule of docs/locks/tap-product.md; D-075),
// for a product whose record is kept by hand, as Fantini Nostromo's are. A digested collection gets them from its
// collected data and sidecar (`products[].images[]`, `finishImages[]`) through `npm run digest` instead.
//
// Usage: node scripts/finish-photos.ts <product id> <folder> [--dry-run] [--rights-confirmed] [--force] [--allow-unmatched]
//
// <folder> holds the maker's photographs, each named after the finish it shows: `<finish id>.jpg` (or .jpeg, .png,
// .webp, in any letter case), for example `matt-british-gold-pvd.jpg`. For each finish of the product that has no
// photograph of its own and a file in the folder, the script:
//   - writes the picture into public/media/<brand>/<product id>/<name>-<finish id>.webp, at most 1200 px a side;
//   - adds it to the record's `gallery`, with the alternative text and caption written as the record's first gallery
//     picture writes them («<name>, <type>, φινίρισμα <finish>»; caption «<code>: <finish>»);
//   - sets the finish's `image` to that picture's place in `gallery`.
// Rights: a picture is `review` unless --rights-confirmed is given, which only the owner may decide (he confirms that he
// may publish the maker's pictures); then it is cleared on his statement of 2026-11-20, as the record's other pictures.
// It stops, and changes nothing, when a file of the folder matches no finish of the product (a misspelt name), unless
// --allow-unmatched; and when a target picture exists already, unless --force. It never replaces a finish's photograph
// in the record, never gives one file to two finishes and never touches a finish without a file. A person must still
// look at every picture and confirm it shows the finish it is named after: the file name is all the script knows.
// Then: npm run media:manifest, npm run check, upload-images.bat.
import { existsSync, mkdirSync, readdirSync, readFileSync, writeFileSync } from "node:fs";
import { extname, join } from "node:path";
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

export interface Options {
  readonly dryRun?: boolean;
  /** The owner has confirmed that he may publish these pictures: they are cleared on his statement, else `review`. */
  readonly rightsConfirmed?: boolean;
  /** Write over a target picture that exists already. */
  readonly force?: boolean;
  /** Go on when a file of the folder matches no finish of the product. */
  readonly allowUnmatched?: boolean;
}

/** Stopped: a misspelt file, or a picture that exists already. Nothing was written. */
export class FinishPhotosError extends Error {}

/** The folder's pictures by the finish id their name gives, any letter case of the extension. */
function picturesIn(folder: string): Map<string, string> {
  const found = new Map<string, string>();
  for (const name of readdirSync(folder)) {
    const kind = extname(name).toLowerCase();
    if ((KINDS as readonly string[]).includes(kind)) found.set(name.slice(0, -kind.length), join(folder, name));
  }
  return found;
}

/** Adds the photographs of `folder` to the product; returns what was (or, with dryRun, would be) added. */
export async function addFinishPhotos(id: string, folder: string, options: Options = {}, root = ROOT): Promise<readonly Added[]> {
  const { dryRun = false, rightsConfirmed = false, force = false, allowUnmatched = false } = options;
  const recordFile = join(root, "content", "products", `${id}.json`);
  if (!existsSync(recordFile)) throw new Error(`no product record ${id}`);
  const product = JSON.parse(readFileSync(recordFile, "utf8")) as Product;
  const gallery = product.gallery ?? [];
  const files = picturesIn(folder);
  const ids = new Set((product.finishes ?? []).filter((f) => f.separate !== true).map((f) => f.id));
  const unmatched = [...files.keys()].filter((name) => !ids.has(name));
  if (unmatched.length > 0 && !allowUnmatched) {
    throw new FinishPhotosError(`no finish of ${id} is named ${unmatched.map((n) => `«${n}»`).join(", ")}: rename the file(s) after a finish id, or pass --allow-unmatched`);
  }
  if (unmatched.length > 0) console.warn(`finish-photos: warning: no finish of ${id} is named ${unmatched.map((n) => `«${n}»`).join(", ")}; left out`);
  // Every target is checked before anything is written.
  const planned = (product.finishes ?? []).filter((f) => f.separate !== true && !(typeof f.image === "number" && gallery[f.image] !== undefined) && files.has(f.id));
  for (const finish of planned) {
    const target = join(root, "public", `/media/${product.brand}/${product.id}/${fileName(product.name)}-${finish.id}.webp`);
    if (existsSync(target) && !force) throw new FinishPhotosError(`${target} exists already: pass --force to write over it`);
  }
  const added: Added[] = [];
  const typeEl = lowerFirst(text(product.type, "el"));
  const typeEn = lowerFirst(text(product.type, "en"));
  for (const finish of product.finishes ?? []) {
    if (finish.separate === true) continue;
    if (typeof finish.image === "number" && gallery[finish.image] !== undefined) continue;
    const source = files.get(finish.id);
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
      ...photoRights(rightsConfirmed ? OWNER_RIGHTS_STATEMENT : undefined),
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
    console.error("usage: node scripts/finish-photos.ts <product id> <folder> [--dry-run] [--rights-confirmed] [--force] [--allow-unmatched]");
    process.exit(1);
  }
  const flag = (name: string) => process.argv.includes(name);
  const options = { dryRun: flag("--dry-run"), rightsConfirmed: flag("--rights-confirmed"), force: flag("--force"), allowUnmatched: flag("--allow-unmatched") };
  try {
    const added = await addFinishPhotos(id, folder, options);
    for (const a of added) console.log(`${a.finish}: ${a.file} -> public${a.src} (${a.width}x${a.height})`);
    console.log(`finish-photos: ${added.length} photograph(s) ${options.dryRun ? "would be " : ""}added to ${id}, rights ${options.rightsConfirmed ? "cleared on the owner's confirmation" : "review (pass --rights-confirmed once the owner confirms)"}. Look at each one: does it show the finish it is named after?`);
  } catch (error) {
    if (!(error instanceof FinishPhotosError)) throw error;
    console.error(`finish-photos: ${error.message}. Nothing was changed.`);
    process.exitCode = 1;
  }
}
