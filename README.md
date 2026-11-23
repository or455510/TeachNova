# TeachNova - Electronics Store (Laravel)

An e-commerce store for electronics built with Laravel 12. Shoppers can browse
and search products (phones, laptops, GPUs, headphones, and more), read and
leave reviews, manage a cart, and check out. An admin dashboard manages
products, orders, users, and reviews.

## Features

- Product catalog with categories and full-text style search
- Product detail pages with reviews and related products
- Shopping cart (add, update quantity, remove, clear)
- Checkout with several payment methods (cash on delivery, PayPal, bank transfer, check)
- Order placement inside a database transaction, with an order success page
- User authentication (Laravel UI)
- Admin dashboard: add products, manage users, orders, and reviews

## Tech Stack

- Laravel 12, PHP 8.2
- MySQL with Eloquent ORM
- Blade templates, custom SCSS, Laravel UI auth

## Getting Started

```bash
composer install
cp .env.example .env
php artisan key:generate
# set DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env
php artisan migrate --seed
php artisan serve
```
