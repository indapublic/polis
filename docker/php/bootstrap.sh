#!/usr/bin/env sh
set -euo pipefail

ENVIRONMENT="%ENVIRONMENT%"
CONTAINER_ROLE="%CONTAINER_ROLE%"
APP_VERSION="%APP_VERSION%"

PHP_FPM_CMD="php-fpm -F"

term_handler() {
  echo "Caught termination signal, forwarding to child ($child_pid)..."
  if [ -n "${child_pid:-}" ] && kill -0 "$child_pid" 2>/dev/null; then
    kill -TERM "$child_pid"
    wait "$child_pid"
  fi
  exit 0
}
trap term_handler TERM INT

echo "Container role: ${CONTAINER_ROLE} | Environment: ${ENVIRONMENT} | Version: ${APP_VERSION}"

# --------- One-time boot steps (idempotent) ---------
if [ "$ENVIRONMENT" = "development" ]; then
  echo "Dev mode: clearing caches"
  php artisan optimize:clear || true
  php artisan storage:link || true
elif [ "$ENVIRONMENT" = "production" ]; then
  echo "Prod mode: warming caches"
  php artisan storage:link || true
  # php artisan migrate --force --no-interaction || true
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  php artisan event:cache || true
  php artisan optimize
fi

echo "APP_VERSION=${APP_VERSION}" > /var/www/html/.env.runtime || true

# --------- Role-based process ---------
case "$CONTAINER_ROLE" in
  app)
    echo "Starting PHP-FPM..."
    exec $PHP_FPM_CMD
    ;;

  serve)
    if [ "$ENVIRONMENT" != "development" ]; then
      echo "⚠️ artisan serve is only allowed in development! Using php-fpm instead..."
      exec $PHP_FPM_CMD
    fi
    echo "Starting Laravel development server on 0.0.0.0:8000..."
    exec php artisan serve --host=0.0.0.0 --port=8000
    ;;

  *)
    echo "Unknown container role: ${CONTAINER_ROLE}. Falling back to php-fpm…"
    exec $PHP_FPM_CMD
    ;;
esac