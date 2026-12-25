// What a collection's card and heading take from the sidecar (D-224): its place (`order`), the colours of its strip
// (`coverColours`, by their printed names, written as ids) and one short line (`copy.lead`). Every value here is invented.
import { describe, expect, it } from "vitest";
import { digestCollection } from "../../../scripts/lib/digest/digest.ts";
import { edited, input, TILE_COLLECTED, TILE_SIDECAR } from "./fixtures.ts";

type Loose = Record<string, unknown>;
const LEAD = { el: "Λεπτή υφή σε λευκή βάση.", en: "A fine grain on a white ground." };
const digestOf = (change: (site: Loose) => void) => digestCollection(input(TILE_COLLECTED, edited(TILE_SIDECAR, (copy) => change(copy as Loose)))).collection;

describe("a collection's place, strip and line", () => {
  it("are written as the sidecar gives them, the colours in its order", () => {
    const record = digestOf((site) => {
      site.order = 3;
      site.coverColours = ["Notte", "Alba"];
      (site.copy as Loose).lead = LEAD;
    });
    expect(record).toMatchObject({ order: 3, coverColours: ["notte", "alba"], lead: LEAD });
  });

  it("are absent where the sidecar gives none", () => {
    const record = digestOf(() => {});
    for (const key of ["order", "coverColours", "lead"]) expect(record).not.toHaveProperty(key);
  });

  it.each([
    ["a name no colour has", ["Rosa"], /coverColours\[0\]: "Rosa" is no colour of the record/u],
    ["a colour named twice", ["Alba", "Alba"], /coverColours\[1\]: "Alba" is named twice/u],
  ])("refuse %s", (_, names, message) => {
    expect(() => digestOf((site) => { site.coverColours = names; })).toThrow(message);
  });

  it("refuse a line that is a paragraph", () => {
    expect(() => digestOf((site) => { (site.copy as Loose).lead = { ...LEAD, en: "One. Two. Three." }; })).toThrow(/copy\.lead\.en: is one short line/u);
  });
});
