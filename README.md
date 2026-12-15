# ATELIER VÉRON — Luxury Fashion & Editorial Streetwear E-Commerce

## 1. Overview & Problem Statement

**ATELIER VÉRON** is a database-backed Laravel e-commerce web application for curated luxury fashion and editorial streetwear.

**Problem Addressed:** Independent fashion boutiques often manage catalog items, stock counts, and customer orders across disconnected spreadsheets and manual messages, leading to overselling, inconsistent pricing records, and slow order tracking. ATELIER VÉRON centralizes catalog management, real-time stock validation, shopping bag calculation, and order fulfillment in one secure web application.

## 2. Main Features

- **Public Storefront:** Editorial hero banner, curated New Arrivals grid with category tabs, full paginated catalog with search and price sorting, and product detail pages with live stock and size selection.
- **Session Shopping Bag:** Add pieces by size, update quantities (`>= 1` and `<= stock`), remove items, and view server-calculated subtotals and totals.
- **Transactional Checkout & Order History:** Server-side price lookup and row-locked (`lockForUpdate`) stock deduction inside `DB::transaction`, purchase-time `unit_price` snapshot in `order_items`, manual payment methods (Bank Transfer, Cash on Delivery), order confirmation, and customer order history.
- **Authentication & Role-Based Authorization:** Login, registration, logout, hashed passwords, `auth` middleware for checkout/orders, and `admin` middleware for `/admin/*`.
- **Administrator Panel:** Live database dashboard metrics, Category CRUD, Product CRUD (with validated image upload via Laravel storage), and Order management (status transitions + idempotent stock restoration on cancellation).

## 3. Technology Stack (Observed Versions)

- **PHP:** 8.5.4
- **Laravel:** 13.11.0 (`laravel/framework` v13.45.0)
- **Database:** MySQL (configured via `.env` for production/assignment) / SQLite (ready out of the box for local verification)
- **Frontend:** Laravel Blade Templates, Tailwind CSS, Google Fonts (`Crimson Pro`, `Lato`, `Spline Sans Mono`), Material Symbols Outlined
- **Testing:** PHPUnit 12.5.47

## 4. Database Tables & Relationships

- `users` (`id`, `name`, `email`, `role`, `password`) — `hasMany` `orders`
- `categories` (`id`, `name`, `slug`, `description`) — `hasMany` `products`
- `products` (`id`, `category_id`, `brand`, `name`, `slug`, `description`, `price`, `stock`, `sizes`, `image`) — `belongsTo` `category`, `hasMany` `order_items`
- `orders` (`id`, `user_id`, `order_code`, `order_date`, `total_amount`, `status`, `payment_method`, `payment_status`, `shipping_name`, `shipping_phone`, `shipping_address`, `notes`, `stock_restored`) — `belongsTo` `user`, `hasMany` `order_items`
- `order_items` (`id`, `order_id`, `product_id`, `size`, `quantity`, `unit_price`, `subtotal`) — `belongsTo` `order`, `belongsTo` `product`

## 5. Prerequisites

- PHP >= 8.2 (tested on PHP 8.5.4) with `pdo_mysql` / `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`
- Composer
- MySQL 8+ / MariaDB (or SQLite for local testing)

## 6. Installation Instructions

```bash
# 1. Clone the repository
git clone <YOUR_GITHUB_REPO_URL>
cd <REPO_FOLDER>

# 2. Install PHP dependencies
composer install

# 3. Prepare environment file
cp .env.example .env
php artisan key:generate
```

Configure MySQL in `.env` (do not commit `.env` to GitHub):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=atelier_veron
DB_USERNAME=root
DB_PASSWORD=
```

*(Alternatively, for quick local testing without MySQL, keep `DB_CONNECTION=sqlite` and ensure `database/database.sqlite` exists.)*

```bash
# 4. Run migrations and seed sample catalog + users
php artisan migrate --seed

# 5. Create public storage symlink for uploaded product images
php artisan storage:link

# 6. Start the development server
php artisan serve
```

## 7. Seeded Demo Accounts

| Role | Email | Password |
| :--- | :--- | :--- |
| Administrator | `admin@atelierveron.test` | `password123` |
| Customer | `customer@atelierveron.test` | `password123` |

## 8. Running Automated Tests

```bash
php artisan test
```

## 9. Group Members

- **Member 1:** [FULL NAME — STUDENT ID]
- **Member 2:** [FULL NAME — STUDENT ID]
- **Class:** [ENTER CLASS]
