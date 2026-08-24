# Despliegue de Kinesia

## Infraestructura mínima

- PHP 8.3 con extensiones de Laravel, Composer 2 y Node.js 20 o superior.
- MySQL 8, Redis, almacenamiento S3 compatible, SMTP y HTTPS válido.
- Nginx o Apache apuntando exclusivamente a `public/`.
- Un worker de colas supervisado y el scheduler de Laravel ejecutado cada minuto.

## Primera instalación

1. Copiar `.env.production.example` a `.env`, completar secretos y generar `APP_KEY` con `php artisan key:generate`.
2. Ejecutar `composer install --no-dev --classmap-authoritative` y `npm ci && npm run build`.
3. Ejecutar `php artisan migrate --force`.
4. Crear el enlace de archivos con `php artisan storage:link` si se utiliza disco público.
5. Ejecutar `php artisan optimize` y reiniciar los workers con `php artisan queue:restart`.
6. Verificar `GET /up`, login, creación de un turno y acceso del paciente.

## Operación

- Worker: `php artisan queue:work --sleep=3 --tries=3 --max-time=3600` bajo Supervisor o systemd.
- Scheduler: ejecutar `php artisan schedule:run` cada minuto mediante cron.
- Respaldar diariamente MySQL y los objetos del almacenamiento; comprobar restauraciones periódicamente.
- Centralizar logs y alertar por respuestas 5xx, caída de `/up`, colas acumuladas y espacio disponible.
- Rotar secretos, usar un usuario MySQL exclusivo y no exponer Redis ni la base de datos a Internet.

## Actualización y rollback

Antes de actualizar, generar un respaldo y activar mantenimiento con `php artisan down --retry=60`. Instalar dependencias, compilar, migrar con `--force`, ejecutar `php artisan optimize`, reiniciar colas y finalizar con `php artisan up`. Para volver atrás, restaurar la versión anterior del código y la copia de base de datos si la migración no es compatible hacia atrás.

## Verificación previa

```bash
php artisan test
npm run build
vendor/bin/pint --test
php artisan about --only=environment
```

En producción deben mantenerse `APP_ENV=production`, `APP_DEBUG=false`, cookies seguras, HTTPS y permisos de escritura limitados a `storage/` y `bootstrap/cache/`.
