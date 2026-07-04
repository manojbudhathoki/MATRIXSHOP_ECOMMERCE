# MatrixShop - Role-Based PHP E-Commerce Platform

MatrixShop is a custom-built, lightweight e-commerce application developed using PHP, MySQL, and Tailwind CSS. The system utilizes a modular architectural layout separating business workflows, data models, and presentation layouts.

It features complete Role-Based Access Control (RBAC), dividing the user journey across Customers, Sellers, and Platform Administrators.

---

## 🚀 Key Features

* **Role-Based Access Control (RBAC):** Dedicated routing guards and custom experiences depending on account credentials (Customer, Seller, Admin).
* **Administrative Management Suite:** A unified command center allowing platform administrators to add, update, and purge profiles (Customers/Sellers) as well as active inventory items via fluid UI modals.
* **Merchant Product Catalog Management:** Independent product submission pipelines allowing sellers to manage stock quantities, prices, and catalog visibility.
* **Persistent Shopping Cart Engine:** Real-time itemized shopping cart tables processing quantities, unit pricing variations, and live order subtotal evaluations.
* **Secure Session Handlers:** Centralized authentication gates preventing unauthenticated page enumeration or cross-privilege horizontal escalation.

---

## 📂 Project Architecture

The platform organizes layout structures, data pipelines, and core business routes using an MVC-inspired project matrix:

```text
ecommerce/
│
├── config/                     # System Configuration Settings
│   └── database.php            # MySQLi database connection config
│
├── app/                        # Main Application Source (Core Logic)
│   ├── Models/                 # Database Query Blueprints (CRUD layers)
│   │   ├── User.php            # Core identity queries (findByEmail, register)
│   │   └── Product.php         # Product catalog handlers
│   │
│   ├── Controllers/            # Route Handlers & State Processors
│   │   ├── AuthController.php  # Sign-in, user signup, and logout workflows
│   │   ├── CartController.php  # Handles basket insertions and subtotal calculations
│   │   └── ProductController.php # Manages inventory list distribution
│   │
│   ├── Middleware/             # Security Checkpoints
│   │   └── AuthMiddleware.php  # Verifies sessions; forces re-auth on invalid requests
│   │
│   └── Views/                  # Frontend User Interface Components
│       ├── auth/               # Access cards (login.php, register.php)
│       ├── customer/           # Customer storefront grid and cart views
│       └── seller/             # Merchant stock entry screens
│
├── public/                     # Public Document Root (Web Portal)
│   ├── index.php               # Main customer landing interface
│   ├── admin_dashboard.php     # Admin command center with dynamic CRUD modals
│   ├── css/                    # Static UI stylesheets
│   └── js/                     # Client-side validation scripts
│
└── .htaccess                   # Apache server routing rules


🛠️ Installation & Setup
Prerequisites
XAMPP (with PHP 8.0+ and MySQL Server)

Any standard modern web browser (Chrome, Edge, Firefox)

1. Clone or Move the Repository
Place the project folder into your local local server document root:

Bash
C:\xampp\htdocs\ai_ecommerce
2. Database Schema Configuration
Open your browser and navigate to your database manager: http://localhost/phpmyadmin/.

Create a fresh database named new_ecommerce_db.

Select your database, navigate to the SQL tab, and execute the following database structure:

SQL
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    address TEXT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    image_url VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
3. Verify Database Credentials
Open config/database.php and verify that the local connection criteria match your active Apache deployment environment parameters:

PHP
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db_name = "new_ecommerce_db";
4. Running the Application
Start your Apache and MySQL modules from the XAMPP Control Panel and point your browser to:

Plaintext
http://localhost/ecommerce/public/index.php