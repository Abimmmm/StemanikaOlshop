# Stemanika Olshop

A fashion e-commerce web application built with Laravel. It has a customer-facing storefront and an admin dashboard for managing products, variants, orders and reviews.

![Home](docs/screenshots/home.png)

## Features

- Product catalog with categories, search and pagination
- Product detail page with variant (size) selection, stock and ratings
- Shopping cart and checkout with shipping/payment details
- Order history and order tracking for customers
- User registration, login and profile management
- Admin dashboard: products, categories, variants, customers, ratings and orders

## Tech Stack

- Laravel 10 / PHP 8.1+
- MySQL
- Blade templates
- Tailwind CSS (CDN), daisyUI and Flowbite

## Screenshots

| Storefront | Product Detail |
| --- | --- |
| ![Gallery](docs/screenshots/gallery.png) | ![Product](docs/screenshots/product.png) |

| Cart | Login |
| --- | --- |
| ![Cart](docs/screenshots/cart.png) | ![Login](docs/screenshots/login.png) |

| Admin Dashboard | Admin Products |
| --- | --- |
| ![Admin dashboard](docs/screenshots/admin-dashboard.png) | ![Admin products](docs/screenshots/admin-products.png) |

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure the database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko
DB_USERNAME=root
DB_PASSWORD=
```

Then create the tables and link uploaded images:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

Open `http://127.0.0.1:8000`.

If you already have the existing `toko` database, skip `php artisan migrate` and only run `php artisan storage:link`.

## Admin Access

The demo admin login is defined in `app/Http/Controllers/AdminAuthController.php`:

- URL: `/admin`
- Username: `admin123`
- Password: `123456789`

Change these credentials before deploying the application publicly.
