#!/bin/sh
# Runs on the web server after every deploy (git checkout -- . && git pull --ff-only).
# Keep it small: no secrets, no server names; this repo is public.
set -e
cd "$(dirname "$0")/.."
mkdir -p cache
chmod 755 cache
# Fail the deploy if any PHP file has a syntax error.
for f in *.php inc/*.php; do php -l "$f" >/dev/null || { echo "PHP syntax error in $f"; exit 1; }; done
echo "tydalworks.com deployed: $(git log --oneline -1)"
