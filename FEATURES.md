# thrumble.furniture — Complete Feature Guide

**Branded under Thrumble** | Furniture Shop, Showroom & Workshop Management Software  
*Built for Indian Furniture Retailers, Showrooms, Wholesalers, and Custom Furniture Makers*

---

## 1. Executive Overview

**thrumble.furniture** is a lightweight, single-branch, full-lifecycle **Furniture Shop Management System** built on **Laravel 13** and **Tailwind CSS v4**. It consolidates showroom Point-of-Sale (POS) billing, furniture catalog management (with timber/material attributes and size/seating variations), inventory valuation, supplier purchasing, formal quotations, made-to-order custom furniture workshop tracking, home delivery logistics, on-site carpenter installation tracking, customer/supplier ledgers, showroom expenses, and business analytics into a single compact interface.

### Ideal Target Business in India
- **Retail Furniture Showrooms** (e.g., Kirti Nagar / Banjara Hills / local city furniture markets selling sofas, beds, dining sets, wardrobes, TV units, mattresses, and office chairs)
- **Furniture Wholesalers & Institutional Suppliers** (corporate & coworking bulk orders with GSTIN invoicing and credit ledgers)
- **Showrooms with Custom Carpentry / Workshop Units** (accepting bespoke made-to-order furniture with custom dimensions, wood species, polish/finish specifications, advance deposits, and multi-stage workshop progress tracking)

### Core Value Proposition
- **Furniture-Native Product Modeling**: Captures furniture-specific attributes (timber/material, dimensions $L \times W \times H$, weight, finish, upholstery, warranty) alongside SKU-level variations (e.g., King/Queen/Single beds or 3-Seater/2-Seater/1-Seater sofas).
- **End-to-End Order Lifecycle**: Tracks a sale from **Quotation** $\rightarrow$ **Confirmed Customer Order** $\rightarrow$ **Tax Invoice (A4 & 80mm Thermal)** $\rightarrow$ **Delivery Dispatch** $\rightarrow$ **Carpenter Installation**.
- **Transactional Integrity**: Wraps sales, purchases, stock adjustments, payments, and quotation-to-invoice conversions in database transactions (`DB::transaction`) with row-level stock locking (`lockForUpdate()`) and a full stock movement & audit log trail.
- **Zero-Bloat Single-Branch Design**: Clean 12–13px compact table UI designed for fast daily counter billing without multi-tenant or ERP overhead.

### Quick Codebase Metrics

| Metric | Verified Count / Value | Source |
| :--- | :--- | :--- |
| **Core Functional Modules** | **18** (sidebar modules + Auth & POS) | `routes/web.php`, `resources/views/layouts/app.blade.php` |
| **Eloquent Models** | **23** | `app/Models/*.php` |
| **HTTP Controllers** | **20** (19 feature controllers + base `Controller`) | `app/Http/Controllers/*.php` |
| **Database Migrations / Tables** | **18** migration files / **21** tables | `database/migrations/*.php` |
| **Web Routes** | **100** web routes (+ `/up` health check) | `routes/web.php`, `bootstrap/app.php` |
| **API Routes** | **0** (web/AJAX JSON responses on select routes) | `routes/` |
| **Blade Templates** | **48** `.blade.php` files | `resources/views/` |
| **User Roles** | **2** (`admin`, `staff`) + JSON permissions | `app/Models/User.php`, `database/seeders/DatabaseSeeder.php` |
| **Core Stack** | Laravel `^13.17`, PHP `^8.3`, Livewire `^4.4`, Tailwind CSS `^4.0`, Vite `^8.0` | `composer.json`, `package.json` |

---

## 2. Technology Stack & Architecture

Verified directly from `composer.json`, `package.json`, `bootstrap/app.php`, and `config/`:

| Layer | Technology / Package | Version / Configuration |
| :--- | :--- | :--- |
| **Backend Framework** | `laravel/framework` on PHP `^8.3` | `^13.17` |
| **UI & Reactivity** | Blade templates + `livewire/livewire` (`^4.4`, bundled Alpine.js) | `@livewireStyles` / `@livewireScripts` + `x-data` / `x-model` / `x-show` |
| **Styling & Build** | Tailwind CSS (`@tailwindcss/vite ^4.0.0`), `vite ^8.0.0`, `laravel-vite-plugin ^3.1` | Inter font (Google Fonts) & Font Awesome `6.5.1` CDN |
| **Authentication** | Laravel session-based `web` guard (`eloquent` `User` provider) | `config/auth.php`, `AuthController` |
| **Database** | SQLite default in `.env.example` / `config/database.php`; MySQL & MariaDB configured | InnoDB/SQLite decimal `(12,2)` financial columns |
| **Session / Cache / Queue** | `database` driver for `sessions`, `cache`, and `jobs` | `0001_01_01_000001` & `0001_01_01_000002` migrations |
| **Exports & Printing** | Native PHP `StreamedResponse` (`fputcsv`) + Browser `window.print()` print CSS | No external DomPDF or PhpSpreadsheet packages installed |
| **Barcodes** | CSS/HTML simulated barcode label view (`products/barcode.blade.php`) | No external barcode SVG/PNG generator package installed |
| **Developer Tooling** | `laravel/tinker ^3.0`, `laravel/pint ^1.27`, `laravel/pail ^1.2.5`, `phpunit/phpunit ^12.5.12`, `mockery/mockery ^1.6` | `composer.json` |

### Architectural Pattern
- **Monolithic MVC**: Standard Laravel resource and action controllers under `App\Http\Controllers` interacting directly with Eloquent models (`App\Models\*`) and rendering Blade views.
- **Database Transactions & Concurrency Control**: Financial and stock-mutating workflows (`SaleController::store`, `SaleController::addPayment`, `PurchaseController::store`, `PurchaseController::receiveStock`, `PurchaseController::addPayment`, `InventoryController::adjust`, `InventoryController::storeDamaged`, `QuotationController::store`, `QuotationController::convertToSale`, `CustomOrderController::store`, `CustomOrderController::updateProgress`, `CustomOrderController::addPayment`, `CustomerController::addPayment`, `SupplierController::addPayment`, `PaymentController::store`, `ProductController::store`) execute inside `DB::transaction(...)`.
- **Exception Handling**: `bootstrap/app.php` configures JSON exception rendering for `api/*` paths or requests expecting JSON.

