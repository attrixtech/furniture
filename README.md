# thrumble.furniture

A complete, lightweight Furniture Shop Management Software for **thrumble.furniture** built with **Laravel, MySQL, Livewire, Alpine.js, and Tailwind CSS**, designed for furniture retailers, showrooms, wholesalers, and small furniture manufacturers.

## Key Modules
1. **Dashboard**: Sales today/month, outstanding receivables, low stock alerts, pending orders, deliveries, installations, and 6-month revenue chart.
2. **Product & Category Management**: Furniture-specific attributes (Material, Colour, Dimensions, Weight, Finish, Upholstery, Warranty) + Product Variations (3-Seater/2-Seater, King/Queen, 2/3/4-Door) with individual SKUs and stock.
3. **Inventory Management**: Real-time stock tracking, cost & retail valuation, manual stock adjustments, damaged furniture records, stock movement audit trail, and CSV/Excel export.
4. **Customers & Suppliers**: Complete profiles with GSTIN, customer/supplier ledgers, purchase history, and direct payment collection.
5. **Purchases**: Multi-item PO builder, GST calculation, stock receiving into inventory, supplier payments, and printable POs.
6. **Sales & POS Billing**: Fast POS terminal with product/SKU/barcode search, variations, GST, delivery/installation scheduling, Cash/UPI/Card/Bank/Credit modes, A4 GST Tax Invoice, and 80mm Thermal Receipt.
7. **Quotations & Customer Orders**: Formal estimates with custom dimensions & finishes, one-click conversion to Sales Invoice, and order stage tracking.
8. **Custom Furniture Orders**: Made-to-order tracking with dimensions, material, finish, progress percentage, workshop timeline logs, and advance/balance payments.
9. **Deliveries & Installations**: Driver/vehicle assignment, delivery confirmation, carpenter/technician scheduling, and completion tracking.
10. **Payments, Expenses & Reports**: Unified payment vouchers, showroom expense tracking, 13+ business reports with CSV export, user/staff role permissions, business settings, and audit logs.

## Installation (Local / VPS)

```bash
# 1. Install PHP dependencies
composer install

# 2. Install & build frontend assets
npm install && npm run build

# 3. Configure environment
cp .env.example .env
php artisan key:generate
# Update DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env

# 4. Run migrations and seed demo data
php artisan migrate --seed

# 5. Start server
php artisan serve
```

## Demo Accounts
- **Admin**: `admin@thrumble.furniture` / `password`
- **Staff**: `staff@thrumble.furniture` / `password`

## Credits
- **Developed by**: [Attrix Technologies](https://www.attrixtech.com)
- **Marketing by**: [Infusionn Pvt. Ltd.](https://www.infusionn.in)
