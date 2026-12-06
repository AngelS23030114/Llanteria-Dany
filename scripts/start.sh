
#!/bin/sh
# Script que Render ejecuta cada vez que arranca el servicio
set -e

echo "==> Limpiando configuración"
php artisan config:clear

echo "==> Ejecutando migraciones"
php artisan migrate --force

echo "==> Actualizando roles y permisos"
php artisan db:seed --class=RolePermissionSeeder --force

# Los datos iniciales solo se cargan si la base de datos está vacía
PRODUCTOS=$(php artisan tinker --execute='echo \App\Models\Producto::count();' | tail -n 1)

if [ "$PRODUCTOS" = "0" ]; then
    echo "==> Base de datos vacía: cargando datos iniciales"
    php artisan db:seed --force
fi

echo "==> Generando la documentación de Swagger"
php artisan l5-swagger:generate

echo "==> Guardando configuración en caché"
php artisan config:cache

echo "==> Iniciando servidor en el puerto ${PORT:-10000}"
exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
