# E-Commerce Platform - Assignment 2

## Installation and Setup

**Prerequisites:** PHP >= 8.2, Composer >= 2.x, Node.js >= 18.x

```bash
# 1. Install all dependencies (PHP + npm + frontend build)
composer install

# 2. Create storage symlink for uploaded images
php artisan storage:link

# 3. Start the application
php artisan serve
```

The app will be available at **http://127.0.0.1:8000**. The SQLite database is pre-configured with sample data, so no database setup is required.

> `composer install` automatically runs `npm install` and `npm run build` via Composer post-install scripts, so no separate frontend build step is needed.

**Login Credentials:**

| Role     | URL          | Email             | Password |
| -------- | ------------ | ----------------- | -------- |
| Admin    | /admin/login | admin@gmail.com   | password |
| Customer | /login       | user1@gmail.com   | password |
| Vendor   | /login       | vendor1@gmail.com | password |

---

## Additional Features Implemented for Assignment 2

This project extends the Assignment 1 e-commerce application with three advanced features: Role-Based Access Control, server-side DataTables, and payment gateway integration. Each feature is discussed below with code samples and a critical analysis of the approach taken.

### 1. Role-Based Access Control (RBAC) with Spatie Permission

**What it is and why it was chosen:**
Spatie Laravel Permission (v6.20) was selected to manage roles and permissions because it integrates directly with Laravel's authentication guards and provides a polymorphic database structure. Rather than building a custom authorisation system, Spatie provides a battle-tested approach used widely in the Laravel ecosystem, which reduces the risk of security vulnerabilities in access control logic.

**How it is implemented:**
The system defines 67 granular permissions organised into groups such as `manage_vendors`, `manage_category`, and `manage_settings`. These are seeded into the database via `database/seeders/PermissionSeeder.php`:

```php
$permissions = [
    ['name' => 'vendor-condition.index', 'guard_name' => 'admin', 'group_name' => 'manage_vendors'],
    ['name' => 'category.index', 'guard_name' => 'admin', 'group_name' => 'manage_category'],
    ['name' => 'payment-settings.index', 'guard_name' => 'admin', 'group_name' => 'manage_settings'],
    // ... 67 permissions total
];
Permission::insert($permissions);

$role = Role::create(['name' => 'super_admin', 'guard_name' => 'admin']);
$role->givePermissionTo(Permission::all());
```

The `guard_name` field is significant here. The application uses two separate authentication guards — `admin` and `web` — allowing completely separate login systems for administrators and customers. The Admin model (`app/Models/Admin.php`) uses the `HasRoles` trait to enable role checking, and routes in `routes/admin.php` are protected with the `auth:admin` middleware.

The admin dashboard at `app/Http/Controllers/Admin/RoleInPermissionController.php` allows the super admin to assign permissions to roles dynamically using Spatie's `syncPermissions()` method, meaning permission assignments can be modified at runtime without code changes.

**Critical analysis:**
The main advantage of Spatie Permission is its use of polymorphic relationships through the `model_has_roles` and `model_has_permissions` pivot tables. This means any Authenticatable model can have roles assigned, not just a single User model. However, a limitation is that permission checks add database queries on each request. Spatie mitigates this with built-in caching, but in a high-traffic application, this overhead could still be a concern. Additionally, the `group_name` field used for organising permissions in the UI is a custom addition to Spatie's schema, which could create issues during package updates.

---

### 2. Server-Side DataTables with Yajra Laravel DataTables

**What it is and why it was chosen:**
Yajra Laravel DataTables (v12.0) was chosen to handle server-side rendering of large datasets in the admin panel. The problem it solves is performance — loading thousands of products or orders into the browser at once would be slow and memory-intensive. Server-side processing means the database handles filtering, sorting, and pagination, sending only the visible rows to the client via AJAX.

**How it is implemented:**
The application contains 23 DataTable classes in `app/DataTables/`, each encapsulating the query logic, column definitions, and export configuration for a specific resource. For example, `AdminProductDataTable.php` demonstrates several advanced patterns:

```php
public function query(Product $model): QueryBuilder
{
    return $model->newQuery()
        ->where('vendor_id', '=', 0)
        ->where('admin_id', '=', Auth::user()->id);
}
```

This scoped query ensures admins only see their own products. The `dataTable()` method then adds computed columns with custom HTML rendering:

```php
->addColumn('status', function ($query) {
    if ($query->status === 1) {
        return '<span class="badge bg-green-lt">Active</span>';
    }
    return '<span class="badge bg-danger-lt">Inactive</span>';
})
->addColumn('action', function ($query) {
    $edit = '<a href="' . route('admin.product.edit', $query->id) . '" class="btn btn-warning">Edit</a>';
    if (Auth::id() === 1) {
        return $edit . $delete . $more;  // Super admin sees delete button
    }
    return $edit . $more;  // Other admins cannot delete
})
->rawColumns(['action', 'status', 'thumb_image', 'is_approved', 'created_by'])
```

