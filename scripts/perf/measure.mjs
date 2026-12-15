// Measures pages of a site as a visitor's first request sees them (docs/rules/performance.md): decoded and gzip
// bytes of the HTML, elements, cards, pictures, checkboxes, and the time to the first byte, first and warm. With the
// test's helper active on the site (tests/wp/mu-plugins/afd-test.php, AFD_TEST_METRICS) it adds the queries, the
// queries that read a whole record and PHP's peak memory. It measures; it never changes a budget.
//
// Usage: node scripts/perf/measure.mjs --base=http://localhost:8090 [--metrics=<log>] [--runs=12] [--out=<file.json>]
//          [--filters=<family>:<lang>] <path>…
// A measurement that could not be made is printed as null, never as a pass.
import { existsSync, readFileSync, writeFileSync } from "node:fs";
import { gzipSync } from "node:zlib";

const args = { runs: "12" };
const paths = [];
for (const arg of process.argv.slice(2)) {
  const match = /^--([a-z]+)=(.*)$/.exec(arg);
  if (match) args[match[1]] = match[2];
  else paths.push(arg);
}
if (!args.base) {
  console.error("usage: node scripts/perf/measure.mjs --base=<site address> [--metrics=<log>] [--runs=12] [--out=<file.json>] [--filters=<family>:<lang>] <path>…");
  process.exit(1);
}
const runs = Math.max(2, Number(args.runs));
const percentile = (list, p) => {
  const sorted = [...list].sort((a, b) => a - b);
  return sorted.length ? Math.round(sorted[Math.min(sorted.length - 1, Math.ceil((p / 100) * sorted.length) - 1)]) : null;
};
const metric = (uri) => {
  if (!args.metrics || !existsSync(args.metrics)) return null;
  for (const line of readFileSync(args.metrics, "utf8").trim().split("\n").reverse()) {
    try {
      const entry = JSON.parse(line);
      if (entry.uri === uri) return entry;
    } catch {
      // A line still being written.
    }
  }
  return null;
};

const result = { base: args.base, measured_at: new Date().toISOString(), runs, pages: {}, filters: null };
for (const path of paths) {
  const times = [];
  let first = null;
  let html = "";
  let status = 0;
  for (let run = 0; run < runs; run++) {
    const started = performance.now();
    const response = await fetch(args.base + path, { headers: { "accept-encoding": "identity" } });
    const reader = response.body.getReader();
    const chunks = [];
    const head = await reader.read();
    const ttfb = performance.now() - started;
    if (head.value) chunks.push(Buffer.from(head.value));
    for (;;) {
      const next = await reader.read();
      if (next.done) break;
      chunks.push(Buffer.from(next.value));
    }
    html = Buffer.concat(chunks).toString("utf8");
    status = response.status;
    if (run === 0) first = Math.round(ttfb);
    else times.push(ttfb);
  }
  const server = metric(path);
  result.pages[path] = {
    status,
    html_bytes: Buffer.byteLength(html),
    html_gzip_bytes: gzipSync(html, { level: 6 }).length,
    elements: (html.match(/<[a-zA-Z]/g) || []).length,
    cards: (html.match(/<article\b/g) || []).length,
    pictures: (html.match(/<img\b/g) || []).length,
    eager_pictures: (html.match(/<img\b[^>]*loading="eager"/g) || []).length,
    checkboxes: (html.match(/type="checkbox"/g) || []).length,
    ttfb_first_ms: first,
    ttfb_warm_p50_ms: percentile(times, 50),
    ttfb_warm_p75_ms: percentile(times, 75),
    ttfb_warm_p95_ms: percentile(times, 95),
    queries: server ? server.queries : null,
    record_queries: server ? server.record_queries : null,
    query_ms: server ? server.query_ms : null,
    peak_mb: server ? server.peak_mb : null,
  };
  const page = result.pages[path];
  console.log(`${path}  ${status}  ${page.html_bytes} B  ${page.html_gzip_bytes} B gzip  ${page.elements} elements  ${page.cards} cards  ${page.checkboxes} checkboxes  first ${page.ttfb_first_ms} ms  warm p75 ${page.ttfb_warm_p75_ms} ms  queries ${page.queries ?? "not measured"}  record queries ${page.record_queries ?? "not measured"}  peak ${page.peak_mb ?? "not measured"} MB`);
}

// Filter answers of a listing family: selections of one to three groups drawn from the page's own choices.
if (args.filters) {
  const [family, lang = "el"] = args.filters.split(":");
  const route = `${args.base}/wp-json/afd/v1/listing/${family}?lang=${lang}&views=collection,product&limit=24`;
  const ask = async (extra) => {
    const started = performance.now();
    const response = await fetch(route + extra);
    const text = await response.text();
    return { ms: performance.now() - started, bytes: text.length, body: response.ok ? JSON.parse(text) : null };
  };
  const groups = {};
  for (const group of ["maker", "colour", "surface", "size", "finish", "kind", "mount", "set", "line", "use", "brand"]) {
    const answer = await ask(`&group=${group}`);
    if (answer.body?.group?.choices?.length) groups[group] = answer.body.group.choices.map((choice) => choice.id);
  }
  const names = Object.keys(groups);
  const times = [];
  const typed = [];
  let seed = 11;
  const random = (n) => {
    seed = (seed * 1103515245 + 12345) & 0x7fffffff;
    return seed % n;
  };
  for (let round = 0; round < 80 && names.length; round++) {
    let extra = "";
    const used = new Set();
    for (let k = 0, count = 1 + random(3); k < count; k++) {
      const group = names[random(names.length)];
      if (used.has(group)) continue;
      used.add(group);
      extra += `&${group}=${groups[group][random(groups[group].length)]}`;
    }
    const answer = await ask(`${extra}&group=${names[random(names.length)]}`);
    if (round >= 5) times.push(answer.ms);
  }
  for (const text of ["a", "ma", "mar", "marm", "60x", "60x1", "60x12", "terra", "nero", "bianco"]) {
    const answer = await ask(`&q=${encodeURIComponent(text)}`);
    typed.push(answer.ms);
  }
  result.filters = { family, lang, groups: names, selections: times.length, warm_p50_ms: percentile(times, 50), warm_p95_ms: percentile(times, 95), max_ms: percentile(times, 100), typed_p75_ms: percentile(typed, 75), typed_max_ms: percentile(typed, 100) };
  console.log(`filters of ${family} (${lang}): ${times.length} selections over ${names.join(", ")}: warm p50 ${result.filters.warm_p50_ms} ms, p95 ${result.filters.warm_p95_ms} ms, max ${result.filters.max_ms} ms; a typed name: p75 ${result.filters.typed_p75_ms} ms, max ${result.filters.typed_max_ms} ms`);
}
if (args.out) writeFileSync(args.out, `${JSON.stringify(result, null, 2)}\n`);
