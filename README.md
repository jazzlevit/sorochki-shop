# Сорочки ОПТ

A clothing ecommerce built with Laravel 12, Inertia.js, React, and Filament. Customers browse products, add them to cart, and place orders. Admins manage the catalog and orders via a Filament panel.

## Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12 + PHP 8.2+ |
| Auth | Laravel Breeze |
| Frontend bridge | Inertia.js v2 |
| UI | React 18 + Tailwind CSS 3 |
| Admin panel | Filament 3 |
| Database | SQLite (default) |
| Asset build | Vite |

---

## Getting Started

### Requirements

- PHP 8.2+
- Composer
- Node.js 18+ and npm

### Installation

```bash
# 1. Clone and install PHP dependencies
git clone <repo-url> rubashki-shop
cd rubashki-shop
composer install

# 2. Copy environment file and generate app key
cp .env.example .env
php artisan key:generate

# 3. Run migrations and seed sample data
php artisan migrate --seed

# 4. Create storage symlink for product images
php artisan storage:link

# 5. Install and build frontend assets
npm install
npm run build
```

### Running Locally

Run both processes simultaneously (two terminals):

```bash
# Terminal 1 — PHP dev server
php artisan serve

# Terminal 2 — Vite hot-reload
npm run dev
```

The app is available at `http://localhost:8000`.

### Default Credentials

The seeder creates a test user with admin access:

| Field | Value |
|---|---|
| Email | `test@example.com` |
| Password | `password` |

Use these credentials to log in to both the storefront (`/login`) and the admin panel (`/admin`).

### Admin Access Control

Only users with `is_admin = true` can access the Filament admin panel at `/admin`.

**Creating a new admin user:**

```bash
# Interactive mode (recommended)
php artisan user:create-admin

# With arguments
php artisan user:create-admin admin@example.com SecurePassword123
```

**Granting admin access to an existing user:**

```bash
php artisan user:make-admin test@example.com
```

**Revoking admin access:**

```bash
php artisan user:revoke-admin test@example.com
```

**Or update directly in the database:**

```sql
UPDATE users SET is_admin = 1 WHERE email = 'test@example.com';
```

---

## Project Structure

```
rubashki-shop/
├── app/
│   ├── Filament/
│   │   ├── Resources/          # Admin CRUD resources
│   │   │   ├── CategoryResource.php
│   │   │   ├── ProductResource.php
│   │   │   └── OrderResource.php
│   │   └── Widgets/            # Dashboard widgets
│   │       ├── StatsOverviewWidget.php
│   │       └── LatestOrdersWidget.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ShopController.php       # Storefront pages
│   │   │   ├── CartController.php       # Cart CRUD
│   │   │   ├── CheckoutController.php   # Checkout page
│   │   │   ├── OrderController.php      # Order creation & history
│   │   │   └── Auth/                    # Breeze auth controllers
│   │   └── Middleware/
│   │       └── HandleInertiaRequests.php  # Shares cartCount + flash globally
│   ├── Models/
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── ProductImage.php
│   │   ├── Cart.php
│   │   ├── CartItem.php
│   │   ├── Order.php
│   │   └── OrderItem.php
│   ├── Providers/
│   │   └── Filament/
│   │       └── AdminPanelProvider.php   # Filament panel config
│   └── Services/
│       └── CartService.php              # Cart resolution + guest→user merge
├── database/
│   ├── migrations/              # 7 shop migrations + 3 framework defaults
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── ShopSeeder.php       # 4 categories + 13 products
├── resources/
│   └── js/
│       ├── Layouts/
│       │   ├── ShopLayout.jsx           # Storefront layout (header, footer, cart badge)
│       │   ├── AuthenticatedLayout.jsx  # Breeze auth layout
│       │   └── GuestLayout.jsx
│       └── Pages/
│           ├── Shop/
│           │   ├── Home.jsx             # / — hero, categories, featured products
│           │   ├── Products.jsx         # /shop — full catalog with filters
│           │   ├── Category.jsx         # /shop/category/{slug}
│           │   ├── Product.jsx          # /shop/products/{slug}
│           │   ├── Cart.jsx             # /cart
│           │   ├── Checkout.jsx         # /checkout
│           │   └── OrderConfirmation.jsx
│           ├── Orders/
│           │   └── Index.jsx            # /orders — auth user order history
│           ├── Auth/                    # Breeze auth pages
│           ├── Profile/
│           └── Dashboard.jsx
└── routes/
    ├── web.php                  # All storefront + cart + order routes
    └── auth.php                 # Breeze auth routes
```

