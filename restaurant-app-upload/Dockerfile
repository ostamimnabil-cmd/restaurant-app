FROM php:8.3-apache

# 1. تثبيت حزم النظام وإضافات PHP المطلوبة لـ Laravel + MySQL/PostgreSQL/SQLite
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libpq-dev \
    libsqlite3-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        pdo_pgsql \
        pdo_sqlite \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 2. تثبيت Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 3. تفعيل mod_rewrite وتوجيه Apache إلى مجلد public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN a2enmod rewrite \
    && sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf '<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

WORKDIR /var/www/html

# 4. نسخ ملفات المشروع
COPY . .

# 5. تثبيت حزم PHP للإنتاج
RUN composer install --no-dev --optimize-autoloader --no-interaction

# 6. ضبط الصلاحيات وسكربت التشغيل
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

COPY render-start.sh /usr/local/bin/render-start.sh
RUN sed -i 's/\r$//' /usr/local/bin/render-start.sh && chmod +x /usr/local/bin/render-start.sh

EXPOSE 80
CMD ["/usr/local/bin/render-start.sh"]
