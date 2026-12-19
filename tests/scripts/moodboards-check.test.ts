// scripts/moodboards-check.php (D-140): the Moodboards index derived from a content folder by the plugin's rule, held
// to one entry per collection shown under a brand in each language. On copies of content/, never the records
// themselves: a new collection appears with no list to edit, a collection without a brand record is not shown, a
// collection at production stage is not shown until its file says published, a photo-only collection keeps its entry.
import { spawnSync } from "node:child_process";
import { cpSync, mkdtempSync, readFileSync, readdirSync, rmSync, writeFileSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import { afterAll, describe, expect, it } from "vitest";

const ROOT = join(import.meta.dirname, "..", "..");
const SCRIPT = join(ROOT, "scripts", "moodboards-check.php");
const made: string[] = [];
afterAll(() => made.forEach((dir) => rmSync(dir, { recursive: true, force: true })));

type Lang = { measures: string[]; renamed: string[]; entries: number; missing: string[]; duplicates: string[]; extra: string[]; photo_only: string[]; missing_photo: string[]; unmapped: string[] };
function run(dir: string, ...args: string[]): { status: number; report: { languages: Record<"el" | "en", Lang> } } {
  const out = spawnSync("php", [SCRIPT, `--dir=${dir}`, "--json", ...args], { encoding: "utf8" });
  return { status: out.status ?? 1, report: JSON.parse(out.stdout) };
}
function copy(): string {
  const root = mkdtempSync(join(tmpdir(), "moodboards-"));
  made.push(root);
  cpSync(join(ROOT, "content"), join(root, "content"), { recursive: true });
  return join(root, "content");
}
const read = (dir: string, file: string) => JSON.parse(readFileSync(join(dir, file), "utf8"));
const write = (dir: string, file: string, data: unknown) => writeFileSync(join(dir, file), `${JSON.stringify(data, null, 2)}\n`);
const collections = readdirSync(join(ROOT, "content", "collections")).filter((file) => file.endsWith(".json")).length;

describe("the Moodboards check", () => {
  it("gives every collection of content/ one entry in each language, at the review stage", () => {
    const { status, report } = run(join(ROOT, "content"));
    expect(status).toBe(0);
    for (const lang of ["el", "en"] as const) {
      expect(report.languages[lang].entries).toBe(collections);
      expect(report.languages[lang].missing).toEqual([]);
      expect(report.languages[lang].duplicates).toEqual([]);
      // The owner's rule: no size and no article code in any word a visitor reads, in either language.
      expect(report.languages[lang].measures).toEqual([]);
    }
  });

  it("fails on a size or a code a visitor would read", () => {
    const dir = copy();
    const base = read(dir, "collections/florim-earthtech.json");
    write(dir, "collections/florim-earthtech.json", { ...base, name: "Earthtech 60x120" });
    const { status, report } = run(dir);
    expect(status).toBe(1);
    expect(report.languages.en.measures.some((line) => line.startsWith("florim-earthtech"))).toBe(true);
  });

  it("adds a brand-new collection by itself, and a renamed one keeps its id", () => {
    const dir = copy();
    const base = read(dir, "collections/florim-earthtech.json");
    write(dir, "collections/florim-earthtech-test.json", { ...base, id: "florim-earthtech-test", slug: "florim-earthtech-test", name: "Earthtech Test" });
    write(dir, "collections/florim-earthtech.json", { ...base, name: "Earthtech Renamed" });
    const { status, report } = run(dir);
    expect(status).toBe(0);
    expect(report.languages.el.entries).toBe(collections + 1);
    expect(report.languages.en.missing).toEqual([]);
  });

  it("keeps a collection without finish pictures or photograph, and reports it", () => {
    const dir = copy();
    const base = read(dir, "collections/florim-earthtech.json");
    const card = { ...base.media.card, src: null, width: null, height: null, rights: "none" };
    delete card.rightsSource;
    write(dir, "collections/zz-bare.json", { ...base, id: "zz-bare", slug: "zz-bare", colours: [], media: { card } });
    const { status, report } = run(dir);
    expect(status).toBe(0);
    expect(report.languages.en.photo_only).toContain("zz-bare");
    expect(report.languages.en.missing_photo).toContain("zz-bare");
  });

  it("shows nothing at production while every record is in review, and a published collection once its file says so", () => {
    const dir = copy();
    expect(run(dir, "--stage=production").report.languages.el.entries).toBe(0);
    const base = read(dir, "collections/florim-earthtech.json");
    write(dir, "collections/florim-earthtech.json", { ...base, status: "published" });
    const { status, report } = run(dir, "--stage=production");
    expect(status).toBe(0);
    expect(report.languages.el.entries).toBe(1);
  });

  it("does not show a collection whose brand has no record", () => {
    const dir = copy();
    const base = read(dir, "collections/florim-earthtech.json");
    write(dir, "collections/zz-orphan.json", { ...base, id: "zz-orphan", slug: "zz-orphan", brand: "no-such-brand" });
    const { status, report } = run(dir);
    expect(status).toBe(0);
    expect(report.languages.el.entries).toBe(collections);
  });
});
