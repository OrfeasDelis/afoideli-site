// npm run test:php: the PHP tests of the listing system that need no WordPress (tests/php/run.php). PHP 8 must be on
// this machine. Where it is not, this says the tests were NOT RUN and fails: a test that did not run is not a pass.
import { spawnSync } from "node:child_process";
import { join } from "node:path";

const probe = spawnSync("php", ["-r", "echo PHP_MAJOR_VERSION;"], { encoding: "utf8" });
if (probe.error || probe.status !== 0 || Number(probe.stdout) < 8) {
  console.error("test:php was NOT RUN: PHP 8 is not on this machine. Install it (the GitHub check has it), then run npm run check again.");
  process.exit(1);
}
const run = spawnSync("php", [join(import.meta.dirname, "..", "tests", "php", "run.php"), ...process.argv.slice(2)], { stdio: "inherit" });
process.exit(run.status ?? 1);
