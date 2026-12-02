#!/bin/sh
set -eu

echo "Checking MySQL availability..."
attempt=0
until php bin/console doctrine:query:sql "SELECT 1" >/dev/null 2>&1; do
  attempt=$((attempt+1))
  if [ "$attempt" -ge 45 ]; then
    echo "MySQL not available or Symfony configuration invalid." >&2
    exit 1
  fi
  sleep 2
done

php bin/console doctrine:migrations:migrate --no-interaction

exec "$@"
