#!/usr/bin/env bash
set -euo pipefail

# Verifikasi login semua user aktif non-guest ke endpoint Moodle.

if [[ $# -lt 1 ]]; then
  echo "Usage: $0 '<password-user>' [base-url]"
  echo "Contoh: $0 '<password-dari-secret-manager>' 'https://belajarbi.tams.codes'"
  echo "Env opsional: MOODLE_DB_NAME, MOODLE_DB_USER, MOODLE_DB_PASS"
  exit 1
fi

LOGIN_PASSWORD="$1"
BASE_URL="${2:-https://belajarbi.tams.codes}"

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

REPORT_FILE="/tmp/login_verify_result.txt"
: >"$REPORT_FILE"

printf '%-18s | %-8s | %-45s | %-22s\n' 'username' 'status' 'url' 'note' | tee -a "$REPORT_FILE"
printf '%.0s-' {1..105} | tee -a "$REPORT_FILE"
echo | tee -a "$REPORT_FILE"

FAIL=0

for USERNAME in "${USERS[@]}"; do
  COOKIE_FILE="$(mktemp)"
  LOGIN_PAGE="$(curl -sS -c "$COOKIE_FILE" "$BASE_URL/login/index.php")"
  TOKEN="$(printf '%s' "$LOGIN_PAGE" | grep -oP 'name="logintoken" value="\K[^"]+' | head -n1 || true)"

  if [[ -z "$TOKEN" ]]; then
    printf '%-18s | %-8s | %-45s | %-22s\n' "$USERNAME" "ERROR" "-" "no token" | tee -a "$REPORT_FILE"
    FAIL=$((FAIL + 1))
    rm -f "$COOKIE_FILE"
    continue
  fi

  curl -sS -L -b "$COOKIE_FILE" -c "$COOKIE_FILE" \
    -d "anchor=" \
    -d "logintoken=$TOKEN" \
    -d "username=$USERNAME" \
    -d "password=$LOGIN_PASSWORD" \
    "$BASE_URL/login/index.php" \
    -o "/tmp/login_resp_${USERNAME}.html"

  MY_RESULT="$(curl -sS -L -b "$COOKIE_FILE" -o "/tmp/my_${USERNAME}.html" -w '%{url_effective}|%{http_code}' "$BASE_URL/my/")"
  MY_URL="${MY_RESULT%%|*}"

  if grep -qi 'id="login"' "/tmp/my_${USERNAME}.html"; then
    printf '%-18s | %-8s | %-45s | %-22s\n' "$USERNAME" "FAIL" "$MY_URL" "still on login" | tee -a "$REPORT_FILE"
    FAIL=$((FAIL + 1))
  else
    printf '%-18s | %-8s | %-45s | %-22s\n' "$USERNAME" "OK" "$MY_URL" "dashboard reachable" | tee -a "$REPORT_FILE"
  fi

  rm -f "$COOKIE_FILE"
done

echo "TOTAL_FAIL=$FAIL" | tee -a "$REPORT_FILE"

if [[ $FAIL -ne 0 ]]; then
  exit 1
fi
