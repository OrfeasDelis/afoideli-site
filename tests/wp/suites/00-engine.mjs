// The engine itself, with no family's page: import, verify, the starter mapping, a failed build (tests/wp/run.mjs).
import { SANCOL_TEST_PRODUCTS } from "./sanitary-collection.mjs";

/** The addresses of every suite's test records, each with where it is redirected once retired. */
const TEST_ADDRESSES = [
  ["/products/zz-test-maker-prova-uno", "/categories/tiles"],
  ["/products/zz-test-maker-prova-many", "/categories/tiles"],
  ["/products/zz-test-maker-prova-bare", "/categories/tiles"],
  ["/collections/zz-test-maker-prova", "/categories/tiles"],
  ["/brands/zz-test-maker", "/categories/tiles"],
  ["/products/zz-test-tapmaker-onda-uno", "/categories/taps"],
  ["/products/zz-test-tapmaker-solo", "/categories/taps"],
  ["/collections/zz-test-tapmaker-onda", "/categories/taps"],
  ["/brands/zz-test-tapmaker", "/categories/taps"],
  ["/products/zz-test-sani-onda-wc", "/categories/sanitary"],
  ["/products/zz-test-sani-onda-bath", "/categories/sanitary"],
  ["/collections/zz-test-sani-onda", "/categories/sanitary"],
  ["/brands/zz-test-sani", "/categories/sanitary"],
  ["/products/zz-test-sani-adapts", "/categories/sanitary"],
  ["/brands/zz-test-directory", "/brands"],
  ["/brands/zz-test-bare", "/brands"],
  ["/collections/zz-test-sanicol-aria", "/categories/sanitary"],
  ["/products/zz-test-search-zqxv9001", "/search"],
  ["/collections/zz-test-mb-new", "/moodboards"],
  ["/collections/zz-test-mb-twin", "/moodboards"],
  ["/products/zz-test-mirror", "/categories/accessories"], // accessories.mjs
  ["/collections/zz-test-natural-sparse", "/categories/natural-materials"],
  ["/collections/zz-test-shading-bare", "/categories/shading"],
  ["/collections/zz-test-mix-long", "/categories/natural-materials"],
  ["/collections/zz-test-mix-pair", "/categories/natural-materials"],
  ["/collections/zz-test-mix-other", "/categories/natural-materials"],
  ["/collections/zz-test-mix-mute", "/categories/natural-materials"],
  ["/collections/zz-test-kitchen-sparse", "/categories/kitchens"],
  ["/products/zz-test-kitchen-sparse-1", "/categories/kitchens"],
  ["/products/zz-test-kitchen-moved", "/categories/kitchens"],
  ["/collections/zz-test-kitchen-long", "/categories/kitchens"],
  ...Array.from({ length: 26 }, (_, i) => [`/products/zz-test-kitchen-long-${i + 1}`, "/categories/kitchens"]), // kitchen-collection.mjs
  ...Array.from({ length: SANCOL_TEST_PRODUCTS }, (_, i) => [`/products/zz-test-sanicol-aria-${String(i + 1).padStart(2, "0")}`, "/categories/sanitary"]),
  ...Array.from({ length: 25 }, (_, i) => `zz-test-screen-${String(i).padStart(2, "0")}`).flatMap((id) => [[`/collections/${id}`, "/categories/shading"], [`/products/${id}-m`, "/categories/shading"]]), // sunbreaks.mjs
];

export default async function engine({ check, wp, importAll, read, write, api, manifest, dir }) {
  // ------------------------------------------------------------------------------------------ import twice, verify
  // The addresses of the records the suites add and retire are redirected from the start: a retired record's row
  // stays in WordPress as a tombstone, and `wp afd verify` asks for its redirect on every later run. Every suite's
  // test records begin "zz-test-" and are listed here.
  const redirects = read("site/redirects.json");
  for (const prefix of ["", "/en"]) {
    for (const [path, to] of TEST_ADDRESSES) redirects.push({ from: prefix + path, to: prefix + to });
  }
  write("site/redirects.json", redirects);
  const first = importAll();
  check("the catalogue imports with 0 failed", first.ok && / 0 failed/.test(first.out), first.out.slice(-300));
  // What a run that was stopped half-way left in the test site: at most every suite's test records.
  wp(["afd", "retire", `--dir=${dir}`, `--max=${TEST_ADDRESSES.length}`], { fail: true });
  const second = importAll();
  check("a second import creates and updates nothing", /Success: 0 created, 0 updated/.test(second.out), second.out.slice(-300));
  check("a second import leaves every listing build as it was", /example-category: unchanged/.test(second.out) && !/published/.test(second.out), second.out.slice(-400));
  check("wp afd verify passes", wp(["afd", "verify", `--dir=${dir}`]).ok);
  check("every listing family is current", wp(["afd", "listing", "status"]).ok);


  // -------------------------------------------------------------------------------------- the starter mapping
  const example = await api("example-category", { lang: "el", views: "product", limit: 24 });
  const radiators = manifest("radiators").product;
  check("the starter mapping lists every radiator product", example.totals?.product === radiators.length && radiators.length > 0, `${example.totals?.product} vs ${radiators.length}`);
  const types = await api("example-category", { lang: "en", group: "type" });
  check("its second group offers its values with English labels", (types.group?.choices.length ?? 0) >= 2, JSON.stringify(types.group));
  if (types.group?.choices.length) {
    const one = await api("example-category", { lang: "en", views: "product", type: types.group.choices[0].id });
    check("and filters by one", one.totals.product > 0 && one.totals.product < radiators.length, JSON.stringify(one.totals));
  }


  // ------------------------------------------------------------------------------- a failed build keeps the last good
  const countsBefore = (await api("example-category", { lang: "el", views: "product" })).totals;
  const brokenBuild = wp(["afd", "listing", "build", "--family=example-category", "--force"], { env: { AFD_TEST_FAIL_BUILD: "example-category" }, fail: true });
  check("a build that fails ends with an error", !brokenBuild.ok && /last published build stays in use/.test(brokenBuild.out), brokenBuild.out.slice(-300));
  check("the listing keeps its last good build", JSON.stringify((await api("example-category", { lang: "el", views: "product" })).totals) === JSON.stringify(countsBefore));
  check("the next build clears what the failed one left and publishes", wp(["afd", "listing", "build", "--family=example-category", "--force"]).ok);

}
