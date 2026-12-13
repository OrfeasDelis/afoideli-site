// The plugin refuses records whose schema/VERSION is not the one it reads (inc/importer.php compares the two strings).
// The version rises by hand when a change to the schemas changes what a record may hold (scripts/export-schemas.ts), and
// the plugin's constant must rise with it in the same commit, or the import refuses every record.
import { readFileSync } from "node:fs";
import { join } from "node:path";
import { describe, expect, it } from "vitest";

const ROOT = join(import.meta.dirname, "..", "..");

describe("schema/VERSION and the plugin", () => {
  it("are the same version", () => {
    const version = readFileSync(join(ROOT, "schema/VERSION"), "utf8").trim();
    const plugin = readFileSync(join(ROOT, "web/wp-content/plugins/afoideli-core/afoideli-core.php"), "utf8");
    const read = /define\(\s*'AFOIDELI_SCHEMA_VERSION',\s*'([^']+)'\s*\)/.exec(plugin)?.[1];
    expect(read).toBe(version);
  });
});
