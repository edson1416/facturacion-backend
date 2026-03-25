# 🚀 Facturacion Backend - Edson Sarmiento

Este es el núcleo de procesamiento y API para el sistema de facturación, desarrollado con **Laravel 11**. Se encarga de la gestión de comprobantes, clientes, productos y la lógica de cálculos tributarios.

---

## 🛠️ Stack Tecnológico

* **Framework:** Laravel 11 (PHP 8.2+)
* **Motor de Plantillas:** Blade (para reportes y facturas PDF)
* **Base de Datos:** PostgreSQL
* **Gestión de Dependencias:** Composer

---

## 📋 Características Principales

* **Gestión de Comprobantes:** Generación de facturas, créditos fiscales y notas de crédito.
* **Catálogo de Inventario:** Administración de productos o servicios.
* **Cálculos Automáticos:** Manejo de IVA, retenciones de ley y descuentos aplicables.
* **Generación de Documentos:** Exportación de facturas en formato PDF mediante vistas de Blade.
* **Notificacion via correo:** Notificación a clientes sobre sus facturas.
* **Seguridad:** Validación de datos estricta y autenticación de usuarios.

---

## ⚙️ Instalación y Configuración

Sigue estos pasos para configurar el entorno de desarrollo local:

### 1. Clonar el repositorio
```bash
git clone [https://github.com/tu-usuario/proyecto-facturacion.git](https://github.com/tu-usuario/proyecto-facturacion.git)
cd proyecto-facturacion
```
### 2. Instalar dependencias
```bash
composer install
```

### 3. Configuración de variables de entorno
Copia el archivo de ejemplo y configura tus credenciales de PostgreSQL.
```bash
cp .env.example .env
```

Asegúrate de tener configurada tu base de datos en el archivo .env:
```text
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nombre_tu_db
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

### 4. Generar clave y ejecutar migraciones
```bash
php artisan key:generate
php artisan migrate --seed
```

### 5. Iniciar servidor
```bash
php artisan serve
```
