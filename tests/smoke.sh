#!/usr/bin/env bash
# Smoke test: installs this extension in a temporary project, then checks that its GrumPHP task
# passes on clean code (tests/clean) and fails on bad code (tests/bad).
#
# Usage: tests/smoke.sh [work-dir]
# Env:
#   DRUPAL            Drupal core constraint (default: the one of tests/project/composer.json).
#   EXTRA_REPOSITORY  Optional extra Composer repository (JSON), e.g. a path repository for an
#                     unreleased dependency.
set -euo pipefail

ROOT=$(cd "$(dirname "$0")/.." && pwd)
WORK=${1:-$(mktemp -d)}
PROJECT="$WORK/project"
PACKAGE=$(php -r 'echo json_decode(file_get_contents($argv[1]), true)["name"];' "$ROOT/composer.json")
EXPECTED_ERROR=$(cat "$ROOT/tests/bad/expected.txt")

rm -rf "$PROJECT" && mkdir -p "$PROJECT" && cd "$PROJECT"
cp -r "$ROOT/tests/project/." .
composer config repositories.extension \
  "{\"type\": \"path\", \"url\": \"$ROOT\", \"options\": {\"symlink\": false, \"versions\": {\"$PACKAGE\": \"99.0.0\"}}}"
if [ -n "${DRUPAL:-}" ]; then
  composer require -n --no-update "drupal/core-recommended:$DRUPAL"
fi
if [ -n "${EXTRA_REPOSITORY:-}" ]; then
  composer config repositories.extra "$EXTRA_REPOSITORY"
fi
composer require -n --no-progress --dev -W "$PACKAGE:99.0.0"

git init -q
cp -r "$ROOT/tests/clean/." .
git add -A

echo "### Clean code must pass"
vendor/bin/grumphp run --no-interaction --no-ansi

echo "### Bad code must fail"
cp -r "$ROOT/tests/bad/." .
rm -f expected.txt
git add -A
if OUTPUT=$(vendor/bin/grumphp run --no-interaction --no-ansi 2>&1); then
  echo "$OUTPUT"
  echo "FAIL: bad code was not detected"
  exit 1
fi
echo "$OUTPUT"
grep -qF -- "$EXPECTED_ERROR" <<<"$OUTPUT" || { echo "FAIL: expected \"$EXPECTED_ERROR\" in the output"; exit 1; }
echo "PASS"
