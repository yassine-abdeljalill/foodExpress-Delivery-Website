# FoodExpress — Food Delivery Platform

A full-stack, role-based food ordering platform built with PHP and MySQL. 
Supports four distinct roles — clients, restaurants, delivery drivers, and 
administrators — each with their own dashboard and permissions.

## Screenshots
[Add 2-3 screenshots here: homepage, restaurant menu view, cart/checkout, admin dashboard]

## Features

- **Client**: browse restaurants (filter by cuisine/rating), add to cart, 
  checkout, track order status, cancel pending orders
- **Restaurant**: manage products (create/edit/delete, availability toggle, 
  image upload), update order status
- **Delivery Driver**: view unassigned pending orders, accept deliveries, 
  mark as delivered
- **Admin**: manage clients/restaurants/drivers, view delivery history, 
  update order statuses

## Tech Stack

- **Backend**: PHP (procedural, MySQLi)
- **Database**: MySQL — 8 tables (Client, Restaurant, Livreur, Admin, 
  Produit, Commande, Ligne_Commande, Historique)
- **Frontend**: HTML, CSS, vanilla JavaScript
- **Cart persistence**: PHP session storage via async fetch requests

## Database Schema

Relational schema with foreign keys linking restaurants → products, 
clients → orders, orders → order lines, and drivers/orders → delivery history.

## Setup

1. Import `foodExpress.sql` into MySQL/MariaDB
2. Configure database credentials in `connection.php`
3. Serve the project through a local PHP server (e.g. XAMPP, WAMP, or `php -S`)
4. Navigate to `index.php`

## What I'd Improve

This was built as a learning project. If I revisited it today, I'd:
- Replace MD5 password hashing with `password_hash()` / bcrypt
- Move from raw string interpolation to prepared statements throughout
- Separate business logic from page rendering (currently procedural, no MVC layer)
