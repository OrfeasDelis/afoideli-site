// Makes an isolated copy of content/ with the tile catalogue repeated until it holds a given number of tile products,
// for the scale measurements of docs/rules/performance.md (5,000 and 20,000 products). The copy is written to a
// folder outside content/ and is imported into a disposable site only (`wp afd import --dir=<copy>/content`, a site
// of tests/wp/setup.sh whose database is named afd_scale…). Nothing of it enters the real catalogue or Git.
//
// A repeated record keeps its shape and its values: the same format tables, finishes and photographs, under a new id,
// name and maker, so that the lists, the filters and the cards are as heavy as real ones. Every second copy gives its
// colours names of its own, so the lists of choices grow as they would with new collections.
//
// Usage: node scripts/perf/scale.mjs --products=5000 --out=<folder>
import { cpSync, mkdirSync, readFileSync, readdirSync, rmSync, writeFileSync } from "node:fs";
import { join } from "node:path";

const ROOT = join(import.meta.dirname, "..", "..");
const args = Object.fromEntries(process.argv.slice(2).map((arg) => arg.replace(/^--/, "").split("=")));
const target = Number(args.products);
if (!target || !args.out) {
  console.error("usage: node scripts/perf/scale.mjs --products=<number of tile products> --out=<folder>");
  process.exit(1);
}
if (args.out.startsWith(join(ROOT, "content"))) {
  console.error("The copy must be outside content/.");
  process.exit(1);
}
rmSync(args.out, { recursive: true, force: true });
mkdirSync(args.out, { recursive: true });
cpSync(join(ROOT, "content"), join(args.out, "content"), { recursive: true });
cpSync(join(ROOT, "schema"), join(args.out, "schema"), { recursive: true });
const dir = join(args.out, "content");
const load = (folder) => readdirSync(join(dir, folder)).filter((file) => file.endsWith(".json")).map((file) => JSON.parse(readFileSync(join(dir, folder, file), "utf8")));
const save = (folder, record) => writeFileSync(join(dir, folder, `${record.id}.json`), `${JSON.stringify(record, null, 2)}\n`);

const brands = new Map(load("brands").map((record) => [record.id, record]));
const collections = load("collections").filter((record) => record.category === "tiles");
const ids = new Set(collections.map((record) => record.id));
const products = load("products").filter((record) => record.category === "tiles" || (!record.category && ids.has(record.collection)));
const copies = Math.max(0, Math.ceil(target / products.length) - 1);
let made = products.length;
const rename = (value, copy) => (typeof value === "string" ? `${value} ${copy}` : value && typeof value === "object" ? Object.fromEntries(Object.entries(value).map(([lang, text]) => [lang, typeof text === "string" ? `${text} ${copy}` : text])) : value);

for (let copy = 1; copy <= copies && made < target; copy++) {
  const maker = (id) => `fx${copy % 10}-${id}`;
  const own = copy % 2 === 1;
  for (const collection of collections) {
    if (!brands.has(maker(collection.brand)) && brands.has(collection.brand)) {
      const brand = { ...brands.get(collection.brand), id: maker(collection.brand), slug: maker(collection.brand), name: `${brands.get(collection.brand).name} F${copy % 10}` };
      brands.set(brand.id, brand);
      save("brands", brand);
    }
    const clone = JSON.parse(JSON.stringify(collection));
    clone.id = clone.slug = `fx${copy}-${collection.id}`;
    clone.name = `${collection.name} ${copy}`;
    clone.brand = maker(collection.brand);
    if (own && Array.isArray(clone.colours)) for (const colour of clone.colours) {
      if (colour.base != null) colour.base = rename(colour.base, copy);
      else colour.name = rename(colour.name, copy);
    }
    save("collections", clone);
  }
  for (const product of products) {
    if (made >= target) break;
    const clone = JSON.parse(JSON.stringify(product));
    clone.id = clone.slug = `fx${copy}-${product.id}`;
    clone.name = `${product.name} ${copy}`;
    clone.brand = maker(product.brand);
    if (clone.collection) clone.collection = `fx${copy}-${product.collection}`;
    if (Array.isArray(clone.related)) clone.related = [];
    if (own && Array.isArray(clone.finishes)) for (const finish of clone.finishes) finish.name = rename(finish.name, copy);
    save("products", clone);
    made++;
  }
}
console.log(`${args.out}: ${made} tile products in ${load("collections").filter((record) => record.category === "tiles").length} tile collections, ${brands.size} makers, with the rest of the catalogue as it is. Import it into a disposable site only: wp afd import --dir=${dir}`);
