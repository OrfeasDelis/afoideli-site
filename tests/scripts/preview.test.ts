// The stand (scripts/preview.mjs): the theme's pages without WordPress, and the start of a design proposal.
// What matters most is that a saved page is drawn exactly as the page it was saved from: the formatting may add a
// line break only inside a tag, where a browser ignores it. That is checked on every page the pack holds.
// When the pack leaves the theme, the stand and this file go with it.
import http from "node:http";
import type { AddressInfo } from "node:net";
import { afterAll, beforeAll, describe, expect, it } from "vitest";
// @ts-expect-error The stand is plain JavaScript and has no declarations.
import { formatHtml, handle, keyOf, keysOf, languages, savedPage } from "../../scripts/preview.mjs";

/** Takes the added line breaks out again. Right only for markup that had no line break before a ">" to begin with. */
const oneLine = (html: string): string => html.replace(/\n *(\/?>)/gu, "$1");

describe("formatHtml", () => {
  it("puts one tag to a line and breaks only inside tags", () => {
    const html = '<div class="a"><p>One <b>two</b> three</p><img src="x.png" alt=""/><br></div>';
    const formatted: string = formatHtml(html);

    expect(formatted).toBe(
      ['<div class="a"', "  ><p", "    >One <b", "      >two</b", "    > three</p", '  ><img src="x.png" alt=""', "  /><br", "  ></div", ">"].join("\n"),
    );
    expect(oneLine(formatted)).toBe(html);
  });

  it("leaves a comment, a doctype and the content of script, style, pre and textarea as they are", () => {
    const html =
      '<!DOCTYPE html><!-- a > b <i>not a tag</i> --><style>a > b { color: red }</style><script>if (a < b && c > d) x("</p>");</script><pre> <b>kept</b>\n  as is </pre><textarea><p>typed</p></textarea>';
    const formatted: string = formatHtml(html);

    expect(formatted).toContain("<!DOCTYPE html><!-- a > b <i>not a tag</i> --><style\n");
    expect(formatted).toContain(">a > b { color: red }</style\n");
    expect(formatted).toContain('>if (a < b && c > d) x("</p>");</script\n');
    expect(formatted).toContain("> <b>kept</b>\n  as is </pre\n");
    expect(formatted).toContain("><p>typed</p></textarea\n");
  });

  it("does not end a tag at a > inside a quoted attribute", () => {
    const html = "<a title=\"1 > 0\" data-x='a>b'>go</a>";

    expect(formatHtml(html)).toBe("<a title=\"1 > 0\" data-x='a>b'\n  >go</a\n>");
  });

  it("copies text that is not markup, and markup that never ends", () => {
    expect(formatHtml("no tags, 2 < 3 here")).toBe("no tags, 2 < 3 here");
    expect(formatHtml('<p>open<a href="x')).toBe('<p\n  >open<a href="x');
    expect(formatHtml("")).toBe("");
  });
});

