// A radiator collection's heating bodies (D-200): the sidecar's `bodies`, each product named by its slug, becomes the
// record's `bodies`, each product by its id. A slug no product of the digest has, or one named twice, is refused. A
// sidecar without bodies leaves the record without them. Pure.
import type { z } from "zod";
import type { CollectionSchema } from "../../../lib/content/schemas/records.ts";
import type { Context } from "./context.ts";
import { refuse } from "./schemas.ts";

type Bodies = NonNullable<z.output<typeof CollectionSchema>["bodies"]>;

export function mapBodies(ctx: Context, productIds: readonly string[]): Bodies | undefined {
  const bodies = ctx.site.bodies;
  if (bodies === undefined) return undefined;
  const prefix = ctx.site.products?.slugPrefix ?? ctx.site.slug;
  const seen = new Set<string>();
  return bodies.map((body, b) => ({
    name: body.name,
    ...(body.note === undefined ? {} : { note: { el: body.note.el, en: body.note.en } }),
    products: body.products.map((slug, p) => {
      const id = `${prefix}-${slug}`;
      if (!productIds.includes(id)) refuse(ctx.files.site, `bodies[${b}].products[${p}]`, `"${slug}" is not a product of this collection`);
      if (seen.has(id)) refuse(ctx.files.site, `bodies[${b}].products[${p}]`, `"${slug}" is already in a body`);
      seen.add(id);
      return id;
    }),
  }));
}
