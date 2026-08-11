# Online Farm System

Online Farm System is a PHP and PostgreSQL based web application for farmers. It combines agriculture information modules with a simple fertilizer shopping workflow so users can explore crops, vegetables, fruits, fertilizers, and complete basic cart and checkout actions in one place.

## Project Overview

This project was built to support farmers with:

- Agriculture information and guidance
- Crop, vegetable, and fruit browsing
- Fertilizer product management
- Cart and checkout workflow
- User registration and login
- Admin-side fertilizer product handling

## Technologies Used

- PHP
- PostgreSQL
- HTML5
- CSS3
- JavaScript
- Font Awesome
- Windows batch scripts for local server startup

## Tech Stack Details

- Backend: PHP
- Database: PostgreSQL
- Frontend: HTML, CSS, JavaScript
- Icons: Font Awesome CDN
- Local server: PHP built-in server via `scripts/start_server.bat`
- Environment config: optional `.env` file loaded by `includes/con_pg.php`

## Main Modules

- Authentication: `pages/user_reg.php`, `pages/user_login.php`, `includes/auth.php`, `pages/logout.php`
- Public pages: `pages/homepage.php`, `pages/about_us.php`, `pages/contact_us.php`, `pages/help.php`
- User landing and dashboard: `pages/welcome.php`, `pages/farmer_dashboard.php`
- Agro information section: `pages/agroinfo.php`, `pages/crop_insights.php`
- Crop pages: `pages/Crop.php`, `pages/c1.php`, `pages/c2.php`, `pages/c3.php`
- Vegetable pages: `pages/vegetable.php`, `pages/v1ladyfinger.php`, `pages/v2potato.php`, `pages/v3califlower.php`
- Fruit pages: `pages/Fruit.php`, `pages/f1.php`, `pages/f2.php`, `pages/f3.php`
- Fertilizer store: `pages/fertilizer_hub.php`, `pages/fertilizer.php`, `pages/cart_fert.php`, `pages/checkout.php`
- Admin panel: `pages/admin.php`
- Shared includes: `includes/`
- Stylesheets: `css/`
- Scripts: `js/`
- Images: `images/`
- Documents: `documents/`
- Database files: `database/postgres.sql`, `database/migrations.sql`

## Key Features

- New user registration and existing user login
- Session-based user access
- Farmer dashboard with quick navigation
- Agro information dashboard for crops, vegetables, fruits, and fertilizer pages
- Fertilizer product listing with add-to-cart option
- Cart quantity update and item removal
- Checkout page for placing orders
- Admin page for adding, editing, and deleting fertilizer products
- PostgreSQL-backed storage for users, products, cart, and home page data

## Database Tables Used

The project database includes tables such as:

- `users`
- `products`
- `cart`
- `home`
- `crop`
- `fruit`
- `admin`

## Project Flow

1. The user opens the website from `index.php`, which redirects to `pages/homepage.php`.
2. A new user registers through `pages/user_reg.php`.
3. An existing user logs in through `pages/user_login.php`.
4. After login, the user is redirected to `pages/welcome.php`.
5. From the welcome page, the user can open Agro Info, Fertilizer, or Cart modules.
6. In `pages/agroinfo.php`, the user can explore crop, vegetable, fruit, fertilizer, and dashboard sections.
7. In `pages/Crop.php`, `pages/vegetable.php`, and `pages/Fruit.php`, the user browses agricultural categories and detailed pages.
8. In `pages/fertilizer_hub.php`, the user gets quick access to fertilizer products, cart, and admin options.
9. In `pages/fertilizer.php`, the user views fertilizer products and adds them to the cart.
10. In `pages/cart_fert.php`, the user can update quantity, remove items, or continue to checkout.
11. In `pages/checkout.php`, the user enters order details and completes the order process.
12. In `pages/admin.php`, the admin manages fertilizer products by adding, updating, and deleting them.


## Frontend Screenshots

### Public Pages

| Homepage | About Us |
|---|---|
| ![Homepage](images/screenshots/homepage.png) | ![About Us](images/screenshots/about-us.png) |

| Contact Us | Help |
|---|---|
| ![Contact Us](images/screenshots/contact-us.png) | ![Help](images/screenshots/help.png) |

| Contact Redirect | Index Redirect |
|---|---|
| ![Contact Redirect](images/screenshots/contact.png) | ![Index Redirect](images/screenshots/index.png) |

### Authentication And User Flow

| User Login | User Registration |
|---|---|
| ![User Login](images/screenshots/user-login.png) | ![User Registration](images/screenshots/user-reg.png) |

| Welcome | Farmer Dashboard |
|---|---|
| ![Welcome](images/screenshots/welcome.png) | ![Farmer Dashboard](images/screenshots/farmer-dashboard.png) |

| Logout Redirect | Legacy Registration Redirect |
|---|---|
| ![Logout Redirect](images/screenshots/logout.png) | ![Legacy Registration Redirect](images/screenshots/regis.png) |

### Agro Information Pages

| Agro Info | Crop Insights |
|---|---|
| ![Agro Info](images/screenshots/agroinfo.png) | ![Crop Insights](images/screenshots/crop-insights.png) |

| Crop Listing | Crop Detail C1 |
|---|---|
| ![Crop Listing](images/screenshots/crop.png) | ![Crop Detail C1](images/screenshots/c1.png) |

