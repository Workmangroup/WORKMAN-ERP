#!/usr/bin/env bash
# Sauvegarde logique de stid_order_flow (MIG-01).
# Usage : STID_DB_BACKUP_USER=... STID_DB_BACKUP_PASSWORD=... scripts/backup.sh <dossier_sortie>
# Le mot de passe passe par MYSQL_PWD (pas en ligne de commande). Aucun identifiant n'est écrit ici.
# Échec = aucun fichier final : la sauvegarde n'est visible qu'une fois complète.
set -euo pipefail
OUT="${1:?dossier de sortie requis}"
DB="${STID_DB_NAME:-stid_order_flow}"
mkdir -p "$OUT"
STAMP="$(date -u +%Y%m%dT%H%M%SZ)"
FILE="$OUT/${DB}_${STAMP}.sql.gz"
TMP="$FILE.partial"
trap 'rm -f "$TMP"' ERR
MYSQL_PWD="${STID_DB_BACKUP_PASSWORD:?}" mysqldump \
  --user="${STID_DB_BACKUP_USER:?}" --host="${STID_DB_HOST:-localhost}" \
  --single-transaction --no-tablespaces --routines --triggers --events --hex-blob \
  --default-character-set=utf8mb4 "$DB" | gzip -9 > "$TMP"
mv "$TMP" "$FILE"
sha256sum "$FILE" > "$FILE.sha256"
echo "$FILE"
