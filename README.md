# E-Commerce Website

A PHP and MySQL supermarket e-commerce project. The application demonstrates a basic online shopping workflow, including customer accounts, product browsing, a shopping cart, order placement, and administrative product/order management.

## Features

- Customer registration and login
- Product catalogue with product details
- Product search and category filtering
- Add products to a shopping cart
- Update quantities, remove items, and calculate cart totals
- Order placement and receipt pages
- Admin pages for managing products and orders
- MySQL database schema included in `supermarketdb.sql`

## Technology Stack

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript
- **Icons:** Font Awesome

## Getting Started

### Prerequisites

- PHP-enabled local web server (for example, XAMPP)
- MySQL
- A browser

### Setup

1. Clone or download this repository.
2. Place the project folder in your local web server's document root (for XAMPP, this is usually `htdocs`).
3. Start Apache and MySQL.
4. Open phpMyAdmin and import `supermarketdb.sql`.
5. Check the database settings in `connect.php` and update them for your local environment.
6. Open the project through your local server, for example: `http://localhost/E-Commerce-Website/`.

> The database connection file currently uses local-development defaults. Adjust the host, username, password, and database name to match your environment.

## Project Structure

- `*.php` — application pages and server-side logic
- `css/`, `styles.css`, `adminstyle.css` — styling
- `js/`, `design.js` — client-side scripts
- `images/` — product images
- `supermarketdb.sql` — database schema and sample data

## Security and Project Status

This repository is presented as a learning/demo project, not a production-ready storefront. Before deploying it publicly, review and improve authentication and authorization, password hashing, SQL query parameterization, input validation, session handling, and CSRF protection. Do not reuse development database credentials in production.

## License

See [LICENSE](LICENSE) if one is added to this repository. Until then, no separate project license is specified.
