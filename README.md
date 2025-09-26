# 🛒 Laravel E-Commerce API

A simple E-Commerce API built with **Laravel**, featuring authentication, category management, product management with image upload, cart functionality, and order processing.  
This project is designed for learning and demonstration purposes.

---

## 🚀 Features

- User Authentication (Register, Login, Token-based with Sanctum)
- Categories CRUD (Admin / Reseller only)
- Products CRUD with Image Upload
- Cart Management (Add / Update / Remove items)
- Order Management (Place order, View orders)
- Role-based access:
  - **Admin** → Manage categories, products, view all orders
  - **Reseller** → Manage their own products & view orders of their products
  - **Customer** → Add to cart, place orders, view their own orders

---

## 🛠️ Tech Stack

- **Laravel 11**
- **Sanctum** (for API authentication)
- **MySQL** (default, can be changed in `.env`)
- **File Storage** (for product images)

---

## 📂 Project Structure
app/
├── Http/
│ └── Controllers/ # Controllers (Auth, Category, Product, Cart, Order)
├── Models/ # Eloquent models with relationships
database/
└── migrations/ # Migration files for tables
routes/
└── api.php # API routes
storage/
└── app/public/ # Uploaded product images
---

## ⚙️ Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/your-username/laravel-ecommerce-api.git
   cd laravel-ecommerce-api

   composer install
   cp .env.example .env

   DB_DATABASE=ecommerce_db
   DB_USERNAME=root
   DB_PASSWORD=