| Crop Detail C2 | Crop Detail C3 |
|---|---|
| ![Crop Detail C2](images/screenshots/c2.png) | ![Crop Detail C3](images/screenshots/c3.png) |

### Vegetable And Fruit Pages

| Vegetable Listing | Ladyfinger Detail |
|---|---|
| ![Vegetable Listing](images/screenshots/vegetable.png) | ![Ladyfinger Detail](images/screenshots/v1ladyfinger.png) |

| Potato Detail | Cauliflower Detail |
|---|---|
| ![Potato Detail](images/screenshots/v2potato.png) | ![Cauliflower Detail](images/screenshots/v3califlower.png) |

| Fruit Listing | Fruit Detail F1 |
|---|---|
| ![Fruit Listing](images/screenshots/fruit.png) | ![Fruit Detail F1](images/screenshots/f1.png) |

| Fruit Detail F2 | Fruit Detail F3 |
|---|---|
| ![Fruit Detail F2](images/screenshots/f2.png) | ![Fruit Detail F3](images/screenshots/f3.png) |

### Fertilizer Store And Admin

| Fertilizer Hub | Fertilizer Products |
|---|---|
| ![Fertilizer Hub](images/screenshots/fertilizer-hub.png) | ![Fertilizer Products](images/screenshots/fertilizer.png) |

| Cart | Checkout |
|---|---|
| ![Cart](images/screenshots/cart-fert.png) | ![Checkout](images/screenshots/checkout.png) |

| Admin | Legacy Products Redirect |
|---|---|
| ![Admin](images/screenshots/admin.png) | ![Legacy Products Redirect](images/screenshots/products.png) |

### Selection Pages

| Select VCF | Select1 |
|---|---|
| ![Select VCF](images/screenshots/select-vcf.png) | ![Select1](images/screenshots/select1.png) |

## Folder Structure

```text
ONLINE_SYSTEM_FOR_FARM/
|-- index.php
|-- README.md
|-- .env.example
|-- .gitignore
|-- css/
|   |-- style.css
|   |-- style_fert.css
|   |-- style_login.css
|   `-- user_login.css
|-- js/
|   `-- script.js
|-- images/
|-- includes/
|   |-- auth.php
|   |-- con_pg.php
|   |-- Config.php
|   |-- header.php
|   `-- footer.php
|-- pages/
|   |-- homepage.php
|   |-- user_login.php
|   |-- user_reg.php
|   |-- welcome.php
|   |-- farmer_dashboard.php
|   |-- agroinfo.php
|   |-- Crop.php
|   |-- vegetable.php
|   |-- Fruit.php
|   |-- fertilizer_hub.php
|   |-- fertilizer.php
|   |-- cart_fert.php
|   |-- checkout.php
|   `-- admin.php
|-- database/
|   |-- postgres.sql
|   `-- migrations.sql
|-- documents/
|-- scripts/
|   |-- start_server.bat
|   `-- stop_server.bat
`-- nbproject/
```

## How To Run Locally

1. Install PHP with PostgreSQL extension enabled.
2. Install PostgreSQL.
3. Create or choose a PostgreSQL database.
4. Copy `.env.example` to `.env` and update your database credentials.
5. Restore the dump from `database/postgres.sql`.
6. If you want the newer schema additions, also run `database/migrations.sql`.
7. Start the local server using:

```bat
scripts\start_server.bat
```

Or run PHP directly from the project root:

```bash
php -S localhost:8080 -t .
```

8. Open the project in your browser:

```text
http://localhost:8080/
```

## Deploying to Vercel

This project includes a `vercel.json` configuration file pre-configured with `@vercel/php` for deployment on Vercel.

### Prerequisites for Vercel
1. A **Cloud PostgreSQL Database** (e.g., [Neon.tech](https://neon.tech), [Supabase](https://supabase.com), or Vercel Postgres).
2. The Vercel CLI (`npm i -g vercel`) or a GitHub repository connected to Vercel.

### Step-by-Step Deployment Guide

1. **Set Up Cloud Database:**
   - Create a free PostgreSQL database on Neon, Supabase, or Vercel Postgres.
   - Run `database/postgres.sql` and `database/migrations.sql` on your cloud database using your provider's SQL Query Editor or `psql`.

2. **Configure Environment Variables in Vercel:**
   In your Vercel Project Settings > Environment Variables, set:
   - `DATABASE_URL` (or `POSTGRES_URL`): `postgres://user:password@host:5432/dbname?sslmode=require`
   *(Or set `PGHOST`, `PGPORT`, `PGDATABASE`, `PGUSER`, `PGPASSWORD`, and `PGSSLMODE=require` individually).*

3. **Deploy:**
   Deploy using the Vercel CLI:
   ```bash
   vercel
   ```
   Or push to GitHub and connect your repository in the Vercel Dashboard.

## Notes

- `index.php` now redirects to `pages/homepage.php`.
- Shared PHP files are stored in `includes/`.
- Frontend assets are organized into `css/`, `js/`, and `images/`.
- `includes/con_pg.php` supports both environment variables and local fallback credentials.
- `database/postgres.sql` is a PostgreSQL dump archive, so `pg_restore` may be needed depending on how you import it.
- Legacy pages such as `pages/products.php`, `pages/regis.php`, `pages/contact.php`, and `pages/index.php` now redirect to their active replacements.

## Purpose Of The Project

The main goal of this project is to provide a simple digital platform for farmers where they can access farm-related information and use a small fertilizer ordering workflow through one web application.


