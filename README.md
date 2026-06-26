# 🏥 Clínica — CRUD de Servicios (Laravel 10/11)

Sistema de gestión de servicios médicos construido con **Laravel** y **Bootstrap 5**.

---

## 📋 Requisitos

- PHP >= 8.1
- Composer
- MySQL 5.7+ / MariaDB 10.3+
- Servidor web: Apache o Nginx (o `php artisan serve` para desarrollo)

---

## 🚀 Instalación paso a paso

### 1. Descomprimir el proyecto
```bash
unzip clinica.zip -d clinica
cd clinica
```

### 2. Instalar dependencias
```bash
composer install
```

### 3. Configurar variables de entorno
```bash
cp .env.example .env
```

Editar el archivo `.env` con los datos de tu base de datos:
```
DB_DATABASE=clinica
DB_USERNAME=root
DB_PASSWORD=tu_password
```

### 4. Generar clave de la aplicación
```bash
php artisan key:generate
```

### 5. Crear la base de datos
En MySQL, crear la base de datos:
```sql
CREATE DATABASE clinica CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Ejecutar migraciones
```bash
php artisan migrate
```

### 7. (Opcional) Cargar datos de ejemplo
```bash
php artisan db:seed
```

### 8. Iniciar servidor de desarrollo
```bash
php artisan serve
```

Luego abre el navegador en: **http://localhost:8000**

---

## ✅ Funcionalidades del CRUD

| Operación        | Ruta                        | Descripción                        |
|------------------|-----------------------------|------------------------------------|
| Listar           | GET /servicios              | Tabla con filtros y paginación     |
| Crear            | GET /servicios/create       | Formulario de registro             |
| Guardar          | POST /servicios             | Almacena el nuevo servicio         |
| Ver detalle      | GET /servicios/{id}         | Información completa               |
| Editar           | GET /servicios/{id}/edit    | Formulario de edición              |
| Actualizar       | PUT /servicios/{id}         | Guarda los cambios                 |
| Eliminar         | DELETE /servicios/{id}      | Elimina el registro                |
| Activar/Inactivar| PATCH /servicios/{id}/toggle-estado | Cambia el estado          |

---

## 🗃️ Estructura de la tabla `servicios`

| Campo                      | Tipo           | Descripción                              |
|----------------------------|----------------|------------------------------------------|
| id                         | BIGINT (PK, AI)| Autoincremental                          |
| codigo                     | VARCHAR(20)    | Único, obligatorio                       |
| nombre                     | VARCHAR(500)   | Obligatorio                              |
| estado                     | BOOLEAN        | true=Activo, false=Inactivo              |
| requiere_autorizacion      | BOOLEAN        | Default: false                           |
| tipo_servicio              | ENUM           | Ambulatorio/Hospitalario/Urgencia/Domiciliario |
| es_vacuna                  | BOOLEAN        | Default: false                           |
| fecha_registro             | DATE           | Fecha actual por defecto                 |
| fecha_ultima_actualizacion | TIMESTAMP      | Se actualiza en cada edición             |
| sexo_aplica                | TINYINT        | 0=Todos, 1=Masculino, 10=Femenino        |
| created_at / updated_at    | TIMESTAMP      | Laravel timestamps                       |

---

## 📁 Estructura del proyecto

```
clinica/
├── app/
│   ├── Http/Controllers/ServicioController.php
│   └── Models/Servicio.php
├── database/
│   ├── migrations/
│   └── seeders/DatabaseSeeder.php
├── resources/views/
│   ├── layouts/app.blade.php
│   └── servicios/
│       ├── index.blade.php
│       ├── create.blade.php
│       ├── edit.blade.php
│       └── show.blade.php
├── routes/web.php
└── .env.example
```

---

## 🛠️ Tecnologías usadas

- **Laravel 10/11** — Framework PHP
- **Bootstrap 5.3** — UI/CSS
- **Bootstrap Icons** — Iconografía
- **MySQL** — Base de datos

---

> Proyecto académico — CRUD básico de servicios clínicos sin módulo de autenticación.