---

## 3. User Roles & Access Control

### Authentication & Session Security
- **Guard**: Session-based `web` guard (`auth` / `guest` middleware in `routes/web.php`).
- **Login & Logout (`AuthController`)**:
  - Email + password validation with optional "Remember me" session persistence (`$request->boolean('remember')`).
  - Session regeneration on login (`$request->session()->regenerate()`) and full session invalidation + CSRF token regeneration on logout.
  - Records `login` and `logout` events with user ID and client IP address in `audit_logs`.
  - Login page includes one-click **Quick Demo Accounts** buttons for Admin and Staff credentials.
- **Profile & Password Security**:
  - Users can update name, email (uniqueness validated), and phone (`AuthController::updateProfile`).
  - Password updates verify `current_password` and require confirmation with minimum 6 characters (`AuthController::updatePassword`).

### Roles & Permissions Model (`User`)
- **Single-Business, Single-Branch Architecture**: No multi-branch or multi-tenant scoping; all authenticated users operate against the single showroom dataset.
- **Defined Roles** (`users.role`, default `'staff'`):
  1. **`admin`** (Showroom Owner / Manager): `User::isAdmin()` returns `true` and `User::hasPermission()` automatically returns `true` for all permissions. Seeded with all 14 module permissions: `sales`, `purchases`, `inventory`, `customers`, `suppliers`, `orders`, `custom_orders`, `deliveries`, `installations`, `payments`, `expenses`, `reports`, `settings`, `users`.
  2. **`staff`** (Showroom Sales / Operations Staff): Assigned an explicit `permissions` JSON array on the `users` table. Seeded staff account (`staff@thrumble.furniture`) receives: `['sales', 'customers', 'orders', 'deliveries', 'installations', 'payments']`.
- **User Account Status**: `active` or `inactive` (`users.status`).
- **Staff Creation Defaults (`UserController`)**:
  - When creating a `staff` user via the Users modal, selectable permission checkboxes include: `sales`, `purchases`, `inventory`, `customers`, `orders`, `deliveries`, `installations`, `payments`, `reports` (defaults to `['sales', 'customers', 'orders', 'payments']` if omitted).
  - Self-deletion protection prevents an authenticated user from deleting their own account (`$user->id === auth()->id()`).

> **Implementation Note on RBAC Enforcement**: While `User::isAdmin()` and `User::hasPermission(string $permission)` are implemented on the `User` model and permissions are persisted in `users.permissions`, **no route middleware or controller authorization checks (`Policy` / `Gate` / middleware)** currently restrict staff users from accessing admin routes (e.g., `/users`, `/settings`, `/purchases`, `/reports`). All authenticated routes sit inside `Route::middleware('auth')`.

---

## 4. Detailed Module-by-Module Feature Breakdown

### 4.1 Dashboard (`DashboardController`)
Provides an at-a-glance operational overview of showroom sales, receivables, stock risks, and fulfillment queues:
- **Primary KPI Cards**:
  - **Today's Sales** (`Sale::whereDate('sale_date', today)->sum('grand_total')`)
  - **Sales This Month** (`Sale` sum from start of current month)
  - **Customer Due Balance** (sum of `customers.current_balance`)
  - **Low Stock Alert Count** (active products where `stock <= alert_quantity`)
  - **Today's Collection** & **Supplier Outstanding** (computed in `DashboardController` and available to the view)
- **Secondary Operational Counters** (clickable deep-links):
  - Total Customers, Active Products, Pending Orders (`confirmed`, `processing`, `ready`), Active Custom Furniture (`not delivered/cancelled`), Pending Deliveries (`pending`, `scheduled`, `out_for_delivery`), Pending Installations (`pending`, `scheduled`, `in_progress`).
- **6-Month Revenue vs. Purchases Bar Visualization**: Compares monthly `sales.grand_total` vs. `purchases.grand_total` over the trailing 6 months with proportional progress bars.
- **Action Feeds**:
  - **Recent Showroom Sales & Invoices** (latest 6 with invoice link, payment status badge, and direct A4 print icon).
  - **Low Stock Items Alert** (up to 8 low-stock products showing remaining qty vs. alert threshold).
  - **Custom Furniture Progress** (up to 5 active custom orders with status badge, agreed price, and percentage progress bar).

---

### 4.2 Product Management (`ProductController`)
Manages finished furniture SKUs, pricing, furniture specifications, and multi-variant configurations:
- **Catalog Filtering & Search**: Search by `name`, `sku`, `barcode`, or `brand`; filter by `category_id`, `stock_status` (`low`, `out`, `in`), and `status` (`active`, `inactive`). Paginated at 15 items per page.
- **Pricing & Inventory Fields**: `purchase_price`, `selling_price`, `mrp` (defaults to `selling_price` if blank), `stock`, `alert_quantity` (default 5 on parent, 2 on variations), `status` (`active` / `inactive`).
- **Furniture-Specific Attributes**:
  - `material` (`Teak`, `Sheesham`, `Wood`, `MDF`, `Plywood`, `Metal`, `Plastic`)
  - `colour`, `finish`, `upholstery_type`, `warranty_period`
  - Physical dimensions: `length`, `width`, `height` (decimal `8,2`) and `weight` (kg, decimal `8,2`)
  - Identifiers: unique `sku` (auto-suggested `FUR-XXXXXX` in create form), `barcode` (EAN/UPC), `brand`
- **Product Variations (`ProductVariation`)**:
  - Supports toggling `has_variations` to define variants (e.g., `King Size`, `Queen Size`, `Single Size` or `3-Seater`, `2-Seater`, `1-Seater`).
  - Each variation stores its own `name`, unique `sku`, `barcode`, `purchase_price`, `selling_price`, `mrp`, `stock`, and `alert_quantity`.
  - On creation/update, parent `products.stock` is automatically synchronized to the sum of its variations' `stock`.
  - Opening stock creates `StockMovement` (`type: manual_adjustment`, `reference_type: InitialStock`) records automatically.
- **Deletion Guard & Audit**:
  - Prevents deleting products that have existing `sale_items` records (instructs user to set status to `inactive` instead).
  - Logs `created` and `updated` events to `audit_logs`.
