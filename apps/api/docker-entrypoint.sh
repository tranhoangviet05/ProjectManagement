#!/usr/bin/env bash
set -e

mkdir -p storage/app/private/kyc storage/app/public storage/app/firebase storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache

if [ -n "${FIREBASE_CREDENTIALS_JSON:-}" ]; then
  printf '%s' "$FIREBASE_CREDENTIALS_JSON" > storage/app/firebase/firebase-service-account.json
elif [ ! -f storage/app/firebase/firebase-service-account.json ]; then
  echo '{"type":"service_account","project_id":"socialtravelbooking"}' > storage/app/firebase/firebase-service-account.json
fi

php artisan storage:link --force || true
php artisan config:clear
php artisan migrate --force

if [ "${RUN_SEED:-false}" = "true" ]; then
  php artisan db:seed --force || true
fi

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
