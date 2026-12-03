#!/bin/bash
set -e

# Support Render dynamic PORT
PORT=${PORT:-80}
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf 2>/dev/null || true
sed -i "s/:80/:${PORT}/" /etc/apache2/sites-available/000-default.conf 2>/dev/null || true

# Ensure database exists if using SQLite
if [ "$DB_CONNECTION" = "sqlite" ] || [ -z "$DB_CONNECTION" ]; then
    touch /var/www/html/database/database.sqlite
    chown www-data:www-data /var/www/html/database/database.sqlite
    chmod 664 /var/www/html/database/database.sqlite
fi

# Ensure storage & cache permissions
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Clear cached configuration
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

# Run database migrations and seeders
php artisan migrate --force || true
php artisan db:seed --force || true
php artisan storage:link || true

# Start Apache in foreground
exec apache2-foreground