- **Barcode Label View (`products.barcode`)**: Printable showroom sticker displaying product name, simulated barcode bars, SKU/barcode value, and selling price.

---

### 4.3 Product Categories (`CategoryController`)
- **CRUD Operations**: List all categories with product counts (`withCount('products')`), create via modal, edit via modal, and delete.
- **Auto-Slug & Active Toggle**: Generates URL-friendly `slug` via `Str::slug($name)`; supports `is_active` boolean flag to control visibility.
- **Seeded Furniture Categories (14)**: `Sofa`, `Bed`, `Dining Table`, `Chair`, `Office Furniture`, `Wardrobe`, `Dressing Table`, `TV Unit`, `Bookshelf`, `Kitchen Furniture`, `Mattress`, `Office Desk`, `Custom Furniture`, `Other`.
- **Deletion Protection**: Blocks deletion if any products are assigned to the category (`$category->products()->count() > 0`).

---

### 4.4 Inventory Management (`InventoryController`)
Real-time stock control, valuation, damage tracking, and movement auditing:
- **Inventory Valuation KPIs**:
  - Total Units in Stock (active products)
  - Cost Valuation (`SUM(stock * purchase_price)`)
  - Retail Valuation (`SUM(stock * selling_price)`)
  - Low Stock Count (`stock <= alert_quantity`) and Out-of-Stock Count (`stock <= 0`)
- **Manual Stock Adjustments (`inventory.adjust`)**:
  - Supports `add` (+ Stock In) or `subtract` (- Stock Out) for either a product or specific `product_variation`.
  - Validates sufficient stock before subtraction (`stockBefore < qtyChange` throws exception inside transaction).
  - Predefined reasons in UI: *Showroom Display Wear / Sample*, *Inventory Physical Count Correction*, *Customer Return*, *Supplier Direct Inward*, *Damaged / Write-off*, *Internal Use / Shop Utility*, plus custom audit notes.
  - Updates variation stock and recalculates parent product stock, logging both `StockMovement` (`manual_adjustment`) and `AuditLog` (`stock_adjusted`).
- **Damaged Furniture Records (`inventory.damaged`, `inventory.storeDamaged`)**:
  - Records damaged furniture incidents with `product_id`, optional `variation_id`, `quantity`, `reported_date`, `reason` (`transit damage`, `showroom display wear`, `defective material`, `handling accident`), `remarks`, and `status` (`reported`, `written_off`, `repaired`).
  - Automatically calculates `loss_amount = purchase_price * quantity` and displays cumulative damage loss banner.
  - Optional `deduct_stock` checkbox immediately decrements inventory (clamped at 0) and writes a `StockMovement` (`type: damaged`).
- **Complete Stock Movement Audit Trail (`inventory.movements`)**:
  - Filterable by movement `type` (`purchase_receive`, `sale_deduct`, `manual_adjustment`, `damaged`) and `product_id`.
  - Displays timestamp, product/variation/SKU, signed quantity change, `stock_before` $\rightarrow$ `stock_after`, notes, and logged-by user.
- **CSV / Excel Stock Export (`inventory.export`)**:
  - Streams `furniture_stock_report_YYYY_MM_DD.csv` containing SKU, Product Name, Category, Variation, Available Stock, Alert Qty, Purchase Price (INR), Selling Price (INR), Total Cost Valuation (INR), and Status (`LOW STOCK` / `IN STOCK`).

---

### 4.5 Customer Management (`CustomerController`)
- **Customer Directory & Search**: Filter by name, mobile, email, or city; filter by `customer_type` (`retail`, `wholesale`, `corporate`) and `balance_status` (`due` vs. `clear`).
- **Customer Profile Fields**: `name`, `mobile`, `email`, `address`, `city`, `state`, `pincode`, `gstin` (optional), `customer_type`, `opening_balance` (auto-initialized as `current_balance`), `notes`.
- **AJAX Quick-Add Support**: `CustomerController::store` detects `$request->wantsJson() || $request->ajax()` and returns JSON, enabling inline customer creation from the Quotation builder modal.
- **Customer 360° Ledger (`customers.show`)**:
  - Summary cards: Total Purchases, Total Paid to Date, Outstanding Balance (`current_balance`), Delivery Address.
  - **Sales & Invoicing History** table with invoice links, paid/due breakdown, and status badges.
  - **Payment Receipts & Ledger Credits** table.
- **Direct Ledger Payment Collection (`customers.payment`)**:
  - Records `customer_payment` voucher (`PAY-YYYY-XXXX`) via `cash`, `upi`, `card`, `bank_transfer`, or `cheque` with optional `transaction_reference` and notes.
  - Atomically decrements `customers.current_balance` and writes an `AuditLog`.
- **Ledger Integrity**: Blocks deletion if customer has any `sales` or `customOrders`.

---

### 4.6 Supplier Management (`SupplierController`)
- **Vendor Directory & Payables Tracking**: Search by supplier name, contact person, mobile, or city; displays total payable balance across all vendors.
- **Supplier Profile Fields**: `name`, `contact_person`, `mobile`, `email`, `address`, `city`, `state`, `pincode`, `gstin`, `opening_balance` (sets initial `current_balance`), `notes`.
- **Supplier Ledger (`suppliers.show`)**:
  - Summary cards: Total Purchase Volume, Total Amount Paid, Payable Balance (We Owe), Location/Mill details.
  - **Purchase Orders & Raw Material Inward** table and **Vendor Disbursed Payments Log**.
- **Direct Supplier Payment (`suppliers.payment`)**:
  - Records `supplier_payment` voucher (`PAY-YYYY-XXXX`) via `cash`, `upi`, `bank_transfer`, or `cheque`, decrements `suppliers.current_balance`, and logs audit entry.
- **Deletion Protection**: Blocks deletion if supplier has linked purchase orders.

---

### 4.7 Purchase Management (`PurchaseController`)
Manages supplier Purchase Orders (POs), inward stock receiving, and vendor payables:
- **Multi-Item PO Builder (`purchases.create`)**:
  - Auto-generates sequential `PUR-YYYY-XXXX` PO numbers.
  - Alpine.js line-item editor supporting multiple furniture products/variations, quantity, unit cost price, and per-item GST rate (`0%`, `5%`, `12%`, `18%`, `28%`).
  - Supports PO-level `shipping_charges`, `other_charges`, `discount_amount`, `expected_delivery_date`, and immediate `paid_amount` with disbursement mode (`bank_transfer`, `upi`, `cheque`, `cash`).
  - Calculation formula: $\text{Grand Total} = \max(0, (\sum \text{Qty} \times \text{Unit Price}) + \sum \text{Line Tax} + \text{Shipping} + \text{Other} - \text{Discount})$.
