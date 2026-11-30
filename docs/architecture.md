# Architecture and Technical Documentation

## 1. System Overview

Sistema de Turismo (Manos de la Pachamama) is a web-based tourism management application designed to manage tourist activities, adventure packages, dining and ticket reservations, user registrations, and order management with transactional inventory control and PDF reporting.

The system is built with native PHP and MySQL, structured around the Model-View-Controller (MVC) architectural design pattern, secured with parameterized queries (prepared statements), BCRYPT password hashing, and role-based session access controls.

## 2. Architecture Patterns

The application follows a modular MVC architecture:

```mermaid
graph TD
    Client["Browser Client"]
    Router["Front Controller (Controlador/Controlador.php)"]
    Auth["Auth Middleware (Config/Sesion.php)"]
    DBConn["Database Adapter (Config/Conexion.php)"]
    Views["Presentation Layer (Vista/*.php)"]
    Models["Business Logic & Data Access (Modelo/*.php)"]
    MySQL[("MySQL Database (turismo)")]
    PDFEngine["PDF Generation (Fpdf)"]

    Client -->|HTTP Request| Router
    Client -->|Form Action / Direct Action| Models
    Router --> Auth
    Auth --> DBConn
    DBConn --> MySQL
    Router --> Views
    Views --> Models
    Models --> DBConn
    Models --> PDFEngine
```

### 2.1 Model-View-Controller Separation

1. **Routing Layer (`Controlador/`)**:
   - `Controlador/Controlador.php`: Dispatches incoming requests via strict integer whitelist routing to prevent directory traversal and unauthorized script execution.

2. **Configuration and Infrastructure Layer (`Config/`)**:
   - `Config/Conexion.php`: Centralized database connection supporting `.env` environment variables, UTF-8 (`utf8mb4`) character encoding, and error logging.
   - `Config/LoginBD.php`: Legacy compatibility wrapper pointing to `Conexion.php`.
   - `Config/Sesion.php`: Centralized session lifecycle manager and role-based authentication middleware (`verificarSesion()`, `verificarAdmin()`, `esAdmin()`, `estaAutenticado()`).

3. **Domain & Business Logic Layer (`Modelo/`)**:
   - `Modelo/actividades.php`: Handles tourism activity creation with sanitized file uploads for primary images, gallery sets, and video embeds.
   - `Modelo/carrito.php`: Executes user checkouts with ACID transactions (`mysqli_begin_transaction`), row-level stock locks (`SELECT ... FOR UPDATE`), inventory validation, and structured JSON order logging.
   - `Modelo/ingreso.php`: Administrative service registration with image upload handling and parameterized inserts.
   - `Modelo/modificar.php`: Administrative service updates with input sanitization and parameterized updates.
   - `Modelo/Eliminar.php`: Administrative service deletion with role verification.
   - `Modelo/EdiyMod.php`: Service catalog search with parameterized `LIKE` operators and dynamic card rendering.
   - `Modelo/editarP.php`: User profile updater with profile picture uploads and parameterized updates.
   - `Modelo/perfil.php`: Profile details component with XSS output escaping.
   - `Modelo/servicios.php`: Catalog display component with real-time stock checks and shopping cart state management.
   - Reporting Models (`ReporteActividades.php`, `ReporteComidas.php`, `ReporteDetalleCompra.php`, `ReporteEntradasVend.php`, `ReporteServicioTop.php`, `ReporteUsuarios.php`): PDF generation components based on FPDF.

4. **Presentation Layer (`Vista/`)**:
   - User interfaces for home catalog (`contenido.php`), service listings (`Mservicios.php`), activity blogs (`M_Actividades.php`, `blogactividad.php`), administrative panels (`Reservas.php`, `Edid_Mod.php`, `Actividades.php`, `reportes.php`), and profile management (`PerfilU.php`, `EditarPerfil.php`).

## 3. Security Architecture

### 3.1 Authentication & Password Hashing
- Passwords are encrypted using PHP native BCRYPT algorithm (`password_hash($password, PASSWORD_BCRYPT)`).
- Login verifies credentials via `password_verify()`. If an existing account uses legacy plaintext, the password verifies and automatically upgrades the database hash to BCRYPT.

### 3.2 SQL Injection Prevention
- All user inputs across authentication, services, activities, purchases, and reporting are handled using parameterized prepared statements (`mysqli_prepare`, `mysqli_stmt_bind_param`, `mysqli_stmt_execute`).
- Raw string concatenations inside SQL queries have been eliminated.

