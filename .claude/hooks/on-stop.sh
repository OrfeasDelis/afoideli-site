#!/bin/bash
# .claude/hooks/on-stop.sh: the Stop hook (D-114).
#
# Runs when Claude wants to end its turn. If the working tree or the branch holds a change, it runs what a pull
# request must pass first (CLAUDE.md, "Done means", points 1 and 2): `npm run check`, and `php -l` on every PHP file
# the branch changed. Exit 0 lets Claude stop. Exit 2 sends Claude back to work with the failure on stderr. Any other
# exit means the hook itself broke, and Claude stops anyway, so every failure of a check is turned into exit 2.
#
# It is fast when nothing changed: a tree that already passed is not checked again (the fingerprint below). It gives
# up after three failed tries in one session, so a check that cannot pass does not keep a session going forever;
# then it says so and lets Claude stop and report it. CI runs the same checks on every pull request regardless.
#
# Changed only by the owner: .claude/settings.json denies Claude's edits to this folder.

set -u
cd "${CLAUDE_PROJECT_DIR:-.}" || exit 0

input="$(cat 2>/dev/null || true)"
session="$(printf '%s' "$input" | node -e 'let s="";process.stdin.on("data",d=>s+=d).on("end",()=>{try{process.stdout.write(String(JSON.parse(s).session_id||"none").replace(/[^A-Za-z0-9_-]/g,""))}catch{process.stdout.write("none")}})' 2>/dev/null || echo none)"

gitdir="$(git rev-parse --git-dir 2>/dev/null)" || exit 0
tries_file="$gitdir/afd-stop-tries-$session"
passed_file="$gitdir/afd-stop-passed"

# What the tree is now: the commit, the changed and untracked files, and their contents.
fingerprint="$( { git rev-parse HEAD; git status --porcelain=v1 --untracked-files=all; git diff HEAD; \
  git ls-files --others --exclude-standard -z | xargs -0 -r cat 2>/dev/null; } | sha256sum | cut -d' ' -f1 )"

# Nothing to check: no change in the tree and no commit the default branch lacks.
base="$(git merge-base HEAD origin/main 2>/dev/null || true)"
if [ -z "$(git status --porcelain=v1)" ] && { [ -z "$base" ] || [ "$base" = "$(git rev-parse HEAD)" ]; }; then
  exit 0
fi

# Already passed as it stands.
if [ -f "$passed_file" ] && [ "$(cat "$passed_file")" = "$fingerprint" ]; then
  exit 0
fi

tries="$(cat "$tries_file" 2>/dev/null || echo 0)"
if [ "$tries" -ge 3 ]; then
  echo "Stop hook: the checks still fail after 3 tries. Stopping. Say in your reply and in docs/STATE.md which check fails and why; do not call the work done." >&2
  rm -f "$tries_file"
  exit 0
fi

fail() {
  echo $((tries + 1)) > "$tries_file"
  echo "$1" >&2
  echo "Stop hook: try $((tries + 1)) of 3. Fix the cause, never the check: a budget, a lock or a test is not changed to make it pass." >&2
  exit 2
}

if [ ! -d node_modules ]; then
  fail "Stop hook: node_modules is missing, so npm run check cannot run. Run npm ci, then npm run check."
fi

# Every PHP file the branch or the tree changed parses.
php_files="$( { [ -n "$base" ] && git diff --name-only --diff-filter=ACMR "$base" -- '*.php'; \
  git ls-files --others --exclude-standard -- '*.php'; } | sort -u )"
if [ -n "$php_files" ] && command -v php >/dev/null 2>&1; then
  while IFS= read -r f; do
    [ -f "$f" ] || continue
    out="$(php -l "$f" 2>&1)" || fail "Stop hook: php -l fails on $f:
$out"
  done <<< "$php_files"
fi

if ! out="$(npm run --silent check 2>&1)"; then
  fail "Stop hook: npm run check fails. Its last lines:
$(printf '%s\n' "$out" | tail -40)"
fi

echo "$fingerprint" > "$passed_file"
rm -f "$tries_file"
echo "Stop hook: npm run check passed."
exit 0
