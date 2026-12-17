# Image Nginx berisi konfigurasi dan file statis (folder public)
FROM nginx:1.27-alpine

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY public /var/www/html/public

EXPOSE 80

# Healthcheck: halaman /up milik Laravel (melewati Nginx -> PHP-FPM)
HEALTHCHECK --interval=10s --timeout=5s --start-period=20s --retries=5 \
  CMD wget -q -O /dev/null http://127.0.0.1/up || exit 1
