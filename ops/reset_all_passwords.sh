#!/usr/bin/env bash
set -euo pipefail

# Reset password semua user aktif non-guest lewat CLI resmi Moodle.

if [[ $# -lt 1 ]]; then
  echo "Usage: $0 '<password-baru>'"
  echo "Env opsional: MOODLE_DB_NAME, MOODLE_DB_USER, MOODLE_DB_PASS"
  exit 1
fi

NEW_PASSWORD="$1"
ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
DB_NAME="${MOODLE_DB_NAME:-moodle}"
DB_USER="${MOODLE_DB_USER:-root}"
DB_PASS="${MOODLE_DB_PASS:-}"

MYSQL_CMD=(mysql -N -u"$DB_USER" -D "$DB_NAME")

if [[ -n "$DB_PASS" ]]; then
  mapfile -t USERS < <(MYSQL_PWD="$DB_PASS" "${MYSQL_CMD[@]}" -e "SELECT username FROM mdl_user WHERE deleted=0 AND username<>'guest' ORDER BY id;")
else
  mapfile -t USERS < <("${MYSQL_CMD[@]}" -e "SELECT username FROM mdl_user WHERE deleted=0 AND username<>'guest' ORDER BY id;")
fi

if [[ ${#USERS[@]} -eq 0 ]]; then
  echo "Tidak ada user aktif non-guest yang ditemukan."
  exit 1
fi

echo "Ketemu ${#USERS[@]} user. Mulai reset password..."

for USERNAME in "${USERS[@]}"; do
  php "$ROOT_DIR/admin/cli/reset_password.php" --username="$USERNAME" --password="$NEW_PASSWORD" >/tmp/reset_${USERNAME}.log
  echo "OK: $USERNAME"
done

echo "Selesai reset password ${#USERS[@]} user."