#!/bin/sh
set -eu
cd "$(dirname "$0")/.."
# Le fichier temporaire reste hors des fichiers que Git peut indexer.
tmp=$(mktemp "$(git rev-parse --git-dir)/archivecitation.sql.XXXXXXXX")
trap 'rm -f "$tmp"' EXIT
docker compose exec -T db sh -ec '
    export MYSQL_PWD="$MARIADB_PASSWORD"
    exec mariadb-dump --user="$MARIADB_USER" --single-transaction --quick \
        --routines --events --triggers --hex-blob --order-by-primary \
        --skip-comments "$MARIADB_DATABASE"
' > "$tmp"
test -s "$tmp"
chmod 644 "$tmp"
mv -f "$tmp" database/archivecitation.sql
