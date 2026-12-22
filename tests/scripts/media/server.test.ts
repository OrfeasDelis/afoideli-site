// npm run media:server (scripts/media-server.ts, scripts/lib/media/server.ts, D-218): what the server's folder must hold,
// what it lacks, and that no address or name can become a command there. The commands themselves are run here in sh, on
// folders of this computer in place of the server's.
import { execFileSync } from "node:child_process";
import { createHash } from "node:crypto";
import { existsSync, mkdirSync, mkdtempSync, readdirSync, readFileSync, rmSync, writeFileSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import { afterEach, describe, expect, it } from "vitest";
import { batches, parseListing, parsePlace, planServer, REMOTE, serverFiles } from "../../../scripts/lib/media/server.ts";
import { readWidthsRule } from "../../../scripts/lib/media/widths.ts";
import { parseServerArgs } from "../../../scripts/media-server.ts";
import { manifestEntry } from "../../content/fixtures";
import { png } from "../../content/image-bytes";

const RULE = readWidthsRule(process.cwd());
const STORE = "https://abc123.public.blob.vercel-storage.com";
const made: string[] = [];
afterEach(() => {
  while (made.length) rmSync(made.pop() as string, { recursive: true, force: true });
});

/** A WordPress folder of this computer, and its media/. */
function site(): string {
  const root = mkdtempSync(join(tmpdir(), "afd-server-"));
  made.push(root);
  writeFileSync(join(root, "wp-load.php"), "");
  return join(root, "media");
}
const sh = (command: string, input: string | Buffer = ""): string => execFileSync("sh", ["-c", command], { input, encoding: "utf8", stdio: ["pipe", "pipe", "pipe"] });
const sum = (text: string): string => createHash("sha256").update(text).digest("hex");

describe("the server's address", () => {
  it("is a host and the full path of a folder named media", () => {
    expect(parsePlace("afoideli:/home/site/public_html/media")).toEqual({ host: "afoideli", folder: "/home/site/public_html/media" });
    expect(parsePlace("me@example.gr:/var/www/media").host).toBe("me@example.gr");
  });
  it.each(["afoideli:/home/site", "afoideli:media", "/home/site/media", "a:/x/../media", "-oProxyCommand=x:/x/media", "a:/x y/media", "a:/$(id)/media", "a:/x';id;'/media"])("refuses %s", (value) => {
    expect(() => parsePlace(value)).toThrow(/must be written/u);
  });
  it("comes from --to, else from the variable, and the store from --from-store", () => {
    expect(parseServerArgs([], { AFOIDELI_MEDIA_SERVER: "a:/x/media" }, () => STORE)).toEqual({ place: { host: "a", folder: "/x/media" }, apply: false, store: null });
    expect(parseServerArgs(["--to=b:/y/media", "--apply", "--from-store"], { AFOIDELI_MEDIA_SERVER: "a:/x/media" }, () => STORE)).toEqual({ place: { host: "b", folder: "/y/media" }, apply: true, store: STORE });
    expect(() => parseServerArgs([], {}, () => STORE)).toThrow(/name the server/u);
    expect(() => parseServerArgs(["--delete"], { AFOIDELI_MEDIA_SERVER: "a:/x/media" }, () => STORE)).toThrow(/unknown argument/u);
  });
});

describe("what the server lacks", () => {
  const entry = { ...manifestEntry("/media/a/b.png", png(1000, 500)), width: 1000, height: 500 };
  it("is every picture and every width it does not hold; an empty file counts as missing, another size is named", () => {
    const files = serverFiles(RULE, { files: [entry] });
    expect(files.map((file) => file.path)).toEqual(["a/b.png", "a/b.w320.png", "a/b.w640.png"]);
    const held = parseListing(`${entry.bytes + 1} a/b.png\n0 a/b.w320.png\n7 a/b.w640.png\nnoise\n`);
    const plan = planServer(files, held);
    expect([plan.held, plan.missing.map((file) => file.path), plan.differs]).toEqual([1, ["a/b.w320.png"], ["a/b.png"]]);
  });
  it.each(["/media/../x.png", "/media/a b.png", "/media/-x.png", "/media/a/$(id).png", "/other/x.png"])("refuses a list that names %s", (path) => {
    expect(() => serverFiles(RULE, { files: [{ ...entry, path }] })).toThrow(/cannot be sent/u);
  });
  it("goes in batches", () => expect(batches([1, 2, 3, 4, 5], 2)).toEqual([[1, 2], [3, 4], [5]]));
});

describe("the commands on the server", () => {
  it("list nothing where media/ is not there yet, and refuse a folder that is not WordPress's", () => {
    const folder = site();
    expect(sh(REMOTE.list(folder))).toBe("");
    expect(() => sh(REMOTE.list("/tmp/no-such-site/media"))).toThrow(/no wp-load\.php/u);
  });
  it("put a checked batch in place, keep a file that is there, replace an empty one, and leave no folder behind", () => {
    const folder = site();
    const from = mkdtempSync(join(tmpdir(), "afd-from-"));
    made.push(from);
    mkdirSync(join(from, "a"));
    mkdirSync(join(folder, "a"), { recursive: true });
    for (const name of ["new", "kept", "empty"]) writeFileSync(join(from, "a", name), name);
    writeFileSync(join(folder, "a", "kept"), "older");
    writeFileSync(join(folder, "a", "empty"), "");
    sh(REMOTE.unpack(folder, "01"), execFileSync("tar", ["-cf", "-", "-C", from, "a"]));
    sh(REMOTE.place(folder, "01"), ["new", "kept", "empty"].map((name) => `${sum(name)}  a/${name}\n`).join(""));
    expect(["new", "kept", "empty"].map((name) => readFileSync(join(folder, "a", name), "utf8"))).toEqual(["new", "older", "empty"]);
    expect(readdirSync(folder)).toEqual(["a"]);
    expect([...parseListing(sh(REMOTE.list(folder)))].sort()).toEqual([["a/empty", 5], ["a/kept", 5], ["a/new", 3]]);
  });
  it("place nothing of a batch with a damaged file", () => {
    const folder = site();
    mkdirSync(join(folder, ".incoming-02", "a"), { recursive: true });
    writeFileSync(join(folder, ".incoming-02", "a", "x"), "damaged");
    expect(() => sh(REMOTE.place(folder, "02"), `${sum("whole")}  a/x\n`)).toThrow();
    expect(existsSync(join(folder, "a", "x"))).toBe(false);
    sh(REMOTE.discard(folder, "02"));
    expect(readdirSync(folder)).toEqual([]);
  });
});
