#!/usr/bin/env bash
# Run phpcbf (composer fix). phpcbf exits with 1 when it fixed everything it
# found; report that as success.
set -uo pipefail

cd "$(dirname "$0")/.."

status=0
tools/vendor/bin/phpcbf "$@" || status=$?
[ "$status" -eq 1 ] && status=0
exit "$status"
