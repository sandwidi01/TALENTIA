#!/bin/sh
set -e

# Dossiers runtime requis par nginx/php au démarrage.
mkdir -p /run/nginx

# Attente de la base de données (max ~60s).
echo "⏳ Attente de la base de données ${DB_HOST}:${DB_PORT}..."
i=0
until php -r "exit(@fsockopen(getenv('DB_HOST'), (int)getenv('DB_PORT')) ? 0 : 1);" 2>/dev/null; do
    i=$((i+1))
    if [ "$i" -ge 30 ]; then
        echo "❌ Base de données injoignable, abandon."
        break
    fi
    sleep 2
done

# Cache de config + migrations (idempotent).
php artisan config:cache || true
php artisan migrate --force || true

echo "✅ Backend prêt."
exec "$@"
