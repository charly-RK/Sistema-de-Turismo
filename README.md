# Sistema de Turismo - Manos de la Pachamama

A web-based tourism reservation and activity management platform developed in PHP and MySQL. The system allows tourists to explore activities, book tourism services, and manage shopping cart checkouts while offering administrators comprehensive inventory management, service registration, and PDF reporting capabilities.

---

## Key Features

- **User Authentication**: Secure registration and login powered by BCRYPT password hashing and automatic legacy hash migration.
- **Role-Based Access Control**: Strict segregation between standard tourists and system administrators.
- **Service Catalog & Booking**: Search, filter, and add tourism packages to the interactive shopping cart.
- **Transactional Checkout**: Atomic purchases using `FOR UPDATE` row locks to prevent negative inventory and race conditions.
- **Activity & Media Showcase**: Tourist attraction guides supporting multiple gallery photos and embedded videos.
- **PDF Reporting Engine**: Generation of reports for registered users, best-selling services, ticket sales, dining services, and user order receipts using FPDF.
- **MVC Architecture**: Clean separation between routing (`Controlador/`), business logic (`Modelo/`), presentation (`Vista/`), and configuration (`Config/`).

---

## Technology Stack

- **Backend**: Native PHP 8.x / 7.4
- **Database**: MySQL 5.7+ / MariaDB 10.4+
- **Reporting**: FPDF 1.8x
- **Frontend**: HTML5, CSS3, JavaScript (ES6+), Remix Icon, Bootstrap (administrative modal support), Swiper.js

---

## Getting Started

### Prerequisites

- PHP 7.4 or higher with `mysqli` extension enabled.
- MySQL or MariaDB database server.
- Apache, Nginx, or PHP built-in web server.

### Installation

1. **Clone the repository**:
   ```bash
   git clone https://github.com/charly-RK/Sistema-de-Turismo.git
   cd Sistema-de-Turismo
   ```

2. **Configure Environment Variables**:
   Copy the `.env.example` file to create `.env`:
   ```bash
   cp .env.example .env
   ```
   Edit `.env` to match your local database settings:
   ```ini
   DB_HOST=localhost
   DB_USER=root
   DB_PASS=
   DB_NAME=turismo
   DB_PORT=3306
   APP_ENV=development
   ```

3. **Import Database Schema**:
   Import `BaseDatos/schema.sql` into MySQL:
   ```bash
   mysql -u root -p < BaseDatos/schema.sql
   ```

4. **Start Web Server**:
   Using the PHP built-in server:
   ```bash
   php -S localhost:8000
   ```
   Or place the project directory inside your web root (`htdocs` in XAMPP or `www` in WAMP).

---

## Default Credentials

The initial database seed includes default test accounts:

| Role          | Username | Password    | Access Level                   |
|---------------|----------|-------------|--------------------------------|
| Administrator | admin    | password123 | Full administrative privileges |
| Client User   | cliente  | password123 | Catalog, cart, and profile     |

---

## Application Navigation Map

All views are accessed through the front controller routing mechanism:

| Route Parameter | View Path               | Description                           | Access Level  |
|-----------------|-------------------------|---------------------------------------|---------------|
| `?campo=1`      | `Vista/contenido.php`   | Main homepage and attraction showcase | Public/User   |
| `?campo=2`      | `Vista/Mservicios.php`  | Tourism services and shopping cart    | Authenticated |
| `?campo=3`      | `Vista/M_Actividades.php`| Tourism activity catalog             | Public/User   |
| `?campo=4`      | `Vista/Contactanos.php` | Contact and location information      | Public/User   |
| `?campo=5`      | `Vista/Reservas.php`    | Service creation and registration     | Administrator |
| `?campo=6`      | `Vista/Edid_Mod.php`    | Service search, edit, and deletion    | Administrator |
| `?campo=7`      | `Vista/Actividades.php` | Activity creation and media upload    | Administrator |
| `?campo=8`      | `Vista/reportes.php`    | PDF report generation dashboard       | Administrator |
| `?campo=9`      | `Vista/PerfilU.php`     | User profile view and edit link       | Authenticated |
| `?campo=10`     | `Vista/DetalleCompra.php`| Personal purchase history & PDF receipt| Authenticated |

---

## Technical Documentation

For detailed information on design patterns, database entity relationships, transactions, and security safeguards, see [docs/architecture.md](docs/architecture.md).

---

## License

This project is open-source and available under the standard MIT License.
