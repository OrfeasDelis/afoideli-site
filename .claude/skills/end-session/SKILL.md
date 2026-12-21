---
name: end-session
description: Hand the work to the next session. Use before ending any session that changed something in this repository, or when the owner says to wrap up.
---

# End a session

The next session reads `docs/STATE.md`, searches `docs/DECISIONS.md` and knows nothing else. Write them for it.

A thread started by a coordinator session does steps 1, 4 and 5, and reports the rest to the coordinator, which alone
writes `docs/STATE.md` (CLAUDE.md, "Several sessions at once").

1. **Run the `verify` skill** for what this session changed.
2. **Rewrite the top of `docs/STATE.md`.** It holds one "Updated …" paragraph: the current one. Before writing yours,
   move the paragraph that is there, unchanged, to the top of `docs/state/history.md` (newest first). Then write:
   the date and Athens time, the branch, what was done and for whom, what was checked and what was not run, and what
   comes next. Keep it to one paragraph (D-114).
3. **Bring the sections up to date:** "Phase", "In progress" (with "What the next session needs to know": anything
   a fresh session would otherwise rediscover the hard way), "Next three steps", "Not checked", "Open questions for
   the owner" and "Known gaps". Take out what is no longer true. A section that has grown past what a session needs
   to read moves to `docs/state/history.md`, with a one-line pointer left behind.
   - **The details live in `docs/state/`** (D-210): a check not run in `not-checked.md`, a question in
     `open-questions.md` under the next free number with one row in the table of `docs/STATE.md`, a gap in
     `known-gaps.md`. When one is settled, change its row and take it out of the lists that name it as waiting.
   - **Read the whole of `docs/STATE.md` once more before you commit.** No section may contradict the top paragraph: what
     was merged is no longer "next" or "in progress". Keep the file under 25 KB (`wc -c docs/STATE.md`).
4. **Add the decisions** to `docs/DECISIONS.md`, newest first, with the owner's words when he gave them. Old entries
   are not edited.
5. **Commit and push the branch**, and open or update its pull request. Before pushing, fetch and look at `main` and
   the open pull requests: another session may have merged (D-022).
6. **Tell the owner** in a few lines what is done, what he must look at or merge, and what is next.
