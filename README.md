<p align="center">
  <img src="assets/images/logo.webp" alt="Flora Heaven Logo" width="120" />
</p>

<h1 align="center">🌿 Flora Heaven — Online Plant Nursery</h1>

<p align="center">
  <em>A full-stack e-commerce web application for buying and managing plants online, built with PHP, MySQL, and TailwindCSS.</em>
</p>

<p align="center">
  <a href="#-features"><img src="https://img.shields.io/badge/Features-12+-2D5F3E?style=for-the-badge" alt="Features" /></a>
  <a href="#-tech-stack"><img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" /></a>
  <a href="#-tech-stack"><img src="https://img.shields.io/badge/MySQL-10.4-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" /></a>
  <a href="#-tech-stack"><img src="https://img.shields.io/badge/TailwindCSS-CDN-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="TailwindCSS" /></a>
  <a href="https://github.com/prajwaljamodkar/plant_nursery"><img src="https://img.shields.io/badge/License-MIT-C8A96E?style=for-the-badge" alt="License" /></a>
</p>

---

## 📋 Table of Contents

- [About the Project](#-about-the-project)
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Screenshots](#-screenshots)
- [Project Structure](#-project-structure)
- [Prerequisites](#-prerequisites)
- [Installation & Setup](#-installation--setup)
- [Database Schema](#-database-schema)
- [Default Credentials](#-default-credentials)
- [Payment Integration](#-payment-integration)
- [Contributing](#-contributing)
- [Team](#-team)
- [License](#-license)

---

## 🌱 About the Project

**Flora Heaven** is a premium online plant nursery e-commerce platform that enables customers to browse, search, and purchase a wide variety of plants — from indoor greenery and medicinal herbs to bonsai trees and religious plants. The platform features a modern, visually rich UI with climate-smart plant recommendations, seasonal highlights, and an intuitive shopping experience.

The project includes a complete **admin panel** for managing products, orders, stock, and sales analytics, as well as a **customer-facing storefront** with user authentication, shopping cart, wishlist, order tracking, and secure payment processing.

---

## ✨ Features

### 🛒 Customer-Facing (User Portal)

| Feature | Description |
|---|---|
| **User Authentication** | Secure registration and login with hashed passwords (`bcrypt`) and session management |
| **Climate-Smart Recommendations** | Recommends plants based on the user's Indian state/UT mapped to 4 climate zones (Himalayan, Arid, Tropical-Wet, Subtropical-Plains) |
| **Seasonal Highlights** | Curated plant selections for Summer, Monsoon, and Winter — auto-detected from the calendar month |
| **Product Catalog** | Browse 60+ plants across 8 categories: Indoor, Medicinal, Fruits, Flowers, Bonsai, Cactus, Religious, and Trending |
| **Product Search** | Full-text search across plant names, descriptions, and categories with AJAX-powered live suggestions |
| **Shopping Cart** | Add/remove products, adjust quantities, and checkout from a persistent cart (stored in database) |
| **Wishlist / Favorites** | Like/unlike products to save them for later viewing |
| **Order Placement** | Complete checkout flow with shipping address, quantity selection, and payment method choice |
| **Razorpay Payment** | Secure online payment integration via Razorpay (supports COD and online payment) |
| **Order Tracking** | Track order status (Pending → Processing → Shipped → Delivered) with order history |
| **User Profile** | View and update profile information including profile image upload |
| **Blog Section** | Informative blog articles on plant care, eco-friendly living, and festive plant gifting |
| **Contact Us** | Contact form for customer inquiries |
| **Responsive Design** | Fully responsive layout optimized for desktop, tablet, and mobile viewports |

### 🛠️ Admin Panel

| Feature | Description |
|---|---|
| **Dashboard** | Overview of total orders, revenue, products, users, and pending orders with recent orders table |
| **Order Management** | View, update status, and manage all customer orders |
| **Order Records** | Historical records of completed orders |
| **Add Product** | Create new plant product listings with images, pricing, and descriptions |
| **Stock Management** | Update product stock levels and inventory |
| **Sales Statistics** | Visual analytics and reports on sales performance |
| **PDF Bill Generation** | Generate downloadable PDF invoices for orders using FPDF library |

---

## 🔧 Tech Stack

| Layer | Technology |
|---|---|
| **Frontend** | HTML5, CSS3, JavaScript (ES6+), TailwindCSS (via CDN) |
| **Backend** | PHP 8.2 |
| **Database** | MySQL / MariaDB 10.4 |
| **Server** | Apache (via XAMPP) |
| **Payment Gateway** | Razorpay (Test Mode) |
| **PDF Generation** | FPDF Library |
| **Typography** | Google Fonts — Playfair Display, Plus Jakarta Sans |
| **Icons** | Google Material Symbols |
| **Design System** | Custom botanical theme with primary (#2D5F3E), secondary (#8BAF7C), accent (#C8A96E) palette |

---

## 📸 Screenshots

> **Note:** To view the application in action, follow the [Installation & Setup](#-installation--setup) guide below and run the project locally on XAMPP.

**Key pages include:**
- 🏠 Home page with hero slider, climate recommendations, seasonal highlights, trending plants, categories, and blog
- 🔐 Login & Registration with password strength indicator and state selection
- 🛍️ Product catalog with category filtering and search with AJAX suggestions
- 📦 Order checkout with shipping form, payment method selection, and order summary
- 📊 Admin dashboard with stats, order management, stock control, and sales analytics

---

## 📁 Project Structure

```
plant_nursery/
├── index.html                  # Entry point — redirects to login
├── nursery_db.sql              # Full database schema + seed data
│
├── assets/
│   ├── css/                    # Page-specific stylesheets (20 files)
│   ├── images/                 # Banners, blog images, category images, logos
│   └── js/
│       └── scripts.js          # Shared JavaScript utilities
│
├── database/                   # Database migration & seeding scripts
│   ├── add_more_plants.php     # Seed additional plant data
│   ├── add_seasonal_plants.php # Seed seasonal plant data
│   ├── migration_state_climate.php  # Add climate_zone & season columns
│   ├── setup_seasonal_cart.sql      # Cart table setup
│   └── ...
│
├── Images/                     # Product images organized by category
│   ├── Indoor/
│   ├── Medicinal/
│   ├── Fruits/
│   ├── Flowers/
│   ├── Bonsai/
│   ├── Cactus/
│   └── Religious/
│
├── includes/
│   ├── db_connect.php          # Database connection configuration
│   └── climate_helper.php      # ClimateHelper class — state-to-climate mapping
│
├── libs/
│   └── fpdf/                   # FPDF library for PDF generation
│
├── pages/
│   ├── auth/                   # Authentication pages
│   │   ├── login.php           # User login
│   │   ├── register.php        # User registration with state selection
│   │   ├── admin_login.php     # Admin login
│   │   ├── admin_register.php  # Admin registration
│   │   ├── logout.php          # User logout
│   │   └── admin_logout.php    # Admin logout
│   │
│   ├── user/                   # Customer-facing pages
│   │   ├── main.php            # Homepage — hero, recommendations, trending, categories, blog
│   │   ├── category.php        # Category-filtered product listing
│   │   ├── product_details.php # Individual product detail page
│   │   ├── search.php          # Search results page
│   │   ├── search_suggestions.php   # AJAX endpoint for live search
│   │   ├── search_suggestions.js    # Client-side search autocomplete
│   │   ├── cart.php            # Shopping cart
│   │   ├── add_to_cart.php     # Add to cart handler (supports AJAX)
│   │   ├── like.php            # Wishlist / favorites page
│   │   ├── order.php           # Order placement / checkout page
│   │   ├── order_summary.php   # Post-order confirmation
│   │   ├── track_order.php     # Order tracking page
│   │   ├── bill.php            # Bill view
│   │   ├── payment_success.php # Payment success callback
│   │   ├── deal.php            # Deals & offers page
│   │   ├── about.php           # About us & contact page
│   │   ├── profile.php         # User profile page
│   │   ├── update_profile.php  # Profile update handler
│   │   ├── blog1.html          # Blog article: Why We Should Be Thankful For Every Tree
│   │   ├── blog2.html          # Blog article: Best Plant Gifts for Festive Season
│   │   └── blog3.html          # Blog article: Go Eco-Friendly This Ganesh Utsav
│   │
│   └── admin/                  # Admin panel pages
│       ├── admin_dashboard.php # Admin dashboard with stats overview
│       ├── admin_orders.php    # Order management
│       ├── admin_order_records.php  # Order records / history
│       ├── add_product.php     # Add new product form
│       ├── process_product.php # Product creation handler
│       ├── stock_management.php # Inventory management
│       ├── sales_statistics.php # Sales analytics & reports
│       └── generate_bill_pdf.php  # PDF invoice generator
│
└── uploads/                    # User-uploaded files (profile images)
```

---

## 📝 Prerequisites

Before running the project, ensure you have the following installed:

- **[XAMPP](https://www.apachefriends.org/)** (v8.2+ recommended) — includes Apache, PHP, MySQL/MariaDB, and phpMyAdmin
- A modern web browser (Chrome, Firefox, Edge, or Safari)
- Git (optional, for cloning the repository)

---

## 🚀 Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/prajwaljamodkar/plant_nursery.git
```

### 2. Move to XAMPP's Web Root

Copy or move the cloned `plant_nursery` folder into your XAMPP `htdocs` directory:

```
C:\xampp\htdocs\plant_nursery\
```

### 3. Start XAMPP Services

Open **XAMPP Control Panel** and start:
- ✅ **Apache**
- ✅ **MySQL**

### 4. Create the Database

1. Open **phpMyAdmin** in your browser: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Create a new database named: **`nursery_db`**
3. Select the `nursery_db` database, go to the **Import** tab
4. Choose the file `nursery_db.sql` from the project root and click **Go**

### 5. Run Database Migrations (for Climate & Seasonal Features)

Open your browser and navigate to the following URLs one by one to set up additional features:

```
http://localhost/plant_nursery/database/migration_state_climate.php
http://localhost/plant_nursery/database/add_seasonal_plants.php
```

### 6. Configure Database Connection (if needed)

If your MySQL credentials differ from the defaults, update [`includes/db_connect.php`](includes/db_connect.php):

```php
$servername = "localhost";
$username   = "root";       // Your MySQL username
$password   = "";           // Your MySQL password
$database   = "nursery_db"; // Database name
```

### 7. Launch the Application

Open your browser and navigate to:

```
http://localhost/plant_nursery/
```

You will be automatically redirected to the login page.

---

## 🗄️ Database Schema

The application uses **7 core tables** in the `nursery_db` database:

```
┌─────────────────┐     ┌──────────────────┐     ┌─────────────────┐
│     users        │     │    categories     │     │     admin       │
├─────────────────┤     ├──────────────────┤     ├─────────────────┤
│ id (PK)         │     │ id (PK)          │     │ id (PK)         │
│ name            │     │ name             │     │ name            │
│ mobile          │     │ image            │     │ email (UNIQUE)  │
│ age             │     └──────────────────┘     │ password        │
│ email (UNIQUE)  │              │                └─────────────────┘
│ password        │              │
│ profile_image   │     ┌──────────────────┐
│ state           │     │    products       │
└────────┬────────┘     ├──────────────────┤
         │              │ id (PK)          │
         │              │ category_id (FK) │───── categories.id
         │              │ name             │
         │              │ image            │
         │              │ price            │
         │              │ description      │
         │              │ stock            │
         │              │ climate_zone     │
         │              │ season           │
         │              └──────┬───────────┘
         │                     │
    ┌────┴─────────────────────┴────┐
    │           orders              │
    ├───────────────────────────────┤
    │ order_id (PK)                 │
    │ user_id (FK) ──── users.id    │
    │ product_id (FK) ── products.id│
    │ quantity, total_price         │
    │ full_name, mobile_number      │
    │ address, pincode, state       │
    │ district, taluka, village_city│
    │ payment_method, payment_id    │
    │ order_status, order_date      │
    └───────────────────────────────┘

    ┌───────────────────┐     ┌───────────────────┐
    │      likes        │     │    contact_us      │
    ├───────────────────┤     ├───────────────────┤
    │ id (PK)           │     │ id (PK)           │
    │ user_id (FK)      │     │ name              │
    │ product_id (FK)   │     │ number            │
    └───────────────────┘     │ email             │
                              │ message           │
                              │ submitted_at      │
                              └───────────────────┘
```

---

## 🔑 Default Credentials

### Admin Login

| Field | Value |
|---|---|
| **URL** | `http://localhost/plant_nursery/pages/auth/admin_login.php` |
| **Email** | `khushi@gmail.com` |
| **Password** | *(set during registration — use admin_register.php to create a new admin)* |

### User Login

Register a new account at: `http://localhost/plant_nursery/pages/auth/register.php`

---

## 💳 Payment Integration

The project uses **Razorpay** in **test mode** for processing online payments.

- **Test Key:** Pre-configured in the source code
- **Mode:** Test (no real transactions)
- **Supported Methods:** Cash on Delivery (COD) and Online Payment via Razorpay

> ⚠️ **For production deployment**, replace the Razorpay test key in [`pages/user/order.php`](pages/user/order.php) with your live Razorpay API key. Never expose live keys in client-side code — use a server-side implementation instead.

---

## 🤝 Contributing

Contributions are welcome! Follow these steps to contribute:

1. **Fork** the repository
2. **Create** a feature branch:
   ```bash
   git checkout -b feature/your-feature-name
   ```
3. **Commit** your changes:
   ```bash
   git commit -m "Add: your feature description"
   ```
4. **Push** to the branch:
   ```bash
   git push origin feature/your-feature-name
   ```
5. **Open** a Pull Request

### Contribution Guidelines

- Follow existing code conventions and file structure
- Test your changes on a local XAMPP environment before submitting
- Include clear descriptions in your pull requests
- Ensure responsive design is maintained for new pages/components

---

## 👥 Team

Built with 💚 by the Flora Heaven team.

| Contributor | GitHub |
|---|---|
| Prajwal Jamodkar | [@prajwaljamodkar](https://github.com/prajwaljamodkar) |

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

---

<p align="center">
  <sub>🌿 <em>"Bringing nature's finest botanicals to your living space."</em> — Flora Heaven, est. 2020</sub>
</p>