- **Two Inward Workflows**:
  - **`received` on creation**: Immediately marks `received_quantity = quantity`, increments product/variation stock, and logs `StockMovement` (`purchase_receive`).
  - **`ordered` on creation**: Creates PO without incrementing stock; warehouse staff later click **"Receive Stock into Warehouse"** (`purchases.receive`) to receive all PO items into inventory atomically.
- **Supplier Balance & Payment Tracking**:
  - Automatically increments `suppliers.current_balance` by `due_amount` on PO creation, and records initial `supplier_payment` if `paid_amount > 0`.
  - Allows recording subsequent partial/full PO payments (`purchases.payment`) capped at `due_amount`, updating `paid_amount`, `due_amount`, `payment_status` (`unpaid`, `partial`, `paid`), and decrementing `suppliers.current_balance`.
- **Printable Purchase Order (`purchases.print`)**: Clean PO print sheet with showroom GSTIN, supplier GSTIN, shipping/inward address, line items, GST breakdown, and Authorized Signatory / Vendor Acceptance signature blocks.

---

### 4.8 Sales & POS Billing (`SaleController`)
Fast showroom Point-of-Sale terminal and invoice management:
- **POS Terminal (`sales.pos`)**:
  - Live client-side Alpine.js product search by **Product Name**, **SKU**, or **Barcode**, plus horizontal **Category Pill** filtering.
  - Supports both single products and **inline product variation buttons** (e.g., selecting 3-Seater vs. 2-Seater or King vs. Queen directly on the product card).
  - Real-time stock enforcement in cart (`max_stock` guard) and server-side `lockForUpdate()` validation so stock can never go negative or be deducted twice.
  - Customer selector with Walk-in Cash Customer option and live outstanding balance display.
  - **Billing Controls**: Per-item discount (supported in backend & cart state), Bill Discount (`₹`), configurable GST Rate (`0%`, `5%`, `12%`, `18%`, `28%`, defaulted from Business Settings), Delivery Fee (`₹`), and Other Charges (`₹`).
  - Calculation formula:
    $$\text{Taxable} = \max(0, \text{Subtotal} - \text{Bill Discount}), \quad \text{Tax} = \text{Taxable} \times \frac{\text{GST\%}}{100}$$
    $$\text{Grand Total} = \text{round}(\text{Taxable} + \text{Tax} + \text{Delivery} + \text{Additional}, 2)$$
  - **Payment Modes**: `cash`, `upi`, `card`, `bank_transfer`, `credit` (plus `multiple` supported in controller validation/schema), with a **"Full"** quick-fill button and automatic `due_amount` calculation.
  - **Integrated Fulfillment Scheduling**: Checkboxes directly in POS checkout to auto-create a **Delivery** record (`DEL-YYYY-XXXX` with delivery address & phone) and/or an **Installation** record (`INS-YYYY-XXXX`).
- **Invoice Numbering & Accounting**:
  - Auto-generates `{invoice_prefix}{YYYY}-{000X}` (e.g., `TF-2026-0001`).
  - Records `StockMovement` (`sale_deduct`), `Payment` (`customer_payment` if `paid_amount > 0`), increments `customers.current_balance` if `due_amount > 0`, and writes `AuditLog` (`sale_completed`).
- **Post-Sale Balance Collection (`sales.payment`)**: Collect due balance against any partial/unpaid invoice from the Sale Details page (`sales.show`).
- **Dual Print Formats**:
  - **A4 Tax Invoice (`sales.printInvoice`)**: Full showroom header, GSTIN, customer billing details & GSTIN, itemized table with SKU, discount, GST %, tax amount, CGST+SGST summary, delivery charges, paid/due balance, warranty terms, and dual signature blocks.
  - **80mm Thermal POS Receipt (`sales.printThermal`)**: Monospace 78mm receipt layout optimized for thermal printers.

---

### 4.9 Quotations (`QuotationController`)
Formal customer estimates with bespoke furniture specifications and one-click invoice conversion:
- **Quotation Builder (`quotations.create`)**:
  - Auto-generates `QT-YYYY-XXXX` numbers; sets `quotation_date` and `valid_until` (default +15 days).
  - Supports **catalog product selection** (auto-populating name, price, $L \times W \times H$ dimensions, and finish) **or manual/custom line items**.
  - Captures item-level **dimensions**, **finishing requirements**, quantity, unit price, and per-item GST %.
  - Includes inline **Quick Add Customer** modal powered by `fetch()` AJAX to `customers.store`.
  - Records optional **Advance Deposit Paid** (`advance_paid`) at quotation creation and logs a `customer_payment` voucher linked to `quotation_id`.
- **Status Lifecycle**: `quotation`, `confirmed`, `processing`, `ready`, `dispatched`, `delivered`, `completed`, `cancelled`.
- **One-Click Convert to Sales Invoice (`quotations.convert`)**:
  - Guarded against duplicate conversion (`if ($quotation->converted_sale_id)`).
  - Creates a `Sale` carrying forward subtotal, discount, tax, delivery charges, and `advance_paid` (setting `payment_status` to `paid`, `partial`, or `unpaid` accordingly).
  - Copies items to `sale_items`, deducts stock for inventory-linked products, logs `StockMovement` (`sale_deduct`), marks quotation `completed` with `converted_sale_id`, and increments `customers.current_balance` by any remaining due amount.
- **Printable Quotation (`quotations.print`)**: Clean printable estimate showing customer info, validity date, custom dimensions/finishing notes, GST totals, and terms.

---

### 4.10 Customer Orders (`CustomerOrderController`)
Tracks confirmed quotations moving through order fulfillment:
- **Filtered Order Pipeline**: Queries `quotations` in statuses `confirmed`, `processing`, `ready`, `dispatched`, `delivered`, `completed`.
- **KPI Summary**: Displays counts for Pending (`confirmed`, `processing`, `ready`), Dispatched (`dispatched`), and Completed (`delivered`, `completed`) orders.
- **Order Tracking & Stage Updates (`orders.show`, `orders.status`)**: View customer summary, advance paid, balance due, ordered item specifications, and update order stage across `confirmed` $\rightarrow$ `processing` $\rightarrow$ `ready` $\rightarrow$ `dispatched` $\rightarrow$ `delivered` $\rightarrow$ `completed` (or `cancelled`).

