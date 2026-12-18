---
name: end-session
description: Hand the work to the next session. Use before ending any session that changed something in this repository, or when the owner says to wrap up.
---

# End a session

The next session starts from `docs/STATE.md` and `docs/DECISIONS.md` and knows nothing else. Write them for it.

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
4. **Add the decisions** to `docs/DECISIONS.md`, newest first, with the owner's words when he gave them. Old entries
   are not edited.
5. **Commit and push the branch**, and open or update its pull request. Before pushing, fetch and look at `main` and
   the open pull requests: another session may have merged (D-022).
6. **Tell the owner** in a few lines what is done, what he must look at or merge, and what is next.