### 3.3 Concurrency Control & Atomic Transactions
- The checkout handler in `Modelo/carrito.php` wraps all operations in an atomic transaction:
  1. `mysqli_begin_transaction($conn)`
  2. Queries service rows with row-level locking: `SELECT stock_disponible, precio, nombre FROM servicios WHERE id_servicio = ? FOR UPDATE`
  3. Verifies that available stock is greater than or equal to the requested quantity.
  4. Decrements stock: `UPDATE servicios SET stock_disponible = stock_disponible - ? WHERE id_servicio = ?`
  5. Inserts purchase record into `compras` table with total sum and JSON details.
  6. Calls `mysqli_commit($conn)` on success, or `mysqli_rollback($conn)` upon any validation or database exception.

### 3.4 Cross-Site Scripting (XSS) Mitigation
- Dynamic output in views, query parameters, and profile values are sanitized with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.

### 3.5 Role-Based Access Control (RBAC)
- Views and administrative endpoints verify user credentials and role claims:
  - Standard users: Can browse services, read activities, purchase items, view profile, and download their personal purchase history.
  - Administrators: Full access including service creation, service editing/deletion, activity publishing, and system-wide report exports.

## 4. Database Architecture

### 4.1 Schema Definition (`BaseDatos/schema.sql`)

```mermaid
erDiagram
    usuarios ||--o{ compras : places
    actividades ||--o{ imagenes_actividad : contains
    actividades ||--o{ videos_actividad : contains
    servicios ||--o{ compras : referenced_in

    usuarios {
        int id_user PK
        varchar usuario UK
        varchar rango
        longblob fotoU
        varchar contra
        varchar Nombre
        varchar apellido
        varchar correo UK
        varchar cedula
        varchar telefono
        varchar direccion
    }

    servicios {
        int id_servicio PK
        longblob imagen
        varchar nombre
        varchar descripcion
        decimal precio
        int stock_disponible
        varchar tipoS
    }

    actividades {
        int id_actividad PK
        varchar tituloAct
        text descripcion_A
        text normas_A
        longblob imagen_A
    }

    imagenes_actividad {
        int id_imagen PK
        int id_actividad FK
        longblob imagen
    }

    videos_actividad {
        int id_video PK
        int id_actividad FK
        varchar video_url
    }

    compras {
        int id_compra PK
        int id_user FK
        decimal total
        timestamp fecha_compra
        text detalles
    }
```

## 5. Directory Structure

```
Sistema-de-Turismo/
|-- Actividades/                 # Uploaded activity images and video storage (.gitkeep)
|-- BaseDatos/
|   `-- schema.sql               # MySQL DDL with schema and initial seed data
|-- Config/
|   |-- Conexion.php             # Centralized database connection with .env support
|   |-- LoginBD.php              # Legacy database wrapper
|   `-- Sesion.php               # Session and authentication middleware
|-- Controlador/
|   `-- Controlador.php          # Whitelist router
|-- Fpdf/                        # FPDF library for PDF document generation
|-- Img/                         # Uploaded service images
|-- Modelo/                      # Business logic, transactions, and report models
|   |-- actividades.php
|   |-- carrito.php
|   |-- editarP.php
|   |-- EdiyMod.php
|   |-- Eliminar.php
|   |-- ingreso.php
|   |-- modificar.php
|   |-- perfil.php
|   |-- ReporteActividades.php
|   |-- ReporteComidas.php
|   |-- ReporteDetalleCompra.php
|   |-- ReporteEntradasVend.php
|   |-- ReporteServicioTop.php
|   |-- ReporteUsuarios.php
|   `-- servicios.php
|-- Vista/                       # Presentation layer and user interfaces
|   |-- Actividades.php
|   |-- blogactividad.php
|   |-- Contactanos.php
|   |-- contenido.php
|   |-- DetalleCompra.php
|   |-- Edid_Mod.php
|   |-- EditarPerfil.php
|   |-- ManosP.php
|   |-- Modificar.php
|   |-- Mservicios.php
|   |-- M_Actividades.php
|   |-- PerfilU.php
|   |-- PlantillaReporte.php
|   |-- reportes.php
|   `-- Reservas.php
|-- docs/
|   `-- architecture.md          # Technical documentation and architecture
|-- .env.example                 # Environment configuration template
|-- .gitignore                   # Version control ignore rules
|-- estilos.css                  # Authentication page styling
|-- index.php                    # Login and registration entry point
|-- js.js                        # UI interaction script
|-- login.php                    # Authentication handler
|-- README.md                    # Project documentation
`-- registro.php                 # User registration handler
```
