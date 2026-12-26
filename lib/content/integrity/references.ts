// Integrity rule 2: every brand, collection, category, EntityRef, navigation target, related entry and action showroom
// resolves, and a product's brand equals its collection's. referencesOf is shared with the production gate that fails a
// published record referencing a hidden one. A page target resolves to its page record, or, with none, to a page the
// site serves without one (SERVED_PAGE_KEYS), which no stage hides.
import { ENTITY_FOLDERS, SERVED_PAGE_KEYS } from "../constants.ts";
import type { EntityType, PageKey } from "../constants.ts";
import { problem } from "../problems.ts";
import type { PathSegment, Problem } from "../problems.ts";
import type { Categories, Collection, Product } from "../schemas/index.ts";
import type { ContentSet } from "../source.ts";
import type { ContentIndex, RecordEntry } from "./records.ts";
import { isAction, isEntityRef, isPageTarget, walk } from "./walk.ts";

export type ReferenceTarget = { readonly type: EntityType; readonly id: string } | { readonly type: "page"; readonly id: PageKey };

export interface Reference {
  readonly path: readonly PathSegment[];
  readonly target: ReferenceTarget;
}

function fieldReferences(entry: RecordEntry): Reference[] {
  if (entry.kind === "collection") {
    return [{ path: ["brand"], target: { type: "brand", id: (entry.data as Collection).brand } }];
  }
  if (entry.kind === "product") {
    const product = entry.data as Product;
    return [
      { path: ["brand"], target: { type: "brand", id: product.brand } },
      ...(product.collection === null ? [] : [{ path: ["collection"], target: { type: "collection" as const, id: product.collection } }]),
    ];
  }
  if (entry.kind === "page" && (entry.data as { readonly key: string }).key === "home") {
    const items = (entry.data as { readonly collections: { readonly items: readonly string[] } }).collections.items;
    return items.map((id, i) => ({ path: ["collections", "items", i], target: { type: "collection", id } }));
  }
  return [];
}

/** Every reference a record makes: its brand and collection fields, each EntityRef and page target, each action's showroom. */
export function referencesOf(entry: RecordEntry): Reference[] {
  const found = [...walk(entry.data)].flatMap(({ path, value }): Reference[] => {
    if (isEntityRef(value)) return [{ path, target: { type: value.type, id: value.id } }];
    if (isPageTarget(value)) return [{ path, target: { type: "page", id: value.page } }];
    if (isAction(value) && typeof value.showroom === "string") {
      return [{ path: [...path, "showroom"], target: { type: "showroom", id: value.showroom } }];
    }
    return [];
  });
  return [...fieldReferences(entry), ...found];
}

export function describeTarget(target: ReferenceTarget): string {
  return target.type === "page" ? `page "${target.id}"` : `${target.type} "${target.id}"`;
}

export function targetStatus(target: ReferenceTarget, index: ContentIndex): string | null {
  const record = target.type === "page" ? index.pages.get(target.id) : index.entities[target.type].get(target.id);
  if (record) return record.status;
  // A page the site builds from other records is always served: it is as visible as a published record.
  return target.type === "page" && SERVED_PAGE_KEYS.includes(target.id) ? "published" : null;
}

function checkTargets(entries: readonly RecordEntry[], index: ContentIndex): Problem[] {
  return entries.flatMap((entry) =>
    referencesOf(entry).flatMap(({ path, target }) => {
      if (targetStatus(target, index) !== null) return [];
      const where = target.type === "page" ? `pages/${target.id}.json, and the site has no such page without one` : `${ENTITY_FOLDERS[target.type]}/${target.id}.json`;
      return [problem(entry.file, path, "rule-2", `${describeTarget(target)} does not exist: content/ has no ${where}`)];
    }),
  );
}

function checkProductBrands(content: ContentSet, index: ContentIndex): Problem[] {
  return content.entities.product.flatMap(({ file, data }) => {
    const collection = data.collection === null ? undefined : index.entities.collection.get(data.collection);
    if (!collection || collection.brand === data.brand) return [];
    return [problem(file, ["brand"], "rule-2", `"${data.brand}" differs from the brand of its collection "${data.collection}" ("${collection.brand}")`)];
  });
}

