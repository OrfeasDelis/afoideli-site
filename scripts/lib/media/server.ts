// The pictures on the site's own server (npm run media:server, scripts/media-server.ts, D-220): what the server's folder
// media/ must hold, what it lacks, and how the missing files are sent. Git holds the list, never a picture; the pictures
// go from the computer that made them (or, once, from the old picture store) straight to the server.
//
//   - The folder must hold every picture of the list (generated/media-manifest.json) and every smaller width of it
//     (inc/pictures.json, D-121), the widths beside their pictures.
//   - A picture on the server with another size than the list's is named and never replaced: a changed picture gets a
//     new name. Nothing on the server is deleted but this run's own folder of files on their way in.
//   - Files are sent in batches. A batch is unpacked into a hidden folder of its own, every file is checked there by its
//     SHA-256, and only then moved to its place, so that a page never shows half a picture and a run that is stopped is
//     taken up by the next.
import type { ManifestEntry, MediaManifest } from "../../../lib/content/sources/media-manifest.ts";
import { widthFiles, type WidthsRule } from "./widths.ts";

/** A file the server must hold, by its path under media/. */
export interface ServerFile {
  readonly path: string;
  /** The list's entry for a picture; null for a width, which the list does not name. */
  readonly entry: ManifestEntry | null;
}

/** Where the server is: what ssh is called with (a name of ~/.ssh/config or user@host) and the folder media/ there. */
export interface ServerPlace {
  readonly host: string;
  readonly folder: string;
}

const PLACE = /^((?:[A-Za-z0-9_][A-Za-z0-9._-]*@)?[A-Za-z0-9][A-Za-z0-9._-]*):(\/(?:[A-Za-z0-9._-]+\/)+media)$/u;
const FILE = /^(?:[A-Za-z0-9_][A-Za-z0-9._-]*\/)*[A-Za-z0-9_][A-Za-z0-9._-]*$/u;

/** `host:/folder/of/wordpress/media`, read; an Error that says what is wrong otherwise. */
export function parsePlace(value: string): ServerPlace {
  const match = PLACE.exec(value.trim());
  if (match === null || value.includes("/../") || value.includes("/./")) {
    throw new Error("the server must be written host:/full/path/of/wordpress/media (a name of ~/.ssh/config or user@host, and the folder media beside wp-load.php)");
  }
  return { host: match[1] as string, folder: match[2] as string };
}

/** Everything the server must hold: each picture of the list, then its widths. */
export function serverFiles(rule: WidthsRule, manifest: MediaManifest): ServerFile[] {
  return manifest.files.flatMap((entry) => [{ path: under(entry.path), entry }, ...widthFiles(rule, entry).map((file) => ({ path: under(file.path), entry: null }))]);
}

/** A path of the list as a path under media/; one with a name a server or a shell could misread is refused. */
function under(path: string): string {
  const name = path.slice("/media/".length);
  if (!path.startsWith("/media/") || !FILE.test(name)) throw new Error(`the list names a file that cannot be sent: ${path}`);
  return name;
}

/** The server's answer to `find`, one "<bytes> <path>" a line, as bytes by path. */
export function parseListing(text: string): Map<string, number> {
  const held = new Map<string, number>();
  for (const line of text.split("\n")) {
    const match = /^(\d+) (.+)$/u.exec(line);
    if (match) held.set(match[2] as string, Number(match[1]));
  }
  return held;
}

export interface ServerPlan {
  readonly held: number;
  readonly missing: readonly ServerFile[];
  /** Pictures the server holds with another size than the list's: named, never replaced. */
  readonly differs: readonly string[];
}

export function planServer(files: readonly ServerFile[], held: ReadonlyMap<string, number>): ServerPlan {
  const missing: ServerFile[] = [];
  const differs: string[] = [];
  let present = 0;
  for (const file of files) {
    const bytes = held.get(file.path);
    if (bytes === undefined || bytes === 0) missing.push(file);
    else if (file.entry !== null && bytes !== file.entry.bytes) differs.push(file.path);
    else present += 1;
  }
  return { held: present, missing, differs };
}

/** Lists of files small enough to send one after another. */
export function batches<T>(items: readonly T[], size: number): T[][] {
  const out: T[][] = [];
  for (let i = 0; i < items.length; i += size) out.push(items.slice(i, i + size));
  return out;
}

/** The commands run on the server, in the server's sh. `folder` and `id` hold no character a shell reads (parsePlace). */
export const REMOTE = {
  /** The folder's files and sizes. The WordPress folder must exist; media/ itself may not, yet. */
  list: (folder: string): string =>
    `test -f '${folder.slice(0, -"/media".length)}/wp-load.php' || { echo 'no wp-load.php beside media/: is this the WordPress folder?' >&2; exit 3; }; ` +
    `test -d '${folder}' || exit 0; cd '${folder}' && find . -name '.incoming-*' -prune -o -type f -printf '%s %P\\n'`,
  /** Unpacks a batch, from its standard input, into its own hidden folder. */
  unpack: (folder: string, id: string): string => `set -e; umask 022; mkdir -p '${folder}/.incoming-${id}'; cd '${folder}/.incoming-${id}'; tar -xf - --no-same-owner --no-same-permissions`,
  /** Checks the batch against the SHA-256 lines of its standard input, then moves each file to its place; one that is there stays, unless it is empty. */
  place: (folder: string, id: string): string =>
    `set -e; umask 022; cd '${folder}/.incoming-${id}'; sha256sum -c --quiet -; ` +
    `find . -type f | while IFS= read -r f; do mkdir -p "../\${f%/*}"; chmod 644 "$f"; test -s "../$f" || mv -f "$f" "../$f"; done; cd ..; rm -rf '.incoming-${id}'`,
  /** Removes a batch that failed. */
  discard: (folder: string, id: string): string => `rm -rf '${folder}/.incoming-${id}'`,
} as const;
