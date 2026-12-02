# E-Commerce Website

A PHP and MySQL supermarket e-commerce project demonstrating customer registration, product browsing, shopping cart workflows, order placement, and staff administration.

## Technology

- PHP 8+
- MySQL / MariaDB
- HTML, CSS, JavaScript
- Font Awesome

## Features

- Customer registration and login
- Product catalogue, search, and category filtering
- Shopping cart and order receipt
- Staff product management
- Order status management
- Administrator-created staff accounts

## Local setup

1. Install PHP 8+, MySQL/MariaDB, and a web server such as Apache.
2. Clone the repository into the web server document root.
3. Import `supermarketdb.sql` into a database named `supermarketdb`.
4. Configure database environment variables for the PHP server process:
   - `DB_HOST` (optional; defaults to `127.0.0.1`)
   - `DB_NAME` (optional; defaults to `supermarketdb`)
   - `DB_USER` (required)
   - `DB_PASSWORD` (required)
5. Ensure the web server can write to the `images/` directory for product image uploads.
6. Open the project through your local web server.

Do not commit real database credentials or production configuration to Git.

## Account setup and password migration

- The SQL dump no longer seeds the old sample users, including the hard-coded default administrator account.
- New registrations store passwords using PHP's `password_hash()`.
- Existing legacy accounts are upgraded to password hashes on their next successful login. Reset or replace any known default credentials immediately.
- Create the first administrator using a one-time, trusted server-side setup script that inserts an account with a `password_hash()` value and category `admin`. Delete that setup script immediately after use. Never expose an administrator bootstrap endpoint publicly.
- Staff accounts should be created by an authenticated administrator.

## Security work applied

- Database credentials are read from environment variables.
- Login, registration, staff account creation, product search, and product creation use parameterized SQL.
- Passwords are hashed for new accounts; legacy plaintext passwords are migrated on successful login.
- Session IDs are regenerated after login and cleared on logout.
- Role checks protect customer, staff, and administrator pages.
- Product uploads are restricted to PNG/JPEG images with a randomized filename and a 5 MB limit.
- Sample user credentials were removed from the SQL dump.

## Important remaining hardening

This is still a student/demo application, not production-ready. The existing schema and several legacy endpoints need further work, including per-user cart and order ownership, CSRF protection, prepared statements and output escaping across all remaining product/order endpoints, stronger inventory validation, and transaction-safe checkout. Review the entire application before public deployment. Use a dedicated least-privilege database account, HTTPS, secure cookie settings, and regular backups.

## License

See the repository's LICENSE file if one is present.
