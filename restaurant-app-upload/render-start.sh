#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache

# تجهيز ملف SQLite تلقائياً في حال استخدامه كقاعدة بيانات للعرض المجاني
if [ "${DB_CONNECTION}" = "sqlite" ]; then
  mkdir -p database
  DB_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
  touch "$DB_FILE"
  chown www-data:www-data "$DB_FILE"
fi

# ربط مجلد التخزين لظهور صور الطعام المرفوعة
php artisan storage:link || true

# تشغيل التهجير (Migrations) والبيانات التجريبية إن طُلبت
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
  php artisan migrate --force || true
fi

if [ "${SEED_ON_START:-false}" = "true" ]; then
  php artisan db:seed --force || true
fi

# تسريع Laravel للإنتاج
php artisan config:clear || true
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
