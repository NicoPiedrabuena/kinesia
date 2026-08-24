# Kinesia

Base del MVP SaaS para profesionales kinesiólogos y sus pacientes. Monolito Laravel 12 con Vue 3, Inertia, Tailwind, Sanctum y Spatie Permission.

## Requisitos

- PHP 8.3 objetivo (Laravel 12 permite PHP 8.2 para desarrollo)
- Composer 2, Node.js 20+, MySQL 8 y Redis

## Puesta en marcha

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
php artisan serve
```

Configurar MySQL, Redis y S3 compatible en `.env`. En producción, ejecutar `php artisan queue:work` bajo Supervisor o equivalente y servir mediante Nginx + PHP-FPM.

## Validación

```bash
php artisan test
npm run build
./vendor/bin/pint --test
```

Los tests usan SQLite en memoria según `phpunit.xml`, sin depender de MySQL o Redis locales.

## Alcance actual

MVP clínico en desarrollo con autenticación, perfiles, roles y permisos, y áreas profesional/paciente aisladas. Incluye gestión de pacientes, evaluaciones, evoluciones clínicas, biblioteca de ejercicios, creación y asignación de rutinas, ejecución y feedback del paciente, métricas del dashboard, seguimiento profesional y progreso del paciente.

También incluye agenda de turnos con control de superposiciones, calendario del paciente y ficha de contacto del profesional. La API Sanctum actual solamente expone el usuario autenticado; la experiencia principal se sirve mediante Vue e Inertia.

La preparación y lista de verificación para producción se documentan en [DEPLOYMENT.md](DEPLOYMENT.md). Antes de un despliegue real se deben completar credenciales, infraestructura, backups y monitoreo del entorno elegido.
