#!/bin/sh
set -eu
cd "$(dirname "$0")"
umask 077
if [ ! -e db.env ]; then
umask 077
tmp=$(mktemp ./db.env.XXXXXXXX)
trap 'rm -f "$tmp"' EXIT
root_password=$(openssl rand -hex 32)
project_password=$(openssl rand -hex 24)
printf 'MARIADB_ROOT_PASSWORD=%s\nMARIADB_PASSWORD=%s\n' "$root_password" "$project_password" > "$tmp"
ln "$tmp" db.env
fi
grep "^MARIADB_PASSWORD=" db.env > web.env
