// A small repository for the lock check and the pin: a record schema of two types, a few records in two categories,
// the collector's spec categories, a decisions file with two entries, a specification, and a theme with one family's
// template and style, a pack page with a local variable named like a record reader, and a pack file in data/.
import { mkdirSync, mkdtempSync, rmSync, writeFileSync } from "node:fs";
import { tmpdir } from "node:os";
import { dirname, join } from "node:path";
import type { Lock } from "../../../scripts/lib/locks/shape.ts";

export const THEME = "web/wp-content/themes/afoideli";
export const TEMPLATE = `${THEME}/views/collection.php`;
export const STYLE = `${THEME}/assets/css/collection.css`;
export const SPECIFICATION = "docs/design/pages/TILE_COLLECTION.md";
/** The template as a family's template reads its record: through the plugin's record reader. */
export const READING_TEMPLATE = "<?php\n$record = afoideli_record( 'collection', get_post_meta( get_the_ID(), '_afd_uid', true ) );\necho esc_html( afoideli_l10n( $record['name'], 'el' ) );\n";

const text = { type: "string" };
const l10n = { type: "object", properties: { el: text, en: text }, required: ["el", "en"], additionalProperties: false };

const COLLECTION_SCHEMA = {
  type: "object",
  properties: {
    id: text,
    status: { type: "string", enum: ["placeholder", "review", "published"] },
    category: { type: ["string", "null"] },
    name: { anyOf: [text, l10n] },
    colours: { type: "array", items: { type: "object", properties: { id: text, swatch: { type: ["string", "null"] } } } },
    formats: { type: "object", additionalProperties: { type: "array", items: { type: "object", properties: { codes: { type: "object", additionalProperties: text } } } } },
    media: { type: "object", properties: { card: { type: "object", properties: { alt: l10n } } } },
  },
};

const PRODUCT_SCHEMA = {
  type: "object",
  properties: { id: text, status: text, category: { type: ["string", "null"] }, collection: text, name: { anyOf: [text, l10n] } },
};

/** A published tile collection that holds everything the sound lock requires. */
export function fullCollection(id: string, category = "tiles"): Record<string, unknown> {
  return {
    id,
    status: "published",
    category,
    name: { el: "Όνομα", en: "Name" },
    colours: [{ id: "grey", swatch: "/media/grey.jpg" }],
    formats: {},
    media: { card: { alt: { el: "Πλακάκι", en: "Tile" } } },
  };
}

export const FILES: Readonly<Record<string, unknown>> = {
  "schema/collection.schema.json": COLLECTION_SCHEMA,
  "schema/product.schema.json": PRODUCT_SCHEMA,
  "content/taxonomy/categories.json": [{ id: "tiles", subs: [] }, { id: "taps", subs: [] }],
  "content/brands/florim.json": { id: "florim", status: "review" },
  "content/collections/florim-sensiterre.json": { ...fullCollection("florim-sensiterre"), status: "review" },
  "content/collections/florim-other.json": { ...fullCollection("florim-other"), status: "review" },
  "content/collections/fantini-acqua.json": { ...fullCollection("fantini-acqua", "taps"), status: "review" },
  "content/products/florim-sensiterre-grey.json": { id: "florim-sensiterre-grey", status: "review", category: null, collection: "florim-sensiterre", name: "Grey" },
  "scraping/schemas/categories.json": [{ id: "tiles", specs: [{ key: "slipResistance" }, { key: "rectified" }] }, { id: "taps", specs: [{ key: "mounting" }] }],
  "docs/DECISIONS.md": "# Decisions\n\n## D-018 · 2026-12-20 · The tile collection shows its sizes first\n\nText.\n\n## D-017 · 2026-12-13 · A finished page family is locked\n\nText.\n",
  [SPECIFICATION]: "# Tile collection page\n",
  "docs/locks/README.md": "# Locks\n",
  "docs/locks/tile-collection.md": "# Lock: Tile collection page\n",
  [TEMPLATE]: "<?php\necho esc_html( afoideli_l10n( $args['record']['name'], 'el' ) );\n",
  [STYLE]: ".collection { display: grid; }\n",
  [`${THEME}/views/pack-page.php`]: "<?php\n$afoideli_record = afoideli_page();\nif ( null === $afoideli_record ) {\n\treturn;\n}\n",
  [`${THEME}/data/pages/florim-sensiterre.php`]: "<?php\n$record = afoideli_record( 'collection', 'florim-sensiterre' );\n",
  [`${THEME}/functions.php`]: "<?php\nrequire __DIR__ . '/inc/setup.php';\n",
  "web/wp-content/plugins/afoideli-core/inc/records.php": "<?php\nfunction afoideli_record( string $type, string $uid ): ?array {\n\treturn null;\n}\n",
};

/** A sound draft of the tile collection's lock. */
export function draftLock(overrides: Partial<Lock> = {}): Lock {
  return {
    id: "tile-collection",
    title: "Tile collection page",
    state: "draft",
    version: 0,
    lockedOn: null,
    decision: null,
    specification: SPECIFICATION,
    records: { type: "collection", categories: ["tiles"] },
    layout: { files: [TEMPLATE, STYLE], slots: [] },
    fields: ["name", "colours[].swatch", "formats.*[].codes.*", "media.card.alt.el"],
    collect: ["collected:collection.sizes[].codes.*", "collected:products[].specs[].value", "sidecar:copy.summary.el", "brand:summary", "specs:tiles.slipResistance"],
    publish: { requires: ["name", "colours[].swatch", "media.card.alt.el"] },
    pins: {},
    history: [],
    ...overrides,
  };
}

const made: string[] = [];

/** Write `files` (text as given, anything else as JSON) into a new temporary folder and return it. */
export function repository(changes: Readonly<Record<string, unknown>> = {}, base: Readonly<Record<string, unknown>> = FILES): string {
  const root = mkdtempSync(join(tmpdir(), "locks-"));
  made.push(root);
  for (const [file, value] of Object.entries({ ...base, ...changes })) {
    if (value === undefined) continue;
    writeText(root, file, typeof value === "string" ? value : `${JSON.stringify(value, null, 2)}\n`);
  }
  return root;
}

export function writeText(root: string, file: string, content: string): void {
  mkdirSync(dirname(join(root, file)), { recursive: true });
  writeFileSync(join(root, file), content);
}

/** Write a lock's data file as given, unknown keys included, under `name` (its id by default). */
export function writeLock(root: string, lock: Lock | Record<string, unknown>, name = String(lock.id)): void {
  writeText(root, `docs/locks/${name}.json`, `${JSON.stringify(lock, null, 2)}\n`);
}

/** Remove every folder `repository` made. */
export function cleanUp(): void {
  while (made.length) rmSync(made.pop() as string, { recursive: true, force: true });
}
