// The integrity pass, run on a content set whose files all passed their schemas. It collects every problem and fails
// once: rules 1 to 5, the placeholder rules, the redirects' rule, the search synonyms' rule, the frame's and the home's rules and the review gates in every
// stage, and the publish gates in the production stage only (`npm run content:check -- --stage=production`).
import type { Stage } from "../constants.ts";
import type { Problem } from "../problems.ts";
import type { ContentSet } from "../source.ts";
import { checkArticles } from "./articles.ts";
import { checkBodies } from "./bodies.ts";
import { checkFiles } from "./files.ts";
import { checkFrame } from "./frame.ts";
import { checkHome } from "./home.ts";
import type { PublicFiles } from "./files.ts";
import { placeholderGate, publishGates, swatchGate, tileTrimGate } from "./gates.ts";
import { checkIdentity } from "./identity.ts";
import { checkKeys } from "./keys.ts";
import { checkParity } from "./parity.ts";
import { checkPlaceholders } from "./placeholders.ts";
import { indexOf, recordsOf } from "./records.ts";
import { checkRedirects } from "./redirects.ts";
import { checkReferences } from "./references.ts";
import { checkSynonyms } from "./synonyms.ts";

export interface IntegrityOptions {
  readonly stage: Stage;
  readonly publicFiles: PublicFiles;
}

export function checkIntegrity(content: ContentSet, options: IntegrityOptions): Problem[] {
  const entries = recordsOf(content);
  const index = indexOf(content);
  return [
    ...checkIdentity(content, index),
    ...checkReferences(content, entries, index),
    ...checkKeys(content),
    ...checkBodies(content),
    ...checkArticles(content),
    ...checkFiles(entries, options.publicFiles),
    ...checkParity(entries),
    ...checkPlaceholders(entries),
    ...checkRedirects(content),
    ...checkSynonyms(content),
    ...checkFrame(content),
    ...checkHome(content),
    ...placeholderGate(entries),
    ...swatchGate(entries),
    ...tileTrimGate(content, index),
    ...(options.stage === "production" ? publishGates(entries, index) : []),
  ];
}
