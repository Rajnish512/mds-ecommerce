# MDS Shop: Laravel e-commerce store

**Live demo:** https://ecommerce.mishradigitalsolutions.com. The catalogue is sample data.

A small general store built with Laravel 11, Blade, Tailwind CSS and Vite, made for Indian small businesses. Prices are in INR and checkout uses cash on delivery, so it works without a payment gateway.

## Features

**Storefront**
- Home page, shop with category filter, and product pages
- Session cart: add, change quantity, remove
- Checkout with cash on delivery, rate-limited to stop spam orders
- Thank-you page with an order number, and an order-tracking page

**Admin** (`/admin`)
- Dashboard
- Categories and products (create, edit, delete)
- Orders: view and update status
- Customers list
- Built on the AdminLTE theme

## Run locally

Requires PHP 8.2+, Composer 2 and Node.js 20+. In PowerShell, from the project folder:

```powershell
composer install
npm ci
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File database\database.sqlite -Force | Out-Null
php artisan migrate --seed
npm run build
php artisan serve
```

Open http://localhost:8000. The local seeder creates an admin account `admin@mds.test` with the password `password` and a sample catalogue. Change it before using the app anywhere public.

## Tests

```powershell
php artisan test
```

## Credits

Built by [Mishra Digital Solutions](https://mishradigitalsolutions.com). The admin panel uses [AdminLTE](https://adminlte.io) (MIT).
