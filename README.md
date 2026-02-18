# Control Recargas

Sistema web para gestionar recargas telefónicas de Tigo y Claro en Honduras. Permite registrar ventas, controlar el saldo disponible por operadora y consultar reportes de rendimiento.

## Roles

- **Admin**: gestiona productos, ventas, usuarios, entradas de saldo y reportes
- **Vendedor**: registra ventas y consulta el saldo disponible

## Stack

Laravel 12, Blade, Tailwind CSS, Alpine.js, MySQL

## Instalacion

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
```
