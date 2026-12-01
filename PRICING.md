# thrumble.furniture — India Pricing & Plans (Thrumble)

**Furniture Showroom, Wholesale & Custom Carpentry ERP — Branded under Thrumble**  
*Built for Indian Furniture Retailers, Showrooms, Wholesalers & Custom Made-to-Order Workshops*

> **Zero Server Hassles. 100% Managed Indian Cloud Hosting Included.**  
> All plans include Free Managed Hosting in Mumbai/Hyderabad data centres, SSL security, and automated encrypted backups. All prices are in **INR (`₹`)**, exclusive of **18% GST** (SAC `998314`, full GST Tax Invoice provided for Input Tax Credit).

---

## 1. Pricing Plans Overview (Monthly & Annual)

Save **2 Months Free (~16.7% off)** on subscription **plus 50% OFF your One-Time Setup Fee** when you choose Annual Billing.

| Plan | Ideal For | Monthly Price | Annual Price *(2 Months Free)* | Standard Setup Fee | Annual Setup Fee *(50% Off)* | Free Managed Hosting Tier |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Starter** | Single Furniture Shop (Catalog, POS & GST) | **₹449**/mo | **₹4,490**/yr *(~₹374/mo effective, save ₹898/yr)* | ₹1,499 | **₹750** | 5 GB SSD · `yourbusiness.thrumble.in` · 7-day backups |
| **Growth** ⭐ **MOST POPULAR** | Full Showroom + Custom Made-to-Order Workshop + Deliveries | **₹899**/mo | **₹8,990**/yr *(~₹749/mo effective, save ₹1,798/yr)* | ₹2,699 | **₹1,350** | 25 GB SSD · Custom Domain + SSL · 30-day backups |
| **Enterprise** | Multi-Showroom / Wholesale Furniture Business | **₹1,649**/mo | **₹16,490**/yr *(~₹1,374/mo effective, save ₹3,298/yr)* | ₹4,499 | **₹2,250** | 100 GB SSD · Wildcard SSL · 90-day backups + Priority SLA |

> **Annual Billing Math:** Annual subscription = `10 × Monthly Price` (2 full months free every year) + **50% discount on One-Time Setup & Onboarding**.

### Quick Plan Limits Summary

| Resource / Limit | Starter | Growth ⭐ | Enterprise |
| :--- | :--- | :--- | :--- |
| **Showrooms Included** | 1 showroom | Up to 2 showrooms *(managed isolated instances)* | Multi-showroom *(3+ locations / wholesale hubs)* |
| **Staff Logins** | Up to 5 staff | Up to 15 staff | Unlimited users |
| **Managed Cloud Storage (SSD)** | 5 GB | 25 GB | 100 GB |
| **Core Workflow Scope** | Catalog, SKU Variations, A4/80mm POS, Quotations & Inventory | Starter + 8-Stage Custom Carpentry, Deliveries/Assembly & Full Ledgers | Growth + Wholesale Credit Management, Custom Report Templates & Priority Onboarding |

---

## 2. Free Managed Cloud Hosting Included (₹0 Server Bills)

Most traditional Indian retail ERPs force you to buy local Windows servers, static IPs, or separate VPS hosting and hire an IT vendor to maintain backups. With **thrumble.furniture**, **managed cloud hosting is ₹0 extra** on every plan:

| Hosting Benefit | Starter | Growth ⭐ | Enterprise |
| :--- | :--- | :--- | :--- |
| **Indian Cloud Region** | Mumbai / Hyderabad | Mumbai / Hyderabad | High-Priority Indian Cloud Node |
| **Domain & HTTPS SSL** | Free `yourbusiness.thrumble.in` subdomain + SSL | Free Custom Domain Mapping + SSL | Custom Domain + Wildcard SSL |
| **SSD Storage** | 5 GB SSD | 25 GB SSD | 100 GB SSD |
| **Encrypted Database Backups** | Daily automated (7-day retention) | Daily automated (30-day retention) | Daily automated (90-day retention) + On-demand snapshots |
| **Updates & Monitoring** | Zero-downtime security updates | Automated uptime monitoring & updates | Priority SLA, uptime monitoring & updates |
| **Database Engine** | Managed MySQL / MariaDB *(ready for all date-grouped reports)* | Managed MySQL / MariaDB | High-priority Managed MySQL / MariaDB |

### What This Saves Your Showroom Every Year
Running your own Indian cloud VPS, SSL management, automated offsite backups, and part-time DevOps support typically costs **₹1,500–₹5,000/month (₹18,000–₹60,000/year)**. With Thrumble Managed Hosting, your effective software + infrastructure bill stays **₹0 for servers, ₹0 for SSL renewals, and ₹0 for backup maintenance**.

