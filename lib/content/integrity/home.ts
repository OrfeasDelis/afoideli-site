// The home page's rule (D-120). content/site/navigation.json's `home` names the opener's worlds, the owner's brands, the
// spaces and the picture of a category that holds nothing. Every category it names must be one of the taxonomy; a world,
// a space and a brand are named once. Its pictures are the theme's own files, outside public/media and so outside the
// picture list this pass reads: tests/content/home-navigation.test.ts holds them to public/ (which the theme's
// assets/img/ equals, D-117) and their sizes. A world's description and a space's name are interface words, held by
// the theme's messages, not here.
import { problem } from "../problems.ts";
import type { Problem } from "../problems.ts";
import type { ContentSet } from "../source.ts";

export function checkHome(content: ContentSet): Problem[] {
  const home = content.navigation.data.home;
  if (home === undefined) return [];
  const file = content.navigation.file;
  const categories = new Set((content.categories?.data ?? []).map((category) => category.id));
  const problems: Problem[] = [];
  const at = (path: readonly (string | number)[], message: string): void => {
    problems.push(problem(file, ["home", ...path], "home", message));
  };
  const category = (path: readonly (string | number)[], id: string): void => {
    if (!categories.has(id)) at(path, `names the category «${id}», which content/taxonomy/categories.json does not hold`);
  };
  const once = (path: readonly (string | number)[], ids: readonly string[]): void => {
    ids.forEach((id, index) => {
      if (ids.indexOf(id) !== index) at([...path, index], `names «${id}» twice`);
    });
  };
  home.worlds.forEach((world, index) => {
    category(["worlds", index, "category"], world.category);
  });
  once(["worlds"], home.worlds.map((world) => world.category));
  once(["brands"], home.brands);
  home.spaces.forEach((space, index) => space.categories.forEach((id, at2) => category(["spaces", index, "categories", at2], id)));
  once(["spaces"], home.spaces.map((space) => space.space));
  // A store picture (D-136) takes its description, size and rights from the record that holds it: one a record holds
  // with its rights not cleared is refused. One no record of this set holds is passed over, as the frame's pictures are
  // (the site's files are also read beside other records, the placeholder seed): the import then shows the category's
  // own picture, and tests/content/home-navigation.test.ts holds the repository's own picks to its records.
  const rights = new Map<string, unknown>();
  const walk = (value: unknown): void => {
    if (Array.isArray(value)) value.forEach(walk);
    else if (value !== null && typeof value === "object") {
      const item = value as Record<string, unknown>;
      if (typeof item.src === "string" && "rights" in item && rights.get(item.src) !== "cleared") rights.set(item.src, item.rights);
      Object.values(item).forEach(walk);
    }
  };
  for (const { data } of [...content.entities.collection, ...content.entities.product]) walk(data);
  const store = (path: readonly (string | number)[], src: string | undefined): void => {
    if (src !== undefined && src.startsWith("/media/") && rights.has(src) && rights.get(src) !== "cleared") at(path, `names «${src}», whose rights are not cleared`);
  };
  home.worlds.forEach((world, index) => store(["worlds", index, "picture"], world.picture));
  for (const [id, src] of Object.entries(home.families ?? {})) {
    category(["families", id], id);
    store(["families", id], src);
  }
  for (const [id, image] of Object.entries(home.pictures)) {
    category(["pictures", id], id);
    if (image.alt.el.trim() === "" || image.alt.en.trim() === "") at(["pictures", id, "alt"], "must describe the picture in both languages");
  }
  return problems;
}
