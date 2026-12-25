# JewelCart - Jewelry Store Lab

A complete PHP + MySQL jewelry shopping website designed for a local Apache/PHP lab.

## Features
- Home page with jewelry catalog
- Product details
- Register / login / logout
- Session-based shopping cart
- Checkout and order creation
- User order history
- Admin dashboard
- Product management
- User/order viewing
- Activity audit logging for important website actions
- Central log file: `logs/activity.log`
- Database audit table: `activity_logs`
- Database schema and seed products

## Requirements
- Apache 2
- PHP 7.4+ (PHP 8.x recommended)
- MySQL/MariaDB
- PHP mysqli extension

## Installation
1. Copy the `jewelcart` folder into `/var/www/html/`.
2. Import `database/schema.sql`.
3. Edit `config.php` if your MySQL credentials differ.
4. Make the log directory writable by the Apache user:
   `sudo chown -R www-data:www-data /var/www/html/jewelcart/logs`
5. Open:
   `http://YOUR_SERVER_IP/jewelcart/`

Default admin:
- Username: `admin`
- Password: `Admin@12345`

Change the admin password after first login.

## Activity logging
Every important request calls `log_event()`. Events are written to:
- `logs/activity.log`
- `activity_logs` database table

Examples:
- LOGIN_SUCCESS
- LOGIN_FAILED
- REGISTER
- LOGOUT
- PRODUCT_VIEW
- CART_ADD
- CART_UPDATE
- CART_REMOVE
- CHECKOUT_STARTED
- ORDER_CREATED
- ADMIN_LOGIN
- PRODUCT_CREATED
- PRODUCT_UPDATED
- PRODUCT_DELETED

The log file uses one JSON object per line, making it easy to ingest into Splunk.
