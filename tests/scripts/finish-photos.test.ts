// scripts/finish-photos.ts: a hand-kept tap product's finishes get their own photographs from files named after them.
import { mkdirSync, mkdtempSync, readFileSync, writeFileSync, existsSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import sharp from "sharp";
import { describe, expect, it } from "vitest";
import { addFinishPhotos } from "../../scripts/finish-photos.ts";

const record = () => ({
  id: "maker-range-a1",
  name: "A1",
  brand: "maker",
  type: { el: "Επίτοιχη μπαταρία νιπτήρα", en: "Wall-mount washbasin mixer" },
  finishes: [
    { id: "chrome", name: "Chrome", note: { el: "50 02 A1", en: "50 02 A1" }, image: 0 },
    { id: "matt-black", name: "Matt Black", note: { el: "50 13 A1", en: "50 13 A1" } },
    { id: "gold", name: "Gold", note: { el: "50 P6 A1", en: "50 P6 A1" } },
    { id: "handle", name: "Handle", note: { el: "H1", en: "H1" }, separate: true },
  ],
  gallery: [{ src: "/media/maker/maker-range-a1/a1-main.webp", width: 1200, height: 1200, alt: { el: "a", en: "a" }, rights: "review" }],
});

async function setUp() {
  const root = mkdtempSync(join(tmpdir(), "finish-photos-"));
  mkdirSync(join(root, "content", "products"), { recursive: true });
  writeFileSync(join(root, "content", "products", "maker-range-a1.json"), `${JSON.stringify(record(), null, 2)}\n`);
  const folder = join(root, "in");
  mkdirSync(folder);
  const jpg = await sharp({ create: { width: 3000, height: 3000, channels: 3, background: "#aa8844" } }).jpeg().toBuffer();
  writeFileSync(join(folder, "matt-black.jpg"), jpg);
  writeFileSync(join(folder, "chrome.jpg"), jpg);
  writeFileSync(join(folder, "handle.jpg"), jpg);
  return { root, folder };
}

describe("addFinishPhotos", () => {
  it("adds a photograph to each finish with a file and none of its own, and sets its image", async () => {
    const { root, folder } = await setUp();
    const added = await addFinishPhotos("maker-range-a1", folder, false, root);
    expect(added.map((a) => a.finish)).toEqual(["matt-black"]);
    const product = JSON.parse(readFileSync(join(root, "content", "products", "maker-range-a1.json"), "utf8"));
    expect(product.finishes[1].image).toBe(1);
    expect(product.finishes[0].image).toBe(0);
    expect(product.finishes[2].image).toBeUndefined();
    expect(product.finishes[3].image).toBeUndefined();
    expect(product.gallery[1]).toMatchObject({
      src: "/media/maker/maker-range-a1/a1-matt-black.webp",
      width: 1200,
      height: 1200,
      alt: { el: "A1, επίτοιχη μπαταρία νιπτήρα, φινίρισμα Matt Black", en: "A1, wall-mount washbasin mixer, Matt Black finish" },
      caption: { el: "50 13 A1: Matt Black", en: "50 13 A1: Matt Black" },
      rights: "cleared",
    });
    expect(existsSync(join(root, "public", "media", "maker", "maker-range-a1", "a1-matt-black.webp"))).toBe(true);
  });

  it("changes nothing on a dry run", async () => {
    const { root, folder } = await setUp();
    const before = readFileSync(join(root, "content", "products", "maker-range-a1.json"), "utf8");
    const added = await addFinishPhotos("maker-range-a1", folder, true, root);
    expect(added).toHaveLength(1);
    expect(readFileSync(join(root, "content", "products", "maker-range-a1.json"), "utf8")).toBe(before);
    expect(existsSync(join(root, "public"))).toBe(false);
  });
});
