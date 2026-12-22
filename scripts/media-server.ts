// npm run media:server: the site's pictures on its own server (D-218). Says what the server's folder media/ lacks of the
// picture list and its smaller widths, and sends it, over ssh. scripts/lib/media/server.ts holds the rules.
//
//   npm run media:server -- --to=afoideli:/home/site/public_html/media             a dry run: what the server lacks
//   npm run media:server -- --to=… --apply                                         sends it
//   --from-store[=https://<store id>.public.blob.vercel-storage.com]   fetches from the old picture store what this
//                         computer does not have (for the first move, and for the deploy job)
//
// --to may be left out where the variable AFOIDELI_MEDIA_SERVER holds it. The host is a name of ~/.ssh/config or
// user@host; the key is ssh's own business and is never read here. Needs ssh and tar, which Windows 10 and later have.
// The exit code is 0 when the server holds everything, 2 when a picture there differs from the list, and 1 on any
// failure, or when a dry run finds something this computer and the store could not send.
import { spawn } from "node:child_process";
import { createHash, randomBytes } from "node:crypto";
import { existsSync, mkdtempSync, readFileSync, rmSync, writeFileSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import { pathToFileURL } from "node:url";
import { MEDIA_MANIFEST_PATH, readMediaManifest } from "../lib/content/sources/media-manifest.ts";
import { mediaBaseProblem } from "../lib/media-base.ts";
import { batches, parseListing, parsePlace, planServer, REMOTE, serverFiles, type ServerFile, type ServerPlace } from "./lib/media/server.ts";
import { eachLimited } from "./lib/media/upload.ts";
import { readWidthsRule, WIDTHS_FOLDER } from "./lib/media/widths.ts";
import { fetchPublic, NODE_DISK } from "./media-pull.ts";

export const ROOT = join(import.meta.dirname, "..");
const USAGE = "usage: npm run media:server -- --to=host:/path/of/wordpress/media [--apply] [--from-store[=https://<store>]]";

export interface ServerArgs {
  readonly place: ServerPlace;
  readonly apply: boolean;
  /** The old picture store to fetch from; null when only this computer's files are sent. */
  readonly store: string | null;
}

export function parseServerArgs(argv: readonly string[], env: Readonly<Record<string, string | undefined>>, defaultStore: () => string): ServerArgs {
  let to = env.AFOIDELI_MEDIA_SERVER ?? "";
  let apply = false;
  let store: string | null = null;
  for (const arg of argv) {
    if (arg === "--apply") apply = true;
    else if (arg.startsWith("--to=")) to = arg.slice("--to=".length);
    else if (arg === "--from-store") store = defaultStore();
    else if (arg.startsWith("--from-store=")) store = arg.slice("--from-store=".length);
    else throw new Error(`unknown argument ${arg}`);
  }
  if (to === "") throw new Error("name the server with --to, or in the variable AFOIDELI_MEDIA_SERVER");
  const problem = store === null ? null : mediaBaseProblem(store);
  if (problem !== null) throw new Error(`--from-store ${problem}`);
  return { place: parsePlace(to), apply, store };
}

/** Runs a program to its end; its output, or an Error with what it said. */
function run(program: string, args: readonly string[], input: string | null = null): Promise<string> {
  return new Promise((done, fail) => {
    const child = spawn(program, args, { stdio: [input === null ? "ignore" : "pipe", "pipe", "pipe"] });
    let out = "";
    let err = "";
    child.stdout?.on("data", (part: Buffer) => (out += part.toString()));
    child.stderr?.on("data", (part: Buffer) => (err += part.toString()));
    child.stdin?.on("error", () => undefined);
    child.on("error", (error) => fail(new Error(`${program} could not be started: ${error.message}`)));
    child.on("close", (code) => (code === 0 ? done(out) : fail(new Error(`${program} ended with ${code}: ${err.trim().slice(-600)}`))));
    child.stdin?.end(input);
  });
}

/** Packs files of a folder with tar and unpacks them on the server, through one ssh. */
function send(place: ServerPlace, folder: string, listFile: string, id: string): Promise<void> {
  return new Promise((done, fail) => {
    const tar = spawn("tar", ["-cf", "-", "-C", folder, "-T", listFile], { stdio: ["ignore", "pipe", "pipe"] });
    const ssh = spawn("ssh", [place.host, REMOTE.unpack(place.folder, id)], { stdio: ["pipe", "ignore", "pipe"] });
    let said = "";
    let left = 2;
    let bad = false;
    const ended = (name: string) => (code: number | null) => {
      if (code !== 0) {
        bad = true;
        said += ` ${name} ended with ${code}.`;
      }
      left -= 1;
      if (left === 0) (bad ? fail(new Error(said.trim().slice(-600))) : done());
    };
    for (const child of [tar, ssh]) child.stderr.on("data", (part: Buffer) => (said += part.toString()));
    ssh.stdin.on("error", () => undefined);
    tar.on("error", (error) => fail(new Error(`tar could not be started: ${error.message}`)));
    ssh.on("error", (error) => fail(new Error(`ssh could not be started: ${error.message}`)));
    tar.on("close", ended("tar"));
    ssh.on("close", ended("ssh"));
    tar.stdout.pipe(ssh.stdin);
  });
}

const sha256 = (bytes: Uint8Array): string => createHash("sha256").update(bytes).digest("hex");
const count = (n: number): string => n.toLocaleString("en-US");

export async function main(argv: readonly string[] = process.argv.slice(2), env: Readonly<Record<string, string | undefined>> = process.env, root = ROOT): Promise<number> {
  const work: string[] = [];
  try {
    const args = parseServerArgs(argv, env, () => {
      const base = (JSON.parse(readFileSync(join(root, "web/wp-content/themes/afoideli/data/manifest.json"), "utf8")) as { mediaBase?: string }).mediaBase ?? "";
      if (base === "") throw new Error("the theme names no picture store any more: write --from-store=https://…");
      return base;
    });
    const files = serverFiles(readWidthsRule(root), await readMediaManifest(join(root, MEDIA_MANIFEST_PATH)));
    const plan = planServer(files, parseListing(await run("ssh", [args.place.host, REMOTE.list(args.place.folder)])));
    console.log(`media:server${args.apply ? "" : ", a dry run: nothing is sent"}, ${args.place.host}:${args.place.folder}`);
    console.log(`  the site needs ${count(files.length)} files (each picture of the list and its smaller widths); the server holds ${count(plan.held)}, lacks ${count(plan.missing.length)}`);
    for (const path of plan.differs.slice(0, 20)) console.log(`  differs from the list, left as it is: ${path} (a changed picture needs a new name)`);
    if (plan.differs.length > 20) console.log(`  … and ${count(plan.differs.length - 20)} more that differ`);

    // A width lies on this disk in a folder of its own, a picture in public/media (scripts/lib/media/widths.ts).
    const local = (file: ServerFile): string => join(root, "public", file.entry === null ? WIDTHS_FOLDER : "media", ...file.path.split("/"));
    const here = plan.missing.filter((file) => existsSync(local(file)));
    const away = plan.missing.length - here.length;
    if (plan.missing.length > 0) console.log(`  of those, on this computer: ${count(here.length)}${away > 0 ? `; ${args.store === null ? "nowhere to be sent from" : "to fetch from the picture store"}: ${count(away)}` : ""}`);
    if (args.store === null && away > 0) {
      for (const file of plan.missing.filter((each) => !existsSync(local(each))).slice(0, 20)) console.log(`    ${file.path}`);
      console.log("  Run npm run media:widths for missing widths, or add --from-store while the old picture store holds them.");
    }
    if (!args.apply) return (args.store === null && away > 0) ? 1 : plan.differs.length > 0 ? 2 : 0;

    const sendable = args.store === null ? here : plan.missing;
    let sent = 0;
    for (const batch of batches(sendable, 400)) {
      const folder = mkdtempSync(join(tmpdir(), "afd-media-"));
      work.push(folder);
      const failed: string[] = [];
      const sums: string[] = [];
      await eachLimited(batch, 8, async (file) => {
        try {
          const bytes = existsSync(local(file)) ? new Uint8Array(readFileSync(local(file))) : await fromStore(`${args.store}/media/${file.path}`);
          if (file.entry !== null && (bytes.length !== file.entry.bytes || sha256(bytes) !== file.entry.sha256)) throw new Error("its bytes are not the list's");
          if (bytes.length === 0) throw new Error("it is empty");
          await NODE_DISK.write(join(folder, "files", ...file.path.split("/")), bytes);
          sums.push(`${sha256(bytes)}  ${file.path}`);
        } catch (error) {
          failed.push(`${file.path}: ${error instanceof Error ? error.message : String(error)}`);
        }
      }, () => false);
      if (failed.length > 0) throw new Error(`${count(failed.length)} file(s) of this batch cannot be sent, so it was not:\n    ${failed.slice(0, 20).join("\n    ")}`);
      const id = randomBytes(6).toString("hex");
      writeFileSync(join(folder, "list.txt"), `${batch.map((file) => file.path).join("\n")}\n`);
      try {
        await send(args.place, join(folder, "files"), join(folder, "list.txt"), id);
        await run("ssh", [args.place.host, REMOTE.place(args.place.folder, id)], `${sums.join("\n")}\n`);
      } catch (error) {
        await run("ssh", [args.place.host, REMOTE.discard(args.place.folder, id)]).catch(() => undefined);
        throw error;
      }
      sent += batch.length;
      console.log(`  ${count(sent)} of ${count(sendable.length)} sent and checked`);
      rmSync(work.pop() as string, { recursive: true, force: true });
    }

    const after = planServer(files, parseListing(await run("ssh", [args.place.host, REMOTE.list(args.place.folder)])));
    console.log(after.missing.length === 0 ? `  The server holds all ${count(files.length - after.differs.length)} files.` : `  The server still lacks ${count(after.missing.length)} files.`);
    return after.missing.length > 0 ? 1 : after.differs.length > 0 ? 2 : 0;
  } catch (error) {
    const message = error instanceof Error ? error.message : String(error);
    console.error(`media:server: ${message}${/^(?:unknown argument|name the server|the server must|--from-store)/u.test(message) ? `\n${USAGE}` : "\n  What was sent and checked stays; run this again to go on from there."}`);
    return 1;
  } finally {
    for (const folder of work) rmSync(folder, { recursive: true, force: true });
  }
}

/** A file of the public store, tried three times. */
async function fromStore(url: string): Promise<Uint8Array> {
  for (let attempt = 1; ; attempt += 1) {
    const answer = await fetchPublic(url).catch((error: Error) => ({ status: 0, bytes: null, error: error.message }));
    if (answer.status === 200 && answer.bytes !== null) return answer.bytes;
    if (attempt === 3 || (answer.status >= 400 && answer.status < 500 && answer.status !== 429)) throw new Error(`the picture store ${answer.status === 0 ? "gave no answer" : `answered ${answer.status}`}`);
    await new Promise((done) => setTimeout(done, 1000 * attempt));
  }
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  process.exitCode = await main();
}
