#!/usr/bin/env bash
# import.sh — One-command import of server SQL dump into local MySQL
# Transforms IP + collations, pipes directly to mysql.
#
# Usage:
#   ./import.sh esirs_rshasta202611091157.sql
#   ./import.sh esirs_rshasta_farmasi202611091158.sql
#
# DB password from $DB_PASSWORD, or prompt.
set -euo pipefail

DUMP="${1:?usage: ./import.sh <file.sql>}"

[ -f "$DUMP" ] || { echo "no such file: $DUMP"; exit 1; }

SIZE=$(du -sh "$DUMP" | awk '{print $1}')
echo "Importing $DUMP ($SIZE) ..."
echo "Pipeline: sed (transform IP/collations) → mysql"
echo ""

# Ask for password if not set
if [ -z "${DB_PASSWORD:-}" ]; then
  read -r -s -p "MySQL password: " DB_PASSWORD
  echo
fi

# Stream transform + import, showing progress via pv if available
if command -v pv &>/dev/null; then
  pv "$DUMP" -F "  processed %B | eta %T | rate %r/s" \
    | ./import-transform.sh \
    | mysql -u root -p"$DB_PASSWORD"
else
  ./import-transform.sh "$DUMP" | mysql -u root -p"$DB_PASSWORD"
fi

echo "Done."