/** The other categories that list a collection (D-228): each a category of the taxonomy, and none its own. */
function checkAlsoIn(content: ContentSet, categories: Categories | null): Problem[] {
  return content.entities.collection.flatMap(({ file, data }) =>
    (data.alsoIn ?? []).flatMap((id, at) => {
      if (id === (data.category ?? null)) return [problem(file, ["alsoIn", at], "rule-2", `"${id}" is the record's own category`)];
      return categories?.some((item) => item.id === id) ? [] : [problem(file, ["alsoIn", at], "rule-2", `"${id}" is not a category of taxonomy/categories.json`)];
    }),
  );
}

/** What a mirror's maker documents (D-233) is stated of mirrors alone: a vanity that includes one is not a mirror. */
function checkMirrors(content: ContentSet, index: ContentIndex): Problem[] {
  const wrong = (file: string) => problem(file, ["mirror"], "rule-2", 'only a record of the category "mirrors" states a mirror\'s facts');
  return [
    ...content.entities.collection.flatMap(({ file, data }) => (data.mirror === undefined || data.category === "mirrors" || data.alsoIn?.includes("mirrors") ? [] : [wrong(file)])),
    ...content.entities.product.flatMap(({ file, data }) => {
      const category = data.category ?? (data.collection === null ? null : index.entities.collection.get(data.collection)?.category);
      return data.mirror === undefined || category === "mirrors" ? [] : [wrong(file)];
    }),
  ];
}

interface Categorized {
  readonly category?: string | null;
  readonly sub?: string | null;
}

function checkCategory(file: string, data: Categorized, categories: Categories | null): Problem[] {
  const category = data.category ?? null;
  const sub = data.sub ?? null;
  if (category === null) {
    return sub === null ? [] : [problem(file, ["sub"], "rule-2", `"${sub}" names a sub-category, but the record has no category`)];
  }
  if (categories === null) {
    return [problem(file, ["category"], "rule-2", `"${category}" cannot resolve: content/ has no taxonomy/categories.json`)];
  }
  const found = categories.find((item) => item.id === category);
  if (!found) return [problem(file, ["category"], "rule-2", `"${category}" is not a category of taxonomy/categories.json`)];
  if (sub !== null && !found.subs.some((item) => item.id === sub)) {
    return [problem(file, ["sub"], "rule-2", `"${sub}" is not a sub-category of "${category}"`)];
  }
  return [];
}

/**
 * A product's own sub-categories (D-100): each a sub-category of its category, its own or, where it has none, its
 * collection's.
 */
function checkProductSubs(content: ContentSet, index: ContentIndex, categories: Categories | null): Problem[] {
  return content.entities.product.flatMap(({ file, data }) => {
    if (data.subs === undefined) return [];
    const collection = data.collection === null ? undefined : index.entities.collection.get(data.collection);
    const category = data.category ?? collection?.category ?? null;
    if (category === null) return [problem(file, ["subs"], "rule-2", "names sub-categories, but neither the record nor its collection has a category")];
    const found = categories?.find((item) => item.id === category);
    if (!found) return [];
    return data.subs.flatMap((sub, at) =>
      found.subs.some((item) => item.id === sub) ? [] : [problem(file, ["subs", at], "rule-2", `"${sub}" is not a sub-category of "${category}"`)],
    );
  });
}

/** A kitchen composition's `doors` are colours of its collection (D-197). */
function checkProductDoors(content: ContentSet, index: ContentIndex): Problem[] {
  return content.entities.product.flatMap(({ file, data }) => {
    if (data.doors === undefined) return [];
    const collection = data.collection === null ? undefined : index.entities.collection.get(data.collection);
    const colours = new Set((collection?.colours ?? []).map((colour) => colour.id));
    return data.doors.flatMap((door, i) =>
      colours.has(door) ? [] : [problem(file, ["doors", i], "rule-2", `"${door}" is not a colour of its collection "${data.collection}" (D-197)`)],
    );
  });
}

/** The legend's lines a part of a kitchen is read from: its key facts by their English label, or its features by a word. */
const KITCHEN_SOURCES = { door: "door material", doors: "door material", worktop: "worktop" } as const;

/**
 * A kitchen's finishes and points say what its own legend says (D-230): each finish of the palette is printed in one of its
 * facts, each material of a point in the fact of its part, a close-up it names is one of its collection's whose colours its
 * `doors` name, and the points lie on the photograph the record shows. A collection's `detail` is one of its close-ups.
 */
