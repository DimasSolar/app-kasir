# App Kasir

Simple cashier (point-of-sale) app built with Laravel + MySQL.

**Features**
- Products: create, read (search + pagination), update, delete
- Cashier: pick products, quantities, payment and change calculated automatically
- Transactions: list, detail/print, delete (stock is restored)
- Stock is reduced inside a DB transaction with row locking (no overselling)

## Setup
Requirements: PHP 8.2+, Composer, MySQL/MariaDB.

```bash
git clone https://github.com/DimasSolar/app-kasir && cd app-kasir
./setup.sh                  # installs Laravel framework files around this app's code
```

Edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=app_kasir
DB_USERNAME=root
DB_PASSWORD=
```

Create the empty database `app_kasir`, then:
```bash
php artisan migrate --seed
php artisan serve
```
Open http://127.0.0.1:8000
