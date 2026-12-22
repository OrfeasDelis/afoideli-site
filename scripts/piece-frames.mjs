/**
 * Where the piece stands in each product photograph, so that a product's page frames it whole and large (D-215). Writes
 * web/wp-content/themes/afoideli/inc/piece-frames.php: picture → [kind, …]. PHP, so that a server
 * keeps it compiled and a page pays nothing to read it.
 *
 *   node scripts/piece-frames.mjs            measures the pictures the file does not hold yet
 *   node scripts/piece-frames.mjs --all      measures every picture again
 *
 * Kinds: "c", a piece cut out on white or on nothing, with its box in thousandths of the picture (left, top, width,
 * height); "s", a studio photograph with a plain wall and floor, with the colour of its upper and of its lower edge and
 * the piece's left and width, in thousandths. Any other photograph is left out. Run it after collecting products; a cut-out the file lacks is drawn as a photograph.
 */
import { existsSync, readFileSync, readdirSync, writeFileSync } from "node:fs";
import { join } from "node:path";
import sharp from "sharp";

const MEDIA_BASE = process.env.MEDIA_BASE_URL || "https://qcmbbidm4w2r3nrh.public.blob.vercel-storage.com";
const FILE = "web/wp-content/themes/afoideli/inc/piece-frames.php";
const known = {};
if (existsSync(FILE) && !process.argv.includes("--all")) {
  for (const [, src, value] of readFileSync(FILE, "utf8").matchAll(/^\t'([^']+)' => (\[.*\]),$/gmu)) known[src] = JSON.parse(value.replaceAll("'", '"'));
}

const files = readdirSync("content/products", { recursive: true }).filter(name => name.endsWith(".json"));
const pictures = new Set();
for (const name of files) {
  const record = JSON.parse(readFileSync(join("content/products", name), "utf8"));
  for (const picture of [...(record.gallery || []), record.media?.card]) if (picture?.src) pictures.add(picture.src);
}

const median = list => list.sort((a, b) => a - b)[list.length >> 1];
const hex = colour => "#" + colour.map(v => Math.round(v).toString(16).padStart(2, "0")).join("");

async function measure(src) {
  for (const address of [src.replace(/(\.\w+)$/u, ".w640$1"), src]) {
    const answer = await fetch(MEDIA_BASE + encodeURI(address)).catch(() => null);
    if (!answer?.ok) continue;
    const { data, info } = await sharp(Buffer.from(await answer.arrayBuffer())).ensureAlpha().resize(400, 400, { fit: "inside" })
      .raw().toBuffer({ resolveWithObject: true });
    const { width: w, height: h } = info;
    const at = (x, y) => { const i = (y * w + x) * 4; const a = data[i + 3] / 255; return [0, 1, 2].map(k => data[i + k] * a + 255 * (1 - a)); };
    const blank = (x, y) => Math.min(...at(x, y)) > 246;
    const edge = [];
    for (let x = 0; x < w; x += 2) edge.push(blank(x, 1), blank(x, h - 2));
    for (let y = 0; y < h; y += 2) edge.push(blank(1, y), blank(w - 2, y));
    if (edge.filter(Boolean).length / edge.length > 0.9) {
      const columns = Array(w).fill(0), rows = Array(h).fill(0);
      for (let y = 0; y < h; y++) for (let x = 0; x < w; x++) if (!blank(x, y)) { columns[x]++; rows[y]++; }
      // A line of a few pixels is a speck or a shadow's end, not the piece.
      const span = (list, least) => [list.findIndex(n => n > least), list.length - 1 - [...list].reverse().findIndex(n => n > least)];
      const [l, r] = span(columns, 1), [t, b] = span(rows, 1);
      if (l < 0 || t < 0) return ["p"];
      return ["c", ...[l / w, t / h, (r - l + 1) / w, (b - t + 1) / h].map(v => Math.round(v * 1000))];
    }
    // The upper and lower edges of a studio photograph are each one colour.
    const line = y => { const list = []; for (let x = 0; x < w; x += 2) list.push(at(x, y)); return list; };
    const tones = [line(2), line(h - 3)].map(list => {
      const middle = [0, 1, 2].map(k => median(list.map(c => c[k])));
      const off = list.map(c => Math.max(...c.map((v, k) => Math.abs(v - middle[k]))));
      return { middle, spread: off.sort((a, b) => a - b)[Math.floor(off.length * 0.95)] };
    });
    if (!tones.every(tone => tone.spread < 16)) return ["p"];
    // The piece's columns: where the picture leaves what its own row shows at both sides.
    const columns = Array(w).fill(0);
    for (let y = Math.round(h * 0.05); y < h * 0.95; y++) {
      const sides = [at(2, y), at(w - 3, y)];
      for (let x = 0; x < w; x++) {
        const here = at(x, y);
        if (sides.every(side => Math.max(...here.map((v, k) => Math.abs(v - side[k]))) > 22)) columns[x]++;
      }
    }
    const inside = columns.map(n => n > h * 0.06);
    const l = inside.indexOf(true), r = inside.lastIndexOf(true);
    // A white piece is lost in a light wall at its lit side, and a studio centres its piece: the farther side counts for both.
    const half = l < 0 ? 500 : Math.min(500, Math.round(Math.max(w / 2 - l, r + 1 - w / 2) / w * 1000));
    return ["s", ...tones.map(tone => hex(tone.middle)), 500 - half, 2 * half];
  }
  return null;
}

const queue = [...pictures].filter(src => !known[src]).sort();
let failed = 0;
await Promise.all(Array.from({ length: 12 }, async () => {
  for (let src; (src = queue.shift());) {
    const found = await measure(src).catch(() => null);
    if (found) known[src] = found; else failed++;
  }
}));
const kept = Object.keys(known).filter(src => pictures.has(src) && known[src][0] !== "p" && !/['\\]/u.test(src)).sort();
const line = src => `\t'${src}' => [${known[src].map(v => typeof v === "string" ? `'${v}'` : v).join(", ")}],`;
writeFileSync(FILE, `<?php
/**
 * Where the piece stands in each product photograph (D-215). Written by scripts/piece-frames.mjs: never by hand.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

return [
${kept.map(line).join("\n")}
];
`);
const count = kind => kept.filter(src => known[src][0] === kind).length;
console.log(`${kept.length} pictures: ${count("c")} cut out, ${count("s")} studio; ${pictures.size - kept.length - failed} other photographs; ${failed} not read`);
