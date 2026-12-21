// A parquet collection's grades of wood and its colours' room photographs (D-191), from the collected file as printed and
// the sidecar's choices. The grades are the sheet's own, named as collected.json's collection.grades names them, each
// with the mark printed beside it; a grade's photograph and a colour's room photograph are shown only where the sidecar
// names a collected file, and a colour's only where collected.json gives that file as the colour's own roomPhoto.
import type { z } from "zod";
import type { CollectionSchema } from "../../../lib/content/schemas/records.ts";
import { listed, type Context } from "./context.ts";
import { imageRef, pictureJob, type PictureJob } from "./media.ts";
import { refuse, type PictureChoice } from "./schemas.ts";

type SiteCollection = z.output<typeof CollectionSchema>;
type Grade = NonNullable<SiteCollection["grades"]>[number];
type Colour = SiteCollection["colours"][number];

/** A sidecar picture with the defaults of a slot's: no caption, no fixes. */
const choice = (file: string, alt: { readonly el: string; readonly en: string }, position?: string): PictureChoice =>
  ({ file, alt: { el: alt.el, en: alt.en }, fixes: [], caption: "none", ...(position === undefined ? {} : { position }) }) as PictureChoice;

/** The record's grades, in the sidecar's order, each a grade collected.json prints; undefined without the sidecar's grades. */
export function mapGrades(ctx: Context): { readonly grades: readonly Grade[] | undefined; readonly jobs: readonly PictureJob[] } {
  const chosen = ctx.site.grades;
  if (chosen === undefined) return { grades: undefined, jobs: [] };
  const printed = ctx.collected.collection.grades?.grades ?? [];
  const names = printed.map((grade) => grade.name);
  const grades = chosen.map((grade, index) => {
    const field = `grades[${index}]`;
    const found = printed.find((entry) => entry.name === grade.name);
    if (found === undefined) refuse(ctx.files.site, `${field}.name`, `"${grade.name}" is not a grade collected.json prints (${listed(names)})`);
    if (chosen.findIndex((other) => other.id === grade.id || other.column === grade.column) < index) refuse(ctx.files.site, field, `"${grade.id}" or its column is named twice`);
    const symbol = typeof found.symbol === "string" && found.symbol.trim() !== "" ? { symbol: found.symbol } : {};
    const image = grade.image === undefined ? {} : { image: imageRef(ctx, choice(grade.image.file, grade.image.alt), `${field}.image`) };
    return { id: grade.id, name: grade.name, ...symbol, ...image };
  });
  const jobs = chosen.flatMap((grade) => (grade.image === undefined ? [] : [pictureJob(ctx, grade.image.file)]));
  return { grades, jobs };
}

/** The colours with the room photograph the sidecar gives each, where collected.json ties that file to that colour. */
export function withSettings(ctx: Context, colours: readonly Colour[]): { readonly colours: readonly Colour[]; readonly jobs: readonly PictureJob[] } {
  const settings = ctx.site.settings;
  if (settings.length === 0) return { colours, jobs: [] };
  const printed = ctx.collected.collection.colours as readonly (typeof ctx.collected.collection.colours[number] & { readonly roomPhoto?: string | null })[];
  const byName = new Map<string, Colour["setting"]>();
  settings.forEach((entry, index) => {
    const field = `settings[${index}]`;
    const colour = printed.find((option) => option.name === entry.option);
    if (colour === undefined) refuse(ctx.files.site, `${field}.option`, `"${entry.option}" is not a colour of collected.json (${listed(printed.map((option) => option.name))})`);
    if (colour.roomPhoto !== entry.file) refuse(ctx.files.site, `${field}.file`, `collected.json gives "${entry.option}" the room photograph ${colour.roomPhoto ?? "none"}, not ${entry.file}`);
    if (byName.has(entry.option)) refuse(ctx.files.site, `${field}.option`, `"${entry.option}" is given a room photograph twice`);
    byName.set(entry.option, imageRef(ctx, choice(entry.file, entry.alt, entry.position), field));
  });
  const named = (colour: Colour): string => (typeof colour.name === "string" ? colour.name : colour.name.en);
  return {
    colours: colours.map((colour) => {
      const setting = byName.get(named(colour));
      return setting === undefined ? colour : { ...colour, setting };
    }),
    jobs: settings.map((entry) => pictureJob(ctx, entry.file)),
  };
}
