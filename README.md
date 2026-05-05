
# Laboratorio 2: Implementación de Sistema CRUD con Framework Laravel

## 📘 Información Académica
- **Institución:** Universidad Tecnológica de Panamá  
- **Facultad:** Facultad de Ingeniería de Sistemas Computacionales  
- **Carrera:** Licenciatura en Desarrollo de Software  
- **Asignatura:** Desarrollo de Software VII  
- **Docente:** Ing. Irina Fong  
- **Estudiante:** Samuel Ojo  

---

## 📖 Descripción del Proyecto
Este repositorio contiene la implementación de un sistema de gestión de productos desarrollado bajo el patrón de arquitectura **Modelo-Vista-Controlador (MVC)**.  
El proyecto demuestra la integración entre **Laravel** y **MySQL**, optimizando tiempos de desarrollo mediante generadores de código y herramientas de gestión de dependencias para el frontend.

---

## ⚙️ Requisitos del Sistema
Para ejecutar correctamente este proyecto, se requiere el siguiente entorno:

- PHP >= 8.1  
- Composer (Gestor de dependencias de PHP)  
- Node.js & NPM (Gestor de paquetes para frontend)  
- Servidor Web (WAMP Server recomendado)  
- Motor de Base de Datos MySQL  

---

## 🛠️ Configuración del Entorno de Desarrollo

### 1. Instalación de Dependencias
Descargue el repositorio y ejecute en la raíz del proyecto:
```bash
composer install
npm install
```

### 2. Configuración de Variables de Entorno
Edite el archivo `.env` con las credenciales de su servidor local. Ejemplo (WAMP Server en puerto 3309):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3309
DB_DATABASE=crud_rapido
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Compatibilidad en Migraciones
En `app/Providers/AppServiceProvider.php` se incluyó la siguiente definición para asegurar compatibilidad de índices:

```php
use Illuminate\Support\Facades\Schema;

public function boot(): void {
    Schema::defaultStringLength(191);
}
```

---

## 🗂️ Estructura de la Entidad Producto
La tabla **products** contiene los siguientes atributos:

- `id`: Clave primaria autoincremental  
- `description`: String para el nombre detallado  
- `price`: Decimal (8,2) para el valor comercial  
- `stock`: Integer para el balance de inventario  
- `timestamps`: Campos `created_at` y `updated_at`  

---

## 🚀 Metodología de Desarrollo

### Generación de Lógica de Negocio
- Se utilizó el paquete **ibex/crud-generator** para crear la estructura base del controlador y vistas.  
- Se realizó refactorización manual en `resources/views/product/` para mapear correctamente los atributos.

### Gestión de Activos de Frontend
- Diseño visual con **Bootstrap 5**.  
- Compilación y enlace de estilos mediante **Vite**:

```bash
# Entorno de desarrollo
npm run dev

# Entorno de producción
npm run build
```

---

## ▶️ Ejecución de la Aplicación
1. Configure la base de datos y ejecute las migraciones:
```bash
php artisan migrate
```

2. Inicie el servidor de desarrollo:
```bash
php artisan serve
```

3. Acceda a la interfaz de gestión de productos en:  
[http://127.0.0.1:8000/products](http://127.0.0.1:8000/products)
