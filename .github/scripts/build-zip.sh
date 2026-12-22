#!/usr/bin/env bash
# Build an installable plugin zip: dist/change-wp-page-permalinks.zip.
#
#   .github/scripts/build-zip.sh [version]
#
# The zip holds the files that wordpress.org gets (everything not in
# .distignore) in a `change-wp-page-permalinks` folder, so "Upload Plugin"
# replaces the installed copy. With a version (for example
# 2.0.1-dev.ee7994a), the plugin header and CWPP_VERSION are set to it.
set -euo pipefail

cd "$(dirname "$0")/../.."

slug="change-wp-page-permalinks"
version="${1:-}"

stage="$(mktemp -d)"
trap 'rm -rf "$stage"' EXIT

rsync -a --exclude-from=.distignore ./ "$stage/$slug/"

if [ -n "$version" ]; then
	main="$stage/$slug/$slug.php"
	sed -i.bak -E \
		-e "s/^( \* Version: +).*/\1$version/" \
		-e "s/('CWPP_VERSION', ')[^']*(')/\1$version\2/" \
		"$main"
	rm -f "$main.bak"
	if ! grep -qE "^ \* Version: +$version\$" "$main" || ! grep -q "'CWPP_VERSION', '$version'" "$main"; then
		echo "Could not set the version to $version" >&2
		exit 1
	fi
fi

mkdir -p dist
rm -f "dist/$slug.zip"
( cd "$stage" && zip -qr - "$slug" ) > "dist/$slug.zip"

echo "dist/$slug.zip"
