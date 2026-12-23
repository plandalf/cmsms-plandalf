#!/bin/sh
set -eu
cd "$(dirname "$0")"
for f in *.php tests/*.php; do php84 -l "$f" >/dev/null; done
node tests/editor.cjs | php84 tests/module.php
php84 tests/admin.php
