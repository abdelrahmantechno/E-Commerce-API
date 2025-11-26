# E-Commerce API

![Laravel](https://img.shields.io/badge/Laravel-12.x-red) ![PHP](https://img.shields.io/badge/PHP-8.2-blue) ![MySQL](https://img.shields.io/badge/MySQL-8-green) ![Swagger](https://img.shields.io/badge/Swagger-API-orange)

## Overview

**E-Commerce API** is built with Laravel 12 and provides a complete API for e-commerce with all essential and advanced features:

-   Products & Categories management
-   Cart & Wishlist system
-   Orders & Coupons management
-   Reviews & Ratings system
-   Stripe Sandbox payment integration
-   API protection using Tokens (Sanctum)
-   Rate limiting for each route
-   Full API documentation via Swagger UI
-   Ready for testing and experimentation

---

## Features

### Users / Auth

-   User registration (Register)
-   Login + Logout
-   API protection using Laravel Sanctum
-   Admin & Customer support

### Products & Categories

-   Full CRUD for Products and Categories
-   Upload Main & Gallery images
-   Search, filter, and sort products

### Cart System

-   Works for logged-in users or guests
-   Add, update, remove, clear cart items
-   Apply coupons and check stock availability

### Wishlist

-   Add and remove products
-   Only available for logged-in users

### Orders & Payments

-   Create orders from the cart
-   Stripe Sandbox payment integration
-   Webhook to confirm payment
-   Manage order status

### Coupons / Discounts

-   Full CRUD for coupons
-   Set coupon validity and discount amount

### Reviews / Ratings

-   Add, edit, and delete reviews
-   Rate products from 1 to 5
-   Calculate average rating per product

### Rate Limiting

-   Protect API from excessive requests
-   Apply per route type

### Documentation

-   **Swagger UI** for all endpoints
-   **Postman Collection** ready for testing

---

## Installation

```bash
git clone https://github.com/username/ecommerce-api.git
cd ecommerce-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

---

## Testing API

-   Swagger UI: `/api/documentation`
-   Postman Collection: included in the project

---

## Payment

-   Stripe Sandbox ready for testing
-   API keys in `.env.example`

---

## License

MIT License