---

## 3. Detailed Feature Comparison Across Plans

Every row below maps directly to modules verified in the **thrumble.furniture** codebase (`18` core modules, `23` Eloquent models, `100` web routes). We believe in complete transparency: features that require optional custom wiring or third-party APIs are listed separately in **Section 5 (Optional Add-Ons)**.

### A. Furniture Catalog, Inventory & Purchasing

| Feature / Module | Starter | Growth ⭐ | Enterprise |
| :--- | :---: | :---: | :---: |
| **Furniture Categories Management** *(14 seeded categories: Sofa, Bed, Dining Table, Wardrobe, etc.)* | ✅ | ✅ | ✅ |
| **Furniture-Native Product Attributes** *(Teak/Sheesham/MDF/Plywood material, colour, finish, upholstery, $L \times W \times H$ dimensions, weight, warranty)* | ✅ | ✅ | ✅ |
| **SKU Variations** *(e.g., 3-Seater/2-Seater/1-Seater, King/Queen/Single with per-variant pricing & stock)* | ✅ | ✅ | ✅ |
| **Printable Showroom Barcode Sticker Labels** *(CSS/HTML SKU & price labels)* | ✅ | ✅ | ✅ |
| **Real-Time Inventory Valuation** *(Cost & Retail stock valuation, low-stock & out-of-stock alerts)* | ✅ | ✅ | ✅ |
| **Stock Adjustments & Damaged Furniture Tracking** *(with `lockForUpdate()` stock safety, reason codes & loss calculation)* | ✅ | ✅ | ✅ |
| **Complete Stock Movement Audit Trail** *(Purchase, Sale, Manual Adjustment, Damaged logs)* & **CSV Stock Export** | ✅ | ✅ | ✅ |
| **Multi-Item Supplier Purchase Orders (`PUR-YYYY-XXXX`)** *(per-line GST, shipping/other charges, printable PO)* | ❌ *(basic stock-in via adjustments)* | ✅ | ✅ |
| **2-Stage Warehouse Stock Receiving** *(`Ordered` $\rightarrow$ `Receive Stock into Warehouse` or immediate inward)* | ❌ | ✅ | ✅ |

### B. Showroom POS, Quotations & Custom Carpentry Workshop

| Feature / Module | Starter | Growth ⭐ | Enterprise |
| :--- | :---: | :---: | :---: |
| **Showroom POS Billing Terminal** *(live search by Name/SKU/Barcode, category pills, inline variation selector)* | ✅ | ✅ | ✅ |
| **Indian GST Slabs & Billing Controls** *(0%, 5%, 12%, 18%, 28% GST, bill/item discounts, delivery/other charges)* | ✅ | ✅ | ✅ |
| **Indian Payment Modes** *(Cash, UPI [GPay/PhonePe/Paytm] with UTR ref, Card, NEFT/RTGS/IMPS, Cheque, Credit)* | ✅ | ✅ | ✅ |
| **A4 Tax Invoice (`CGST+SGST` label) & 80mm Thermal POS Receipt** *(showroom & customer GSTIN)* | ✅ | ✅ | ✅ |
| **Formal Quotations (`QT-YYYY-XXXX`)** *(custom dimensions, finishing notes, inline Quick-Add Customer, advance deposit)* | ✅ | ✅ | ✅ |
| **One-Click Quotation-to-Invoice Conversion** *(duplicate-guarded, auto-deducts stock & carries advance paid)* | ✅ | ✅ | ✅ |
| **Customer Orders Pipeline Tracking** *(Confirmed $\rightarrow$ Processing $\rightarrow$ Ready $\rightarrow$ Dispatched $\rightarrow$ Delivered $\rightarrow$ Completed)* | ✅ | ✅ | ✅ |
| **Custom Made-to-Order Carpentry Orders (`CUST-YYYY-XXXX`)** *(bespoke dimensions, timber/polish specs, advance/balance tracking)* | ❌ | ✅ | ✅ |
| **8-Stage Workshop Progress Timeline** *(Received $\rightarrow$ Design Approved $\rightarrow$ Production $\rightarrow$ Polishing $\rightarrow$ QC $\rightarrow$ Ready $\rightarrow$ Delivered)* | ❌ | ✅ | ✅ |

### C. Deliveries, Carpenter Assembly, Ledgers & Expenses

