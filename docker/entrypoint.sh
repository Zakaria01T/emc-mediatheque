#!/bin/sh
set -eu

echo "Checking MySQL availability..."
attempt=0
until runuser -u www-data -- php bin/console doctrine:query:sql "SELECT 1" >/dev/null 2>&1; do
  attempt=$((attempt+1))
  if [ "$attempt" -ge 45 ]; then
    echo "MySQL not available or Symfony configuration invalid." >&2
    exit 1
  fi
  sleep 2
done

runuser -u www-data -- php bin/console doctrine:migrations:migrate --no-interaction
runuser -u www-data -- php bin/console assets:install public --no-interaction

exec "$@"
