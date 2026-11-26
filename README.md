# Stemanika Olshop

A fashion e-commerce web application built with Laravel. It pairs a warm, editorial storefront with a practical admin dashboard for managing products, variants, orders and reviews.

![Home](docs/screenshots/home.png)

## Features

- Product catalog with categories, search and pagination
- Product detail page with size variants, live price/stock, gallery and reviews
- Shopping cart with quantity controls and a checkout dialog
- Order history, payment status and shipment timeline
- User registration, login and profile management
- Admin dashboard: products, categories, variants, orders, customers and ratings

## Design

The interface is built as a fashion catalog: hard black rules, oversized Anton headlines, numbered products, cobalt actions and mono data labels. It avoids decorative cards, gradients and the generic "luxury beige" template. Layouts are responsive down to 390px, with visible focus states and reduced-motion support. The direction is documented in [`design.md`](design.md).

## Tech Stack

- Laravel 10 / PHP 8.1+
- MySQL
- Blade templates
- Custom CSS design system (`public/css/app.css`)
- Anton, Outfit and IBM Plex Mono via Google Fonts

## Screenshots

| Storefront | Catalog |
| --- | --- |
| ![Home](docs/screenshots/home.png) | ![Catalog](docs/screenshots/gallery.png) |

| Product detail | Cart & checkout |
| --- | --- |
| ![Product](docs/screenshots/product.png) | ![Cart](docs/screenshots/cart.png) |

| Orders | Account |
| --- | --- |
| ![Orders](docs/screenshots/orders.png) | ![Account](docs/screenshots/account.png) |

| Admin dashboard | Admin orders |
| --- | --- |
| ![Admin dashboard](docs/screenshots/admin-dashboard.png) | ![Admin orders](docs/screenshots/admin-orders.png) |

More screenshots, including mobile views, are in [`docs/screenshots`](docs/screenshots).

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
