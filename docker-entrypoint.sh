#!/bin/sh
set -e

# Render injects PORT (typically 10000); default to 80 for local Docker runs
PORT="${PORT:-80}"

sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Initialize database schema idempotently if configured
if [ -n "${DATABASE_URL:-}" ] || [ -n "${DB_HOST:-}" ]; then
    php /var/www/html/database/init_db.php || true
fi

exec "$@"