function checkKitchens(content: ContentSet, index: ContentIndex): Problem[] {
  const printed = (value: unknown): string => (typeof value === "string" ? value : value !== null && typeof value === "object" && "en" in value ? String(value.en) : "").toLowerCase();
  const problems = content.entities.collection.flatMap(({ file, data }) =>
    data.kitchen?.detail === undefined || (data.doorDetails ?? []).some((door) => door.id === data.kitchen?.detail)
      ? []
      : [problem(file, ["kitchen", "detail"], "rule-3", `"${data.kitchen.detail}" is not one of the collection's doorDetails (D-230)`)],
  );
  for (const { file, data } of content.entities.product) {
    if (data.kitchen === undefined) continue;
    const collection = data.collection === null ? undefined : index.entities.collection.get(data.collection);
    const facts = (data.keyFacts ?? []).map((fact) => ({ label: printed(fact.label).trim(), value: printed(fact.value) }));
    const features = (data.features ?? []).map(printed);
    const legend = [...facts.map((fact) => fact.value), ...features].join("\n");
    data.kitchen.palette.forEach((name, i) => {
      if (!legend.includes(name.toLowerCase())) problems.push(problem(file, ["kitchen", "palette", i], "rule-2", `"${name}" is not printed in the kitchen's own legend (D-230)`));
    });
    const points = data.kitchen.points;
    if (points === undefined) continue;
    if (points.image !== data.media.card?.src) problems.push(problem(file, ["kitchen", "points", "image"], "rule-2", "the points were placed on another photograph than media.card (D-230)"));
    points.at.forEach((point, i) => {
      const source = point.part === "breakfast" ? features.filter((line) => line.includes("breakfast")).join("\n") : facts.filter((fact) => fact.label === KITCHEN_SOURCES[point.part as keyof typeof KITCHEN_SOURCES]).map((fact) => fact.value).join("\n");
      point.materials.forEach((material, j) => {
        const holds =
          typeof material === "string"
            ? source.includes(material.toLowerCase())
            : (collection?.doorDetails ?? []).some((door) => door.id === material.door && door.colours.some((colour) => (data.doors ?? []).includes(colour)));
        if (!holds) problems.push(problem(file, ["kitchen", "points", "at", i, "materials", j], "rule-2", `${JSON.stringify(material)} is not in the legend's line for the ${point.part} (D-230)`));
      });
    });
  }
  const page = content.navigation?.data.kitchens;
  if (content.navigation && page) {
    const asked: [readonly (string | number)[], string][] = [
      ...page.cover.map((view, i): [readonly (string | number)[], string] => [["cover", i, "product"], view.product]),
      ...Object.entries(page.layouts).map(([layout, plan]): [readonly (string | number)[], string] => [["layouts", layout, "product"], plan.product]),
      ...(page.invitation.product === undefined ? [] : [[["invitation", "product"], page.invitation.product] as [readonly (string | number)[], string]]),
    ];
    for (const [path, id] of asked) {
      // A kitchen that is gone is passed over by the page; tests/content/kitchen-doors.test.ts holds the repository's own picks.
      const product = index.entities.product.get(id);
      if (product === undefined) continue;
      const category = product.category ?? (product.collection ? index.entities.collection.get(product.collection)?.category : undefined);
      if (category !== "kitchens") problems.push(problem(content.navigation.file, ["kitchens", ...path], "rule-2", `"${id}" is not a kitchen (D-230)`));
    }
  }
  return problems;
}

export function checkReferences(content: ContentSet, entries: readonly RecordEntry[], index: ContentIndex): Problem[] {
  const categories = content.categories?.data ?? null;
  return [
    ...checkTargets(entries, index),
    ...checkProductBrands(content, index),
    ...content.entities.collection.flatMap(({ file, data }) => checkCategory(file, data, categories)),
    ...content.entities.product.flatMap(({ file, data }) => checkCategory(file, data, categories)),
    ...checkAlsoIn(content, categories),
    ...checkMirrors(content, index),
    ...checkProductSubs(content, index, categories),
    ...checkProductDoors(content, index),
    ...checkKitchens(content, index),
  ];
}
