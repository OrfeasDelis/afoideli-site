// npm run locks:check: checks every page family's lock in docs/locks/ (D-017, docs/locks/README.md). A lock fixes what
// a family's pages need collected, how they are laid out and how they are published; this check holds the repository
// to it. It reads every docs/locks/*.json, prints each problem on its own line with the file it concerns, and exits 1
// when there is any. The checks: the lock's shape; its categories; its fields and its collect paths exist in the
// record schema and the collector's contracts; its layout files exist, in the theme or the plugin, one lock each;
// every theme file that prints records belongs to a lock; no template names a record; a draft carries no pins; a
// locked lock's files are as pinned; published records hold what the lock requires; one draft at a time. The logic is
// in scripts/lib/locks/.
//
// Usage: node scripts/locks-check.ts [--root=<repository folder>]
//        npm run locks:check
import { join, resolve } from "node:path";
import { pathToFileURL } from "node:url";
import { checkLocks } from "./lib/locks/check.ts";

export const ROOT = join(import.meta.dirname, "..");

const USAGE = "usage: node scripts/locks-check.ts [--root=<repository folder>]\n       npm run locks:check";

export function main(argv: readonly string[] = process.argv.slice(2)): number {
  let root = ROOT;
  for (const arg of argv) {
    const match = /^--root=(.+)$/.exec(arg);
    if (!match) {
      console.error(`locks:check: unknown argument ${arg}\n${USAGE}`);
      return 1;
    }
    root = resolve(match[1] ?? "");
  }
  const { locks, problems } = checkLocks(root);
  if (problems.length > 0) {
    for (const problem of problems) console.log(`locks:check: ${problem.file}: ${problem.message}`);
    console.log(`locks:check: ${problems.length} problem(s) in ${locks.length} lock(s)`);
    return 1;
  }
  if (locks.length === 0) {
    console.log("locks:check: no page family has a lock yet");
    return 0;
  }
  for (const lock of locks) {
    if (lock.state === "draft") console.log(`locks:check: ${lock.id} is a draft: it is locked when its pull request is merged`);
    else console.log(`locks:check: ${lock.id} is locked (version ${lock.version}, ${lock.decision}): ${Object.keys(lock.pins).length} files pinned`);
  }
  console.log(`locks:check: ${locks.length} lock(s), no problems`);
  return 0;
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  process.exitCode = main();
}
