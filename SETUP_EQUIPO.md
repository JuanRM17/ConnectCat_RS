# Guía de Configuración para el Equipo - ConnectCat

Esta guía explica cómo cualquier miembro del equipo puede configurar el proyecto en su máquina local.

## Requisitos Previos

- **Git** instalado
- **PHP 8.1 o superior**
- **Composer**
- **Node.js y npm**
- **MySQL** o **MariaDB**
- **Servidor web** (Apache/Nginx) o Laravel Herd/XAMPP

## Pasos de Configuración

### 1. Clonar el Repositorio

```bash
git clone https://github.com/JuanRM17/ConnectCat_RS.git
cd ConnectCat_RS
```

### 2. Instalar Dependencias de PHP

```bash
composer install
```

### 3. Instalar Dependencias de Node.js

```bash
npm install
```

### 4. Configurar Variables de Entorno

```bash
# Copiar el archivo de ejemplo
copy .env.example .env
```

Editar el archivo `.env` y configurar:

```env
APP_NAME=ConnectCat
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_de_tu_base_de_datos
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

### 5. Generar Key de Laravel

```bash
php artisan key:generate
```

### 6. Crear la Base de Datos

Crear una base de datos en MySQL/MariaDB con el nombre que especificaste en `DB_DATABASE`.

```sql
CREATE DATABASE nombre_de_tu_base_de_datos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 7. Ejecutar Migraciones

```bash
php artisan migrate
```

Si necesitas datos de prueba:

```bash
php artisan migrate:fresh --seed
```

### 8. Crear el Storage Link

```bash
php artisan storage:link
```

### 9. Compilar Assets (Frontend)

Para desarrollo:
```bash
npm run dev
```

O mantener en watch mode:
```bash
npm run watch
```

Para producción:
```bash
npm run build
```

### 10. Iniciar el Servidor

```bash
php artisan serve
```

El proyecto estará disponible en: `http://localhost:8000`

## Actualizar Cambios del Repositorio

Cuando haya nuevos cambios en GitHub:

```bash
# 1. Guardar cambios locales (si los hay)
git stash

# 2. Obtener últimos cambios
git pull origin main

# 3. Actualizar dependencias (si hay cambios en composer.json o package.json)
composer install
npm install

# 4. Ejecutar nuevas migraciones (si las hay)
php artisan migrate

# 5. Recompilar assets
npm run build

# 6. Restaurar cambios locales (si usaste stash)
git stash pop
```

## Solución de Problemas Comunes

### Error: "Permission denied" en storage

```bash
# Windows (PowerShell como administrador)
icacls storage /grant Users:F /t
icacls bootstrap\cache /grant Users:F /t

# Linux/Mac
chmod -R 775 storage bootstrap/cache
chown -R $USER:www-data storage bootstrap/cache
```

### Error: "SQLSTATE[HY000] [1049] Unknown database"

- Verifica que la base de datos existe
- Revisa las credenciales en `.env`
- Asegúrate de que MySQL/MariaDB esté corriendo

### Error: "No application encryption key has been specified"

```bash
php artisan key:generate
```

### Vite Manifest Not Found

```bash
npm install
npm run build
```

## Estructura del Proyecto

```
ConnectCat_RS/
├── app/
│   ├── Http/Controllers/
│   │   ├── PostController.php       # Publicaciones
│   │   ├── LikeController.php       # Sistema de likes
│   │   ├── CommentController.php    # Sistema de comentarios
│   │   ├── FollowController.php     # Sistema de seguimiento
│   │   └── ProfileController.php    # Perfiles de usuario
│   └── Models/
│       ├── User.php
│       ├── Publicacion.php
│       ├── Like.php
│       └── Comentario.php
├── resources/
│   └── views/
│       ├── feed.blade.php           # Feed principal
│       ├── profile.blade.php        # Perfil de usuario
│       └── components/              # Componentes reutilizables
└── routes/
    └── web.php                      # Rutas de la aplicación
```

## Funcionalidades Implementadas

✅ Sistema de autenticación (registro/login)  
✅ Creación de publicaciones  
✅ Sistema de likes  
✅ Sistema de comentarios  
✅ Sistema de seguimiento (follow/unfollow)  
✅ Búsqueda de usuarios  
✅ Perfil de usuario con tabs  
✅ Mensajería directa  

## Comandos Útiles

```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Ver rutas
php artisan route:list

# Ver migraciones pendientes
php artisan migrate:status

# Rollback última migración
php artisan migrate:rollback

# Crear nuevo controlador
php artisan make:controller NombreController

# Crear nuevo modelo
php artisan make:model NombreModelo -m
```

## Contacto de Soporte

Si tienes problemas, contacta al equipo de desarrollo o revisa la documentación oficial de Laravel: https://laravel.com/docs
