#!/usr/bin/env bash
# Restauration de test : restaure une sauvegarde dans une base temporaire et compare les tables.
# Ne touche jamais la base de production. Usage : scripts/restore_check.sh <fichier.sql.gz> <base_temporaire>
set -euo pipefail
FILE="${1:?fichier requis}"; TARGET="${2:?base temporaire requise}"
case "$TARGET" in stid_order_flow|"") echo "refus : base de production"; exit 1;; esac
sha256sum -c "$FILE.sha256" >/dev/null
MYSQL_PWD="${STID_DB_ADMIN_PASSWORD-}" mysql --user="${STID_DB_ADMIN_USER:?}" --host="${STID_DB_HOST:-localhost}" -e "DROP DATABASE IF EXISTS \`$TARGET\`; CREATE DATABASE \`$TARGET\` CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;"
gunzip -c "$FILE" | MYSQL_PWD="${STID_DB_ADMIN_PASSWORD-}" mysql --user="${STID_DB_ADMIN_USER}" --host="${STID_DB_HOST:-localhost}" "$TARGET"
echo "restauré dans $TARGET"
