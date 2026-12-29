# StoreX — Multi-Vendor E-Commerce Marketplace

A full-stack multi-vendor e-commerce platform built with **Laravel 11, MySQL, Bootstrap 5, and jQuery**. Allows multiple vendors to manage products and orders while giving customers a smooth shopping experience.

## ✨ Key Features
- **Multi-Vendor Storefront** — Separate vendor listings, product catalogs, and store management.
- **Shopping Cart & Checkout** — Dynamic cart updates, order placement, and order status tracking.
- **Admin & Vendor Dashboards** — Centralized control for products, categories, users, and sales overview.
- **Responsive UI** — Mobile-friendly interface styled with Bootstrap 5 and interactive jQuery flows.

## 🛠 Tech Stack
- **Backend:** PHP, Laravel 11
- **Database:** MySQL
- **Frontend:** Blade, HTML5, CSS3, Bootstrap 5, JavaScript, jQuery

## 💻 Local Setup
```bash
git clone [https://github.com/InshalAkbar/StoreX-MultiVendor-Ecommerce.git](https://github.com/InshalAkbar/StoreX-MultiVendor-Ecommerce.git)
cd StoreX-MultiVendor-Ecommerce

composer install
cp .env.example .env
php artisan key:generate

# Configure database credentials in .env
php artisan migrate --seed
php artisan serve
