// A radiator collection's heating bodies (D-200): the sidecar's `bodies` names each body's products by their slugs, and
// the digest writes them onto the collection by their ids (scripts/lib/digest/bodies.ts). A slug no product of the digest
// has and a product named twice are refused; a sidecar without bodies leaves the record without them. Every value here
// is invented.
import { describe, expect, it } from "vitest";
import { digestCollection } from "../../../scripts/lib/digest/digest.ts";
import { edited, FAMILY_BRAND_SIDECAR, FAMILY_COLLECTED, FAMILY_SIDECAR, input } from "./fixtures.ts";

type Loose = Record<string, unknown>;
const FOLDER = "scraping/TAP-TEST/RIVO";
const digestOf = (site: unknown) => digestCollection(input(FAMILY_COLLECTED, site, FAMILY_BRAND_SIDECAR, FOLDER));
const plain = digestOf(FAMILY_SIDECAR);
const ids = plain.products.map((product) => product.id);
const prefix = `${plain.collection.id}-`;
const slugs = ids.map((id) => id.slice(prefix.length));
const NOTE = { el: "Με πετσετοκρεμάστρα", en: "Towel rail included" };

const withBodies = (bodies: unknown) =>
  edited(FAMILY_SIDECAR, (copy) => {
    (copy as Loose).bodies = bodies;
  });

describe("a radiator collection's heating bodies (bodies)", () => {
  it("the fixture has two products or more to group", () => {
    expect(ids.length).toBeGreaterThanOrEqual(2);
    expect(ids.every((id) => id.startsWith(prefix))).toBe(true);
  });

  it("are written onto the collection, each product by its id, in order", () => {
    const digest = digestOf(withBodies([{ name: "Uno", products: [slugs[0]] }, { name: "Due", note: NOTE, products: slugs.slice(1, 2) }]));
    expect(digest.collection.bodies).toEqual([
      { name: "Uno", products: [ids[0]] },
      { name: "Due", note: NOTE, products: ids.slice(1, 2) },
    ]);
  });

  it("leave the record without them where the sidecar gives none", () => {
    expect(plain.collection).not.toHaveProperty("bodies");
  });

  it("refuse a slug no product has, and a product named twice", () => {
    expect(() => digestOf(withBodies([{ name: "Uno", products: ["no-such-product"] }]))).toThrow(/is not a product of this collection/);
    expect(() => digestOf(withBodies([{ name: "Uno", products: [slugs[0]] }, { name: "Due", products: [slugs[0]] }]))).toThrow(/is already in a body/);
  });
});
