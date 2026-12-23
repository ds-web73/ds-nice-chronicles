#!/usr/bin/env bash
# Vérifie le thème et crée dist/ds-nice-chronicles-X.Y.Z.zip
# (le dossier dans le zip s'appelle toujours « ds-nice-chronicles », pour que
# WordPress reconnaisse les mises à jour du même thème).
set -euo pipefail
cd "$(dirname "$0")/.."
SLUG=ds-nice-chronicles

V_STYLE=$(sed -n 's/^Version: *//p' style.css)
V_PHP=$(sed -n "s/.*'DS_NICE_CHRONICLES_VERSION', '\([^']*\)'.*/\1/p" functions.php)
V_README=$(sed -n 's/^Version: *//p' readme.txt)

if [[ "$V_STYLE" != "$V_PHP" || "$V_STYLE" != "$V_README" ]]; then
	echo "Versions différentes : style.css=$V_STYLE functions.php=$V_PHP readme.txt=$V_README" >&2
	echo "Utilisez bin/bump-version.sh pour les aligner." >&2
	exit 1
fi
if ! grep -q "^## \[$V_STYLE\]" CHANGELOG.md; then
	echo "CHANGELOG.md n'a pas de section [$V_STYLE]." >&2
	exit 1
fi

# Vérification de syntaxe PHP.
if command -v php >/dev/null; then
	find . -name '*.php' -not -path './dist/*' -print0 | xargs -0 -n1 php -l | grep -v '^No syntax errors' || true
fi

# Traductions : recompile le .mo si msgfmt est disponible (paquet gettext).
if command -v msgfmt >/dev/null; then
	for po in languages/*.po; do msgfmt -o "${po%.po}.mo" "$po"; done
fi

mkdir -p dist
OUT="dist/$SLUG-$V_STYLE.zip"
TMP=$(mktemp -d)
mkdir "$TMP/$SLUG"
# Fichiers de développement exclus du zip : voir .distignore
tar -c --exclude-from=.distignore -f - . | tar -x -C "$TMP/$SLUG"
rm -f "$OUT"
(cd "$TMP" && zip -qr - "$SLUG") > "$OUT"
rm -rf "$TMP"
echo "Créé : $OUT"
