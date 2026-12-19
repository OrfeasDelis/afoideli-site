// A supplier can print the same piece as a product, a coded decor, an uncoded fact or
// a size. Remove it before grouping, naming finishes or planning pictures. Keep the
// original evidence and its sidecar available for source and omitted-field checks.
import { isTileTrim } from "../../../lib/content/tile-trims.ts";
import { ownEntry, type Context } from "./context.ts";

function except<T>(entries: Record<string, T>, omitted: ReadonlySet<string>): Record<string, T> {
  return Object.fromEntries(Object.entries(entries).filter(([key]) => !omitted.has(key)));
}

export function withoutTileTrims(ctx: Context): Context {
  const { site, collected } = ctx;
  if (site.category !== "tiles") return ctx;
  const { collection } = collected;
  const spec = site.decorProducts;
  const line = site.decorLines;
  const omitLine = !spec && isTileTrim(line?.one.en, line?.one.el, line?.other.en, line?.other.el);
  const families = new Set<string>();
  const codes = new Set<string>();
  const decors = collection.decors.filter((row) => {
    const key = row[spec?.by ?? "family"];
    const type = spec && typeof key === "string" ? ownEntry(spec.types, key) : undefined;
    if (!omitLine && !isTileTrim(row.kind, row.name, row.family, row.type, key, type?.en, type?.el)) return true;
    if (typeof key === "string") families.add(key);
    if (row.code) codes.add(row.code);
    return false;
  });
  // A supplier can group a trim and a decor under one heading. Metadata
  // shared with a retained row still belongs to that row.
  for (const row of decors) {
    const key = row[spec?.by ?? "family"];
    if (typeof key === "string") families.delete(key);
    if (row.code) codes.delete(row.code);
  }
  const items = new Set<string>();
  const products = collected.products.filter((row) => {
    if (!isTileTrim(row.kind, row.name, row.type, row.family)) return true;
    items.add(row.name);
    if (row.code) items.add(row.code);
    return false;
  });
  for (const row of products) {
    items.delete(row.name);
    if (row.code) items.delete(row.code);
  }
  const sizes = collection.sizes.filter((row) => !isTileTrim(row.kind, row.name, row.size, row.type, row.family));
  if (sizes.length === collection.sizes.length && decors.length === collection.decors.length && products.length === collected.products.length) return ctx;

  // Archived sidecars may still describe a drawing, variant or photograph of a trim.
  // Drop only the metadata for omitted rows. The usual checks still catch unrelated stale keys.
  const decorProducts = spec && (decors.length > 0 || collection.decors.length === 0)
    ? { ...spec, shared: except(spec.shared, families), variants: except(spec.variants, families), untied: spec.untied.filter((entry) => !codes.has(entry.code)) }
    : undefined;
  return {
    ...ctx,
    collected: { ...collected, collection: { ...collection, sizes, decors }, products },
    site: { ...site, decorProducts, products: site.products && { ...site.products, items: except(site.products.items, items) } },
  };
}