| Feature / Module | Starter | Growth ⭐ | Enterprise |
| :--- | :---: | :---: | :---: |
| **Delivery Dispatch Scheduling (`DEL-YYYY-XXXX`)** *(auto-created from POS, driver/vehicle e.g. Tata Ace, recipient sign-off)* | ❌ | ✅ | ✅ |
| **Carpenter Installation / Assembly Queue (`INS-YYYY-XXXX`)** *(auto-created from POS, technician assignment & confirmation)* | ❌ | ✅ | ✅ |
| **Customer Directory & Retail/Corporate Profiles** *(City, State, 6-digit PIN, GSTIN, credit balance tracking)* | ✅ | ✅ | ✅ |
| **Full Customer 360° Ledger & Direct Payment Collection** *(invoice history, payment vouchers `PAY-YYYY-XXXX`)* | Basic *(POS due tracking)* | ✅ | ✅ |
| **Wholesale Credit Management** *(B2B/institutional credit accounts, partial/consolidated ledger settlements & due monitoring)* | ❌ | Basic | ✅ |
| **Supplier Directory, Payables Ledger & Disbursed Payment Vouchers** | ❌ | ✅ | ✅ |
| **Unified Payment Voucher Register & Printable Payment Receipts** | ❌ | ✅ | ✅ |
| **Showroom Expense Tracking** *(9 seeded categories: Rent, Salary, Electricity, Transport, Packaging, etc. + custom categories)* | ❌ | ✅ | ✅ |

### D. Dashboards, Reports, Security & Support

| Feature / Module | Starter | Growth ⭐ | Enterprise |
| :--- | :---: | :---: | :---: |
| **Executive Dashboard & 6-Month Revenue vs. Purchase Chart** | ✅ | ✅ | ✅ |
| **Core Formatted Reports & CSV Exports** *(`daily_sales`, `profit_estimates`, `inventory_valuation`, `customer_outstanding`, `expenses` CSV)* | ✅ | ✅ | ✅ |
| **All 13 Business Reports with Custom Formatted Templates** *(adds formatted UI/CSV templates for the remaining 9 report datasets)* | ❌ | ❌ *(raw data / standard 4 formatted)* | ✅ *(custom templates included)* |
| **System Security & Audit Trail** *(login/logout IP logs & transactional audit logs)* | ✅ | ✅ | ✅ |
| **Multi-Showroom Support** *(provisioned via dedicated single-branch managed instances per showroom)* | 1 showroom | Up to 2 showrooms | Multi-showroom *(3+ locations)* |
| **Onboarding & Support Channel** | Email & WhatsApp onboarding support | Priority WhatsApp support | Dedicated Priority Onboarding & SLA |

> **Technical Transparency Note (Pre-Go-Live Onboarding Polish):** The core **thrumble.furniture** MVC codebase includes complete database schemas, transactional controllers (`DB::transaction` + `lockForUpdate()`), POS billing, and print layouts. Before handing over your live instance, our onboarding team runs on Managed MySQL/MariaDB and applies standard route/view wiring patches (custom-orders view path alignment, payment voucher print route wiring, and index summary counter bindings) so every module in your plan works cleanly on Day 1. Features not built into the base application—such as strict route-level RBAC middleware gating, image/receipt file upload storage, e-Invoice/HSN automation, and WhatsApp/Razorpay APIs—are available via **Section 5 (Optional Add-Ons)**.

---

## 4. One-Time Setup & Onboarding Fee Breakdown

Your One-Time Setup Fee covers complete, done-for-you showroom readiness—not just spinning up a login:

| Onboarding Deliverable | Starter (₹1,499 \| **₹750 Annual**) | Growth (₹2,699 \| **₹1,350 Annual**) | Enterprise (₹4,499 \| **₹2,250 Annual**) |
| :--- | :---: | :---: | :---: |
| **Managed Cloud & Domain Provisioning** *(Indian server, SSL, MySQL setup, pre-go-live route/view verification)* | ✅ (`thrumble.in` subdomain) | ✅ (Custom domain + SSL) | ✅ (High-priority node + Wildcard SSL) |
| **Furniture Catalog & Opening Stock Import** *(Categories, SKUs, variations, timber/dimension attributes, purchase & selling prices)* | Up to 250 SKUs | Up to 1,000 SKUs | Unlimited SKUs + multi-sheet cleanup |
| **Customer & Supplier Opening Balance Migration** | Up to 100 parties | Up to 500 parties | Unlimited parties + wholesale ledgers |
| **Showroom GST & Print Template Setup** *(GSTIN, `TF-` invoice series, default GST %, delivery charge, warranty/exchange footer, 80mm/A4 print test)* | ✅ | ✅ | ✅ + Custom report/print styling |
| **Live Staff Training (Hindi / English)** *(remote screen-share walkthrough for billing desk, workshop manager & dispatch team)* | 1 × 60-min session | 2 × 60-min sessions | Unlimited role-based sessions + Priority Onboarding |
| **Go-Live Hypercare Support** *(WhatsApp handholding during initial showroom billing days)* | 7 days | 15 days | 30 days dedicated SLA |

