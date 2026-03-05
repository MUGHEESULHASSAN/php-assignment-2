# E-Commerce Platform

A comprehensive multi-vendor e-commerce platform built with Laravel 12, featuring admin panel, vendor management, and customer shopping experience.

## Features

### 🛍️ Customer Features
- Product browsing and search
- Shopping cart functionality
- Wishlist management
- Order tracking and history
- Product reviews and ratings
- Newsletter subscription
- User profile management

### 👨‍💼 Vendor Features
- Vendor registration and approval system
- Product management (CRUD operations)
- Product variants and inventory management
- Image gallery for products
- Order management
- Reviews and ratings management
- Withdraw request system

### 🔧 Admin Features
- Complete admin dashboard
- User and vendor management
- Product and category management
- Order and transaction monitoring
- Coupon and flash sale management
- Shipping rule configuration
- Role and permission management
- Payment gateway settings
- Site settings and maintenance mode

### 💳 Payment Integration
- PayPal integration
- Stripe payment gateway
- SSL Commerz (for Bangladesh)
- Multiple payment method support

### 📧 Communication
- Email notifications
- Newsletter system
- SMTP configuration

## Technology Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Blade templates with Alpine.js
- **CSS Framework**: Tailwind CSS
- **Build Tool**: Vite
- **Database**: MySQL/PostgreSQL compatible
- **Payment**: PayPal, Stripe, SSL Commerz
- **Data Tables**: Yajra Laravel DataTables
- **Permissions**: Spatie Laravel Permission
- **Cart**: Shopping Cart package

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js & npm
- MySQL/PostgreSQL database
- Web server (Apache/Nginx)

## Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd cht2520_assign2
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install Node.js Dependencies
```bash
npm install
```

### 4. Environment Configuration
```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Configure Database
Edit the `.env` file and set your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 6. Run Database Migrations
```bash
# Run migrations
php artisan migrate

# Run seeders (if available)
php artisan db:seed
```

### 7. Create Storage Link
```bash
php artisan storage:link
```

### 8. Build Assets
```bash
# For development
npm run dev

# For production
npm run build
```

## Running the Application

### Development Server
```bash
# Start Laravel development server
php artisan serve

# In another terminal, start Vite for asset compilation
npm run dev
```

The application will be available at `http://localhost:8000`

### Production Deployment
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Run `npm run build` to build production assets
4. Configure your web server to point to the `public` directory

## Configuration

### Payment Gateways

#### PayPal
Add your PayPal credentials to `.env`:
```env
PAYPAL_MODE=sandbox  # or live
PAYPAL_SANDBOX_CLIENT_ID=your_client_id
PAYPAL_SANDBOX_CLIENT_SECRET=your_client_secret
```

#### Stripe
Add your Stripe keys to `.env`:
```env
STRIPE_KEY=your_publishable_key
STRIPE_SECRET=your_secret_key
```

#### SSL Commerz
Configure SSL Commerz settings in `config/sslcommerz.php`

### Email Configuration
Set up SMTP in `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
```

## File Structure

```
├── app/
│   ├── DataTables/         # DataTable classes for admin panels
│   ├── Helper/            # Helper functions and mail helpers
│   ├── Http/
│   │   ├── Controllers/   # Controllers organized by role
│   │   ├── Middleware/    # Custom middleware
│   │   └── Requests/      # Form request validation
│   ├── Library/           # Third-party integrations
│   ├── Mail/             # Email templates and classes
│   └── Models/           # Eloquent models
├── config/               # Configuration files
├── database/
│   ├── migrations/       # Database migrations
│   └── seeders/         # Database seeders
├── public/              # Web accessible files
│   ├── admin/           # Admin panel assets
│   ├── frontend/        # Frontend assets
│   └── uploads/         # User uploaded files
├── resources/
│   ├── css/             # Source CSS files
│   ├── js/              # Source JavaScript files
│   └── views/           # Blade templates
└── routes/              # Route definitions
```

## Default Access

After installation, you may need to create an admin user. You can do this through:
1. Database seeder (if implemented)
2. Artisan command (if available)
3. Registration process and manually updating user role in database

## Testing

```bash
# Run tests
php artisan test

# Or using Pest
./vendor/bin/pest
```

## Maintenance Mode

To enable maintenance mode:
```bash
php artisan down
```

To disable:
```bash
php artisan up
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## License

This project is licensed under the MIT License.

## Support

For support and questions, please contact the development team or create an issue in the repository.

## Security

If you discover any security vulnerabilities, please report them responsibly.

---

**Note**: Make sure to configure all payment gateways, email settings, and other third-party integrations according to your requirements before going live.


