// The paths a lock names (docs/locks/README.md, "The data file"): segments joined by dots, where `name` is a key,
// `name[]` every item of the list at `name`, and `*` every value of a map (`*[]`: every item of every value). A path is
// walked in a JSON Schema, to prove that the field exists, or in a record, to gather its values and ask whether each
// is filled. A path the walker cannot follow is a problem, never a silent pass.

export type Step = { readonly kind: "key"; readonly name: string } | { readonly kind: "map" } | { readonly kind: "list" };

/** A path that is not written in the path syntax. */
export class PathSyntaxError extends Error {}
/** A schema the walker cannot read without guessing: it uses `$ref`. */
export class SchemaRefError extends Error {}

const SEGMENT = /^([A-Za-z0-9_-]+|\*)((?:\[\])*)$/;

/** The steps of a path, or a PathSyntaxError naming what is wrong. */
export function parsePath(path: string): Step[] {
  if (path === "") throw new PathSyntaxError("is empty");
  const steps: Step[] = [];
  for (const segment of path.split(".")) {
    const match = SEGMENT.exec(segment);
    if (!match) throw new PathSyntaxError(`has a segment "${segment}" that is not a key, a key[] or *`);
    const head = match[1] ?? "";
    steps.push(head === "*" ? { kind: "map" } : { kind: "key", name: head });
    for (let i = 0; i < (match[2] ?? "").length / 2; i += 1) steps.push({ kind: "list" });
  }
  return steps;
}

/** The path as text, up to (not including) step `end`. */
export function pathText(steps: readonly Step[], end: number = steps.length): string {
  let text = "";
  for (const step of steps.slice(0, end)) {
    if (step.kind === "list") text += "[]";
    else text += `${text === "" ? "" : "."}${step.kind === "key" ? step.name : "*"}`;
  }
  return text;
}

type Node = Record<string, unknown>;

function isNode(value: unknown): value is Node {
  return typeof value === "object" && value !== null && !Array.isArray(value);
}

/** How many steps can be followed from `node`: all of them when the path resolves. Branches of anyOf, oneOf and allOf
 * are each tried; the deepest wins. */
function depth(node: unknown, steps: readonly Step[], at: number, leaves?: Node[]): number {
  if (!isNode(node)) return at;
  if ("$ref" in node) throw new SchemaRefError("the schema uses $ref, which the lock walker does not follow: teach it to, rather than pass the path unchecked");
  if (at === steps.length) {
    leaves?.push(node);
    return at;
  }
  let best = at;
  for (const key of ["anyOf", "oneOf", "allOf"]) {
    const branches = node[key];
    if (Array.isArray(branches)) for (const branch of branches) best = Math.max(best, depth(branch, steps, at, leaves));
  }
  const step = steps[at] as Step;
  let next: unknown;
  if (step.kind === "key") {
    const properties = node.properties;
    next = isNode(properties) && Object.hasOwn(properties, step.name) ? properties[step.name] : undefined;
  } else if (step.kind === "list") {
    next = isNode(node.items) ? node.items : undefined;
  } else {
    next = isNode(node.additionalProperties) ? node.additionalProperties : undefined;
  }
  if (next !== undefined) best = Math.max(best, depth(next, steps, at + 1, leaves));
  return best;
}

/**
 * Null when `path` resolves in the JSON Schema `schema`; otherwise why not. Throws PathSyntaxError on a path that is
 * not written in the syntax, and SchemaRefError on a schema that uses `$ref`.
 */
export function unresolved(schema: unknown, path: string): string | null {
  const steps = parsePath(path);
  const reached = depth(schema, steps, 0);
  if (reached === steps.length) return null;
  return reached === 0 ? `${pathText(steps, 1)} is not a field` : `${pathText(steps, reached + 1)} is not a field (${pathText(steps, reached)} is)`;
}

/** A schema value that only says which of a few states a field is in: a boolean, an enum or a constant, or a choice
 * between such. It is read by a page as a state, not printed as content. */
function isStateNode(node: Node): boolean {
  if (node.type === "boolean" || Array.isArray(node.enum) || Object.hasOwn(node, "const")) return true;
  const branches = [...(Array.isArray(node.anyOf) ? node.anyOf : []), ...(Array.isArray(node.oneOf) ? node.oneOf : [])];
  return branches.length > 0 && branches.every((branch) => isNode(branch) && isStateNode(branch));
}

/** True when `path` resolves in the JSON Schema `schema` and every field it reaches is a state (a boolean, an enum or
 * a constant), as `status` or `finishes[].separate`. False for a path that does not resolve. */
export function isStatePath(schema: unknown, path: string): boolean {
  const steps = parsePath(path);
  const leaves: Node[] = [];
  if (depth(schema, steps, 0, leaves) !== steps.length) return false;
  const reached = leaves.filter((leaf) => Object.keys(leaf).length > 0);
  return reached.length > 0 && reached.every(isStateNode);
}

/** Every value at `path` in `value`, with `undefined` for each place where the path finds nothing. A list or a map
 * with no items gives no value at all. */
export function valuesAt(value: unknown, path: string): unknown[] {
  return valuesAtSteps(value, parsePath(path));
}

/** `valuesAt` for a path already parsed, or a part of one. */
export function valuesAtSteps(value: unknown, steps: readonly Step[]): unknown[] {
  let current: unknown[] = [value];
  for (const step of steps) {
    const next: unknown[] = [];
    for (const item of current) {
      if (step.kind === "key") next.push(isNode(item) && Object.hasOwn(item, step.name) ? item[step.name] : undefined);
      else if (step.kind === "list") {
        if (Array.isArray(item)) next.push(...item);
        else next.push(undefined);
      } else if (isNode(item)) next.push(...Object.values(item));
      else next.push(undefined);
    }
    current = next;
  }
  return current;
}

/** A value a published page can print: not null or missing, a string with a visible character that is not a
 * `[PLACEHOLDER]`, a list with an item, an object with a key, any number or boolean. */
export function isFilled(value: unknown): boolean {
  if (value === null || value === undefined) return false;
  if (typeof value === "string") return /\S/.test(value) && !value.trimStart().startsWith("[PLACEHOLDER]");
  if (Array.isArray(value)) return value.length > 0;
  if (typeof value === "object") return Object.keys(value).length > 0;
  return typeof value === "number" || typeof value === "boolean";
}

/** True when `path` gives at least one value in `record` and every value is filled. */
export function holds(record: unknown, path: string): boolean {
  return holdsSteps(record, parsePath(path));
}

/** `holds` for a path already parsed, or a part of one. With no steps, whether `value` itself is filled. */
export function holdsSteps(value: unknown, steps: readonly Step[]): boolean {
  const values = valuesAtSteps(value, steps);
  return values.length > 0 && values.every(isFilled);
}
