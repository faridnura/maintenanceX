#!/usr/bin/env bash
# Jalankan di server sebagai user deploy: bash deploy/deploy.sh
# Prasyarat: PHP 8.3+, Composer, MySQL/MariaDB, .env produksi sudah terisi.
set -euo pipefail
cd /var/www/maintenance-x

php artisan down --retry=30 || true
composer install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart || true        # worker memuat kode baru
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R ug+rwX storage bootstrap/cache
php artisan up
echo "Selesai. Cek: https://\$(grep APP_URL .env | cut -d/ -f3)/up"
