// content/site/navigation.json's `frame` (D-119): the rules of the WordPress theme's header menu and footer, which the
// owner changes by a pull request. Its schema holds the shape; the integrity pass holds every id it names to what
// content/ has: a category of the taxonomy, named once; a collection of that category for a category's picture.
import { readFileSync } from "node:fs";
import { join } from "node:path";
import { describe, expect, it } from "vitest";
import { checkContent } from "@/lib/content/sources/load";
import { FrameNavigationSchema } from "@/lib/content/schemas/site";
import { contentFiles, withFile } from "./fixtures";

const FILE = "site/navigation.json";
const page = (name: string, words: string) => ({ page: name, words });
const frame = (over: Record<string, unknown> = {}, menu: Record<string, unknown> = {}) => ({
  categories: ["tiles"],
  subPages: ["tiles"],
  menu: {
    columns: [["tiles"]],
    pictures: {},
    allProducts: page("categories", "ds.allProducts"),
    library: { words: "site.shell.library", links: [page("brands", "ds.brands")] },
    spaces: { words: "site.nav.spaces", links: [{ space: "bathroom", words: "site.spaces.bathroom" }] },
    showrooms: { words: "site.shell.showrooms" },
    enquiry: page("enquiry", "site.shell.startEnquiry"),
    ...menu,
  },
  footer: [{ words: "site.shell.footerProducts", links: [{ categories: true }, page("categories", "ds.allProducts")] }],
  ...over,
});

function problemsWith(value: unknown, taxonomy?: unknown) {
  const files = taxonomy === undefined ? contentFiles() : withFile(contentFiles(), "taxonomy/categories.json", taxonomy);
  const navigation = files[FILE] as Record<string, unknown>;
  return checkContent(withFile(files, FILE, { ...navigation, frame: value })).problems.filter((item) => item.file === FILE);
}

describe("the frame's rules in navigation.json", () => {
  it("the repository's own file is valid and names only what content/ holds", () => {
    const own = JSON.parse(readFileSync(join(import.meta.dirname, "../../content/site/navigation.json"), "utf8")) as { frame: unknown };
    expect(FrameNavigationSchema.safeParse(own.frame).success).toBe(true);
  });

  it("passes a frame whose ids all exist", () => {
    expect(problemsWith(frame())).toEqual([]);
  });

  it("refuses a category the taxonomy does not hold, in the order, the sub-pages or a column", () => {
    const problems = problemsWith(frame({ categories: ["tiles", "boats"], subPages: ["boats"] }, { columns: [["tiles", "boats"]] }));
    expect(problems.map((item) => item.path).sort()).toEqual(["frame.categories[1]", "frame.menu.columns[0][1]", "frame.subPages[0]"]);
    expect(problems.every((item) => item.rule === "frame")).toBe(true);
  });

  it("refuses a category named twice", () => {
    expect(problemsWith(frame({ categories: ["tiles", "tiles"] })).map((item) => item.message)).toEqual(["names «tiles» twice"]);
  });

  it("refuses a picture from a collection of another category, and passes over one content/ does not hold", () => {
    const taxonomy = [
      { id: "tiles", label: { el: "Πλακάκια", en: "Tiles" }, subs: [{ id: "stone", label: { el: "Όψη πέτρας", en: "Stone look" } }] },
      { id: "taps", label: { el: "Μπαταρίες", en: "Taps" }, subs: [] },
    ];
    const problems = problemsWith(frame({ categories: ["tiles", "taps"] }, { columns: [["tiles", "taps"]], pictures: { taps: "brand-a-collection-1" } }), taxonomy);
    expect(problems.map((item) => item.message)).toEqual(["names «brand-a-collection-1», a collection of «tiles», not of «taps»"]);
    expect(problemsWith(frame({}, { pictures: { tiles: "no-such-collection" } }))).toEqual([]);
  });

  it("refuses a page it does not know and a word that is not a key", () => {
    expect(FrameNavigationSchema.safeParse(frame({}, { enquiry: page("cart", "ds.cart") })).success).toBe(false);
    expect(FrameNavigationSchema.safeParse(frame({}, { enquiry: page("enquiry", "Send an enquiry") })).success).toBe(false);
  });
});
