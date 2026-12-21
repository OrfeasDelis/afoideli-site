// Integrity rule 3, for the heating bodies of a radiator collection (D-200): each product a body names is one of the
// collection's own products, and stands in one body only, once.
import { problem } from "../problems.ts";
import type { Problem } from "../problems.ts";
import type { ContentSet } from "../source.ts";

export function checkBodies(content: ContentSet): Problem[] {
  const owner = new Map(content.entities.product.map(({ data }) => [data.id, data.collection]));
  return content.entities.collection.flatMap(({ file, data }) => {
    const seen = new Map<string, number>();
    return (data.bodies ?? []).flatMap((body, b) =>
      body.products.flatMap((id, p) => {
        const path = ["bodies", b, "products", p];
        if (owner.get(id) !== data.id) return [problem(file, path, "rule-3", `"${id}" is not a product of this collection`)];
        const first = seen.get(id);
        if (first !== undefined) return [problem(file, path, "rule-3", `"${id}" is already in body ${first}: a product is in one body, once`)];
        seen.set(id, b);
        return [];
      }),
    );
  });
}
