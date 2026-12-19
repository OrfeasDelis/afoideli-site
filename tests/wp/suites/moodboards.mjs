// The Moodboards index (D-140, docs/moodboards.md): one entry for every collection shown under a brand, in both
// languages, built by `wp afd import` with no list to keep; its route bounded and searchable; and the workflow the
// import rule names: a brand-new collection appears by itself, a new finish adds its choice, a renamed collection keeps
// its id, two same-named ranges of two brands stay two entries, a multi-category maker's ranges carry each category, a
// one-tile collection has its one choice, a collection without a photograph keeps its entry, a retired collection
// leaves. Every change is made to the test's copy of content/ and undone before the suite ends. The production stage
// (drafts never in the index) is tested without WordPress, in tests/scripts/moodboards-check.test.ts: switching this
// site's stage back and forth re-slugs its pages under the free Polylang, which this suite must not leave behind.
import { readdirSync } from "node:fs";

export default async function moodboards({ check, wp, importAll, read, write, get, dir, join, unlinkSync }) {
  const route = async (path, query = {}) => {
    const response = await get(`/wp-json/afd/v1/moodboards${path}?${new URLSearchParams(query)}`);
    return { status: response.status, ...(response.status === 200 || response.status === 404 ? JSON.parse(response.html) : {}) };
  };
  const verify = () => wp(["afd", "moodboards", "verify", "--format=json"]);
  const report = () => {
    const run = verify();
    try {
      return { ok: run.ok, ...JSON.parse(run.out.slice(run.out.indexOf("{"), run.out.lastIndexOf("}") + 1)) };
    } catch {
      return { ok: false, out: run.out };
    }
  };
  const ids = (folder) => readdirSync(join(dir, folder)).filter((f) => f.endsWith(".json")).map((f) => read(`${folder}/${f}`));
  const collections = ids("collections");

  check("wp afd moodboards status: current after the import", wp(["afd", "moodboards", "status"]).ok);
  const first = report();
  check(
    `one entry for each of the ${collections.length} collections, in each language, none missing or twice`,
    first.ok && ["el", "en"].every((lang) => first[lang]?.entries === collections.length && first[lang].missing.length === 0 && first[lang].duplicates.length === 0),
    JSON.stringify(first).slice(0, 400),
  );

  // ------------------------------------------------------------------------------------------------ the route
  const all = [];
  for (let offset = 0; ; offset += 48) {
    const page = await route("", { lang: "en", offset, limit: 48 });
    all.push(...(page.entries ?? []));
    if (!page.entries || offset + 48 >= page.total) break;
  }
  check("the route's pages hold every entry once, in a stable order", all.length === collections.length && new Set(all.map((e) => e.id)).size === all.length);
  const capped = await route("", { lang: "el", limit: 1000 });
  check("an answer is bounded (48 at most)", capped.entries?.length === 48, `${capped.entries?.length}`);
  const fantini = await route("", { lang: "el", brand: "fantini", category: "taps" });
  check("brand and category narrow the entries", fantini.total > 0 && fantini.entries.every((e) => e.brand === "fantini" && e.categories.some((c) => c.id === "taps")));
  const cielo = await Promise.all(["sanitary", "furniture"].map((category) => route("", { lang: "en", brand: "ceramica-cielo", category })));
  const cieloAll = await route("", { lang: "en", brand: "ceramica-cielo" });
  check(
    "a multi-category maker's ranges are each under their own category, once each",
    cielo.every((page) => page.total > 0) && cieloAll.total === cielo[0].total + cielo[1].total && new Set(cieloAll.entries.map((e) => e.id)).size === cieloAll.total,
    JSON.stringify(cielo.map((page) => page.total)),
  );
  const finish = await route("", { lang: "en", q: "carbon ground" });
  const earthtech = finish.entries?.find((e) => e.id === "florim-earthtech");
  check("a finish's name finds its collection and names that finish", earthtech?.match && /carbon/i.test(earthtech.match.label), JSON.stringify(earthtech?.match ?? finish).slice(0, 300));
  const opened = await route("/florim-earthtech", { lang: "en", limit: 5 });
  check("a collection's choices are a bounded page, fetched on demand", opened.status === 200 && opened.choices.length <= 5 && opened.total >= opened.choices.length);
  check("a visual reference never carries a product reference", opened.choices.every((c) => c.exact === (c.ref !== null)));
  check("no internal ids are in an answer", !JSON.stringify(opened).includes('"internal"') && !JSON.stringify(opened).includes("https://"));
  check("an unknown collection is Not found", (await route("/zz-no-such-collection", { lang: "en" })).status === 404);

  // ---------------------------------------------------------------------------------------- the workflow
  const base = read("collections/florim-earthtech.json");
  const other = collections.find((c) => c.brand !== "florim" && c.category === "tiles");
  const card = { ...base.media.card, src: null, width: null, height: null, rights: "none" };
  delete card.rightsSource;
  write("collections/zz-test-mb-new.json", { ...base, id: "zz-test-mb-new", slug: "zz-test-mb-new", name: "Zqmb Twin", colours: [base.colours[0]], media: { card } });
  write("collections/zz-test-mb-twin.json", { ...other, id: "zz-test-mb-twin", slug: "zz-test-mb-twin", name: "Zqmb Twin" });
  write("collections/florim-earthtech.json", { ...base, name: "Earthtech Zqmb", colours: [...base.colours, { ...base.colours[0], id: "zz-new-finish", name: "Zqmb Finish", swatch: "/media/florim/earthtech/zz-new-finish.webp" }] });
  const added = importAll();
  check("an import of new collections builds the index again", added.ok && /Moodboards: build \d+ published/.test(added.out), added.out.slice(-400));
  const twins = await route("", { lang: "el", q: "zqmb twin" });
  check("a brand-new collection appears by itself; two same-named ranges of two brands are two entries", twins.total === 2 && new Set(twins.entries.map((e) => e.brand)).size === 2, JSON.stringify(twins).slice(0, 300));
  const bare = twins.entries?.find((e) => e.id === "zz-test-mb-new");
  check("a collection without a photograph keeps its entry, its one sample its one choice", bare && bare.cover === null && bare.choices === 1, JSON.stringify(bare));
  const renamed = await route("", { lang: "en", q: "earthtech zqmb" });
  check("a renamed collection keeps its id", renamed.entries?.[0]?.id === "florim-earthtech");
  const newFinish = await route("", { lang: "en", q: "zqmb finish" });
  check("a new finish is a choice at once, selected by its name", newFinish.entries?.[0]?.match?.id === "c:zz-new-finish", JSON.stringify(newFinish).slice(0, 300));
  const again = importAll();
  check("an import that changes nothing leaves the index as it was", again.ok && /Moodboards: unchanged/.test(again.out), again.out.slice(-300));
  const after = report();
  check("the check passes with the new collections", after.ok && after.en.entries === collections.length + 2, JSON.stringify(after).slice(0, 300));

  // A retirement: the collection leaves the index; nothing else changes. Its addresses get their redirects first, as
  // a real removal's pull request gives them (the tombstone's check in wp afd verify).
  const redirects = read("site/redirects.json");
  for (const prefix of ["", "/en"]) {
    for (const id of ["zz-test-mb-new", "zz-test-mb-twin"]) redirects.push({ from: `${prefix}/collections/${id}`, to: `${prefix}/collections/florim-earthtech` });
  }
  write("site/redirects.json", redirects);
  unlinkSync(join(dir, "collections/zz-test-mb-new.json"));
  unlinkSync(join(dir, "collections/zz-test-mb-twin.json"));
  write("collections/florim-earthtech.json", base);
  const restored = importAll();
  const retired = wp(["afd", "retire", `--dir=${dir}`]);
  check("a retirement builds the index again", restored.ok && retired.ok && /Moodboards: build \d+ published/.test(retired.out), retired.out.slice(-300));
  const gone = await route("", { lang: "el", q: "zqmb" });
  const lookup = await route("/choices", { lang: "en", ids: "zz-test-mb-new|c:" + base.colours[0].id + ",florim-earthtech|c:" + base.colours[1]?.id });
  check("a retired collection is gone, and a saved choice of it reads as missing, never another", gone.total === 0 && lookup.choices?.[`zz-test-mb-new|c:${base.colours[0].id}`] === null, JSON.stringify(lookup).slice(0, 300));
  const end = report();
  check("the check passes after the retirement", end.ok && end.el.entries === collections.length, JSON.stringify(end).slice(0, 300));

  check("wp afd verify passes after the Moodboards workflow", wp(["afd", "verify", `--dir=${dir}`]).ok);
}