---

### 4.11 Custom Furniture Orders (`CustomOrderController`)
Dedicated made-to-order workshop production management:
- **Order Booking (`custom-orders.create`)**:
  - Auto-generates `CUST-YYYY-XXXX` order numbers.
  - Captures customer, furniture title, `custom_dimensions` (e.g., `96"L x 24"W x 84"H`), `material`, `colour`, `finish`, `agreed_price`, `advance_amount`, `expected_completion_date`, and `production_notes`.
  - Automatically calculates `balance_amount = agreed_price - advance_amount`, sets initial status to `received` (`10%` progress), creates an initial `CustomOrderProgressLog`, and records a `customer_payment` voucher if `advance_amount > 0`.
- **8-Stage Workshop Lifecycle (`custom-orders.progress`)**:
  - Stages: `received` $\rightarrow$ `design_approved` $\rightarrow$ `in_production` $\rightarrow$ `polishing_finishing` $\rightarrow$ `quality_check` $\rightarrow$ `ready` $\rightarrow$ `delivered` (or `cancelled`).
  - Updates `progress_percentage` ($0\text{--}100\%$), automatically stamps `actual_completion_date` when marked `delivered`, and appends a timestamped entry to `custom_order_progress_logs` with the updating staff member's name.
- **Balance Collection (`custom-orders.payment`)**:
  - Collects partial or full balance payments up to `balance_amount`, creates a `Payment` voucher linked to `custom_order_id`, and recalculates `advance_amount` and `balance_amount`.

---

### 4.12 Delivery Management (`DeliveryController`)
Last-mile furniture delivery dispatch and confirmation:
- **Status Dashboard & Filters**: Counters and quick filters for `pending`, `scheduled`, `out_for_delivery`, and `delivered` (plus `failed` status supported in updates); search by `delivery_number`, `customer_phone`, `delivery_person_name`, or customer name.
- **Auto-Creation from POS**: Automatically generated (`DEL-YYYY-XXXX`) during POS checkout when "Schedule Delivery" is checked.
- **Driver, Vehicle & Confirmation Updates (`deliveries.status`)**:
  - Assign/update `delivery_person_name`, `delivery_person_phone`, `vehicle_details` (e.g., `Tata Ace DL-1L-8822`), `recipient_name` (delivery confirmation), and `delivery_notes`.
  - Auto-timestamps `delivered_at` when status transitions to `delivered`.
  - Automatically synchronizes `sales.delivery_status` on the linked invoice.

---

### 4.13 Installation & Assembly Management (`InstallationController`)
Post-delivery carpenter and technician scheduling for beds, wardrobes, and modular units:
- **Job Queue & Search**: Search by `installation_number` (`INS-YYYY-XXXX`), `technician_name`, or customer name; filter by `status` (`pending`, `scheduled`, `in_progress`, `completed`, `cancelled`).
- **Technician Assignment & Sign-Off (`installations.status`)**:
  - Assign `technician_name`, `technician_phone`, `installation_date`, `technician_notes`, and `customer_confirmation_notes`.
  - Auto-timestamps `completed_at` upon completion and syncs `sales.installation_status` on the linked invoice.

---

### 4.14 Payment Management (`PaymentController`)
Unified payment voucher ledger across customers and suppliers:
- **Supported Voucher Types**:
  - `customer_payment` (decrements customer due balance)
  - `customer_refund` (increments customer balance)
  - `supplier_payment` (decrements supplier payable balance)
  - `supplier_refund` (increments supplier payable balance)
- **Payment Modes**: `cash`, `upi`, `card`, `bank_transfer`, `cheque` with `transaction_reference` (UTR / Cheque No) and notes.
- **Filtering & Collection Metrics**: Filter by voucher number/reference/party name, `type`, `payment_method`, and `date_from` / `date_to`. Computes Today's Collection, This Month Collection, and Total Supplier Paid.
- **Printable Payment Receipt (`payments/print-receipt.blade.php`)**: Formatted voucher receipt with shop details, voucher number (`PAY-YYYY-XXXX`), party name, transaction type, mode, UTR reference, INR amount box, and dual signatures. *(See Section 9 Implementation Notes regarding route/view naming).*

---

### 4.15 Expense Management (`ExpenseController`)
Tracks showroom and warehouse operational overheads:
- **Seeded Expense Categories (9)**: `Shop Rent`, `Electricity`, `Employee Salary`, `Transportation`, `Maintenance`, `Packaging`, `Tea & Refreshments`, `Marketing & Signage`, `Other`. Users can also create new categories inline via modal (`expenses.category`).
- **Expense Logging & Filtering**:
  - Record `expense_category_id`, `title`, `amount`, `expense_date`, `payment_method` (`cash`, `upi`, `bank_transfer`, `card`), `reference_number`, and `notes`.
  - Filter by search query, category, payment method, and date range (`date_from` to `date_to`).
  - Supports deleting erroneous expense entries with confirmation dialog.

---

### 4.16 Reports & Analytics (`ReportController`)
Centralized reporting hub supporting **13 report types** with date-range filtering, browser print-to-PDF, and CSV export. *(Detailed breakdown in Section 5 below).*

---

### 4.17 User Management (`UserController`)
- **Single-Showroom Staff Administration**: Lists all `admin` and `staff` accounts with phone, role badge, assigned module permissions, and `active`/`inactive` status.
- **Create, Update & Delete**: Modal-based staff creation with role selector, password hashing (`Hash::make`), and module permission checkboxes. Audit-logged on create and update.

---

### 4.18 Business Settings & Security Audit (`SettingController` & `AuthController`)
- **Configurable Showroom Settings** (stored as key-value pairs in `settings` table with static request-level caching in `Setting::get()`):
  - `shop_name`, `shop_tagline`, `shop_address`, `shop_city`, `shop_state`, `shop_pincode`, `shop_phone`, `shop_email`, `shop_gstin`
  - `invoice_prefix` (e.g., `TF-`), `invoice_footer` (warranty & exchange terms)
  - `default_gst_rate` (`18`%), `default_delivery_charge` (`500` INR), `receipt_format` (`a4` or `thermal`)
  - `currency_symbol` (`₹`) and `currency_code` (`INR`)
