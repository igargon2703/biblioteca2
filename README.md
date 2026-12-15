# Minibiblioteca (Fase 2)

Aplicación Laravel para gestionar el catálogo de una biblioteca de barrio. Parte de la fase 1 (gestión de autores y libros por el administrador) y añade el registro de lectores, un catálogo público y una zona personal para editar el perfil.

- **Repositorio:** https://github.com/igargon2703/biblioteca2
- **Aplicación en funcionamiento:** https://dwesnacho.hopto.org/laraveles/biblioteca2/public

## Requisitos
- PHP 8.3 o superior y Composer
- Node.js y npm
- MySQL

## Instalación

1. Clonar el repositorio e instalar dependencias:
   ```bash
   git clone https://github.com/igargon2703/biblioteca2.git
   cd biblioteca2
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

7. Crear el lector de pruebas: entrar en `/register` y registrarse con los datos de la tabla de abajo. Todo usuario registrado queda con el rol `lector`.

## Usuarios de prueba

Contraseñas inventadas solo para esta práctica.

| Tipo | Email | Contraseña |
|---|---|---|
| Administrador | admin@biblioteca.test | admin1234 |
| Lector | lector@biblioteca.test | lector1234 |

## Qué ve y hace cada tipo de usuario

| Funcionalidad | Visitante | Lector | Administrador |
|---|:---:|:---:|:---:|
| Ver la portada | ✅ | ✅ | ✅ |
| Ver el listado del catálogo | ✅ | ✅ | ✅ |
| Registrarse | ✅ | — | — |
| Ver el detalle de un libro | ❌ (invitación a iniciar sesión) | ✅ | ✅ |
| Mi cuenta (nombre, correo y rol) | ❌ | ✅ | ✅ |
| Editar perfil (nombre, correo y contraseña) | ❌ | ✅ | ✅ |
| Panel de administración | ❌ | ❌ (403) | ✅ |
| Dar de alta autores y libros | ❌ | ❌ (403) | ✅ |

## Mejoras incluidas
- Mensaje de bienvenida en Mi cuenta tras registrarse.
- Contador de libros por autor en el catálogo.