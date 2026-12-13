// The contracts a lock's `collect` entries name (docs/locks/README.md, "The data file"): what a collector writes in
// data/collected.json (`collected:`), what the hand-written sidecar data/site.json decides (`sidecar:`), what a
// brand's brand.json holds (`brand:`), and a spec field of a collector's category (`specs:<category>.<key>`, in
// scraping/schemas/categories.json). The first three are the digest's own Zod schemas, turned into JSON Schema here so
// that the lock walker reads them as it reads schema/.
import { z } from "zod";
import { BrandSidecarSchema, CollectedSchema, SiteSidecarSchema } from "../digest/schemas.ts";
import { PathSyntaxError, SchemaRefError, unresolved } from "./paths.ts";

export const CONTRACTS = ["collected", "sidecar", "brand", "specs"] as const;
export type Contract = (typeof CONTRACTS)[number];

const ZOD_CONTRACTS = { collected: CollectedSchema, sidecar: SiteSidecarSchema, brand: BrandSidecarSchema } as const;
const FILES: Readonly<Record<Contract, string>> = {
  collected: "data/collected.json",
  sidecar: "data/site.json",
  brand: "<BRAND>/brand.json",
  specs: "scraping/schemas/categories.json",
};

const built = new Map<string, unknown>();

/** The JSON Schema of one of the digest's contracts, as its input is written. */
export function contractSchema(contract: keyof typeof ZOD_CONTRACTS): unknown {
  if (!built.has(contract)) built.set(contract, z.toJSONSchema(ZOD_CONTRACTS[contract], { io: "input", unrepresentable: "any" }));
  return built.get(contract);
}

/** A collector's category as scraping/schemas/categories.json gives it: its id and the keys of its spec fields. */
export interface SpecCategory {
  readonly id: string;
  readonly keys: readonly string[];
}

/** The categories of scraping/schemas/categories.json, read from its parsed text. */
export function specCategories(data: unknown): SpecCategory[] {
  if (!Array.isArray(data)) return [];
  return data.flatMap((entry) => {
    if (typeof entry !== "object" || entry === null) return [];
    const { id, specs } = entry as { id?: unknown; specs?: unknown };
    if (typeof id !== "string") return [];
    const keys = Array.isArray(specs) ? specs.flatMap((spec) => (typeof spec === "object" && spec !== null && typeof (spec as { key?: unknown }).key === "string" ? [(spec as { key: string }).key] : [])) : [];
    return [{ id, keys }];
  });
}

/** Null when the `collect` entry names a field of its contract; otherwise why not. */
export function collectProblem(entry: string, specs: readonly SpecCategory[] | null): string | null {
  const colon = entry.indexOf(":");
  const contract = colon < 0 ? "" : entry.slice(0, colon);
  const path = colon < 0 ? entry : entry.slice(colon + 1);
  if (!(CONTRACTS as readonly string[]).includes(contract)) {
    return `collect "${entry}" names no known contract: write it as ${CONTRACTS.map((name) => `${name}:<path>`).join(", ")}`;
  }
  if (contract === "specs") {
    if (specs === null) return `collect "${entry}": ${FILES.specs} is missing or is not JSON`;
    const match = /^([a-z0-9-]+)\.([A-Za-z0-9_]+)$/.exec(path);
    if (!match) return `collect "${entry}" must be written specs:<category>.<key>`;
    const category = specs.find((item) => item.id === match[1]);
    if (!category) return `collect "${entry}": ${FILES.specs} has no category ${match[1]}`;
    if (!category.keys.includes(match[2] ?? "")) return `collect "${entry}": the category ${match[1]} of ${FILES.specs} has no spec ${match[2]}`;
    return null;
  }
  try {
    const why = unresolved(contractSchema(contract as keyof typeof ZOD_CONTRACTS), path);
    return why === null ? null : `collect "${entry}" is not in what a collector writes in ${FILES[contract as Contract]}: ${why}`;
  } catch (error) {
    if (error instanceof PathSyntaxError) return `collect "${entry}" ${error.message}`;
    if (error instanceof SchemaRefError) return `collect "${entry}": ${error.message}`;
    throw error;
  }
}