- **System Security & Audit Trail**: Displays the latest 30 `audit_logs` entries (timestamp, user, action, model type/ID, IP address) directly on the Settings page.
- **My Profile & Security (`/settings/profile`)**: User name, email, mobile number, and password update forms.

---

## 5. Dashboards, Analytics, Reports & Exports

### Dashboard KPIs & Visualizations
- **Financial Cards**: Today's Sales (`₹`), Sales This Month (`₹`), Customer Due Balance (`₹`), Low Stock Alert count.
- **Operational Counters**: Total Customers, Active Products, Pending Orders, Active Custom Orders, Pending Deliveries, Pending Installations.
- **6-Month Comparative Bar Chart**: Pure CSS/Tailwind proportional progress bars comparing monthly Sales vs. Purchases in `₹ INR`.

### 13 Report Types (`ReportController::index`)
All 13 reports accept `date_from` and `date_to` parameters (defaulting to current month start through today):

| # | Report Key | Computed Data & Metrics in `ReportController` | UI Rendering in `reports/index.blade.php` | CSV Export in `exportCsv()` |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `daily_sales` | Sales list, `totalAmount`, `totalCollected`, `totalDue` | Formatted HTML Table | Implemented (11 columns) |
| 2 | `monthly_sales` | Month-grouped bill count, subtotal, tax, grand total, paid, due | JSON debug fallback | Not implemented |
| 3 | `product_sales` | Product-wise total qty sold & revenue (sorted by qty desc) | JSON debug fallback | Not implemented |
| 4 | `category_sales` | Category-wise qty & revenue (joined across `sale_items`, `products`, `categories`) | JSON debug fallback | Not implemented |
| 5 | `profit_estimates` | Revenue, estimated COGS (`product.purchase_price * qty`), Gross Profit, Margin % | 4-card KPI Summary | Not implemented |
| 6 | `purchases` | POs within date range & `totalPurchases` | JSON debug fallback | Not implemented |
| 7 | `inventory_valuation` | Active products, `totalQty`, `costValuation`, `retailValuation` | Formatted HTML Table | Dedicated export at `/inventory/export` |
| 8 | `damaged_stock` | Damaged items in range & `totalDamageLoss` | JSON debug fallback | Not implemented |
| 9 | `customer_outstanding` | Customers with `current_balance > 0` & `totalOutstanding` | Formatted HTML Table | Implemented (5 columns) |
| 10 | `supplier_outstanding` | Suppliers with `current_balance > 0` & `totalPayable` | JSON debug fallback | Not implemented |
| 11 | `payments` | Payments in range, `totalCustomerCollection`, `totalSupplierPaid` | JSON debug fallback | Not implemented |
| 12 | `expenses` | Expenses in range & `totalExpenses` | JSON debug fallback | Implemented (6 columns) |
| 13 | `deliveries` | Deliveries created in range with customer & sale links | JSON debug fallback | Not implemented |

### Printable Views & Downloads
- **A4 Tax Invoice**: `/sales/{sale}/print-invoice` (`sales/print-a4.blade.php`)
- **80mm Thermal Receipt**: `/sales/{sale}/print-thermal` (`sales/print-thermal.blade.php`)
- **Purchase Order Print**: `/purchases/{purchase}/print` (`purchases/print.blade.php`)
- **Quotation Print**: `/quotations/{quotation}/print` (`quotations/print.blade.php`)
- **Payment Voucher Receipt**: `payments/print-receipt.blade.php` (see routing note in Section 9)
- **Barcode Label Print**: `/products/{product}/barcode` (`products/barcode.blade.php`)
- **Browser Print-to-PDF**: Global `@media print` rules in `layouts/app.blade.php` hide sidebar/header/controls (`.no-print`) for clean printing on reports and documents.
- **CSV / Excel-Compatible Exports**:
  - Inventory Stock Report: `GET /inventory/export` (`furniture_stock_report_YYYY_MM_DD.csv`)
  - Reports CSV Export: `GET /reports/export` (supports `daily_sales`, `customer_outstanding`, `expenses`)

---

## 6. Indian Business & Compliance Features

Verified implemented features tailored for Indian furniture businesses:
- **Indian Rupee (`₹` / `INR`) Formatting**: Currency symbol `₹` and `INR` code configured in `settings`, displayed in header badge, KPI cards, POS, ledgers, and printouts (`number_format(..., 2)`).
- **GST Tax Support**:
  - Configurable showroom `shop_gstin` (e.g., `07AAAAA1234A1Z8` for Delhi) plus optional `gstin` on **Customer** and **Supplier** profiles.
  - Configurable GST slabs (`0%`, `5%`, `12%`, `18%`, `28%`) on POS Sales, Purchases, and Quotations, with `default_gst_rate` (`18%`) in Settings.
  - A4 Tax Invoice labeled **"TAX INVOICE"** displaying showroom GSTIN, customer GSTIN, per-item GST % and tax amount, and `GST Tax (CGST+SGST)` summary row. *(Note: HSN/SAC codes and automatic intrastate CGST/SGST vs. interstate IGST split logic are not implemented).*
- **Indian Address & Contact Structure**: `address`, `city`, `state`, `pincode` (6-digit PIN), and Indian 10-digit mobile numbers on customers, suppliers, and showroom settings.
- **Indian Payment Modes**:
  - **UPI** (labeled `UPI (GPay / PhonePe / Paytm)` with UTR reference tracking)
  - **Cash**
  - **Card** (Debit / Credit)
  - **Bank Transfer** (`NEFT / RTGS / IMPS`)
  - **Cheque** (on customer/supplier ledgers and payments)
  - **Credit** (full or partial credit balance tracking on customer ledger)
- **Local Delivery & Timber Context**: Vehicle details (e.g., *Tata Ace*, *Mahindra Bolero Maxi Truck*), Indian timber types (*Teak*, *Sheesham*, *Commercial/Marine Plywood*, *MDF*), and showroom warranty/exchange footer terms.
- **Not Present**: No WhatsApp/SMS/Email notification integrations, no e-Invoice/e-Way Bill APIs, and no Aadhaar/PAN/HSN fields.

