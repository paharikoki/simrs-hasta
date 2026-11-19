#!/bin/bash
set -euo pipefail

echo "[mysql-init] Importing application dumps..."

MYSQL=(mysql --protocol=TCP -h "${MYSQL_HOST:-db}" -uroot -p"${MYSQL_ROOT_PASSWORD}" --max_allowed_packet=512M)

# Skip import after all four dumps and their deferred views completed.
if "${MYSQL[@]}" -Nse "SELECT 1 FROM esirs_rshasta.docker_import_status WHERE id = 1 AND completed = 1" 2>/dev/null | grep -qx 1; then
    echo "[mysql-init] Import already completed; nothing to do."
    exit 0
fi

# A failed attempt leaves partial tables/data. Always retry from clean databases.
"${MYSQL[@]}" <<'SQL'
DROP DATABASE IF EXISTS `esirs_rshasta`;
DROP DATABASE IF EXISTS `esirs_rshasta_antrian`;
DROP DATABASE IF EXISTS `esirs_rshasta_farmasi`;
DROP DATABASE IF EXISTS `esirs_rshasta_genlogs`;
CREATE DATABASE `esirs_rshasta`         CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE `esirs_rshasta_antrian` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE `esirs_rshasta_farmasi` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE `esirs_rshasta_genlogs` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
SQL

rm -f /tmp/docker-deferred-views.list

# Dump filename carries an export timestamp (esirs_rshasta202610021157.sql).
# Resolve the newest file per database instead of hardcoding one timestamp.
resolve_dump() {
    local prefix="$1"
    local match
    match=$(ls -1t /dump/"${prefix}"[0-9]*.sql 2>/dev/null | head -n1 || true)
    if [ -z "$match" ]; then
        echo "[mysql-init] ERROR: no dump for ${prefix}, expected /dump/${prefix}[0-9]*.sql" >&2
        exit 1
    fi
    echo "$match"
}

# Transform stream: replace server IPs/defineds → localhost, normalize collations to utf8mb4_unicode_ci
transform_sql() {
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
      -e 's/DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb3_unicode_ci/DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci/g'
}

import_sql() {
    local db_name="$1"
    local sql_path="$2"

# Transform stream: replace server IPs/defineds → localhost, normalize collations to utf8mb4_unicode_ci, strip DEFINER
transform_sql() {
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
      -e 's/DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb3_unicode_ci/DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci/g' \
      -e 's/DEFINER=`[^`]+`@`[^`]+`[[:space:]]*//g'
}
    {
        # The dump is split into separate base and view sessions. Initialize all
        # mysqldump session variables in each session so its footer can safely
        # restore them instead of attempting SET ... = NULL.
        cat <<'SQL'
SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT;
SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS;
SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION;
SET @OLD_TIME_ZONE=@@TIME_ZONE;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS;
SET @OLD_SQL_MODE=@@SQL_MODE;
SET @OLD_SQL_NOTES=@@SQL_NOTES;
SET SESSION innodb_strict_mode=OFF;
SET SESSION foreign_key_checks=0;
SQL
        transform_sql < "$sql_path" | sed -E '/ENGINE=InnoDB/ {/ROW_FORMAT=/! s/;$/ ROW_FORMAT=DYNAMIC;/;}'
    } | "${MYSQL[@]}" "$db_name"
}

import_dump_base() {
    local db_name="$1"
    local dump_path="$2"
    local base_path="/tmp/${db_name}.base.sql"
    local views_path="/tmp/${db_name}.views.sql"

    if [ ! -f "$dump_path" ]; then
        echo "[mysql-init] ERROR: dump not found: $dump_path" >&2
        exit 1
    fi

    # Final views can reference tables in another application database. Split
    # them out so every database table/data exists before any final view runs.
    awk -v base="$base_path" -v views="$views_path" '
        /-- Final view structure for view / { in_views=1 }
        in_views { print > views; next }
        { print > base }
    ' "$dump_path"

    import_sql "$db_name" "$base_path"
    printf '%s|%s\n' "$db_name" "$views_path" >> /tmp/docker-deferred-views.list
}

# Phase 1: create all tables and import all data in every database.
import_dump_base "esirs_rshasta"         "$(resolve_dump esirs_rshasta)"
import_dump_base "esirs_rshasta_farmasi" "$(resolve_dump esirs_rshasta_farmasi)"
import_dump_base "esirs_rshasta_antrian" "$(resolve_dump esirs_rshasta_antrian)"
import_dump_base "esirs_rshasta_genlogs" "$(resolve_dump esirs_rshasta_genlogs)"

# Phase 2: create views only after all cross-database dependencies exist.
while IFS='|' read -r db_name views_path; do
    if [ -s "$views_path" ]; then
        echo "[mysql-init] Creating deferred views for ${db_name}"
        import_sql "$db_name" "$views_path"
    fi
done < /tmp/docker-deferred-views.list

"${MYSQL[@]}" esirs_rshasta <<'SQL'
CREATE TABLE IF NOT EXISTS docker_import_status (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    completed TINYINT(1) NOT NULL,
    completed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
REPLACE INTO docker_import_status (id, completed) VALUES (1, 1);
SQL

echo "[mysql-init] All dumps imported successfully."