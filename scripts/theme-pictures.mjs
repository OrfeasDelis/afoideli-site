// The theme's own pictures in several widths (D-120): the home's opener photographs (assets/img/floor-bath/landing-*.jpg)
// are drawn the page's width, so a phone fetched the 1 MB original of a 1,920-pixel photograph. This makes each one in
// the widths below that are smaller than the original, same crop and proportions, as JPEG beside it
// (landing-surfaces-640.jpg), in the theme's assets/img/ and in public/ (the two are held identical, D-117), and writes
// assets/pictures.json: for each picture of the home that is the theme's (the opener's, the showrooms', a category's
// stand-in), its size and its widths, which the theme reads to print width, height and srcset without opening a file.
//
//   node scripts/theme-pictures.mjs          make what is missing or out of date, and the list
//   node scripts/theme-pictures.mjs --check  change nothing; fail when a width or the list is not what it would write
//
// Run it again after a landing photograph is replaced. The pictures of the picture store are not touched here.
import { existsSync, readdirSync, readFileSync, writeFileSync } from "node:fs";
import { join } from "node:path";
import sharp from "sharp";

const ROOT = join(import.meta.dirname, "..");
const THEME = join(ROOT, "web/wp-content/themes/afoideli");
const FOLDERS = [join(THEME, "assets/img"), join(ROOT, "public")];
const LIST = join(THEME, "assets/pictures.json");
/** The widths made of an opener photograph, those smaller than its own. */
const WIDTHS = [640, 960, 1280, 1600];
/**
 * The photographs made in several widths, in their own format: the opener's, the showrooms' (the footer, D-131) and the
 * categories' (opener slides and families, D-136).
 */
const SCALED = /^(?:floor-bath\/landing-[a-z]+\.jpg|showrooms\/[a-z0-9-]+(?<!-\d{3,4})\.(?:jpe?g|webp)|categories\/[a-z0-9-]+(?<!-\d{3,4})\.jpg)$/;
/** The theme's other pictures the home prints, listed with their size only. */
const LISTED = [/^showrooms\/[a-z0-9-]+(?<!-\d{3,4})\.(?:jpe?g|webp|png)$/, /^categories\/[a-z0-9-]+(?<!-\d{3,4})\.jpg$/];
const check = process.argv.includes("--check");

const originals = (folder) =>
  readdirSync(join(FOLDERS[0], folder))
    .map((name) => `${folder}/${name}`)
    .filter((path) => SCALED.test(path) || LISTED.some((rule) => rule.test(path)));

const list = { written: "by scripts/theme-pictures.mjs: do not edit", pictures: {} };
const stale = [];
for (const path of ["floor-bath", "showrooms", "categories"].flatMap(originals).sort()) {
  const source = readFileSync(join(FOLDERS[0], path));
  const { width, height } = await sharp(source).metadata();
  const entry = { width, height };
  if (SCALED.test(path)) {
    entry.widths = [];
    for (const target of WIDTHS.filter((w) => w < width)) {
      const name = path.replace(/\.(jpe?g|webp)$/, `-${target}.$1`);
      const resized = sharp(source).resize({ width: target });
      const bytes = await (path.endsWith(".webp") ? resized.webp({ quality: 80 }) : resized.jpeg({ quality: 78, mozjpeg: true })).toBuffer();
      for (const folder of FOLDERS) {
        const file = join(folder, name);
        if (existsSync(file) && readFileSync(file).equals(bytes)) continue;
        stale.push(file);
        if (!check) writeFileSync(file, bytes);
      }
      entry.widths.push(target);
    }
  }
  list.pictures[`/${path}`] = entry;
}
const text = `${JSON.stringify(list, null, 2)}\n`;
if (!existsSync(LIST) || readFileSync(LIST, "utf8") !== text) {
  stale.push(LIST);
  if (!check) writeFileSync(LIST, text);
}
if (check && stale.length > 0) {
  console.error(`theme-pictures: out of date: ${stale.map((file) => file.slice(ROOT.length + 1)).join(", ")}. Run node scripts/theme-pictures.mjs.`);
  process.exit(1);
}
console.log(check ? "theme-pictures: current" : `theme-pictures: ${stale.length} file(s) written`);
