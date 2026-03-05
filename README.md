# E-Commerce Platform - Assignment 2

## Prerequisites

- **PHP** >= 8.2
- **Composer** >= 2.x
- **Node.js** >= 18.x & npm

## Quick Start (For Professor)

This project is pre-configured with SQLite database. Just run:

```bash
# 1. Install PHP dependencies (also installs npm packages and builds frontend assets)
composer install

# 2. Create storage symlink
php artisan storage:link

# 3. Start the application
php artisan serve
```

The app will be available at: **http://127.0.0.1:8000**

> **Note:** `composer install` automatically runs `npm install` and `npm run build` via post-install scripts, so no separate frontend build step is needed.

## Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@gmail.com | password |
| Customer | user1@gmail.com | password |
| Vendor | vendor1@gmail.com | password |

---

## Development Mode

For active development with hot-reloading (Vite dev server + Laravel server + queue worker):

```bash
composer dev
```

Or run them separately:

```bash
# Terminal 1 - Laravel server
php artisan serve

# Terminal 2 - Vite dev server
npm run dev
```

---

## About This Project

This is a Laravel 12 e-commerce platform demonstrating three advanced web development features:

### 1. Role-Based Access Control (RBAC)
Implemented using **Spatie Laravel Permission** package. The system has three roles:
- **Admin**: Full access to manage products, orders, users, vendors
- **Vendor**: Can manage their own products and view orders
- **Customer**: Can browse products, add to cart, and place orders

**Key Code:**
```php
// Middleware-based protection in controllers
public function __construct()
{
    $this->middleware(['auth:admin', 'permission:category.index']);
}
```

### 2. AJAX DataTables
Implemented using **Yajra Laravel DataTables** for server-side processing of large datasets.

**Key Code:**
```php
// DataTable class for efficient data handling
public function dataTable($query)
{
    return datatables($query)
        ->addColumn('action', function($query) {
            return '<a href="'.route('admin.product.edit', $query->id).'">Edit</a>';
        })
        ->rawColumns(['action']);
}
```

### 3. Payment Gateway Integration
Integrated **PayPal** and **Stripe** payment methods using their official SDKs.

**Key Code:**
```php
// PayPal payment processing
$provider = new PayPalClient($config);
$provider->getAccessToken();
$order = $provider->createOrder([
    "intent" => "CAPTURE",
    "purchase_units" => [[
        "amount" => [
            "currency_code" => "USD",
            "value" => $request->amount
        ]
    ]]
]);
```

---

## Technical Stack

- **Framework**: Laravel 12 (PHP 8.2+)
- **Database**: SQLite (pre-configured)
- **Frontend**: Blade templates + Alpine.js
- **CSS**: Tailwind CSS
- **Build Tool**: Vite
- **Authentication**: Laravel Breeze + Spatie Permission
- **DataTables**: Yajra Laravel DataTables
- **Payment**: PayPal & Stripe SDKs

---

## Project Structure

```
app/
├── DataTables/         # DataTable classes for admin panels
├── Helper/            # Helper functions
├── Http/Controllers/  # Controllers (Admin, Vendor, Frontend)
├── Models/            # Eloquent models
database/
├── database.sqlite    # Pre-configured SQLite database
└── seeders/          # Database seeders with sample data
resources/
├── js/               # JavaScript entry points (user.js, admin.js)
└── views/            # Blade templates
public/
└── build/            # Vite-compiled assets (auto-generated)
```

---

## Note

This project uses SQLite for easy setup. No MySQL configuration required.
All database migrations and seeders have been pre-run.
