// npm run locks:pin (scripts/locks-pin.ts, scripts/lib/locks/pin.ts): a draft becomes a locked lock at version 1 with
// its files pinned; a pinned file that changes fails the check; the owner's decision and a second pin give version 2
// and two history entries; and the pin refuses, writing nothing, when the lock, the decision or the note is missing or
// the lock fails a check the pin does not settle.
import { readFileSync } from "node:fs";
import { join } from "node:path";
import { afterEach, describe, expect, it, vi } from "vitest";
import { checkLocks, sha256 } from "../../../scripts/lib/locks/check.ts";
import { main, today } from "../../../scripts/locks-pin.ts";
import { cleanUp, draftLock, repository, SPECIFICATION, STYLE, TEMPLATE, writeLock, writeText } from "./fixtures.ts";

afterEach(() => {
  vi.restoreAllMocks();
  cleanUp();
});

function run(argv: readonly string[]): { code: number; output: string } {
  const lines: string[] = [];
  vi.spyOn(console, "log").mockImplementation((...parts: unknown[]) => void lines.push(parts.join(" ")));
  vi.spyOn(console, "error").mockImplementation((...parts: unknown[]) => void lines.push(parts.join(" ")));
  return { code: main(argv), output: lines.join("\n") };
}

const lockOn = (root: string): string => readFileSync(join(root, "docs/locks/tile-collection.json"), "utf8");

describe("locks:pin", () => {
  it("locks a draft at version 1, pins its document, its specification and its layout, and the check passes", () => {
    const root = repository();
    writeLock(root, draftLock());
    const { code, output } = run(["tile-collection", "--decision=D-017", "--note=first lock", "--date=2026-12-14", `--root=${root}`]);
    expect(output).toBe("locks:pin: tile-collection is locked (version 1, D-017, 2026-12-14): 4 files pinned in docs/locks/tile-collection.json");
    expect(code).toBe(0);
    const lock = JSON.parse(lockOn(root));
    expect(lock).toEqual({
      ...draftLock(),
      state: "locked",
      version: 1,
      lockedOn: "2026-12-14",
      decision: "D-017",
      pins: {
        "docs/locks/tile-collection.md": sha256(join(root, "docs/locks/tile-collection.md")),
        [SPECIFICATION]: sha256(join(root, SPECIFICATION)),
        [TEMPLATE]: sha256(join(root, TEMPLATE)),
        [STYLE]: sha256(join(root, STYLE)),
      },
      history: [{ version: 1, date: "2026-12-14", decision: "D-017", note: "first lock" }],
    });
    expect(Object.keys(lock)).toEqual(["id", "title", "state", "version", "lockedOn", "decision", "specification", "records", "layout", "fields", "collect", "publish", "pins", "history"]);
    expect(lockOn(root).endsWith("}\n")).toBe(true);
    expect(checkLocks(root).problems).toEqual([]);
  });

  it("fails the check when a pinned file changes, and a second pin on the owner's decision gives version 2", () => {
    const root = repository();
    writeLock(root, draftLock());
    run(["tile-collection", "--decision=D-017", "--note=first lock", "--date=2026-12-14", `--root=${root}`]);
    writeText(root, TEMPLATE, "<?php\necho 'sizes first';\n");
    expect(checkLocks(root).problems.map((problem) => problem.message)).toEqual([
      `${TEMPLATE} changed since tile-collection was locked (version 1, D-017). A locked family changes only by the owner's decision: if he decided, record it in docs/DECISIONS.md and run npm run locks:pin -- tile-collection --decision=D-NNN --note="what changed"; if not, undo the change.`,
    ]);
    expect(run(["tile-collection", "--decision=D-018", "--note=sizes first", "--date=2026-12-20", `--root=${root}`]).code).toBe(0);
    const lock = JSON.parse(lockOn(root));
    expect(lock).toMatchObject({ state: "locked", version: 2, lockedOn: "2026-12-14", decision: "D-018" });
    expect(lock.history).toEqual([
      { version: 1, date: "2026-12-14", decision: "D-017", note: "first lock" },
      { version: 2, date: "2026-12-20", decision: "D-018", note: "sizes first" },
    ]);
    expect(lock.pins[TEMPLATE]).toBe(sha256(join(root, TEMPLATE)));
    expect(checkLocks(root).problems).toEqual([]);
  });

  it("pins a layout file added to a locked lock, and drops one taken out", () => {
    const root = repository();
    writeLock(root, draftLock());
    run(["tile-collection", "--decision=D-017", "--note=first lock", `--root=${root}`]);
    const lock = JSON.parse(lockOn(root));
    writeLock(root, { ...lock, layout: { files: [TEMPLATE], slots: [] } });
    expect(checkLocks(root).problems.map((problem) => problem.kind)).toEqual(["pins"]);
    expect(run(["tile-collection", "--decision=D-018", "--note=the style moved to the frame", `--root=${root}`]).code).toBe(0);
    expect(Object.keys(JSON.parse(lockOn(root)).pins)).toEqual(["docs/locks/tile-collection.md", SPECIFICATION, TEMPLATE]);
    expect(checkLocks(root).problems).toEqual([]);
  });

  it("dates the pin today by default", () => {
    const root = repository();
    writeLock(root, draftLock());
    run(["tile-collection", "--decision=D-017", "--note=first lock", `--root=${root}`]);
    expect(JSON.parse(lockOn(root)).lockedOn).toBe(today());
    expect(today(new Date(2026, 11, 3))).toBe("2026-12-03");
  });

  it("pins one of two drafts, which is how two drafts become one", () => {
    const root = repository({ "docs/locks/taps-collection.md": "# t\n" });
    writeLock(root, draftLock());
    writeLock(root, draftLock({ id: "taps-collection", records: { type: "collection", categories: ["taps"] }, layout: { files: [], slots: [] } }));
    expect(checkLocks(root).problems.map((problem) => problem.kind)).toEqual(["drafts"]);
    expect(run(["tile-collection", "--decision=D-017", "--note=first lock", `--root=${root}`]).code).toBe(0);
    expect(checkLocks(root).problems).toEqual([]);
  });
});

