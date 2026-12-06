#!/bin/sh
# Creates the schema and loads the demo data on first start, then applies pending migrations.
set -e
cd /var/www/html
php bin/reset.php --if-empty
php bin/migrate.php
exec docker-php-entrypoint "$@"
