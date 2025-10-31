Proyecto de practica (Blog):
Ver https://www.youtube.com/watch?v=nKtJEezp7WI&t=917s para mas info

---

# Blog Backend - Laravel 12 + Spatie Permissions

Backend API REST para un blog con sistema de autenticación, roles y permisos usando Laravel 12 y Spatie Laravel Permission.

## Características

-   Autenticación con Laravel Sanctum
-   Sistema de roles y permisos con Spatie
-   Gestión de usuarios (CRUD)
-   Gestión de posts (CRUD)
-   Manejo de excepciones personalizado
-   Validaciones en español
-   Políticas de autorización

## Roles y Permisos

### Roles

-   **super-admin**: Acceso completo a todo el sistema
-   **user**: Acceso a gestión de posts (sin acceso a gestión de usuarios)

### Permisos

**Usuarios:**

-   ver usuarios
-   crear usuarios
-   editar usuarios
-   eliminar usuarios

**Posts:**

-   ver posts
-   crear posts
-   editar posts
-   eliminar posts

## Instalación

### 1. Instalar dependencias

\`\`\`bash
composer install
\`\`\`

### 2. Configurar variables de entorno

Copia el archivo `.env.example` a `.env` y configura tu base de datos:

\`\`\`bash
cp .env.example .env
\`\`\`

### 3. Generar clave de aplicación

\`\`\`bash
php artisan key:generate
\`\`\`

### 4. Ejecutar migraciones y seeders

\`\`\`bash
php artisan migrate:fresh --seed
\`\`\`

Este comando:

-   Eliminará todas las tablas existentes
-   Creará las tablas nuevamente
-   Poblará la base de datos con datos de prueba

### 5. Iniciar servidor

\`\`\`bash
php artisan serve
\`\`\`

## Usuarios de Prueba

Después de ejecutar los seeders, tendrás estos usuarios disponibles:

| Email             | Contraseña | Rol         |
| ----------------- | ---------- | ----------- |
| admin@admin.com   | 12345678   | super-admin |
| user@user.com     | 12345678   | user        |
| maria@example.com | 12345678   | user        |

## Endpoints de la API

### Autenticación

\`\`\`
POST /api/register - Registrar nuevo usuario
POST /api/login - Iniciar sesión
POST /api/logout - Cerrar sesión (requiere auth)
GET /api/user - Obtener usuario autenticado (requiere auth)
PUT /api/user/profile - Actualizar perfil (requiere auth)
\`\`\`

### Usuarios (requiere permisos)

\`\`\`
GET /api/users - Listar usuarios (requiere: ver usuarios)
POST /api/users - Crear usuario (requiere: crear usuarios)
GET /api/users/{id} - Ver usuario (requiere: ver usuarios o ser el mismo usuario)
PUT /api/users/{id} - Actualizar usuario (requiere: editar usuarios o ser el mismo usuario)
DELETE /api/users/{id} - Eliminar usuario (requiere: eliminar usuarios)
PUT /api/users/{id}/role - Cambiar rol de usuario (solo super-admin)
\`\`\`

### Posts (requiere autenticación)

\`\`\`
GET /api/posts - Listar posts (requiere: ver posts)
POST /api/posts - Crear post (requiere: crear posts)
GET /api/posts/{id} - Ver post (requiere: ver posts)
PUT /api/posts/{id} - Actualizar post (requiere: editar posts + ser dueño)
DELETE /api/posts/{id} - Eliminar post (requiere: eliminar posts + ser dueño)
GET /api/my-posts - Listar mis posts (requiere auth)
\`\`\`

### Roles y Permisos

\`\`\`
GET /api/roles - Listar roles con permisos (requiere auth)
GET /api/permissions - Listar permisos disponibles (requiere auth)
\`\`\`

## Ejemplos de Uso

### Registro

\`\`\`bash
curl -X POST http://localhost:8000/api/register \
 -H "Content-Type: application/json" \
 -d '{
"name": "Juan Pérez",
"email": "juan@example.com",
"password": "12345678",
"password_confirmation": "12345678"
}'
\`\`\`

### Login

\`\`\`bash
curl -X POST http://localhost:8000/api/login \
 -H "Content-Type: application/json" \
 -d '{
"email": "admin@admin.com",
"password": "12345678"
}'
\`\`\`

### Crear Post (con token)

\`\`\`bash
curl -X POST http://localhost:8000/api/posts \
 -H "Content-Type: application/json" \
 -H "Authorization: Bearer TU_TOKEN_AQUI" \
 -d '{
"title": "Mi primer post",
"content": "Este es el contenido de mi post"
}'
\`\`\`

### Listar Usuarios (con token de super-admin)

\`\`\`bash
curl -X GET http://localhost:8000/api/users \
 -H "Authorization: Bearer TU_TOKEN_AQUI"
\`\`\`

## Manejo de Errores

La API devuelve respuestas JSON consistentes:

### Éxito (200, 201)

\`\`\`json
{
"success": true,
"data": { ... },
"message": "Operación exitosa"
}
\`\`\`

### Error de Validación (422)

\`\`\`json
{
"success": false,
"message": "Error de validación",
"errors": {
"email": ["El email ya está registrado."]
}
}
\`\`\`

### Error de Autorización (403)

\`\`\`json
{
"success": false,
"message": "No tienes permiso para realizar esta acción.",
"error": "Forbidden"
}
\`\`\`

### No Autenticado (401)

\`\`\`json
{
"success": false,
"message": "No autenticado. Por favor inicia sesión.",
"error": "Unauthenticated"
}
\`\`\`

### Recurso No Encontrado (404)

\`\`\`json
{
"success": false,
"message": "Recurso no encontrado.",
"error": "Not Found"
}
\`\`\`

## Estructura del Proyecto

\`\`\`
app/
├── Exceptions/
│ └── Handler.php # Manejo centralizado de excepciones
├── Http/
│ └── Controllers/
│ ├── AuthController.php # Autenticación
│ ├── UserController.php # Gestión de usuarios
│ ├── PostController.php # Gestión de posts
│ └── RoleController.php # Consulta de roles y permisos
├── Models/
│ ├── User.php # Modelo de usuario
│ └── Post.php # Modelo de post
├── Policies/
│ ├── UserPolicy.php # Políticas de autorización de usuarios
│ └── PostPolicy.php # Políticas de autorización de posts
└── Providers/
└── AuthServiceProvider.php # Registro de políticas

database/
└── seeders/
├── DatabaseSeeder.php # Seeder principal
├── RolePermissionSeeder.php # Roles y permisos
├── UserSeeder.php # Usuarios de prueba
└── PostSeeder.php # Posts de prueba

routes/
└── api.php # Rutas de la API
\`\`\`

## Notas Importantes

1. **Nombres de permisos**: Todos los permisos usan minúsculas para consistencia
2. **Autorización**: Se usa `Gate::authorize()` en lugar de `authorizeResource()` para mejor control
3. **Validaciones**: Todos los mensajes de validación están en español
4. **Tokens**: Los tokens de Sanctum no expiran por defecto
5. **CORS**: Configura CORS en `config/cors.php` para tu frontend React

## Resetear Base de Datos

Si necesitas resetear la base de datos con datos frescos:

\`\`\`bash
php artisan migrate:fresh --seed
\`\`\`

Este comando eliminará todos los datos y creará nuevos usuarios y posts de prueba.

## Tecnologías

-   Laravel 12
-   Laravel Sanctum (autenticación)
-   Spatie Laravel Permission (roles y permisos)
-   MySQL/PostgreSQL/SQLite (base de datos)

## Licencia

Este proyecto es de código abierto y está disponible bajo la licencia MIT.
