// content/site/navigation.json's `home` (D-120): the home page's rules, carried from the Node site's code. Its schema
// holds the shape; the integrity pass holds every category it names (rule `home`); this test holds its pictures to the
// files under public/ (which the theme's assets/img/ equals, D-117) and its words to the theme's messages.
import { readFileSync } from "node:fs";
import { join } from "node:path";
import sharp from "sharp";
import { describe, expect, it } from "vitest";
import { checkContent } from "@/lib/content/sources/load";
import { HomeNavigationSchema } from "@/lib/content/schemas/site";
import { contentFiles, withFile } from "./fixtures";

const ROOT = join(import.meta.dirname, "..", "..");
const FILE = "site/navigation.json";
const own = (JSON.parse(readFileSync(join(ROOT, "content/site/navigation.json"), "utf8")) as { home: unknown }).home;

const home = (over: Record<string, unknown> = {}) => ({
  worlds: [{ category: "tiles", picture: "/floor-bath/landing-surfaces.jpg", words: "site.home.worldAlt.tiles" }],
  brands: ["Brand A"],
  spaces: [{ space: "bathroom", words: "site.spaces.bathroom", categories: ["tiles"] }],
  pictures: {},
  ...over,
});

function problemsWith(value: unknown) {
  const files = contentFiles();
  const navigation = files[FILE] as Record<string, unknown>;
  return checkContent(withFile(files, FILE, { ...navigation, home: value })).problems.filter((item) => item.file === FILE);
}

function word(lang: string, key: string): unknown {
  const messages = JSON.parse(readFileSync(join(ROOT, `web/wp-content/themes/afoideli/data/messages-${lang}.json`), "utf8")) as unknown;
  return key.split(".").reduce<unknown>((value, part) => (value !== null && typeof value === "object" ? (value as Record<string, unknown>)[part] : undefined), messages);
}

describe("the home's rules in navigation.json", () => {
  it("the repository's own file is valid", () => {
    expect(HomeNavigationSchema.safeParse(own).success).toBe(true);
  });

  it("names pictures that are files under public/, of the size it records", async () => {
    const parsed = HomeNavigationSchema.parse(own);
    for (const world of parsed.worlds) {
      if (world.picture !== undefined) expect((await sharp(join(ROOT, "public", world.picture)).metadata()).width).toBeGreaterThan(0);
    }
    for (const image of Object.values(parsed.pictures)) {
      const meta = await sharp(join(ROOT, "public", image.src)).metadata();
      expect([meta.width, meta.height]).toEqual([image.width, image.height]);
    }
  });

  it("names words the theme's messages hold in both languages", () => {
    const parsed = HomeNavigationSchema.parse(own);
    const keys = [...parsed.worlds.flatMap((world) => (world.words === undefined ? [] : [world.words])), ...parsed.spaces.map((space) => space.words)];
    for (const lang of ["el", "en"]) for (const key of keys) expect(typeof word(lang, key), `${lang} ${key}`).toBe("string");
  });

  it("passes rules whose categories exist", () => {
    expect(problemsWith(home())).toEqual([]);
  });

  it("refuses a category the taxonomy does not hold, and a world, space or brand named twice", () => {
    const problems = problemsWith(
      home({
        worlds: [{ category: "boats" }, { category: "boats" }],
        brands: ["A", "A"],
        spaces: [{ space: "bathroom", words: "site.spaces.bathroom", categories: ["boats"] }],
      }),
    );
    expect(problems.map((item) => item.path).sort()).toEqual(["home.brands[1]", "home.spaces[0].categories[0]", "home.worlds[0].category", "home.worlds[1]", "home.worlds[1].category"]);
    expect(problems.every((item) => item.rule === "home")).toBe(true);
  });

  it("refuses a world with a picture and no description", () => {
    expect(HomeNavigationSchema.safeParse(home({ worlds: [{ category: "tiles", picture: "/floor-bath/landing-surfaces.jpg" }] })).success).toBe(false);
  });
});
