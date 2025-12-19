#!/bin/bash
set -e

composer install --no-interaction
# Ждём пока база MySQL станет доступна
echo "Waiting for database..."
sleep 20

# Применяем миграции
echo "Applying migrations..."
php /app/yii migrate --interactive=0

# Запускаем Apache в foreground
apache2-foreground
