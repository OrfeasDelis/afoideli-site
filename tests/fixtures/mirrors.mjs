// Invented mirrors for the tests of a populated catalogue (D-230): makers, collections and models that exist nowhere. They
// are written into a test's own copy of content/ and never into the repository's, the store or a public site.
// Every id begins with zz-mirror-, so that a test can say none is anywhere else.
const both = (el, en) => ({ el, en });
const none = { src: null, width: null, height: null, alt: both("", ""), rights: "unknown" };
const source = "TEST FIXTURE";
const cm = (value, of = "width") => ({ of, value, unit: "cm" });
const mm = (value) => ({ of: "width", value, unit: "mm" });
const meta = (id) => ({ id, slug: id, status: "review", sources: [], unknown: [source] });

export const MAKERS = { "zz-mirror-alpha": "Fixture Alpha", "zz-mirror-beta": "Fixture Beta" };

/** Collection → its maker, its name, and its models: name → evidence (undefined: the maker states nothing). */
export const RANGES = {
  // One round model, with a light or without: it answers either choice, once.
  "zz-mirror-orbit": ["zz-mirror-alpha", "Orbit", { Orbit: { shape: "round", mounting: "wall", versions: [{ code: "ORB-L", lighting: "led", size: cm(90, "diameter") }, { code: "ORB", lighting: "unlit", size: cm(90, "diameter") }] } }],
  // A cabinet and an ordinary mirror side by side; both go on the wall.
  "zz-mirror-duo": ["zz-mirror-beta", "Duo", {
    "Duo Box": { storage: "cabinet", shape: "rectangle", mounting: "wall", lighting: "led", frame: ["wood"], size: cm(50) },
    "Duo Plain": { shape: "oval", mounting: "wall", frame: ["metal"], size: mm(505) },
  }],
  // Several widths, and a maker that says nothing of light.
  "zz-mirror-drop": ["zz-mirror-beta", "Drop", { Drop: { shape: "rectangle", mounting: "ceiling", frame: ["metal"], versions: [{ size: mm(400) }, { size: mm(700) }, { size: mm(1200) }] } }],
  "zz-mirror-ledge": ["zz-mirror-alpha", "Ledge", { Ledge: { storage: "shelf", decorative: true, shape: "rectangle", mounting: "wall", lighting: "led", frame: ["glass"], size: cm(90) } }],
  // Lit only when narrow, unlit only when wide: no version is both lit and wide.
  "zz-mirror-split": ["zz-mirror-alpha", "Split", { Split: { shape: "round", mounting: "wall", versions: [{ lighting: "led", size: cm(45) }, { lighting: "unlit", size: cm(95.5) }] } }],
  // Its maker states nothing: in All alone, under no filter but its maker and its collection.
  "zz-mirror-silent": ["zz-mirror-beta", "Silent", { Silent: undefined }],
  // A collection without a model, without a picture, with a long name.
  "zz-mirror-print": ["zz-mirror-beta", "Print, a very long collection name that has to wrap on a narrow phone", {}, { decorative: true }],
};

/** What fills more than one page of either view: a collection of one plain model each. */
export const PLAIN = Array.from({ length: 25 }, (_, i) => `zz-mirror-plain-${String(i).padStart(2, "0")}`);

/**
 * Every record of the fixture, by its file under content/.
 * @param {{maker: object, pictures?: object[]}} from A maker's record to copy the shape of, and cleared pictures of the test site's own.
 */
export function mirrorRecords({ maker, pictures = [] }) {
  const files = {};
  let at = 0;
  const picture = () => (pictures.length === 0 ? none : pictures[at++ % pictures.length]);
  const ranges = { ...RANGES, ...Object.fromEntries(PLAIN.map((id, i) => [id, ["zz-mirror-alpha", `Plain ${i + 1}`, { [`Plain ${i + 1}`]: { shape: "rectangle", mounting: "wall", lighting: "unlit", frame: ["metal"], size: cm(75) } }]])) };
  for (const [id, name] of Object.entries(MAKERS)) files[`brands/${id}.json`] = { ...maker, ...meta(id), name, summary: both(source, source), legal: undefined, website: undefined, body: undefined, editorial: undefined, media: undefined, seo: undefined, order: undefined };
  Object.entries(ranges).forEach(([id, [brand, name, models, own]], i) => {
    const bare = id === "zz-mirror-print";
    const card = bare ? none : picture();
    files[`collections/${id}.json`] = {
      ...meta(id), name, brand, category: "mirrors", sub: null, order: 900 + i, summary: both(source, source), intro: both(source, source), facts: [], keyFacts: [], colours: [], surfaces: [], formats: {}, formatLegend: [],
      material: {}, applications: [], thickness: [], formatGroups: [], media: { card, ...(card.src !== null && card.width >= 1200 && card.width > card.height ? { hero: card } : {}) }, ...(own === undefined ? {} : { mirror: { ...own, source } }), downloads: [], enquiry: { types: ["info"] },
    };
    for (const [model, mirror] of Object.entries(models)) {
      const uid = `${id}-${model.toLowerCase().replace(/[^a-z0-9]+/g, "-")}-m`;
      const shown = picture();
      files[`products/${uid}.json`] = {
        ...meta(uid), name: model, brand, collection: id, category: "mirrors", type: both("Καθρέπτης", "Mirror"), summary: null, ...(mirror === undefined ? {} : { mirror: { ...mirror, source } }), formats: [], formatLegend: [], finishes: [], keyFacts: [],
        downloads: [], enquiry: { types: ["info"] }, gallery: shown.src === null ? [] : [shown], media: { card: shown }, imageMode: "context",
      };
    }
  });
  return JSON.parse(JSON.stringify(files));
}
