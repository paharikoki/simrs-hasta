#!/usr/bin/env bash
# import-transform.sh — Stream-transform SQL dump for local import
# Replaces server IPs → localhost, normalizes collations/charsets to utf8mb4_unicode_ci
#
# Usage:
#   ./import-transform.sh esirs_rshasta202611091157.sql > local.sql
#   mysql -u root -p < local.sql
#
# Or pipe directly (faster, no intermediate file):
#   ./import-transform.sh esirs_rshasta202611091157.sql | mysql -u root -p
#
# With progress (pv must be installed):
#   pv esirs_rshasta202611091157.sql | ./import-transform.sh | mysql -u root -p
#
set -euo pipefail

INPUT="${1:--}"

sed -E \
  -e 's/-- Host: 192\.168\.20\.10/-- Host: localhost/g' \
  -e 's/192\.168\.20\.10/localhost/g' \
  -e 's/SET NAMES utf8([[:space:]]|;|$)/SET NAMES utf8mb4\1/g' \
  -e 's/SET collation_connection  = utf8mb4_0900_ai_ci/SET collation_connection  = utf8mb4_unicode_ci/g' \
  -e 's/SET collation_connection      = utf8mb4_0900_ai_ci/SET collation_connection      = utf8mb4_unicode_ci/g' \
  -e 's/CHARACTER SET utf8([[:space:]]|;|$)/CHARACTER SET utf8mb4\1/g' \
  -e 's/CHARACTER SET utf8mb3([[:space:]]|,|\)|;)/CHARACTER SET utf8mb4\1/g' \
  -e 's/CHARACTER SET latin1/CHARACTER SET utf8mb4/g' \
  -e 's/COLLATE utf8mb4_0900_ai_ci/COLLATE utf8mb4_unicode_ci/g' \
  -e 's/COLLATE utf8mb4_general_ci/COLLATE utf8mb4_unicode_ci/g' \
  -e 's/COLLATE utf8mb3_general_ci/COLLATE utf8mb4_unicode_ci/g' \
  -e 's/COLLATE utf8mb3_unicode_ci/COLLATE utf8mb4_unicode_ci/g' \
  -e 's/COLLATE latin1_swedish_ci/COLLATE utf8mb4_unicode_ci/g' \
  -e 's/COLLATE latin1_general_ci/COLLATE utf8mb4_unicode_ci/g' \
  -e 's/DEFAULT CHARSET=utf8mb3/DEFAULT CHARSET=utf8mb4/g' \
  -e 's/DEFAULT CHARSET=latin1/DEFAULT CHARSET=utf8mb4/g' \
  -e 's/DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci/DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci/g' \
  -e 's/DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci/DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci/g' \
  -e 's/DEFINER=`[^`]+`@`[^`]+`[[:space:]]*//g' \
  "$INPUT"