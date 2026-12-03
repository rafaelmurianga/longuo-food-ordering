# Longuo Food Ordering

Responsive food-ordering storefront and operations dashboard built with PHP and MySQL.

## Features
- Menu browsing by category, live basket, item quantities and order checkout.
- Server-side price and availability validation; order and line items are saved in a database transaction.
- Customer order lookup by order code and phone, with status progress.
- Password-protected admin dashboard with order queue, order status updates, daily sales and menu availability controls.
- Sample menu is seeded automatically on first database initialization.

## Requirements
- PHP 8.0+ with `mysqli` and `mysqlnd`.
- MySQL 5.7+ or MariaDB 10.3+.
- A database account able to create the configured database and tables on initial setup.

## Setup
1. Place these files in a PHP-enabled web root.
2. Configure `DB_HOST`, `DB_USER`, `DB_PASS`, and optionally `DB_NAME` (defaults: `localhost`, `root`, empty password, `longuo_food`).
3. Set `LONGUO_ADMIN_PASSWORD` to a unique strong password. Admin sign-in remains disabled if it is not set.
4. Open `index.php`; database tables and sample menu items are initialized on first connection.
5. Customers can order from the storefront and track orders via the order code and phone number. Staff sign in at `admin.php`.

## Production notes
- Use HTTPS and a dedicated least-privilege database account. Protect session cookies with HTTPS and suitable PHP session settings.
- Replace demo menu images and prices; configure your service-area delivery fee and customer contact information.
- Checkout does not collect card details or take online payment; staff confirm orders by phone.
- The current admin access uses one environment-configured password. Add individual accounts and audit logs where needed.