describe("locks:pin refuses, and writes nothing", () => {
  const refused = (root: string, argv: readonly string[], message: RegExp): void => {
    const before = lockOn(root);
    const { code, output } = run([...argv, `--root=${root}`]);
    expect(code).toBe(1);
    expect(output).toMatch(message);
    expect(lockOn(root)).toBe(before);
  };

  it("when the lock is missing", () => {
    const root = repository();
    writeLock(root, draftLock());
    refused(root, ["frame", "--decision=D-017", "--note=x"], /docs\/locks\/frame\.json does not exist/);
  });

  it("when the decision or the note is missing", () => {
    const root = repository();
    writeLock(root, draftLock());
    refused(root, ["tile-collection", "--note=x"], /--decision is missing/);
    refused(root, ["tile-collection", "--decision=D-017"], /--note is missing/);
    refused(root, ["tile-collection", "--decision=D-017", "--note=  "], /--note is missing/);
    refused(root, ["--decision=D-017", "--note=x"], /name one lock/);
    refused(root, ["tile-collection", "--decision=D-017", "--note=x", "--date=14/12/2026"], /--date must be a day/);
    refused(root, ["tile-collection", "--decision=D-017", "--note=x", "--force"], /unknown argument --force/);
  });

  it("when the decision is not a heading of docs/DECISIONS.md", () => {
    const root = repository();
    writeLock(root, draftLock());
    refused(root, ["tile-collection", "--decision=D-099", "--note=x"], /D-099 is not a heading of docs\/DECISIONS\.md/);
    refused(root, ["tile-collection", "--decision=17", "--note=x"], /--decision must name an entry/);
  });

  it("when the lock fails a check the pin does not settle", () => {
    const root = repository();
    writeLock(root, draftLock({ fields: ["colours[].nope"] }));
    refused(root, ["tile-collection", "--decision=D-017", "--note=x"], /tile-collection was not pinned[\s\S]*fields "colours\[\]\.nope" is not in schema\/collection\.schema\.json/);
    writeLock(root, { ...draftLock(), owner: "me" });
    refused(root, ["tile-collection", "--decision=D-017", "--note=x"], /owner/);
    writeLock(root, draftLock({ layout: { files: [TEMPLATE], slots: [] } }));
    writeText(root, TEMPLATE, "<?php\n$x = 'florim';\n");
    refused(root, ["tile-collection", "--decision=D-017", "--note=x"], /line 2 names the record florim/);
  });
});
