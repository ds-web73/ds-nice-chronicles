#!/usr/bin/env bash
# Change la version du thème partout où elle apparaît.
# Usage : bin/bump-version.sh 2.1.0
set -euo pipefail
cd "$(dirname "$0")/.."

NEW="${1:-}"
if [[ ! "$NEW" =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]]; then
	echo "Usage : $0 MAJEUR.MINEUR.CORRECTIF (ex. 2.1.0)" >&2
	exit 1
fi
OLD=$(sed -n 's/^Version: *//p' style.css)

sed -i "s/^Version: .*/Version: $NEW/" style.css
sed -i "s/^Version: .*/Version: $NEW/" readme.txt
sed -i "s/'DS_NICE_CHRONICLES_VERSION', '[^']*'/'DS_NICE_CHRONICLES_VERSION', '$NEW'/" functions.php

# La section "Unreleased" du journal devient la nouvelle version.
TODAY=$(date +%F)
sed -i "s/^## \[Unreleased\]$/## [Unreleased]\n\n## [$NEW] — $TODAY/" CHANGELOG.md

echo "Version : $OLD → $NEW"
echo "Pensez à vérifier CHANGELOG.md, puis : git commit -am \"Version $NEW\" && git tag v$NEW"
