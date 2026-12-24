// A sanitary product page follows its record (D-222, the owner's acceptance point 5): a record that holds almost nothing is imported,
// then given a finish, a second photograph, a document and an optional piece, one import at a time, and loses them again in
// the same steps. Each control comes and goes with its field, with no template touched. It leaves the copy as it was.
export default async function sanitaryAdapts({ check, wp, importAll, read, write, get, dir, join, unlinkSync }) {
  const model = read("products/ceramica-flaminia-app-ap118.json");
  const seat = read("products/ceramica-flaminia-app-qkcw07.json");
  const id = "zz-test-sani-adapts";
  const file = `products/${id}.json`;
  const bare = {
    ...model, id, slug: id, name: "Test piece", kind: "basin", mounting: ["countertop"], subs: ["washbasins"],
    type: { el: "Επικαθήμενος νιπτήρας", en: "countertop washbasin" }, summary: { el: "Νιπτήρας δοκιμής.", en: "A test washbasin." },
    finishes: [], keyFacts: [], downloads: [], gallery: [model.gallery[0]],
  };
  delete bare.related;
  delete bare.options;
  const finish = { ...model.finishes[0], id: "test-white", note: { el: "TEST01.", en: "TEST01." } };
  const steps = [
    ["finish", (record) => ({ ...record, finishes: [finish] })],
    ["photograph", (record) => ({ ...record, gallery: [...record.gallery, seat.gallery[1]] })],
    ["document", (record) => ({ ...record, downloads: [model.downloads[0]] })],
    ["option", (record) => ({ ...record, options: [{ product: { type: "product", id: seat.id }, source: "A test." }] })],
  ];
  const has = (html) => {
    const main = html.slice(html.indexOf("<main"), html.indexOf("</main>"));
    return {
      finish: /name="fin" value="test-white"/.test(main),
      photograph: /class="thumbnav"/.test(main) && /class="steppers"/.test(main.slice(0, main.indexOf('class="intro"'))),
      document: main.includes(model.downloads[0].label[/lang="en"/.test(html.slice(0, 300)) ? "en" : "el"]),
      option: new RegExp(`name="opt" value="${seat.id}"`).test(main),
    };
  };
  const look = async (name, wanted) => {
    const run = importAll();
    for (const path of [`/products/${id}/`, `/en/products/${id}/`]) {
      const page = await get(path);
      const found = has(page.html);
      const main = page.html.slice(page.html.indexOf("<main"), page.html.indexOf("</main>"));
      const good = run.ok && page.status === 200 && Object.entries(found).every(([key, value]) => value === wanted.includes(key));
      check(`${name}, ${path.startsWith("/en") ? "en" : "el"}: the page shows ${wanted.length ? wanted.join(", ") : "none of the four"} and no more`, good, `${page.status} ${JSON.stringify(found)}`);
      // Whatever it holds: one h1, no empty heading, a way to ask.
      check(`${name}, ${path.startsWith("/en") ? "en" : "el"}: one h1, no empty heading, and the request stays`, (main.match(/<h1\b/g) || []).length === 1 && !/<(h[1-4]|summary)\b[^>]*>\s*<\/\1>/.test(main) && !/Try finishes|Δοκιμή</.test(main) && /href="#enquiry"/.test(main) && /id="enquiry"/.test(page.html));
    }
  };
  let record = bare;
  write(file, record);
  await look("a record with one photograph and nothing else", []);
  const wanted = [];
  const stages = [record];
  for (const [name, add] of steps) {
    record = add(record);
    stages.push(record);
    wanted.push(name);
    write(file, record);
    await look(`with a ${name} added`, wanted);
  }
  const names = wp(["eval", `echo wp_json_encode( array(
    afoideli_enquiry_resolve( '/products/${id}?fin=test-white' ),
    afoideli_enquiry_resolve( '/products/${seat.slug}?fin=${seat.finishes[0].id}' ),
    afoideli_enquiry_resolve( '/products/${id}?fin=nothing' ) ) );`]);
  const lines = names.ok ? JSON.parse(names.out.trim().split("\n").pop()) : [];
  check("the piece and its optional piece are two lines of a request, each with its own code, and an unknown finish is refused", /TEST01/.test(lines[0]?.label) && /QKCW07/.test(lines[1]?.label) && lines[2] === null, names.out.slice(-300));
  while (steps.length > 0) {
    const [name] = steps.pop();
    wanted.pop();
    write(file, stages[steps.length]);
    await look(`with the ${name} taken away`, wanted);
  }
  unlinkSync(join(dir, file));
  const retired = wp(["afd", "retire", `--dir=${dir}`]);
  check("the test piece leaves with its record", retired.ok && (await get(`/products/${id}/`)).status !== 200, retired.out.slice(-300));
}
