# SAE QR

Sistema de Asistencia Escolar mediante Códigos QR Dinámicos.

## Requisitos

- PHP ^8.2
- Composer
- MySQL / MariaDB

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
```