---

## 7. Data Model & Core Entities

23 Eloquent models backed by 21 database tables (18 migrations):

| Domain | Model (`app/Models/`) | Table | Key Columns & Relationships |
| :--- | :--- | :--- | :--- |
| **Catalog** | `Category` | `categories` | `name`, `slug` (unique), `is_active`; `hasMany(Product)` |
| **Catalog** | `Product` | `products` | `sku` (unique), `barcode`, `category_id`, `purchase_price`, `selling_price`, `mrp`, `stock`, `alert_quantity`, `has_variations`, `material`, `colour`, `length`, `width`, `height`, `weight`, `finish`, `upholstery_type`, `warranty_period`; `belongsTo(Category)`, `hasMany(ProductVariation, StockMovement)` |
| **Catalog** | `ProductVariation` | `product_variations` | `product_id`, `name`, `sku` (unique), `barcode`, `purchase_price`, `selling_price`, `mrp`, `stock`, `alert_quantity`; `belongsTo(Product)` |
| **Inventory** | `StockMovement` | `stock_movements` | `product_id`, `variation_id`, `type`, `quantity`, `stock_before`, `stock_after`, `unit_cost`, `reference_type`, `reference_id`, `user_id` |
| **Inventory** | `DamagedItem` | `damaged_items` | `product_id`, `variation_id`, `quantity`, `loss_amount`, `reported_date`, `reason`, `status`, `user_id` |
| **Parties** | `Customer` | `customers` | `name`, `mobile`, `email`, `address`, `city`, `state`, `pincode`, `gstin`, `customer_type`, `opening_balance`, `current_balance`; `hasMany(Sale, Quotation, CustomOrder, Payment)` |
| **Parties** | `Supplier` | `suppliers` | `name`, `contact_person`, `mobile`, `email`, `address`, `city`, `state`, `pincode`, `gstin`, `opening_balance`, `current_balance`; `hasMany(Purchase, Payment)` |
| **Purchasing** | `Purchase` | `purchases` | `purchase_number` (unique), `supplier_id`, `purchase_date`, `expected_delivery_date`, `subtotal`, `tax_amount`, `discount_amount`, `shipping_charges`, `other_charges`, `grand_total`, `paid_amount`, `due_amount`, `payment_status`, `status`, `user_id`; `hasMany(PurchaseItem, Payment)` |
| **Purchasing** | `PurchaseItem` | `purchase_items` | `purchase_id`, `product_id`, `variation_id`, `product_name`, `quantity`, `unit_price`, `tax_rate`, `tax_amount`, `total_price`, `received_quantity` |
| **Sales & POS** | `Sale` | `sales` | `invoice_number` (unique), `customer_id`, `sale_date`, `subtotal`, `discount_amount`, `tax_rate`, `tax_amount`, `delivery_charges`, `additional_charges`, `grand_total`, `paid_amount`, `due_amount`, `payment_status`, `payment_method`, `delivery_status`, `installation_status`, `user_id`; `hasMany(SaleItem, Payment)`, `hasOne(Delivery, Installation)` |
| **Sales & POS** | `SaleItem` | `sale_items` | `sale_id`, `product_id`, `variation_id`, `product_name`, `sku`, `unit_price`, `mrp`, `quantity`, `discount_amount`, `tax_rate`, `tax_amount`, `subtotal`, `total` |
| **Quotes & Orders** | `Quotation` | `quotations` | `quotation_number` (unique), `customer_id`, `quotation_date`, `valid_until`, `subtotal`, `tax_amount`, `discount_amount`, `delivery_charges`, `grand_total`, `advance_paid`, `due_amount`, `status`, `converted_sale_id`, `custom_notes`, `terms`, `user_id`; `hasMany(QuotationItem, Payment)`, `belongsTo(Sale)` |
| **Quotes & Orders** | `QuotationItem` | `quotation_items` | `quotation_id`, `product_id`, `variation_id`, `item_name`, `description`, `dimensions`, `finishing_requirements`, `quantity`, `unit_price`, `tax_rate`, `tax_amount`, `total` |
| **Custom Orders** | `CustomOrder` | `custom_orders` | `order_number` (unique), `customer_id`, `product_name`, `custom_dimensions`, `material`, `colour`, `finish`, `design_image`, `agreed_price`, `advance_amount`, `balance_amount`, `expected_completion_date`, `actual_completion_date`, `status`, `progress_percentage`, `user_id`; `hasMany(CustomOrderProgressLog, Payment)`, `hasOne(Delivery, Installation)` |
| **Custom Orders** | `CustomOrderProgressLog` | `custom_order_progress_logs` | `custom_order_id`, `status`, `progress_percentage`, `notes`, `updated_by_user_id` |
| **Fulfillment** | `Delivery` | `deliveries` | `delivery_number` (unique), `sale_id`, `quotation_id`, `custom_order_id`, `customer_id`, `delivery_address`, `customer_phone`, `delivery_date`, `delivery_time_slot`, `delivery_charges`, `delivery_person_name`, `delivery_person_phone`, `vehicle_details`, `status`, `recipient_name`, `delivered_at` |
| **Fulfillment** | `Installation` | `installations` | `installation_number` (unique), `sale_id`, `custom_order_id`, `delivery_id`, `customer_id`, `customer_address`, `customer_phone`, `installation_date`, `technician_name`, `technician_phone`, `installation_charges`, `status`, `customer_confirmation_notes`, `technician_notes`, `completed_at` |
| **Accounting** | `Payment` | `payments` | `payment_number` (unique), `type`, `customer_id`, `supplier_id`, `sale_id`, `purchase_id`, `quotation_id`, `custom_order_id`, `payment_date`, `amount`, `payment_method`, `transaction_reference`, `receipt_url`, `user_id` |
| **Expenses** | `ExpenseCategory` | `expense_categories` | `name` (unique), `description`; `hasMany(Expense)` |
| **Expenses** | `Expense` | `expenses` | `expense_category_id`, `title`, `amount`, `expense_date`, `payment_method`, `reference_number`, `receipt_path`, `user_id` |
| **System** | `Setting` | `settings` | `key` (unique), `value`, `group`; static `Setting::get()` / `Setting::set()` with in-memory cache |
| **System** | `User` | `users` | `name`, `email` (unique), `phone`, `role`, `permissions` (JSON), `avatar`, `status`, `password` |
| **System** | `AuditLog` | `audit_logs` | `user_id`, `action`, `model_type`, `model_id`, `details` (JSON), `ip_address` |

