// The frame's rule (D-119). content/site/navigation.json's `frame` names the categories the header's menu and the footer
// list, their order and columns, the categories whose sub-categories have pages, and for a category the collection whose
// card picture the menu shows. Every category it names must be one of the taxonomy, named once in the order and once in
// the columns. A picture's collection, where content/ holds it, must be of that category and have a card picture; one
// content/ does not hold is passed over, as the import passes it over (the menu shows core.js's own picture), because
// the site's files are also read beside other records (the placeholder seed). A category the taxonomy holds and the
// order leaves out is not a problem: it is listed after the named ones, in the taxonomy's order.
import { problem } from "../problems.ts";
import type { Problem } from "../problems.ts";
import type { ContentSet } from "../source.ts";

export function checkFrame(content: ContentSet): Problem[] {
  const frame = content.navigation.data.frame;
  if (frame === undefined) return [];
  const file = content.navigation.file;
  const categories = new Set((content.categories?.data ?? []).map((category) => category.id));
  const collections = new Map(content.entities.collection.map(({ data }) => [data.id, data]));
  const problems: Problem[] = [];
  const category = (path: readonly (string | number)[], id: string): void => {
    if (!categories.has(id)) problems.push(problem(file, ["frame", ...path], "frame", `names the category «${id}», which content/taxonomy/categories.json does not hold`));
  };
  const once = (path: readonly (string | number)[], ids: readonly string[]): void => {
    ids.forEach((id, index) => {
      if (ids.indexOf(id) !== index) problems.push(problem(file, ["frame", ...path, index], "frame", `names «${id}» twice`));
    });
  };
  frame.categories.forEach((id, index) => category(["categories", index], id));
  once(["categories"], frame.categories);
  frame.subPages.forEach((id, index) => category(["subPages", index], id));
  frame.menu.columns.forEach((column, at) => column.forEach((id, index) => category(["menu", "columns", at, index], id)));
  once(["menu", "columns"], frame.menu.columns.flat());
  for (const [id, collectionId] of Object.entries(frame.menu.pictures)) {
    category(["menu", "pictures", id], id);
    const collection = collections.get(collectionId);
    if (collection === undefined) continue;
    if (collection.category !== id) problems.push(problem(file, ["frame", "menu", "pictures", id], "frame", `names «${collectionId}», a collection of «${collection.category}», not of «${id}»`));
    else if (!collection.media.card.src) problems.push(problem(file, ["frame", "menu", "pictures", id], "frame", `names «${collectionId}», which has no card picture`));
  }
  (frame.menu.featured ?? []).forEach((id, index) => category(["menu", "featured", index], id));
  once(["menu", "featured"], frame.menu.featured ?? []);
  // The Feel tab (D-131): each way in is a sub-category of the taxonomy, named once.
  const subs = new Map((content.categories?.data ?? []).map((item) => [item.id, new Set(item.subs.map((sub) => sub.id))]));
  (frame.menu.feel ?? []).forEach((feel, index) => {
    const path = ["menu", "feel", index] as const;
    if (!categories.has(feel.category)) category([...path, "category"], feel.category);
    else if (!subs.get(feel.category)?.has(feel.sub)) problems.push(problem(file, ["frame", ...path, "sub"], "frame", `names the sub-category «${feel.sub}», which «${feel.category}» does not hold`));
  });
  once(["menu", "feel"], (frame.menu.feel ?? []).map((feel) => `${feel.category}/${feel.sub}`));
  return problems;
}
