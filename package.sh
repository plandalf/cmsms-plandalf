#!/bin/sh
set -eu
cd "$(dirname "$0")"
mkdir -p dist
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT
mkdir "$tmp/Plandalf"
cp -R *.php docs templates lang assets/icon.png editor.js README.md LICENSE CHANGELOG.md "$tmp/Plandalf"
out="$PWD/dist/Plandalf-1.0.0.zip"
rm -f "$out"
(cd "$tmp" && zip -qrX "$out" Plandalf)
unzip -tq "$out"
