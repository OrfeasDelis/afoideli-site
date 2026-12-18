// The theme's own pictures in several widths (D-120): scripts/theme-pictures.mjs makes the home opener's photographs in
// smaller widths and writes assets/pictures.json, which the theme reads. Both are its output: this holds them to what it
// would write now, so that a photograph replaced without running it fails the run.
import { execFileSync } from "node:child_process";
import { join } from "node:path";
import { describe, expect, it } from "vitest";

describe("scripts/theme-pictures.mjs", () => {
  it("has written every width and the list as it would now", () => {
    const out = execFileSync(process.execPath, [join(import.meta.dirname, "../../scripts/theme-pictures.mjs"), "--check"], { encoding: "utf8" });
    expect(out).toContain("current");
  }, 60_000);
});
