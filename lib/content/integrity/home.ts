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
  for (const [id, image] of Object.entries(home.pictures)) {
    category(["pictures", id], id);
    if (image.alt.el.trim() === "" || image.alt.en.trim() === "") at(["pictures", id, "alt"], "must describe the picture in both languages");
  }
  return problems;
}
