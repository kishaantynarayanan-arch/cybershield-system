#!/bin/bash

set -e

echo "=========================================="
echo "CyberShield Railway startup"
echo "=========================================="

echo "Checking ClamAV installation..."

if command -v clamscan >/dev/null 2>&1; then
    echo "ClamAV found:"
    clamscan --version || true
else
    echo "ERROR: clamscan is not installed."
fi

echo "------------------------------------------"
echo "Preparing ClamAV virus database..."
echo "------------------------------------------"

mkdir -p /var/lib/clamav

if command -v freshclam >/dev/null 2>&1; then
    echo "Running freshclam..."

    freshclam || {
        echo "WARNING: freshclam update failed."
        echo "Checking whether an existing database is available..."
    }
else
    echo "WARNING: freshclam command was not found."
fi

echo "------------------------------------------"
echo "ClamAV database contents:"
echo "------------------------------------------"

ls -lah /var/lib/clamav || true

echo "------------------------------------------"
echo "Laravel preparation"
echo "------------------------------------------"

php artisan config:clear || true
php artisan cache:clear || true
php artisan route:clear || true
php artisan view:clear || true

echo "------------------------------------------"
echo "Starting Laravel / Railway"
echo "------------------------------------------"

exec php artisan serve \
    --host=0.0.0.0 \
    --port="${PORT:-8080}"
