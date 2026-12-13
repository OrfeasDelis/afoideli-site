// npm run locks:pin: locks a page family (D-017, docs/locks/README.md). It turns the family's draft lock into a locked
// one, or, after the owner decided a change to a locked family, records that change: state locked, version raised by
// one, lockedOn the day of the first pin, decision the entry of docs/DECISIONS.md behind this pin, the SHA-256 of the
// lock's document, its specification and every layout file, and one more entry in its history. It refuses, writing
// nothing, when the lock is missing, the decision is not a heading of docs/DECISIONS.md, the note is missing, or the
// lock fails any check of npm run locks:check but the ones a pin settles (a draft's rules, the pins, one draft at a
// time). The logic is in scripts/lib/locks/pin.ts.
//
// Usage: node scripts/locks-pin.ts <id> --decision=D-NNN --note="what changed" [--date=YYYY-MM-DD] [--root=<repository folder>]
//        npm run locks:pin -- <id> --decision=D-NNN --note="what changed"
import { join, resolve } from "node:path";
import { pathToFileURL } from "node:url";
import { pinLock } from "./lib/locks/pin.ts";

export const ROOT = join(import.meta.dirname, "..");

const USAGE =
  'usage: node scripts/locks-pin.ts <id> --decision=D-NNN --note="what changed" [--date=YYYY-MM-DD] [--root=<repository folder>]\n' +
  '       npm run locks:pin -- <id> --decision=D-NNN --note="what changed"';

/** Today's date where the command runs, YYYY-MM-DD. */
export function today(now: Date = new Date()): string {
  const pad = (value: number): string => String(value).padStart(2, "0");
  return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
}

function refuse(message: string): number {
  console.error(`locks:pin: ${message}`);
  return 1;
}

export function main(argv: readonly string[] = process.argv.slice(2)): number {
  const values = new Map<string, string>();
  const ids: string[] = [];
  for (const arg of argv) {
    const match = /^--(decision|note|date|root)=([\s\S]*)$/.exec(arg);
    if (match) values.set(match[1] ?? "", match[2] ?? "");
    else if (arg.startsWith("--")) return refuse(`unknown argument ${arg}\n${USAGE}`);
    else ids.push(arg);
  }
  if (ids.length !== 1) return refuse(`name one lock, the file name of docs/locks/<id>.json without .json\n${USAGE}`);
  const decision = values.get("decision");
  const note = values.get("note");
  if (decision === undefined || decision === "") return refuse(`--decision is missing: name the entry of docs/DECISIONS.md behind this pin\n${USAGE}`);
  if (note === undefined || !/\S/.test(note)) return refuse(`--note is missing: say in a few words what changed\n${USAGE}`);
  const date = values.get("date") ?? today();
  if (!/^\d{4}-(?:0[1-9]|1[0-2])-(?:0[1-9]|[12]\d|3[01])$/.test(date)) return refuse(`--date must be a day written YYYY-MM-DD (got "${date}")`);
  const root = values.has("root") ? resolve(values.get("root") ?? "") : ROOT;
  const id = ids[0] ?? "";
  const result = pinLock(root, { id, decision, note, date });
  if (!result.ok) {
    console.error(`locks:pin: ${id} was not pinned, and nothing was written:`);
    for (const reason of result.reasons) console.error(`locks:pin:   ${reason}`);
    return 1;
  }
  const { lock } = result;
  console.log(
    `locks:pin: ${lock.id} is locked (version ${lock.version}, ${lock.decision}, ${date}): ${Object.keys(lock.pins).length} files pinned in docs/locks/${lock.id}.json`,
  );
  return 0;
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  process.exitCode = main();
}
