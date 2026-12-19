import { describe, expect, it } from "vitest";
import { compactCrawl, compareCrawls, readPage } from "./lib.mjs";

const html = `<!doctype html><html lang="el"><head><title>SensiTerre &amp; more · Afoi Deli</title>
<meta name="description" content="Πλακάκια"><meta name="robots" content="noindex, nofollow">
<link rel="canonical" href="http://x.test/collections/a/">
<link rel="alternate" hreflang="el" href="http://x.test/collections/a/"><link rel="alternate" hreflang="en" href="http://x.test/en/collections/a/">
<script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"CollectionPage"},{"@type":["Brand","Thing"]}]}</script>
</head><body><h1>Sensi<span>Terre</span></h1><h2 class="x">Χρώματα</h2><a href="/products/b/">b</a><a href="https://elsewhere.test/">e</a></body></html>`;

describe("readPage", () => {
  it("reads what the head and the headings give a search engine", () => {
    const page = readPage(html, "http://x.test/collections/a/");
    expect(page.title).toBe("SensiTerre & more · Afoi Deli");
    expect(page.description).toBe("Πλακάκια");
    expect(page.canonical).toBe("/collections/a/");
    expect(page.alternates).toEqual({ el: "/collections/a/", en: "/en/collections/a/" });
    expect(page.robots).toBe("noindex, nofollow");
    expect(page.headings).toEqual(["1 Sensi Terre", "2 Χρώματα"]);
    expect(page.jsonld).toEqual(["Brand", "CollectionPage", "Thing"]);
    expect(page.links).toEqual(["/products/b/", "https://elsewhere.test/"]);
  });
});

describe("compareCrawls", () => {
  const page = { status: 200, canonical: "/a/", alternates: { en: "/en/a/" }, title: "A", description: "d", robots: null, headings: ["1 A", "2 Facts"], jsonld: ["Product"] };
  it("reports missing addresses, changed canonicals and alternates, and lost headings", () => {
    const before = { pages: { "/a/": page, "/b/": { status: 301, location: "/a/" } } };
    const after = { pages: { "/a/": { ...page, canonical: "/a2/", alternates: {}, headings: ["1 A", "3 facts"], jsonld: [] }, "/c/": page } };
    const report = compareCrawls(before, after);
    expect(report.missing).toEqual(["/b/"]);
    expect(report.added).toEqual(["/c/"]);
    expect(report.canonical).toHaveLength(1);
    expect(report.alternates).toHaveLength(1);
    expect(report.lostHeadings).toEqual([]);
    expect(report.jsonld).toEqual([{ path: "/a/", lost: ["Product"] }]);
    const lost = compareCrawls(before, { pages: { ...after.pages, "/a/": { ...page, headings: ["2 Facts"] } } });
    expect(lost.lostHeadings).toEqual([{ path: "/a/", lost: ["1 A"], h1: [1, 0] }]);
  });
  it("keeps headings to h3 in the fixture", () => {
    expect(compactCrawl({ pages: { "/a/": { ...page, headings: ["1 A", "2 Facts", "4 deep"], jsonldErrors: 0 } } }).pages["/a/"]).toEqual(page);
  });
});
