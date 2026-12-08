# App Kasir

Simple cashier (point-of-sale) app built with Laravel + MySQL.

**Features**
- Products: create, read (search + pagination), update, delete
- Cashier: pick products, quantities, payment and change calculated automatically
- Transactions: list, detail, delete (stock is restored)
- Receipt printing: 58/80 mm thermal layout at `transactions/{id}/receipt` (store name, address, footer and paper width are set via `STORE_*` in `.env`)
- Stock is reduced inside a DB transaction with row locking (no overselling)

