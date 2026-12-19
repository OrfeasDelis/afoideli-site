// Checks collected records against their category's schema.
//
//     node scraping/schemas/validate.mjs <file-or-folder> [more...]
//
// A folder is searched for *.json recursively. The schema is chosen from each record's recordType and category, so one
// call can check brands, collections and products of any category together. Exits 1 if any record fails.
import { readdirSync, readFileSync, statSync } from "node:fs";
import { join } from "node:path";
import { isTileTrim } from "../../lib/content/tile-trims.ts";
import { schemaFor } from "./model.mjs";

function jsonFiles(target) {
  if (!statSync(target).isDirectory()) return [target];
  return readdirSync(target).flatMap((name) => jsonFiles(join(target, name))).filter((file) => file.endsWith(".json"));
}

function check(file) {
  let record;
  try {
    record = JSON.parse(readFileSync(file, "utf8"));
  } catch (error) {
    return [`not valid JSON: ${error.message}`];
  }
  try {
    const result = schemaFor(record).safeParse(record);
    if (!result.success) return result.error.issues.map((issue) => `${issue.path.join(".") || "(record)"}: ${issue.message}`);
    if (record.category === "tiles") {
      const rows = record.recordType === "collection" ? Object.values(record.formats).flat() : record.formats;
      if (record.recordType === "product" && isTileTrim(record.name, record.type.el, record.type.en)) {
        return ["leave tile finishing pieces out of product records (scraping/README.md)"];
      }
      if (rows.some((row) => isTileTrim(row.format, row.label))) {
        return ["leave tile finishing pieces out of size tables (scraping/README.md)"];
      }
    }
    return [];
  } catch (error) {
    return [error.message];
  }
}

const targets = process.argv.slice(2);
if (!targets.length) {
  process.stderr.write("usage: node scraping/schemas/validate.mjs <file-or-folder> [more...]\n");
  process.exit(2);
}

const files = targets.flatMap(jsonFiles);
const failures = files.map((file) => ({ file, problems: check(file) })).filter((entry) => entry.problems.length);
for (const { file, problems } of failures) {
  process.stdout.write(`FAIL ${file}\n${problems.map((problem) => `  ${problem}`).join("\n")}\n`);
}
process.stdout.write(`${files.length - failures.length} of ${files.length} records valid\n`);
process.exit(failures.length ? 1 : 0);