describe("a saved page", () => {
  it("is in two languages", () => {
    expect(languages).toEqual(["el", "en"]);
  });

  it("is the page of the pack with nothing but line breaks inside tags added, on every page of the pack", () => {
    let pages = 0;
    for (const lang of languages as string[]) {
      for (const key of keysOf(lang) as string[]) {
        if (key.startsWith("/__")) continue;
        const asHeld: string = savedPage(key, lang, { oneLine: true });
        const saved: string = savedPage(key, lang).replace(/\n$/u, "");
        pages += 1;

        // The check below reads every line break as an added one, so the pack must hold none.
        expect(asHeld.includes("\n"), `${lang} ${key} holds a line break`).toBe(false);
        expect(oneLine(saved) === asHeld, `${lang} ${key} does not come back as it was`).toBe(true);
        let outside = 0;
        for (let at = saved.indexOf("\n"); at !== -1; at = saved.indexOf("\n", at + 1)) {
          if (saved.lastIndexOf("<", at) <= saved.lastIndexOf(">", at)) outside += 1;
        }
        expect(outside, `${lang} ${key} has a line break outside a tag`).toBe(0);
      }
    }
    expect(pages).toBeGreaterThan(300);
  });

  it("names the theme's files from the site's root and loads its own sheet last", () => {
    const saved: string = savedPage("/collections/florim-sensiterre", "el");

    expect(saved).toContain('<html lang="el"');
    expect(saved).toContain('href="/wp-content/themes/afoideli/assets/css/site.css"');
    expect(saved).not.toContain("localhost");
    expect(saved.indexOf('href="proposal.css"')).toBeGreaterThan(saved.indexOf("assets/css/menu.css"));
    expect(saved.indexOf('href="proposal.css"')).toBeLessThan(saved.indexOf("</head"));
    expect(savedPage("/collections/florim-sensiterre", "en")).toContain('<html lang="en"');
  });

  it("is refused for a page the pack does not hold and for the pack's own inner pages", () => {
    expect(savedPage("/collections/no-such-collection", "el")).toBeNull();
    expect(savedPage("/__not-found", "el")).toBeNull();
    expect(savedPage("/", "de")).toBeNull();
  });

  it("is found from an address as someone types it", () => {
    expect(keyOf("/collections/florim-sensiterre/")).toBe("/collections/florim-sensiterre");
    expect(keyOf("collections/florim-sensiterre")).toBe("/collections/florim-sensiterre");
    expect(keyOf("/en/collections/florim-sensiterre/")).toBe("/collections/florim-sensiterre");
    expect(keyOf("/en/")).toBe("/");
    expect(keyOf("/")).toBe("/");
  });
});

describe("the stand's server", () => {
  let server: http.Server;
  let origin = "";

  beforeAll(async () => {
    server = http.createServer(handle);
    await new Promise<void>((resolve) => server.listen(0, "localhost", resolve));
    origin = `http://localhost:${(server.address() as AddressInfo).port}`;
  });

  afterAll(async () => {
    await new Promise((resolve) => server.close(resolve));
  });

  const get = (path: string) => fetch(`${origin}${path}`, { redirect: "manual" });

  it("prints a page of the pack in Greek and in English, and Not found for the rest", async () => {
    const greek = await get("/collections/florim-sensiterre/");
    expect(greek.status).toBe(200);
    expect(await greek.text()).toContain("<title>SensiTerre · Αφοί Δελή Ε.Ε.</title>");

    const english = await get("/en/collections/florim-sensiterre/");
    expect(english.status).toBe(200);
    expect(await english.text()).toContain('<html lang="en"');

    expect((await get("/collections/no-such-collection/")).status).toBe(404);
  });

  it("sends an address without its trailing slash to the one with it", async () => {
    const response = await get("/collections/florim-sensiterre");

    expect(response.status).toBe(301);
    expect(response.headers.get("location")).toBe("/collections/florim-sensiterre/");
  });

  it("serves the theme's files at the stand's address and at WordPress's", async () => {
    for (const path of ["/theme/assets/css/site.css", "/wp-content/themes/afoideli/assets/css/site.css"]) {
      const response = await get(path);
      expect(response.status, path).toBe(200);
      expect(response.headers.get("content-type"), path).toBe("text/css; charset=utf-8");
    }
  });

  it("lists the proposals and serves nothing from outside their folder or the theme's", async () => {
    const list = await get("/proposals/");
    expect(list.status).toBe(200);
    expect(await list.text()).toContain("Design proposals");
    expect((await get("/proposals")).status).toBe(301);

    for (const path of ["/proposals/..%2f..%2f..%2fCLAUDE.md", "/proposals/%2e%2e%2f%2e%2e%2fSTATE.md", "/theme/..%2f..%2f..%2f..%2fCLAUDE.md", "/wp-content/themes/afoideli/..%2f..%2f..%2f..%2fpackage.json"]) {
      const response = await get(path);
      expect([403, 404], path).toContain(response.status);
      expect(await response.text(), path).not.toContain("Afoi Deli");
    }
  });
});
