#!/usr/bin/env bash
# Test de bout en bout sur une base de test VIDÉE à chaque fois.
# Usage : npm run test:e2e   (ou TEST_DATABASE_URL=postgres://… bash tests/run.sh)
set -euo pipefail
cd "$(dirname "$0")/.."

: "${TEST_DATABASE_URL:=postgres://murderparty:murderparty@127.0.0.1:5432/murderparty_test}"
PORT="${PORT:-8301}"
FAIL_PORT="$((PORT + 1))"
STRIPE_PORT="$((PORT + 2))"
WORK="$(mktemp -d "${TMPDIR:-/tmp}/murder-party-test.XXXXXX")"
OUTBOX="$WORK/outbox"

case "$TEST_DATABASE_URL" in
  *test*) ;;
  *) echo "Par sécurité, le nom de la base de test doit contenir « test »." >&2; exit 1 ;;
esac

echo "→ Scénarios prêts à jouer"
php tests/scenarios.php

echo "→ Remise à zéro de la base de test"
PGOPTIONS='-c client_min_messages=warning' psql "$TEST_DATABASE_URL" -q -v ON_ERROR_STOP=1 -c 'DROP SCHEMA public CASCADE; CREATE SCHEMA public;'
DATABASE_URL="$TEST_DATABASE_URL" php bin/migrate.php
DATABASE_URL="$TEST_DATABASE_URL" ORGANIZER_PASSWORD='autre-mot-de-passe' php bin/create-organizer.php autre@example.test

echo "→ Serveurs : $PORT (e-mails écrits dans $OUTBOX) et $FAIL_PORT (Resend injoignable, pour tester les échecs)"
FAKE_STRIPE_DIR="$WORK/stripe" php -S "127.0.0.1:$STRIPE_PORT" tests/fake-stripe.php >"$WORK/stripe.log" 2>&1 &
PID3=$!
STRIPE_ENV=(STRIPE_SECRET_KEY=sk_test_fake STRIPE_WEBHOOK_SECRET=whsec_test STRIPE_API_BASE="http://127.0.0.1:$STRIPE_PORT" STRIPE_CHECKOUT_ORIGIN="http://127.0.0.1:$STRIPE_PORT")
env "${STRIPE_ENV[@]}" DATABASE_URL="$TEST_DATABASE_URL" APP_ENV=development APP_URL="http://127.0.0.1:$PORT" ORGANIZER_SIGNUP_CODE= MAIL_TRANSPORT=outbox MAIL_OUTBOX_DIR="$OUTBOX" SALES_NOTIFY_EMAIL=vente@example.test \
  php -S "127.0.0.1:$PORT" -t public >"$WORK/server.log" 2>&1 &
PID1=$!
env "${STRIPE_ENV[@]}" DATABASE_URL="$TEST_DATABASE_URL" APP_ENV=development APP_URL="http://127.0.0.1:$FAIL_PORT" ORGANIZER_SIGNUP_CODE= MAIL_TRANSPORT=resend RESEND_API_KEY=re_test \
  MAIL_FROM='Test <test@example.test>' RESEND_API_URL="http://127.0.0.1:9/emails" \
  php -S "127.0.0.1:$FAIL_PORT" -t public >"$WORK/server-fail.log" 2>&1 &
PID2=$!
trap 'kill $PID1 $PID2 $PID3 2>/dev/null || true' EXIT
sleep 1

DATABASE_URL="$TEST_DATABASE_URL" STRIPE_URL="http://127.0.0.1:$STRIPE_PORT" BASE_URL="http://127.0.0.1:$PORT" FAIL_URL="http://127.0.0.1:$FAIL_PORT" OUTBOX="$OUTBOX" SHOTS="$WORK" \
  node tests/e2e.mjs
