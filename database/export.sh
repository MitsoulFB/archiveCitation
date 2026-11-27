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
        --skip-comments --ignore-table-data="$MARIADB_DATABASE.comptes" "$MARIADB_DATABASE"
' > "$tmp"
test -s "$tmp"
chmod 644 "$tmp"
mv -f "$tmp" database/archivecitation.sql

# Lecture hors ligne de la même sélection que l’API publique.
docker compose exec -T db sh -ec '
    export MYSQL_PWD="$MARIADB_PASSWORD"
    exec mariadb --user="$MARIADB_USER" --default-character-set=utf8mb4 --batch --raw --skip-column-names "$MARIADB_DATABASE"
' > "$tmp" <<'SQL'
SELECT JSON_OBJECT('auteur', AUTHOR, 'citation', CITATION) FROM archiveCitation ORDER BY ID;
SQL
python3 - "$tmp" <<'PY'
import json
import sys
from pathlib import Path
source = Path(sys.argv[1])
rows = [json.loads(line) for line in source.read_text(encoding="utf-8").split("\n") if line]
source.write_text("window.citationsArchive = " + json.dumps(rows, ensure_ascii=True) + ";\n")
PY
chmod 644 "$tmp"
mv -f "$tmp" public/citations.js
