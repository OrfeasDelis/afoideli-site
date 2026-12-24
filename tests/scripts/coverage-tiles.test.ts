// npm run coverage -- --tiles (D-221): what the printed words of a tile collection say of its picker.
import { describe, expect, it } from "vitest";
import { coloursNamed, shapeWord } from "../../scripts/lib/coverage/tiles.ts";

const COLOURS = ["Alba", "Alba Grana", "Notte"].map((name) => ({ id: name.toLowerCase().replace(" ", "-"), name, swatch: null, status: "documented" as const }));

describe("an outline said in words", () => {
  it.each([["Esagono 22x20 cm", "hexagon"], ["Petra Hexagon: 20x23 cm", "hexagon"], ["Triangolo 10x10", "triangle"], ["120x120 cm", null], ["Hexaline 10x10", null], ["Surround 5x5", null]])("reads %s as %s", (printed, shape) => {
    expect(shapeWord(printed)).toBe(shape);
  });
});

describe("the colours a decor's finish names", () => {
  it("keeps the printed order, takes the whole name first, and gives none where a part is no colour", () => {
    expect(coloursNamed("Notte-Alba", COLOURS)).toEqual(["notte", "alba"]);
    expect(coloursNamed("Alba Grana", COLOURS)).toEqual(["alba-grana"]);
    expect(coloursNamed("Notte-Mix", COLOURS)).toBeNull();
    expect(coloursNamed("Deco 01", COLOURS)).toBeNull();
  });
});
