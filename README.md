# Minibiblioteca (Fase 1)

Aplicación Laravel para gestionar el catálogo de una biblioteca de barrio. En esta fase solo existe el usuario administrador, que inicia sesión y da de alta autores y libros.

- **Repositorio:** https://github.com/igargon2703/biblioteca
- **Aplicación en funcionamiento:** https://dwesnacho.hopto.org/laraveles/biblioteca/public

## Requisitos
- PHP 8.3 o superior y Composer
- Node.js y npm
- MySQL

## Instalación

1. Clonar el repositorio e instalar dependencias:
   ```bash
   git clone https://github.com/igargon2703/biblioteca.git
   cd biblioteca
   composer install
   npm install
   npm run build
   ```

2. Crear el archivo de configuración y la clave de la aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Crear la base de datos y un usuario MySQL (dentro de `sudo mysql`):
   ```sql
   CREATE DATABASE biblioteca;
   CREATE USER 'biblioteca'@'localhost' IDENTIFIED BY 'contraseña_mysql';
   GRANT ALL PRIVILEGES ON biblioteca.* TO 'biblioteca'@'localhost';
   FLUSH PRIVILEGES;
   ```

4. Editar `.env` con los datos de la base de datos y del administrador:
   ```
   APP_LOCALE=es
   APP_FALLBACK_LOCALE=es

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=biblioteca
   DB_USERNAME=biblioteca
   DB_PASSWORD=contraseña_mysql

   ADMIN_NAME=Administrador
   ADMIN_EMAIL=admin@biblioteca.test
   ADMIN_PASSWORD=admin1234
   ```

5. Crear las tablas y el usuario administrador:
   ```bash
   php artisan migrate --seed
   ```

6. En el servidor, dar permisos a las carpetas de escritura:
   ```bash
   sudo chown -R ubuntu:www-data .
   sudo chmod -R 775 storage bootstrap/cache
   ```

## Administrador de pruebas

| Campo | Valor |
|---|---|
| Email | admin@biblioteca.test |
| Contraseña | 1234 |