> **Smart Tip:** Choosing **Annual Billing** on Growth saves **₹1,798** in free months (`2 × ₹899`) **plus ₹1,349** on the setup fee—a total **Year-1 savings of ₹3,147**.

---

## 5. Optional Add-Ons & Customizations

Need capabilities beyond the core single-branch Laravel application? Add them only when your business needs them:

| Add-On / Customization | Pricing (Excl. 18% GST) | What It Covers |
| :--- | :--- | :--- |
| **Additional Showroom Instance** | **₹449**/mo per extra showroom *(or ₹4,490/yr)* | Dedicated managed instance for an additional showroom or godown, provisioned with your catalog & GST settings |
| **Consolidated Multi-Branch Reporting Sync** | **₹2,999** one-time + ₹299/mo | Custom database/report aggregation layer across multiple showroom instances |
| **Extra Managed SSD Storage** | **₹149**/mo per +25 GB SSD *(or ₹1,490/yr)* | Additional database & backup storage beyond plan quota |
| **WhatsApp Business / DLT SMS Gateway Integration** | **₹1,499** one-time setup *(+ actual Meta/DLT message credits)* | Automated WhatsApp/SMS notifications for Quotations, Tax Invoices, Custom Order stage updates & Delivery dispatch |
| **Razorpay / UPI Payment Link Integration** | **₹1,199** one-time setup *(+ gateway TDR)* | Live Razorpay/UPI payment links on quotations, invoices & balance due reminders |
| **Full GST Localization & Tally Export Pack** | **₹2,399** one-time | HSN/SAC product fields, automated intrastate CGST+SGST vs. interstate IGST split, and Tally-compatible XML/Excel voucher export |
| **9 Remaining Report Templates + Full CSV Suite** | **₹1,499** one-time *(Included in Enterprise)* | Formatted UI tables & CSV downloads for monthly sales, product/category sales, purchases, damaged stock, supplier dues, payments & deliveries |
| **Strict RBAC Middleware + Image/Receipt Uploads** | **₹1,499** one-time | Enforces `User::hasPermission()` across routes/sidebar and enables multipart image uploads for furniture SKUs, custom designs & expense receipts |
| **Legacy Data Migration** *(Tally / Marg / Excel cleanup)* | **₹1,499 – ₹5,999** one-time | Custom extraction, deduplication & import from legacy billing software |
| **On-Site Showroom & Workshop Training** | **₹2,999**/day *(+ travel/stay at actuals)* | In-person floor training for counter billing staff, godown supervisors & master carpenters (major Indian cities) |

---

## 6. Indian Market Positioning & ROI Justification

### How thrumble.furniture Compares in India

| Criteria | Generic Indian ERPs *(GoFrugal / Logic ERP / Marg + Tally Customizations)* | **thrumble.furniture (Thrumble)** |
| :--- | :--- | :--- |
| **Typical Monthly Cost** | ₹1,500–₹4,500/mo *(plus AMC, per-user fees & Windows server/VPS)* | **₹449–₹1,649/mo** *(Hosting, SSL & backups included at ₹0)* |
| **Furniture SKU Modeling** | Generic apparel/grocery grids; awkward size/timber/upholstery tracking | **Native furniture fields** (Teak/Sheesham/MDF, $L \times W \times H$, finish, King/Queen, 3S/2S) |
| **Custom Carpentry Orders** | Not built-in; tracked on WhatsApp, paper registers, or costly ERP add-ons | **Native 8-stage workshop tracker** with advance/balance & progress timeline |
| **Delivery & Carpenter Assembly** | Separate spreadsheets or manual phone calls after billing | **Auto-created directly from POS checkout** with driver/vehicle & technician sign-off |
| **Server & IT Maintenance** | Local PC lock-in or paid cloud RDP server | **100% browser-based on managed Indian cloud (Mumbai/Hyderabad)** |

### Concrete ROI Calculation for an Indian Furniture Showroom

Consider a typical Indian showroom doing **₹15–₹25 Lakh/month** in retail + custom furniture sales on the **Growth Annual Plan** (**₹749/mo effective**, or **~₹25/day**):

