#!/usr/bin/env bash
# Build a WordPress.org-style zip using .distignore.
set -euo pipefail

cd "$(dirname "$0")/.."

slug="${1:-juanma-floating-toc}"
version="$(sed -n "s/^define( 'AFTOC_VERSION', '\\([^']*\\)' );/\\1/p" juanma-floating-toc.php)"
if [ -z "$version" ]; then
	echo "Could not read AFTOC_VERSION from juanma-floating-toc.php" >&2
	exit 1
fi

stage="build/${slug}"
archive="${slug}-${version}.zip"

bash bin/build-plugin.sh "$stage"
rm -f "$archive"
(
	cd build
	zip -qr "../${archive}" "$slug"
)

echo "Built ${archive}"
