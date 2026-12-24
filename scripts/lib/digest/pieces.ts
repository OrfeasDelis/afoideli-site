// A tile collection's special pieces (D-221): a skirting board, a step, an L-shaped piece. The maker prints them among
// its decor rows; the record of the collection holds them, and no product record does (D-125, tile-trims.ts). Each
// family the sidecar names is one piece: its name, the maker's line drawing its rows are printed with, and every row
// as one article, its code, colour, surface, size and thickness as printed. A withheld code is left out. Refused: a
// family no row prints, a row without a code, a size, a surface or one colour of the collection, a drawing the family's
// rows are not printed with.
import type { z } from "zod";
import type { CollectionSchema } from "../../../lib/content/schemas/records.ts";
import { collectedImage, listed, picturePath, type Context } from "./context.ts";
import { fitInside } from "./measure.ts";
import { imageRights, MAX_SIDE, pictureJob, storedPicture, type PictureJob } from "./media.ts";
import { printedThickness } from "./range.ts";
import { refuse } from "./schemas.ts";
import { nbsp, printsWords } from "./text.ts";

type SiteCollection = z.output<typeof CollectionSchema>;
type Piece = NonNullable<SiteCollection["pieces"]>[number];

const english = (name: SiteCollection["colours"][number]["name"]): string => (typeof name === "string" ? name : name.en);

/** The record's pieces, in the sidecar's order, from the collected rows before any special piece is left out. */
export function mapPieces(ctx: Context, colours: readonly SiteCollection["colours"][number][]): { readonly pieces: readonly Piece[] | undefined; readonly jobs: readonly PictureJob[] } {
  const spec = ctx.site.pieces;
  if (spec === undefined) return { pieces: undefined, jobs: [] };
  const withheld = new Set(ctx.site.withheld.map((entry) => entry.code));
  const rows = ctx.collected.collection.decors.map((decor, index) => ({ decor, index, family: (decor as Readonly<Record<string, unknown>>)[spec.by] }));
  const pieces = spec.families.map((entry, at): Piece => {
    const field = `pieces.families[${at}]`;
    if (spec.families.findIndex((other) => other.id === entry.id || other.family === entry.family) < at) refuse(ctx.files.site, field, `"${entry.family}" or its id is named twice`);
    const members = rows.filter((row) => row.family === entry.family && !(row.decor.code != null && withheld.has(row.decor.code)));
    if (members.length === 0) refuse(ctx.files.site, `${field}.family`, `no decor row the record may show prints ${spec.by} "${entry.family}"`);
    const { file, alt, stored } = entry.drawing;
    const image = collectedImage(ctx, file, `${field}.drawing.file`);
    const articles = members.map(({ decor, index }) => {
      const where = `collection.decors[${index}]`;
      const { code, size, surface } = decor;
      if (code == null || !size || !surface) return refuse(ctx.files.collected, where, "a special piece's row prints its code, its size and its surface");
      if (decor.image !== file) refuse(ctx.files.site, `${field}.drawing.file`, `${where} (${code}) is printed with ${decor.image ?? "no picture"}, not ${file}`);
      const named = colours.filter((colour) => printsWords(decor.name, english(colour.name)));
      const longest = named.filter((colour) => !named.some((other) => other !== colour && english(other.name).includes(english(colour.name))));
      const [colour] = longest;
      if (colour === undefined || longest.length > 1) return refuse(ctx.files.collected, `${where}.name`, `"${decor.name}" names ${longest.length === 0 ? "no colour" : `several colours (${listed(longest.map((option) => option.id))})`} of the collection`);
      return { code, colour: colour.id, surface, size: nbsp(size), thickness: decor.thickness == null ? null : printedThickness(ctx, `${where}.thickness`, decor.thickness) };
    });
    if (stored === undefined && (image.width == null || image.height == null)) refuse(ctx.files.collected, "collection.images", `${file} has no pixel size`);
    const picture = stored === undefined ? { src: picturePath(ctx, file), ...fitInside(image.width ?? 0, image.height ?? 0, MAX_SIDE) } : storedPicture(stored);
    return { id: entry.id, name: entry.name, drawing: { ...picture, alt, ...imageRights(ctx, image) }, articles };
  });
  return { pieces, jobs: spec.families.filter((entry) => entry.drawing.stored === undefined).map((entry) => pictureJob(ctx, entry.drawing.file)) };
}