1. **Prevent Just 1 Forgotten Balance Due or Unbilled Advance/Year:** A single missed ₹15,000 balance on a custom teak dining set or sofa order easily slips through paper registers. **Customer 360° Ledgers + Custom Order Advance/Balance tracking** catches it automatically—paying for **over 1.5 years (20 months) of Growth** in one recovery (and covering your entire Year-1 subscription + ₹1,350 setup fee of ₹10,340 with ₹4,660 to spare).
2. **Convert 1 Extra Quotation per Month:** Converting one ₹45,000 quotation into a confirmed invoice (at ~25% gross margin = **₹11,250 net profit**) through faster professional estimates and one-click invoice conversion pays for **an entire year (15 months) of the Growth plan** every single time.
3. **Eliminate Server & Backup Overhead:** Avoiding ₹2,000/month in VPS/RDP hosting and local IT AMC saves **₹24,000/year**—meaning the Growth Annual plan (**₹8,990/yr**) pays for itself nearly **2.7× over** and still leaves you **₹15,010/year ahead** after hosting savings.

**Bottom Line:** Saving **one delayed carpentry order penalty**, recovering **one missed credit due**, or closing **one extra sofa/bed quotation** pays for **over a full year** of your subscription.

---

## 7. Billing Terms, GST & Frequently Asked Questions

### Billing, Taxation & Payment Policy
- **GST & Input Tax Credit (ITC):** All listed prices are in Indian Rupees (`₹`) and **exclusive of 18% GST** (SAC `998314` — IT Design & Development / SaaS Services). You receive a compliant **GST Tax Invoice** every billing cycle so GST-registered showrooms can claim full **18% ITC**.
- **Accepted Payment Modes:**
  - **Monthly Plans:** UPI (GPay / PhonePe / Paytm), Debit/Credit Card, NEFT / RTGS / IMPS.
  - **Annual Plans:** UPI, NEFT / RTGS / IMPS, Card, and **Account Payee Cheque** *(activated upon cheque clearance)*.
- **Upgrade / Downgrade Policy:** Upgrade anytime from Starter $\rightarrow$ Growth $\rightarrow$ Enterprise by paying only the **pro-rata difference** for the remaining days in your cycle. Downgrades take effect at the next renewal date (subject to storage/staff limits).
- **Data Ownership & Export Guarantee:** **Your showroom data belongs 100% to you.** You can export your inventory, daily sales, customer outstanding balances, and expenses to CSV anytime, and upon cancellation we provide a complete database/CSV export of your records before archival.
- **Cancellation Policy:** Monthly plans can be cancelled anytime before the next billing date with zero lock-in penalty. Annual plans are pre-paid for 12 months at the 2-months-free rate (non-refundable mid-term, with full data export guaranteed through the end of your paid term).

---

### Frequently Asked Questions (FAQs)

**1. We have both ready-made showroom stock and a custom carpentry workshop. Which plan should we pick?**  
Choose **Growth (₹899/mo or ₹8,990/yr)**. Starter is built for ready-stock catalog + POS + quotations, while **Growth** unlocks the **8-Stage Custom Made-to-Order Workshop tracker**, **Delivery & Carpenter Assembly scheduling**, **Multi-item Purchase Orders**, and **Full Customer & Supplier Ledgers**.

**2. Does the POS work with our existing 80mm thermal printer and A4 laser printer?**  
Yes. **thrumble.furniture** supports both **80mm Thermal POS Receipts** and **A4 Tax Invoices** right from your browser (`window.print()`) with zero extra software or OS drivers required.

**3. Can we track sofa sets and beds in multiple sizes/seating configurations without creating messy duplicate products?**  
Yes. On **all plans (including Starter)**, you can enable SKU Variations on any product—such as *King / Queen / Single* for beds or *3-Seater / 2-Seater / 1-Seater* for sofas—each with its own SKU, purchase price, selling price, MRP, and stock count, selectable inline on the POS screen.

**4. Do we need to buy AWS, DigitalOcean, or a local server PC to run this?**  
No. **Managed Cloud Hosting in India (Mumbai/Hyderabad)**, HTTPS SSL, and daily encrypted database backups are **100% included at ₹0** on every plan. Any Windows/Mac laptop, desktop, or tablet with a modern browser can run your showroom counter.

**5. Is this a full GST e-Invoice / Tally replacement out of the box?**  
Out of the box, **thrumble.furniture** handles showroom & party **GSTINs**, `0% / 5% / 12% / 18% / 28%` GST slabs, A4 Tax Invoices (with `CGST+SGST` summary), and CSV exports for your CA. If your wholesale business also requires **HSN/SAC line fields, automated IGST vs. CGST+SGST state logic, or Tally XML exports**, those are available cleanly as our **GST Localization & Tally Export Add-On** (Section 5).
