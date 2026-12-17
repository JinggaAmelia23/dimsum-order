# =============================================================
# DimsumOrder - image aplikasi Laravel dengan PHP-FPM
# =============================================================
FROM php:8.3-fpm-alpine

# Paket sistem + ekstensi PHP yang dibutuhkan Laravel dan MySQL
#   pdo_mysql : koneksi ke MySQL
#   bcmath    : operasi angka presisi
#   opcache   : cache bytecode agar PHP lebih cepat
#   zip       : dipakai Composer saat instalasi paket
RUN apk add --no-cache libzip-dev icu-libs \
 && docker-php-ext-install pdo_mysql bcmath opcache zip

# Composer diambil dari image resmi composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Konfigurasi PHP untuk production
COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-dimsum.ini

WORKDIR /var/www/html

# 1) Install dependency lebih dulu agar layer ini di-cache
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist

# 2) Salin seluruh source code (lihat .dockerignore)
COPY . .

# 3) Autoload yang dioptimasi + permission folder yang ditulis Laravel
RUN composer dump-autoload --optimize --no-dev \
 && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R ug+rwX storage bootstrap/cache

COPY docker/php/entrypoint.sh /usr/local/bin/dimsum-entrypoint
RUN chmod +x /usr/local/bin/dimsum-entrypoint

EXPOSE 9000

# Healthcheck: PHP-FPM menerima koneksi di port 9000
HEALTHCHECK --interval=10s --timeout=5s --start-period=30s --retries=5 \
  CMD php -r '$s=@fsockopen("127.0.0.1",9000); exit($s ? 0 : 1);'

ENTRYPOINT ["dimsum-entrypoint"]
CMD ["php-fpm"]
