# App Kasir

Simple cashier (point-of-sale) app built with Laravel + MySQL.

**Features**
- Products: create, read (search + pagination), update, delete
- Cashier: pick products, quantities, payment and change calculated automatically
- Transactions: list, detail/print, delete (stock is restored)
- Stock is reduced inside a DB transaction with row locking (no overselling)

