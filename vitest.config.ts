import { fileURLToPath } from "node:url";
import { defineConfig } from "vitest/config";

// The pipeline's tests: the record schemas, the integrity rules, the digest and the picture list. They came over from
// afoideli-web with the code they hold, and run in Node alone.
export default defineConfig({
  resolve: {
    alias: { "@": fileURLToPath(new URL("./", import.meta.url)) },
  },
  test: {
    environment: "node",
    maxWorkers: "50%",
    include: ["tests/**/*.test.ts"],
    exclude: ["node_modules/**", "web/**"],
    // content/ is read and checked once for the run, before any test file starts (tests/vitest/content-snapshot.ts).
    globalSetup: ["tests/vitest/content-snapshot-global.ts"],
    setupFiles: ["tests/vitest/content-snapshot-setup.ts"],
  },
});
