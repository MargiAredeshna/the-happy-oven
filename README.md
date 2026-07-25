# The Happy Oven — Bakery E-commerce Website

A full-featured bakery e-commerce platform built with **Core PHP**, **MySQL**, **Bootstrap 5**, **jQuery**, HTML5 & CSS3.

## Features

### Customer Website
- Home with hero, featured products, categories, bestsellers, offers, testimonials, newsletter
- Shop with category/price filters, search & sorting
- Product detail page with related products
- Shopping cart (guest + logged-in)
- Checkout with shipping & COD
- Customer registration, login, account (profile, orders, addresses, password)
- About, Contact (with map), FAQ, Privacy, Terms, Returns pages

### Admin Panel (`/admin`)
- Dashboard with stats, sales chart, recent orders, low-stock alerts
- Category & Product CRUD with image uploads
- Order management & status updates
- Customer management
- Daily / Monthly / Yearly sales reports
- Contact message inbox
- Admin profile & password change

## Requirements
- XAMPP / WAMP (PHP 8.0+, MySQL)
- Apache with `mod_rewrite` (optional)

## Installation

1. **Place project** in `htdocs`:
   ```
   C:\xampp\htdocs\the-happy-oven
   ```

2. **Create database** — open phpMyAdmin → Import:
   ```
   database/happy_oven.sql
   ```
   Or run via MySQL CLI:
   ```bash
   mysql -u root < database/happy_oven.sql
   ```

3. **Configure** (if needed) in `config/config.php`:
   - `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`
   - `SITE_URL` — default: `http://localhost/the-happy-oven`

4. **Ensure upload folders are writable**:
   - `uploads/products/`
   - `uploads/categories/`

5. **Open in browser**:
   - Store: http://localhost/the-happy-oven/
   - Admin: http://localhost/the-happy-oven/admin/

## Default Logins

| Role     | Email                 | Password    |
|----------|-----------------------|-------------|
| Admin    | admin@happyoven.com   | admin123    |
| Customer | customer@example.com  | customer123 |

## Project Structure

```
the-happy-oven/
├── admin/           # Admin panel
├── ajax/            # AJAX endpoints (cart, newsletter)
├── assets/images/   # Placeholders & hero art
├── config/          # DB & site config
├── css/             # Front-end styles
├── database/        # SQL schema + seed data
├── includes/        # Header, footer, helpers
├── js/              # jQuery scripts
├── uploads/         # Uploaded product/category images
├── index.php        # Home
├── shop.php         # Shop
├── product.php      # Single product
├── cart.php         # Cart
├── checkout.php     # Checkout
├── login.php / register.php / account.php
├── about.php / contact.php / faq.php
└── privacy.php / terms.php / returns.php
```

## Theme Colors
- Cream `#FBF6EE`
- Brown `#5C3A21`
- Light Orange `#E89B5C`
- Soft Yellow `#F5D76E`

## Notes
- Product images use SVG placeholders until you upload real photos via Admin → Products.
- Payment method is Cash on Delivery (COD).
- Passwords are hashed with PHP `password_hash()`.
- Forms use CSRF tokens and PDO prepared statements.
