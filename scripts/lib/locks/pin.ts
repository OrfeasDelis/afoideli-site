// The pin (npm run locks:pin, docs/locks/README.md): turns a draft lock into a locked one, or records a change the owner
// decided in a locked one. It refuses, writing nothing, when the lock file is missing, the decision is not an entry of
// docs/DECISIONS.md, or the lock fails any check but the three the pin itself settles: a draft's rules (it ends the
// draft), the pins (it writes them again) and one draft at a time (pinning one of two drafts is how they become one).
import { existsSync, writeFileSync } from "node:fs";
import { join } from "node:path";
import { checkLocks, isDecision, sha256 } from "./check.ts";
import type { Problem, ProblemKind } from "./check.ts";
import { DECISION, DECISIONS_FILE, lockFile, lockText, pinnedFiles } from "./shape.ts";
import type { Lock } from "./shape.ts";

/** The problems a pin settles by itself, and so does not refuse on. */
const SETTLED_BY_PIN: readonly ProblemKind[] = ["draft", "pins", "drafts"];

export interface PinRequest {
  readonly id: string;
  readonly decision: string;
  readonly note: string;
  /** The day of the pin, YYYY-MM-DD. */
  readonly date: string;
}

export type PinResult = { readonly ok: true; readonly lock: Lock } | { readonly ok: false; readonly reasons: readonly string[] };

/** Pin the lock `request.id` under `root`: write its file, or say why not. */
export function pinLock(root: string, request: PinRequest): PinResult {
  const file = lockFile(request.id);
  if (!existsSync(join(root, file))) return { ok: false, reasons: [`${file} does not exist: start the family's lock as a draft first (docs/locks/README.md)`] };
  if (!DECISION.test(request.decision)) return { ok: false, reasons: [`--decision must name an entry of ${DECISIONS_FILE}, such as D-017 (got "${request.decision}")`] };
  if (!isDecision(root, request.decision)) {
    return { ok: false, reasons: [`${request.decision} is not a heading of ${DECISIONS_FILE}: record the owner's decision there first ("## ${request.decision} · …")`] };
  }
  if (!/\S/.test(request.note)) return { ok: false, reasons: ['--note must say what changed, for example --note="first lock"'] };
  const { locks, problems } = checkLocks(root);
  const blocking = problems.filter((problem: Problem) => problem.locks.includes(request.id) && !SETTLED_BY_PIN.includes(problem.kind));
  if (blocking.length > 0) return { ok: false, reasons: blocking.map((problem) => `${problem.file}: ${problem.message}`) };
  const current = locks.find((lock) => lock.id === request.id);
  if (!current) return { ok: false, reasons: [`${file} could not be read as a lock`] };
  // A draft starts from nothing: whatever a hand put in its version, pins or history is not a pin's.
  const before = current.state === "draft" ? { version: 0, history: [] } : current;
  const version = before.version + 1;
  const pins: Record<string, string> = {};
  for (const path of pinnedFiles(current)) pins[path] = sha256(join(root, path));
  const lock: Lock = {
    ...current,
    state: "locked",
    version,
    lockedOn: current.state === "draft" ? request.date : (current.lockedOn ?? request.date),
    decision: request.decision,
    pins,
    history: [...before.history, { version, date: request.date, decision: request.decision, note: request.note.trim() }],
  };
  writeFileSync(join(root, file), lockText(lock));
  return { ok: true, lock };
}
