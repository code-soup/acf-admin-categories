#!/usr/bin/env bash
# Build a production-only plugin tree suitable for master / zip distribution.
set -euo pipefail

SOURCE_DIR="$(cd "${1:?Usage: sync-production-tree.sh <source-dir> <dest-dir>}" && pwd)"
DEST_DIR="$(mkdir -p "${2:?Usage: sync-production-tree.sh <source-dir> <dest-dir>}" && cd "$2" && pwd)"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
MANIFEST="${SCRIPT_DIR}/production-manifest.txt"
DEPLOYIGNORE="${SOURCE_DIR}/.deployignore"

if [[ ! -f "${MANIFEST}" ]]; then
	echo "Missing manifest: ${MANIFEST}" >&2
	exit 1
fi

rm -rf "${DEST_DIR}"
mkdir -p "${DEST_DIR}"

while IFS= read -r line || [[ -n "${line}" ]]; do
	[[ "${line}" =~ ^[[:space:]]*# ]] && continue
	[[ -z "${line// }" ]] && continue
	path="${line// /}"
	src="${SOURCE_DIR}/${path}"
	dest="${DEST_DIR}/${path}"
	if [[ ! -e "${src}" ]]; then
		echo "⚠ Skipped (not found): ${path}" >&2
		continue
	fi
	mkdir -p "$(dirname "${dest}")"
	if [[ -d "${src}" ]]; then
		cp -a "${src}" "${dest}"
	else
		cp -a "${src}" "${dest}"
	fi
	echo "✓ ${path}"
done < "${MANIFEST}"

if [[ -f "${DEPLOYIGNORE}" ]]; then
	echo "Applying .deployignore..." >&2
	(
		cd "${DEST_DIR}"
		while IFS= read -r pattern || [[ -n "${pattern}" ]]; do
			[[ "${pattern}" =~ ^[[:space:]]*# ]] && continue
			[[ -z "${pattern// }" ]] && continue
			pattern="${pattern// /}"
			if [[ -e "${pattern}" ]]; then
				rm -rf "${pattern}"
				echo "✗ ${pattern}"
			fi
		done < "${DEPLOYIGNORE}"
	)
fi

if command -v jq >/dev/null 2>&1 && [[ -f "${DEST_DIR}/composer.json" ]]; then
	jq 'del(.["autoload-dev"], .["require-dev"], .scripts, .extra["scripts-description"]) |
		.extra = (if .extra | keys | length == 0 then empty else .extra end)' \
		"${SOURCE_DIR}/composer.json" > "${DEST_DIR}/composer.json"
	echo "✓ composer.json (production slim)"
fi

echo "Production tree ready at ${DEST_DIR}"