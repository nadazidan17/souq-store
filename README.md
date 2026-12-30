# Souq

A small online store built from scratch with **PHP 8 and MySQL**, no framework.
Accounts, a searchable catalogue, a cart, a checkout that writes real orders,
and an admin area with roles, in one codebase of about 2,800 lines of PHP plus one stylesheet.

![Home page](docs/home.png)

## What it does

**Shop**
- Catalogue with keyword search (name and description), category filter, price range, sorting and pagination
- Product pages with live stock, and an out-of-stock state that disables buying

**Accounts**
- Registration and sign-in with `password_hash()` (bcrypt) and `password_verify()`
- Sessions regenerated on sign-in, `HttpOnly` + `SameSite=Lax` session cookie
- A CSRF token on every form, checked server-side before any write
- Customers see only their own orders

**Cart and checkout**
- Cart in the session, with quantities and removal
- Shipping rule: flat 60 EGP below 2,000 EGP, free above it
- Checkout validates the delivery details, then writes the order in a transaction

**Admin** (`role = admin` only)
- Dashboard: order count, pending orders, revenue, live products, low stock
- Product management: create, edit, hide from the shop, stock levels
- Order management: filter by status, change status

![Admin dashboard](docs/admin.png)

## The parts worth reading

`app/Models/Order.php` is where the interesting work is. Placing an order runs
inside one database transaction:

1. The product rows are re-read with `SELECT ... FOR UPDATE`, so two shoppers
   cannot buy the last item at the same time.
2. Prices and line totals are computed from the database, never from the form,
   so a tampered request cannot change what an order costs.
3. Stock is decremented with `UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?`
   and the affected-row count is checked.
4. If any step fails, for example not enough stock or a product hidden mid-checkout, the
   whole transaction rolls back and no order is written.

Every query goes through PDO prepared statements (`ATTR_EMULATE_PREPARES` off),
so user input never reaches SQL as a string.

## Requirements

- PHP 8.0 or newer with `pdo_mysql`
- MySQL 8 or MariaDB 10.4+

## Run it

### XAMPP (Windows or macOS)

1. Copy the project into `htdocs`, for example `htdocs/souq`.
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Create the database. Either
   - open `http://localhost/phpmyadmin`, go to **Import**, and import
     `database/schema.sql` then `database/seed.sql`; or
   - from the project folder run `php tools/setup.php`
4. Open `http://localhost/souq/public/`.

If your MySQL root user has a password, set it in `config/config.php` (or in the
`DB_USER` / `DB_PASS` environment variables).

### PHP's built-in server

```bash
php tools/setup.php            # creates the database and loads schema + seed data
php -S localhost:8000 -t public
```

Then open <http://localhost:8000>.

## Demo accounts

| Role     | Email               | Password        |
| -------- | ------------------- | --------------- |
| Customer | `customer@souq.test` | `Customer1234!` |
| Admin    | `admin@souq.test`    | `Admin1234!`    |

Both are created by `database/seed.sql`, with hashed passwords. Change or delete
them before using this anywhere public.

## Tests

```bash
php tests/run.php
```

48 checks against a real MySQL database (it creates `souq_test`, loads the schema
and seed, and exercises the models directly). What they cover:

- seed data loads, and passwords are stored hashed and verify correctly
- wrong passwords and unknown emails are rejected
- the admin role check passes for the admin and fails for a customer
- pagination totals, page clamping, search (name and description, case
  insensitive), category filter, price range, sorting
- cart maths, including the free-shipping threshold
- checkout writes the order and its items, decrements stock, and ties the order
  to the signed-in customer
- another user cannot open someone else's order
- an oversell attempt throws, writes no order, and leaves stock untouched
- status changes are validated, and a hidden product leaves the catalogue
- CSRF tokens match only their own session token

## Project structure

```
config/            settings (database, shipping, currency)
database/          schema.sql and seed.sql
app/Core/          Database (PDO), Router, Auth, Csrf, View, Config, helpers
app/Models/        User, Category, Product, Cart, Order
app/Controllers/   Home, Shop, Cart, Checkout, Order, Auth, Admin
app/Views/         layout and pages, plain PHP templates
public/            index.php (front controller) and assets
tools/setup.php    creates the database and loads schema + seed
tests/run.php      end-to-end checks
```

Routing is a query string (`public/index.php?r=shop`), so the app runs on any PHP
host without rewrite rules: XAMPP, shared hosting, or `php -S`.

## What is not included

- No real payment provider. Checkout records the order as `pending`; payment is
  out of scope for the demo.
- No email notifications.
- No image uploads: products are shown with generated gradient tiles, so the
  project has no binary assets to ship.
