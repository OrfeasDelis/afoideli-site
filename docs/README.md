# Documents

| File | Read it for |
| --- | --- |
| [`STATE.md`](STATE.md) | Where things stand, the next three steps, what was never checked, the open questions; about a page |
| [`STATE-LOG.md`](STATE-LOG.md) | Every earlier version of `STATE.md`, whole: what was checked and how, each family's differences from its proposal, answered questions |
| [`DECISIONS.md`](DECISIONS.md) | What was decided, why and by whom, newest first |
| [`architecture.md`](architecture.md) | How records become pages: the flow, the data model, how the import decides |
| [`runbook.md`](runbook.md) | A new machine, the pages without WordPress, the browser preview, the first deploy, changing the catalogue, what to do when something is off |
| [`page-workflow.md`](page-workflow.md) | The seven steps that take one page family from a designer's proposal to a template that reads the records, and lock it; and who does which |
| [`locks/README.md`](locks/README.md) | What a lock is, how a finished page family is locked, and what `npm run locks:check` checks |
| [`design/`](design/README.md) | The owner's page specifications, field contract, pilots and SEO rules, and the designers' proposals |
| [`rules/design.md`](rules/design.md) | The design rules, before any template or style |
| [`rules/accessibility.md`](rules/accessibility.md) | The accessibility rules, before any template or style |
| [`rules/content.md`](rules/content.md) | The content rules, before any record or copy |
| [`rules/standing-decisions.md`](rules/standing-decisions.md) | The owner's decisions up to 2026-11-26 |

The rules files are at the root of the repository, one to each kind of model (D-019): `CLAUDE.md` for Claude, which
builds, and `AGENTS.md` for the designer models, GPT in Codex and Gemini in Antigravity.

The full design with its reasons and sources is the
[architecture blueprint](https://claude.ai/artifact/FgWPymdSDnEtPJXDEzaAMA) of December 2026. It is a document
outside this repository and is not kept up to date; where it and `architecture.md` differ, `architecture.md` is
right.
- [`rules/performance.md`](rules/performance.md): how every page loads and is checked (D-103); [`listing-guide.md`](listing-guide.md): three worked examples; [`perf/`](perf/): the measurements.