---

## Database Schema

### Tables

| Table | Purpose |
|---|---|
| `users` | Auth (Breeze) |
| `categories` | Product categories |
| `products` | Product catalog |
| `product_images` | One-to-many images per product (sorted by `sort_order`) |
| `carts` | One cart per user or guest session |
| `cart_items` | Line items in a cart; unique on `(cart_id, product_id, size)` |
| `orders` | Placed orders with customer snapshot |
| `order_items` | Line items in an order; snapshotted name and price |

### Price Format

All prices are stored as **unsigned integers in kopecks** (1/100 of UAH).

```
149900 kopecks = 1499.00 ₴
```

This avoids floating-point issues. Display helper used everywhere:

```php
number_format($price / 100, 0, '.', ' ') . ' ₴'
```

---

## Routes

### Storefront

| Method | URL | Controller | Description |
|---|---|---|---|
| `GET` | `/` | `ShopController@home` | Homepage with featured products |
| `GET` | `/shop` | `ShopController@index` | Full catalog, filterable |
| `GET` | `/shop/category/{slug}` | `ShopController@category` | Category page |
| `GET` | `/shop/products/{slug}` | `ShopController@show` | Product detail page |

### Cart

| Method | URL | Controller | Description |
|---|---|---|---|
| `GET` | `/cart` | `CartController@show` | View cart |
| `POST` | `/cart/add` | `CartController@add` | Add item |
| `PATCH` | `/cart/items/{item}` | `CartController@update` | Update quantity |
| `DELETE` | `/cart/items/{item}` | `CartController@remove` | Remove item |

### Orders

| Method | URL | Middleware | Description |
|---|---|---|---|
| `GET` | `/checkout` | — | Checkout form |
| `POST` | `/orders` | — | Place order (DB transaction) |
| `GET` | `/orders/{order}/confirmation` | — | Order confirmation page |
| `GET` | `/orders` | `auth` | Order history (auth only) |

---

## Admin Panel

Access at `/admin`. Log in with any user account that has been granted Filament access (all users have access in the default setup).

### Resources

**Categories** (`/admin/categories`)
- Create, edit, delete categories
- Name field auto-generates the slug
- Toggle active/inactive

**Products** (`/admin/products`)
- Tabbed form: Details tab + Images tab
- Details: category, name (auto-slug), rich text description, price in kopecks, stock, size checkboxes, active/featured toggles
- Images: repeater with file upload (stored in `storage/app/public/products/`) + sort order
- Table filters: category, active status, featured, low stock (≤ 5)

**Orders** (`/admin/orders`)
- No create action — orders come from customers only
- Edit: change status only
- View: full order with line items
- Quick action: mark as completed; bulk action: cancel
- Filters: status, date range

### Dashboard Widgets

| Widget | Shows |
|---|---|
| Stats Overview | Orders today / Revenue this month / Low-stock count |
| Latest Orders | Last 10 orders with status badges and view links |

---

## Key Behaviors

### Cart: Guest vs Authenticated

- **Guest** cart is identified by Laravel session ID (`session_id` column).
- **Auth** cart is identified by `user_id`.
- On login, the guest cart is automatically merged into the user's cart. Items with the same `(product_id, size)` pair have their quantities summed; unique items are moved as-is. The guest cart is then deleted.

### Order Flow

1. Customer fills cart → goes to `/checkout`
2. Submits the form → `POST /orders`
3. Server runs a **database transaction**:
   - Creates `Order` with customer snapshot fields
   - Creates `OrderItem` per cart line (snapshots product name + price)
   - Decrements `products.stock` for each item
   - Updates `order.total` from summed items
   - Deletes the cart (cascades to cart_items)
4. Guest: session stores `last_order_email` for confirmation page access control
5. Redirect to `/orders/{id}/confirmation`

### Shared Inertia Props

`HandleInertiaRequests::share()` injects these props into every page:

```js
props.auth.user      // null or { id, name, email }
props.cartCount      // integer — total quantity in active cart
props.flash.success  // string or null
props.flash.error    // string or null
```

---

## Development Commands

```bash
# Run dev server with hot reload
php artisan serve & npm run dev

# Re-run migrations from scratch + reseed
php artisan migrate:fresh --seed

# Clear all caches
php artisan optimize:clear

# Build for production
npm run build

# PHP code style (Pint)
./vendor/bin/pint
```

---

## Deploy
```bash
# Build for production (production doesn't have npm insalled)
npm run build

# Git push
git push origin main
```
