import type { ContentSet } from "./source.ts";

interface Evidence {
  readonly storage?: string | undefined;
  readonly decorative?: true | undefined;
  readonly mounting?: string | undefined;
  readonly versions?: readonly { readonly mounting?: string | undefined }[] | undefined;
}

/**
 * Whether a mirror's evidence names one kind to list it under (D-229): a cabinet, a shelf, a decorative piece, else one way
 * of mounting, the same in every version that says. The kind itself, its order and its words are the plugin's
 * (inc/listing/groups.php, afoideli_listing_mirror_kind()).
 */
export function mirrorHasKind(mirror: Evidence | undefined): boolean {
  if (mirror === undefined) return false;
  if (mirror.storage !== undefined || mirror.decorative === true) return true;
  const mounted = (mirror.versions ?? [{}]).map((version) => version.mounting ?? mirror.mounting).filter((way) => way !== undefined);
  return new Set(mounted).size === 1;
}

/** The mirrors a person has yet to classify: products of the category, and its collections that hold none. */
export function unclassifiedMirrors(content: ContentSet): string[] {
  const { collection, product } = content.entities;
  const filed = new Map(collection.map(({ data }) => [data.id, data.category ?? null]));
  const mirrors = product.filter(({ data }) => (data.category ?? (data.collection === null ? null : filed.get(data.collection))) === "mirrors");
  const holding = new Set(mirrors.map(({ data }) => data.collection));
  const ranges = collection.filter(({ data }) => (data.category === "mirrors" || data.alsoIn?.includes("mirrors") === true) && !holding.has(data.id));
  return [...ranges, ...mirrors].filter(({ data }) => !mirrorHasKind(data.mirror)).map(({ data }) => data.id);
}