The `rawColumns()` call is essential — without it, DataTables escapes HTML by default as a security measure against XSS attacks. Only explicitly listed columns render raw HTML.

Each DataTable also configures export functionality through the `html()` builder:

```php
->buttons([
    Button::make('excel'),
    Button::make('csv'),
    Button::make('pdf'),
    Button::make('print'),
])
```

In controllers, the DataTable is injected via dependency injection and rendered with a single line:

```php
public function index(AdminProductDataTable $dataTable)
{
    return $dataTable->render('admin.product.index');
}
```

**Critical analysis:**
The separation of concerns is a key strength here — each DataTable class is self-contained with its own query, columns, and export logic. This is far more maintainable than writing inline jQuery DataTable configurations in Blade views. However, a limitation is that computed columns like `created_by` execute `Admin::findOrFail()` per row, which creates an N+1 query problem. This could be improved by using Eloquent eager loading in the `query()` method with `->with('admin')`. Additionally, the role-based column visibility (`Auth::id() === 1`) is hardcoded rather than using the Spatie permission system, which is inconsistent with the RBAC approach used elsewhere.

---

### 3. Payment Gateway Integration (PayPal and Stripe)

**What it is and why it was chosen:**
The application integrates two payment providers — PayPal (via `srmklive/paypal` v3.0) and Stripe (via `stripe/stripe-php` v17.3) — to process real transactions. Both were chosen because they are the most widely used payment processors globally, and using their official PHP SDKs ensures PCI compliance since card details never touch the application server.

**How it is implemented:**
Payment credentials are stored in the database rather than being hardcoded in `.env`, allowing the admin to configure payment settings at runtime through `app/Http/Controllers/Admin/PaymentSettingsController.php`. The `AppServiceProvider` loads these settings on every request and overrides Laravel's config:

```php
$paymentSettings = PaymentSettings::all()->pluck('value', 'key')->toArray();
Config::set('paypal.mode', $paymentSettings['paypal_mode'] ?? 'sandbox');
Config::set('paypal.sandbox.client_id', $paymentSettings['paypal_client_id'] ?? '');
```

The PayPal flow in `app/Http/Controllers/Frontend/PaymentController.php` creates an order, redirects the user to PayPal for approval, then captures the payment on return:

```php
$provider = new PayPalClient;
$provider->getAccessToken();
$response = $provider->createOrder([
    'intent' => 'CAPTURE',
    'purchase_units' => [[
        'amount' => [
            'currency_code' => config('paypal.currency'),
            'value' => $payableAmount,
        ]
    ]]
]);
```

After PayPal confirms payment, the `storeOrder()` method creates three linked database records — `Order`, `OrderProduct` (for each cart item), and `Transaction` — demonstrating effective use of Eloquent relationships. It also sends email notifications to both the customer and vendor.

Stripe uses a similar pattern but redirects to Stripe's hosted Checkout page:

```php
Stripe::setApiKey($clientSecret->value);
$response = StripeSession::create([
    'line_items' => [[
        'price_data' => [
            'currency' => $stripeCurrency->value,
            'product_data' => ['name' => 'Product'],
            'unit_amount' => $payableAmount  // Amount in cents
        ],
        'quantity' => $quantityCount
    ]],
    'mode' => 'payment',
    'success_url' => route('user.payment.stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
]);
```

**Critical analysis:**
A significant strength of this implementation is the database-driven configuration, which means payment providers can be switched between sandbox and production modes without redeploying the application. The currency conversion rates (`paypal_rate`, `stripe_rate`) also allow the store to operate in a different base currency than the payment provider expects. However, a notable limitation is that the success callbacks rely on URL parameters (`session_id` for Stripe, `token` for PayPal) without webhook verification. In production, a user could potentially manipulate these parameters. The recommended approach would be to implement Stripe webhooks and PayPal IPN (Instant Payment Notification) to verify payments server-side, ensuring that orders are only confirmed when the payment provider confirms the transaction independently.

---

## Technical Stack

| Technology        | Version | Purpose                      |
| ----------------- | ------- | ---------------------------- |
| Laravel           | 12      | PHP framework                |
| Spatie Permission | 6.20    | Role-based access control    |
| Yajra DataTables  | 12.0    | Server-side data tables      |
| Stripe PHP        | 17.3    | Payment processing           |
| srmklive/paypal   | 3.0     | PayPal integration           |
| Tailwind CSS      | 3.1     | Utility-first CSS framework  |
| Alpine.js         | 3.4     | Reactive frontend components |
| Vite              | 6.2     | Frontend build tool          |
| SQLite            | -       | Database (pre-configured)    |