---

## 8. APIs, Automation & Integrations

- **REST API Endpoints**: No `routes/api.php` or external token-authenticated REST API (no Sanctum/Passport).
- **Internal AJAX / JSON Endpoints**:
  - `POST /customers` (`customers.store`): Returns `{ success: true, customer: ... }` when `Accept: application/json` or `X-Requested-With: XMLHttpRequest` is sent (used by the Quotation Quick-Add Customer modal).
  - `POST /sales` (`sales.store`): Returns `{ success: true, sale_id, invoice_number, redirect }` if `$request->wantsJson()`.
- **Console Commands & Scheduled Tasks**: `routes/console.php` contains only Laravel's default `inspire` command; no custom Artisan commands, cron schedules, queued jobs (`app/Jobs/`), mailables (`app/Mail/`), or notifications (`app/Notifications/`) are implemented.
- **Health Endpoint**: `/up` configured in `bootstrap/app.php`.
- **Multi-Branch / Multi-Tenant**: Intentionally **single-business, single-branch** (no branch/tenant IDs anywhere in schema).

---

## 9. Deployment & Hosting Readiness

### Hosting & Environment Compatibility
- **Thrumble Managed Hosting Ready**: Standard Laravel 13 application with zero OS-level binary dependencies (no wkhtmltopdf, Puppeteer, ImageMagick, or Redis required). Runs cleanly on PHP 8.3+ with SQLite (`.env.example` default) or MySQL/MariaDB, using `database` drivers for sessions, cache, and queues.
- **Pre-Built Demo Data (`DatabaseSeeder`)**: Idempotent seeder (`firstOrCreate` / `updateOrCreate`) populating:
  - 2 demo users (`admin@thrumble.furniture` / `password`, `staff@thrumble.furniture` / `password`)
  - 16 showroom business settings (`TF-` prefix, Delhi GSTIN, `₹` INR, 18% GST)
  - 14 furniture categories and 9 expense categories
  - 3 Indian suppliers, 4 customers (retail & corporate), 6 furniture products (including Bed & Sofa variations)
  - Sample Purchase Order, Stock Movements, 2 Sales Invoices, Payments, Deliveries, Installation, Quotation, Custom Order with progress logs, Damaged Item, 4 Operational Expenses, and initial Audit Log.
- **Setup Workflow** (per `composer.json` `setup` script & `README.md`):
  1. `composer install`
  2. `npm install && npm run build`
  3. `cp .env.example .env && php artisan key:generate`
  4. `php artisan migrate --seed`
- **Containerization**: No `Dockerfile` or `docker-compose.yml` is present in the repository (despite being mentioned in `todo.txt`).

---

### Implementation Notes & Observed Code Gaps
During full source inspection, the following specific implementation gaps and mismatches were observed and should be noted by technical buyers or prior to production rollout:

1. **View/Method Naming Mismatches (Will Throw `ViewNotFoundException` / `BadMethodCallException` / `RouteNotFoundException` Until Patched)**:
   - `CustomOrderController` (`index`, `create`, `show`) returns `view('custom_orders.*')`, whereas the directory on disk is `resources/views/custom-orders/` (hyphenated).
   - `PaymentController` defines `printReceipt()` returning `view('payments.receipt')`, whereas `routes/web.php` points `/payments/{payment}/print` to `PaymentController@print` and the template file is `resources/views/payments/print-receipt.blade.php`.
   - `resources/views/settings/profile.blade.php` submits forms to `route('settings.profile.update')` and `route('settings.profile.password')`, whereas `routes/web.php` registers them as `settings.updateProfile` and `settings.updatePassword`.
2. **Undefined View Variables in 3 Blade Templates**:
   - `resources/views/payments/index.blade.php` reads `$todayCollection`, `$thisMonthCollection`, `$thisMonthSupplierPaid`, whereas `PaymentController::index()` passes `$todayCustomerCollection`, `$thisMonthCustomerCollection`, `$totalSupplierPaid`.
   - `resources/views/expenses/index.blade.php` reads `$thisMonthTotal` and `$allTimeTotal`, whereas `ExpenseController::index()` passes `$thisMonthExpenses` and `$totalExpenses`.
   - `resources/views/installations/index.blade.php` reads `$scheduledCount`, which is not passed by `InstallationController::index()`.
3. **Partial Report UI & CSV Coverage**:
   - `ReportController::index()` calculates data for all 13 report types, but `resources/views/reports/index.blade.php` renders formatted tables/cards for only **4** (`daily_sales`, `profit_estimates`, `inventory_valuation`, `customer_outstanding`); the remaining **9** render raw `json_encode($data)`.
   - `ReportController::exportCsv()` outputs rows for **3** report types (`daily_sales`, `customer_outstanding`, `expenses`); other report types stream empty files.
   - `ReportController::index()` uses MySQL-specific `DATE_FORMAT(sale_date, '%Y-%m')` in `monthly_sales`, which will fail on SQLite (default in `.env.example`) unless running on MySQL/MariaDB.
4. **Permissions Not Enforced via Middleware**:
   - `User::hasPermission()` is defined and `users.permissions` is editable in the UI, but no middleware or Blade `@if` checks enforce it on routes or sidebar items.
5. **Unwired Resource Methods & Schema-Only File Uploads**:
   - `Route::resource` for `purchases`, `quotations`, and `custom-orders` registers `edit`/`update`/`destroy` routes without corresponding controller methods, while `DeliveryController::create`/`store` exist in the controller without routes in `routes/web.php`.
   - Columns for product images (`products.image`), custom design images (`custom_orders.design_image`), user avatars (`users.avatar`), expense receipts (`expenses.receipt_path`), and payment receipts (`payments.receipt_url`) exist in migrations/models, but multipart file upload handling is not implemented in forms/controllers.
6. **Livewire Dependency**: `livewire/livewire` (`^4.4`) is installed and loaded in layouts (providing Alpine.js), but all application views use standard Blade + Alpine.js + traditional HTTP POST forms rather than `App\Livewire` component classes.
