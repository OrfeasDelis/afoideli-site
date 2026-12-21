/**
 * Puts every maker's sample of a tile, sanitary or furniture colour in one of the general colour families the filters
 * offer (D-211), and writes web/wp-content/plugins/afoideli-core/inc/listing/colour-families.json: sample → family.
 *
 *   node scripts/colour-families.mjs            measures the samples the file does not hold yet
 *   node scripts/colour-families.mjs --all      measures every sample again
 *
 * The family is the colour the sample shows: the median of its middle, in CIE Lab. A name that states one hue plainly
 * («Burgundy», «Emerald») decides, unless the sample shows no such colour. Run it after collecting a tile, sanitary or
 * furniture collection; a sample the file lacks is filed by its name alone until then (afoideli_listing_colour_family()).
 */
import { readFileSync, readdirSync, writeFileSync } from "node:fs";
import sharp from "sharp";
// The public picture store, as media:pull reads it.
const MEDIA_BASE = process.env.MEDIA_BASE_URL || "https://qcmbbidm4w2r3nrh.public.blob.vercel-storage.com";

const FILE = "web/wp-content/plugins/afoideli-core/inc/listing/colour-families.json";
const { words } = JSON.parse(readFileSync("web/wp-content/plugins/afoideli-core/inc/listing/colour-words.json", "utf8"));
const WORDS = Object.entries(words).map(([family, pattern]) => [family, new RegExp(pattern, "u")]);

function byName(name) {
  const text = name.toLowerCase().replaceAll("_", " ");
  const hits = WORDS.filter(([, pattern]) => pattern.test(text)).map(([family]) => family);
  return hits.length === 1 ? hits[0] : null;
}

function lab([r, g, b]) {
  const linear = [r, g, b].map(v => (v /= 255) > 0.04045 ? ((v + 0.055) / 1.055) ** 2.4 : v / 12.92);
  const f = t => t > 0.008856 ? Math.cbrt(t) : 7.787 * t + 16 / 116;
  const x = f((0.4124 * linear[0] + 0.3576 * linear[1] + 0.1805 * linear[2]) / 0.95047);
  const y = f(0.2126 * linear[0] + 0.7152 * linear[1] + 0.0722 * linear[2]);
  const z = f((0.0193 * linear[0] + 0.1192 * linear[1] + 0.9505 * linear[2]) / 1.08883);
  return [116 * y - 16, 500 * (x - y), 200 * (y - z)];
}

function byLab([L, a, b]) {
  const c = Math.hypot(a, b);
  const h = (Math.atan2(b, a) * 180 / Math.PI + 360) % 360;
  if (L < 24 && c < 12) return "black";
  if (c < 4.5) return L > 84 ? "white" : L > 24 ? "grey" : "black";
  if (L > 88 && c < 10) return "white";
  if (c < 8 && L < 62 && h < 120) return "grey";
  if (h >= 100 && h < 200) return c > 5 ? "green" : "grey";
  if (h >= 200 && h < 290) return c > 6 ? "blue" : "grey";
  if (h >= 290 && h < 335) return c > 8 ? "purple" : "grey";
  if (h >= 335 || h < 30) return c > 14 ? (L > 62 ? "pink" : "red") : L > 62 ? "beige" : "brown";
  if (h < 62) {
    if (c > 34 && L > 42) return "orange";
    if (c > 30 && h < 42) return "red";
    return L > 66 ? "beige" : "brown";
  }
  if (c > 38 && L > 55) return "yellow";
  return L > 60 ? "beige" : "brown";
}

function family(name, value) {
  const said = byName(name);
  const seen = byLab(value);
  if (!said) return seen;
  const [L, a, b] = value;
  const c = Math.hypot(a, b);
  const denied = (["red", "pink", "orange", "yellow", "green", "blue", "purple"].includes(said) && c < 5)
    || (said === "white" && L < 70) || (said === "black" && L > 45)
    || (said === "grey" && (L > 90 || c > 16)) || (said === "beige" && (L < 48 || c > 38));
  return denied ? seen : said;
}

async function measure(src) {
  const small = src.replace(/(\.\w+)$/u, ".w320$1");
  for (const address of [small, src]) {
    const answer = await fetch(MEDIA_BASE + address);
    if (!answer.ok) continue;
    const { data, info } = await sharp(Buffer.from(await answer.arrayBuffer())).flatten({ background: "#fff" })
      .resize(100, 100, { fit: "fill" }).extract({ left: 20, top: 20, width: 60, height: 60 }).raw().toBuffer({ resolveWithObject: true });
    const values = [[], [], []];
    for (let at = 0; at < data.length; at += info.channels) lab([data[at], data[at + 1], data[at + 2]]).forEach((v, i) => values[i].push(v));
    return values.map(list => list.sort((p, q) => p - q)[list.length >> 1]);
  }
  return null;
}

const read = folder => readdirSync(`content/${folder}`).filter(f => f.endsWith(".json")).map(f => JSON.parse(readFileSync(`content/${folder}/${f}`, "utf8")));
const english = value => typeof value === "string" ? value : value?.en || value?.el || "";
const collections = read("collections");
const category = Object.fromEntries(collections.map(c => [c.id, c.category]));
const KINDS = new Set(["tiles", "sanitary", "furniture"]);
const samples = new Map();
const add = (src, name, kind) => { if (src && !samples.has(src)) samples.set(src, [english(name), kind]); };
for (const c of collections) if (KINDS.has(c.category)) for (const colour of c.colours || []) add(colour.swatch, colour.base ?? colour.name, c.category);
for (const p of read("products")) if (KINDS.has(p.category || category[p.collection])) for (const finish of p.finishes || []) add(finish.swatch, finish.name, p.category || category[p.collection]);

let known = {};
try { known = JSON.parse(readFileSync(FILE, "utf8")); } catch { /* The first run. */ }
if (process.argv.includes("--all")) known = {};
const queue = [...samples].filter(([src]) => !known[src]);
const missing = [];
await Promise.all(Array.from({ length: 12 }, async () => {
  for (let next; (next = queue.pop());) {
    const [src, [name, kind]] = next;
    // A veneer of a cabinet or a basin is wood, whatever its tone; a tile named for a wood is filed by its colour.
    if (kind !== "tiles" && /\b(?:rovere|oak|noce|walnut|eucalipto|teak)\b/iu.test(name)) { known[src] = "wood"; continue; }
    const value = await measure(src).catch(() => null);
    if (value) known[src] = family(name, value);
    else missing.push(src);
  }
}));
const out = Object.fromEntries(Object.keys(known).filter(src => samples.has(src)).sort().map(src => [src, known[src]]));
writeFileSync(FILE, JSON.stringify(out, null, 1) + "\n");
const count = {};
for (const f of Object.values(out)) count[f] = (count[f] || 0) + 1;
console.log(Object.keys(out).length, "samples", count, missing.length ? "NOT READ: " + missing.join(", ") : "");
