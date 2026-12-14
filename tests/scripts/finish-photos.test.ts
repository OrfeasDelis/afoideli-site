// scripts/finish-photos.ts: a hand-kept tap product's finishes get their own photographs from files named after them.
import { existsSync, mkdirSync, mkdtempSync, readFileSync, writeFileSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import sharp from "sharp";
import { describe, expect, it, vi } from "vitest";
import { addFinishPhotos, FinishPhotosError } from "../../scripts/finish-photos.ts";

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

async function setUp(files: readonly string[]) {
  const root = mkdtempSync(join(tmpdir(), "finish-photos-"));
  mkdirSync(join(root, "content", "products"), { recursive: true });
  writeFileSync(join(root, "content", "products", "maker-range-a1.json"), `${JSON.stringify(record(), null, 2)}\n`);
  const folder = join(root, "in");
  mkdirSync(folder);
  const jpg = await sharp({ create: { width: 3000, height: 3000, channels: 3, background: "#aa8844" } }).jpeg().toBuffer();
  for (const file of files) writeFileSync(join(folder, file), jpg);
  return { root, folder, read: () => readFileSync(join(root, "content", "products", "maker-range-a1.json"), "utf8") };
}

describe("addFinishPhotos", () => {
  it("adds a photograph to each finish with a file and none of its own, any letter case of the extension, rights under review", async () => {
    const { root, folder, read } = await setUp(["matt-black.JPG", "chrome.jpg"]);
    const added = await addFinishPhotos("maker-range-a1", folder, {}, root);
    expect(added.map((a) => a.finish)).toEqual(["matt-black"]);
    const product = JSON.parse(read());
    expect(product.finishes[1].image).toBe(1);
    expect(product.finishes[0].image).toBe(0);
    expect(product.finishes[2].image).toBeUndefined();
    expect(product.gallery[1]).toEqual({
      src: "/media/maker/maker-range-a1/a1-matt-black.webp",
      width: 1200,
      height: 1200,
      alt: { el: "A1, επίτοιχη μπαταρία νιπτήρα, φινίρισμα Matt Black", en: "A1, wall-mount washbasin mixer, Matt Black finish" },
      caption: { el: "50 13 A1: Matt Black", en: "50 13 A1: Matt Black" },
      rights: "review",
    });
    expect(existsSync(join(root, "public", "media", "maker", "maker-range-a1", "a1-matt-black.webp"))).toBe(true);
  });

  it("clears the rights only when the owner has confirmed them", async () => {
    const { root, folder, read } = await setUp(["matt-black.jpg"]);
    await addFinishPhotos("maker-range-a1", folder, { rightsConfirmed: true }, root);
    expect(JSON.parse(read()).gallery[1]).toMatchObject({ rights: "cleared" });
    expect(JSON.parse(read()).gallery[1].rightsSource).toMatch(/owner's statement/u);
  });

  it("stops on a file that names no finish, a separate article included, unless allowed, and then warns", async () => {
    const { root, folder, read } = await setUp(["matt-black.jpg", "mat-black.jpg", "handle.jpg"]);
    const before = read();
    await expect(addFinishPhotos("maker-range-a1", folder, {}, root)).rejects.toBeInstanceOf(FinishPhotosError);
    expect(read()).toBe(before);
    expect(existsSync(join(root, "public"))).toBe(false);
    const warn = vi.spyOn(console, "warn").mockImplementation(() => {});
    const added = await addFinishPhotos("maker-range-a1", folder, { allowUnmatched: true }, root);
    expect(added.map((a) => a.finish)).toEqual(["matt-black"]);
    expect(warn).toHaveBeenCalledWith(expect.stringContaining("«mat-black»"));
    warn.mockRestore();
  });

  it("refuses to write over a picture that exists, unless forced", async () => {
    const { root, folder, read } = await setUp(["matt-black.jpg"]);
    const target = join(root, "public", "media", "maker", "maker-range-a1");
    mkdirSync(target, { recursive: true });
    writeFileSync(join(target, "a1-matt-black.webp"), "old");
    const before = read();
    await expect(addFinishPhotos("maker-range-a1", folder, {}, root)).rejects.toBeInstanceOf(FinishPhotosError);
    expect(read()).toBe(before);
    expect(readFileSync(join(target, "a1-matt-black.webp"), "utf8")).toBe("old");
    await addFinishPhotos("maker-range-a1", folder, { force: true }, root);
    expect(readFileSync(join(target, "a1-matt-black.webp")).length).toBeGreaterThan(3);
  });

  it("changes nothing on a dry run", async () => {
    const { root, folder, read } = await setUp(["matt-black.jpg"]);
    const before = read();
    const added = await addFinishPhotos("maker-range-a1", folder, { dryRun: true }, root);
    expect(added).toHaveLength(1);
    expect(read()).toBe(before);
    expect(existsSync(join(root, "public"))).toBe(false);
  });
});
