// npm run schemas:export: writes the record schemas as JSON Schema files, so that a tool with no TypeScript (the
// WordPress importer, an editor, an agent) can read the shape of a record. The Zod schemas in lib/content/schemas stay
// the source: these files are generated and never edited by hand. They carry the structure only; the rules that need
// another field or another file are the integrity pass's (lib/content/integrity), run by npm run content:check.
//
// VERSION is the contract's version: the importer refuses a version it does not know. Raise it by hand when a change
// to the schemas changes what a record may hold.
//
// Usage: node scripts/export-schemas.ts [--check]
//        --check writes nothing and exits 1 when a file on disk differs from what would be written.
import { existsSync, mkdirSync, readFileSync, writeFileSync } from "node:fs";
import { join } from "node:path";
import { z } from "zod";
import { BrandSchema, CollectionSchema, MoodboardStorySchema, ProductSchema, ShowroomSchema } from "../lib/content/schemas/records.ts";

export const ROOT = join(import.meta.dirname, "..");
export const OUT = join(ROOT, "schema");

const SCHEMAS = {
  brand: BrandSchema,
  collection: CollectionSchema,
  product: ProductSchema,
  showroom: ShowroomSchema,
  story: MoodboardStorySchema,
} as const;

/** One schema as the text of its file: stable key order as Zod gives it, two-space indent, a final newline. */
export function schemaText(name: keyof typeof SCHEMAS): string {
  const schema = z.toJSONSchema(SCHEMAS[name], { unrepresentable: "any" });
  return `${JSON.stringify({ title: `Afoi Deli ${name} record`, ...schema }, null, 2)}\n`;
}

function main(argv: readonly string[]): number {
  const check = argv.includes("--check");
  if (!check) mkdirSync(OUT, { recursive: true });
  let differing = 0;
  for (const name of Object.keys(SCHEMAS) as (keyof typeof SCHEMAS)[]) {
    const file = join(OUT, `${name}.schema.json`);
    const text = schemaText(name);
    if (check) {
      if (!existsSync(file) || readFileSync(file, "utf8") !== text) {
        differing += 1;
        console.error(`schemas:export: ${name}.schema.json is not what the schemas give: run npm run schemas:export`);
      }
    } else {
      writeFileSync(file, text);
      console.log(`schemas:export: wrote schema/${name}.schema.json`);
    }
  }
  const version = join(OUT, "VERSION");
  if (!existsSync(version)) {
    if (check) {
      differing += 1;
      console.error("schemas:export: schema/VERSION is missing");
    } else {
      writeFileSync(version, "1\n");
      console.log("schemas:export: wrote schema/VERSION (1)");
    }
  }
  return differing === 0 ? 0 : 1;
}

if (import.meta.main) process.exitCode = main(process.argv.slice(2));
