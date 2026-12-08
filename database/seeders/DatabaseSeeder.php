<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\CustomOrder;
use App\Models\CustomOrderProgressLog;
use App\Models\Customer;
use App\Models\DamagedItem;
use App\Models\Delivery;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Installation;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use App\Support\CountryProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seedCountry = CountryProfile::seedCode();
        $brandName = config('branding.name');
        $brandTagline = config('branding.tagline');
        $brandDomain = CountryProfile::brandDomain();
        $taxRate = CountryProfile::taxRate($seedCountry);
        $currencySymbol = CountryProfile::currencySymbol($seedCountry);
        $currencyCode = CountryProfile::currencyCode($seedCountry);
        $money = static fn (float $inrAmount): float => CountryProfile::scaledAmount($inrAmount, $seedCountry);

        // 1. Users
        $admin = User::firstOrCreate(
            ['email' => CountryProfile::demoEmail('admin')],
            [
                'name' => CountryProfile::samplePerson(0) . ' (Admin)',
                'phone' => CountryProfile::samplePhone(0),
                'role' => 'admin',
                'permissions' => ['sales', 'purchases', 'inventory', 'customers', 'suppliers', 'orders', 'custom_orders', 'deliveries', 'installations', 'payments', 'expenses', 'reports', 'settings', 'users'],
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );

        $staff = User::firstOrCreate(
            ['email' => CountryProfile::demoEmail('staff')],
            [
                'name' => CountryProfile::samplePerson(1) . ' (Sales Staff)',
                'phone' => CountryProfile::samplePhone(1),
                'role' => 'staff',
                'permissions' => ['sales', 'customers', 'orders', 'deliveries', 'installations', 'payments'],
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );

        // 2. Settings
        $settings = [
            'shop_name' => $brandName,
            'shop_tagline' => $brandTagline,
            'shop_address' => CountryProfile::street($seedCountry),
            'shop_city' => CountryProfile::city($seedCountry),
            'shop_state' => CountryProfile::state($seedCountry),
            'shop_pincode' => CountryProfile::postalCode($seedCountry),
            'shop_phone' => CountryProfile::phone($seedCountry),
            'shop_email' => CountryProfile::brandEmail(),
            'shop_gstin' => CountryProfile::taxId($seedCountry),
            'invoice_prefix' => 'INV-',
            'invoice_footer' => "Thank you for choosing {$brandName}! Goods once sold carry a 1-year manufacturing defect warranty. Exchange within 7 days against invoice.",
            'currency_symbol' => $currencySymbol,
            'currency_code' => $currencyCode,
            'default_gst_rate' => (string) $taxRate,
            'default_delivery_charge' => (string) $money(500),
            'receipt_format' => 'a4',
        ];

        foreach ($settings as $key => $val) {
            Setting::updateOrCreate(['key' => $key], ['value' => $val, 'group' => 'general']);
        }

        // 3. Categories
        $categoriesList = [
            ['name' => 'Sofa', 'description' => 'Living room luxury recliners, L-shape sectionals & wooden sofas'],
            ['name' => 'Bed', 'description' => 'King, Queen, storage & hydraulic double beds'],
            ['name' => 'Dining Table', 'description' => '4, 6 and 8 seater solid wood & marble dining sets'],
            ['name' => 'Chair', 'description' => 'Ergonomic office chairs, accent chairs & rocking chairs'],
            ['name' => 'Office Furniture', 'description' => 'Executive tables, workstations & conference desks'],
            ['name' => 'Wardrobe', 'description' => '2-door, 3-door, 4-door engineered wood and teak wardrobes'],
            ['name' => 'Dressing Table', 'description' => 'Mirrored vanity units with ledges and stool sets'],
            ['name' => 'TV Unit', 'description' => 'Wall-mounted & floor standing entertainment consoles'],
            ['name' => 'Bookshelf', 'description' => 'Display shelves, bookcases & modular partition racks'],
            ['name' => 'Kitchen Furniture', 'description' => 'Kitchen islands, breakfast counters & pantry cabinets'],
            ['name' => 'Mattress', 'description' => 'Orthopedic, memory foam & pocket spring mattresses'],
            ['name' => 'Office Desk', 'description' => 'Study desks, computer workstations & manager tables'],
            ['name' => 'Custom Furniture', 'description' => 'Tailor-made customized furniture designs'],
            ['name' => 'Other', 'description' => 'Pouf, shoe racks, side tables and accessories'],
        ];

        $categories = [];
        foreach ($categoriesList as $cat) {
            $categories[$cat['name']] = Category::firstOrCreate(
                ['name' => $cat['name']],
                [
                    'slug' => Str::slug($cat['name']),
                    'description' => $cat['description'],
                    'is_active' => true,
                ]
            );
        }

        // 4. Expense Categories
        $expCats = [
            'Shop Rent' => 'Monthly showroom & warehouse rent',
            'Electricity' => 'Power and air conditioning utilities',
            'Employee Salary' => 'Monthly staff salaries and commissions',
            'Transportation' => 'Delivery truck fuel, tempo hire & freight charges',
            'Maintenance' => 'Showroom repairs, polish and maintenance',
            'Packaging' => 'Bubble wrap, corrugated sheets, foam and tape',
            'Tea & Refreshments' => 'Customer tea, coffee and showroom snacks',
            'Marketing & Signage' => 'Local hoardings, flyers and digital ads',
            'Other' => 'Miscellaneous daily operational expenses',
        ];

        $expenseCategories = [];
        foreach ($expCats as $name => $desc) {
            $expenseCategories[$name] = ExpenseCategory::firstOrCreate(
                ['name' => $name],
                ['description' => $desc]
            );
        }

        // 5. Suppliers
        $supLoc0 = CountryProfile::sampleLocation(0);
        $supLoc1 = CountryProfile::sampleLocation(1);
        $supLoc2 = CountryProfile::sampleLocation(2);
        $suppliersData = [
            [
                'name' => CountryProfile::sampleCompany(0),
                'contact_person' => CountryProfile::samplePerson(2),
                'mobile' => CountryProfile::samplePhone(2),
                'email' => 'timber@' . $brandDomain,
                'address' => $supLoc0['street'],
                'city' => $supLoc0['city'],
                'state' => $supLoc0['state'],
                'pincode' => $supLoc0['postal_code'],
                'gstin' => CountryProfile::sampleTaxId(0),
                'opening_balance' => 0,
                'current_balance' => $money(15000),
                'notes' => 'Primary vendor for seasoned hardwood and solid timber.',
            ],
            [
                'name' => CountryProfile::sampleCompany(1),
                'contact_person' => CountryProfile::samplePerson(3),
                'mobile' => CountryProfile::samplePhone(3),
                'email' => 'hardware@' . $brandDomain,
                'address' => $supLoc1['street'],
                'city' => $supLoc1['city'],
                'state' => $supLoc1['state'],
                'pincode' => $supLoc1['postal_code'],
                'gstin' => CountryProfile::sampleTaxId(1),
                'opening_balance' => 0,
                'current_balance' => 0,
                'notes' => 'Supplier for drawer channels, hydraulic gas lifts and metal fittings.',
            ],
            [
                'name' => CountryProfile::sampleCompany(2),
                'contact_person' => CountryProfile::samplePerson(4),
                'mobile' => CountryProfile::samplePhone(4),
                'email' => 'upholstery@' . $brandDomain,
                'address' => $supLoc2['street'],
                'city' => $supLoc2['city'],
                'state' => $supLoc2['state'],
                'pincode' => $supLoc2['postal_code'],
                'gstin' => CountryProfile::sampleTaxId(2),
                'opening_balance' => 0,
                'current_balance' => $money(8500),
                'notes' => 'Foam rolls, memory cushions and fabric rolls for upholstery.',
            ],
        ];

        $suppliers = [];
        foreach ($suppliersData as $s) {
            $suppliers[] = Supplier::firstOrCreate(['mobile' => $s['mobile']], $s);
        }

        // 6. Customers
        $custLoc0 = CountryProfile::sampleLocation(3);
        $custLoc1 = CountryProfile::sampleLocation(4);
        $custLoc2 = CountryProfile::sampleLocation(5);
        $custLoc3 = CountryProfile::sampleLocation(6);
        $customersData = [
            [
                'name' => CountryProfile::samplePerson(5),
                'mobile' => CountryProfile::samplePhone(5),
                'email' => 'customer1@' . $brandDomain,
                'address' => $custLoc0['street'],
                'city' => $custLoc0['city'],
                'state' => $custLoc0['state'],
                'pincode' => $custLoc0['postal_code'],
                'gstin' => '',
                'customer_type' => 'retail',
                'opening_balance' => 0,
                'current_balance' => $money(4500),
                'notes' => 'Bought dining set; remaining balance on delivery.',
            ],
            [
                'name' => CountryProfile::samplePerson(6),
                'mobile' => CountryProfile::samplePhone(6),
                'email' => 'customer2@' . $brandDomain,
                'address' => $custLoc1['street'],
                'city' => $custLoc1['city'],
                'state' => $custLoc1['state'],
                'pincode' => $custLoc1['postal_code'],
                'gstin' => '',
                'customer_type' => 'retail',
                'opening_balance' => 0,
                'current_balance' => 0,
                'notes' => 'Purchased velvet sofa and center table.',
            ],
            [
                'name' => CountryProfile::sampleCompany(3),
                'mobile' => CountryProfile::samplePhone(7),
                'email' => 'procurement@' . $brandDomain,
                'address' => $custLoc2['street'],
                'city' => $custLoc2['city'],
                'state' => $custLoc2['state'],
                'pincode' => $custLoc2['postal_code'],
                'gstin' => CountryProfile::sampleTaxId(3),
                'customer_type' => 'corporate',
                'opening_balance' => 0,
                'current_balance' => $money(28000),
                'notes' => 'Bulk client for ergonomic office chairs and modular workstations.',
            ],
            [
                'name' => CountryProfile::samplePerson(7),
                'mobile' => CountryProfile::samplePhone(0),
                'email' => 'customer4@' . $brandDomain,
                'address' => $custLoc3['street'],
                'city' => $custLoc3['city'],
                'state' => $custLoc3['state'],
                'pincode' => $custLoc3['postal_code'],
                'gstin' => '',
                'customer_type' => 'retail',
                'opening_balance' => 0,
                'current_balance' => 0,
                'notes' => 'Walk-in cash customer.',
            ],
        ];

        $customers = [];
        foreach ($customersData as $c) {
            $customers[] = Customer::firstOrCreate(['mobile' => $c['mobile']], $c);
        }

        // 7. Products and Variations
        // Product 1: Sheesham Wood King Bed (With Variations: King, Queen, Single)
        $bedProduct = Product::firstOrCreate(
            ['sku' => 'BED-SHS-01'],
            [
                'name' => 'Royal Heritage Sheesham Solid Wood Bed',
                'barcode' => '890100100001',
                'category_id' => $categories['Bed']->id,
                'brand' => $brandName,
                'description' => 'Handcrafted solid Sheesham wood bed with diamond headboard cushioning and heavy hydraulic storage compartment.',
                'image' => null,
                'purchase_price' => 22000,
                'selling_price' => 34500,
                'mrp' => 45000,
                'stock' => 12,
                'alert_quantity' => 3,
                'status' => 'active',
                'has_variations' => true,
                'material' => 'Sheesham',
                'colour' => 'Honey Teak',
                'length' => 205.00,
                'width' => 185.00,
                'height' => 110.00,
                'weight' => 85.00,
                'finish' => 'Matte Melamine',
                'upholstery_type' => 'Velvet Cushioned Headrest',
                'warranty_period' => '5 Years',
            ]
        );

        $bedVariations = [
            ['name' => 'King Size (78x72 in)', 'sku' => 'BED-SHS-01-KING', 'purchase_price' => 24000, 'selling_price' => 38000, 'mrp' => 48000, 'stock' => 6],
            ['name' => 'Queen Size (78x60 in)', 'sku' => 'BED-SHS-01-QUEEN', 'purchase_price' => 20000, 'selling_price' => 32000, 'mrp' => 42000, 'stock' => 4],
            ['name' => 'Single Size (78x36 in)', 'sku' => 'BED-SHS-01-SINGLE', 'purchase_price' => 14000, 'selling_price' => 21000, 'mrp' => 28000, 'stock' => 2],
        ];

        foreach ($bedVariations as $bv) {
            ProductVariation::firstOrCreate(
                ['sku' => $bv['sku']],
                array_merge($bv, ['product_id' => $bedProduct->id, 'alert_quantity' => 2])
            );
        }

        // Product 2: Chesterfield Velvet Luxury Sofa (With Variations: 3-Seater, 2-Seater, 1-Seater)
        $sofaProduct = Product::firstOrCreate(
            ['sku' => 'SOF-CHF-02'],
            [
                'name' => 'Chesterfield Hand-Tufted Velvet Sofa',
                'barcode' => '890100100002',
                'category_id' => $categories['Sofa']->id,
                'brand' => $brandName,
                'description' => 'Classic deep button tufted Chesterfield sofa padded with 40-density Sleepwell foam and brass stud accents.',
                'purchase_price' => 18000,
                'selling_price' => 28500,
                'mrp' => 38000,
                'stock' => 11,
                'alert_quantity' => 2,
                'status' => 'active',
                'has_variations' => true,
                'material' => 'Wood & High Density Foam',
                'colour' => 'Royal Emerald Green',
                'length' => 215.00,
                'width' => 90.00,
                'height' => 80.00,
                'weight' => 55.00,
                'finish' => 'Dark Walnut Legs',
                'upholstery_type' => 'Premium Velvet',
                'warranty_period' => '3 Years',
            ]
        );

        $sofaVariations = [
            ['name' => '3-Seater', 'sku' => 'SOF-CHF-02-3S', 'purchase_price' => 18000, 'selling_price' => 28500, 'mrp' => 38000, 'stock' => 5],
            ['name' => '2-Seater', 'sku' => 'SOF-CHF-02-2S', 'purchase_price' => 14000, 'selling_price' => 22000, 'mrp' => 30000, 'stock' => 4],
            ['name' => '1-Seater Accent Armchair', 'sku' => 'SOF-CHF-02-1S', 'purchase_price' => 9000, 'selling_price' => 14500, 'mrp' => 19500, 'stock' => 2],
        ];

        foreach ($sofaVariations as $sv) {
            ProductVariation::firstOrCreate(
                ['sku' => $sv['sku']],
                array_merge($sv, ['product_id' => $sofaProduct->id, 'alert_quantity' => 2])
            );
        }

        // Product 3: 6-Seater Solid Teak Dining Table Set (No variations)
        $diningProduct = Product::firstOrCreate(
            ['sku' => 'DIN-TEK-06'],
            [
                'name' => 'Imperial 6-Seater Teak Wood Dining Table with Cushioned Chairs',
                'barcode' => '890100100003',
                'category_id' => $categories['Dining Table']->id,
                'brand' => $brandName,
                'description' => 'Solid Teak wood 6-seater dining set with heat-resistant top finish and 6 ergonomic upholstered chairs.',
                'purchase_price' => 28000,
                'selling_price' => 44900,
                'mrp' => 58000,
                'stock' => 4,
                'alert_quantity' => 2,
                'status' => 'active',
                'has_variations' => false,
                'material' => 'Teak',
                'colour' => 'Natural Teak Golden Brown',
                'length' => 180.00,
                'width' => 90.00,
                'height' => 76.00,
                'weight' => 70.00,
                'finish' => 'PU Gloss Finish',
                'upholstery_type' => 'Beige Jacquard Fabric',
                'warranty_period' => '5 Years',
            ]
        );

        // Product 4: Ergonomic High-Back Executive Office Chair
        $chairProduct = Product::firstOrCreate(
            ['sku' => 'OFF-CHR-04'],
            [
                'name' => 'ProSpine Ergonomic High-Back Mesh Chair',
                'barcode' => '890100100004',
                'category_id' => $categories['Chair']->id,
                'brand' => 'ErgoFit',
                'description' => 'Breathable Korean mesh with 3D adjustable armrests, synchronized tilt lock mechanism and aluminum wheelbase.',
                'purchase_price' => 5800,
                'selling_price' => 9400,
                'mrp' => 13500,
                'stock' => 18,
                'alert_quantity' => 5,
                'status' => 'active',
                'has_variations' => false,
                'material' => 'Metal & Nylon Mesh',
                'colour' => 'Midnight Black',
                'length' => 65.00,
                'width' => 65.00,
                'height' => 125.00,
                'weight' => 16.50,
                'finish' => 'Chrome Base',
                'upholstery_type' => 'Breathable Mesh',
                'warranty_period' => '2 Years',
            ]
        );

        // Product 5: 3-Door Solid Wood Wardrobe
        $wardrobeProduct = Product::firstOrCreate(
            ['sku' => 'WRD-PLY-05'],
            [
                'name' => 'Elite 3-Door Engineered Wood Wardrobe with Mirror & Lockers',
                'barcode' => '890100100005',
                'category_id' => $categories['Wardrobe']->id,
                'brand' => $brandName,
                'description' => 'Pre-laminated water-resistant borer-proof plywood wardrobe with center mirror panel, dual internal drawers and safe locker.',
                'purchase_price' => 16500,
                'selling_price' => 26900,
                'mrp' => 36000,
                'stock' => 3, // Low stock alert!
                'alert_quantity' => 4,
                'status' => 'active',
                'has_variations' => false,
                'material' => 'Plywood',
                'colour' => 'Walnut Brown with Frost White',
                'length' => 120.00,
                'width' => 55.00,
                'height' => 195.00,
                'weight' => 90.00,
                'finish' => 'Matte Scratch-Resistant Laminate',
                'upholstery_type' => 'None',
                'warranty_period' => '3 Years',
            ]
        );

        // Product 6: Floating TV Console with LED Backlit
        $tvUnitProduct = Product::firstOrCreate(
            ['sku' => 'TVU-MDF-06'],
            [
                'name' => 'Nova Floating Wall TV Entertainment Unit with Warm LED',
                'barcode' => '890100100006',
                'category_id' => $categories['TV Unit']->id,
                'brand' => $brandName,
                'description' => 'Contemporary media console supporting up to 65 inch LED TVs with integrated cable management and concealed drawers.',
                'purchase_price' => 7200,
                'selling_price' => 12500,
                'mrp' => 17000,
                'stock' => 1, // Critically low stock
                'alert_quantity' => 3,
                'status' => 'active',
                'has_variations' => false,
                'material' => 'MDF',
                'colour' => 'Grey Oak & Marble Texture',
                'length' => 150.00,
                'width' => 30.00,
                'height' => 40.00,
                'weight' => 24.00,
                'finish' => 'High Gloss Acrylic',
                'upholstery_type' => 'None',
                'warranty_period' => '1 Year',
            ]
        );

        // 8. Initial Purchases & Stock Movement Records
        $purchase1 = Purchase::firstOrCreate(
            ['purchase_number' => 'PUR-2026-0001'],
            [
                'supplier_id' => $suppliers[0]->id,
                'purchase_date' => now()->subDays(15)->toDateString(),
                'expected_delivery_date' => now()->subDays(12)->toDateString(),
                'subtotal' => 136000,
                'tax_amount' => 24480,
                'discount_amount' => 5000,
                'shipping_charges' => 2500,
                'other_charges' => 0,
                'grand_total' => 157980,
                'paid_amount' => 142980,
                'due_amount' => 15000,
                'payment_status' => 'partial',
                'status' => 'received',
                'notes' => 'Received solid wood lot in pristine condition.',
                'user_id' => $admin->id,
            ]
        );

        PurchaseItem::firstOrCreate(
            ['purchase_id' => $purchase1->id, 'product_id' => $bedProduct->id, 'quantity' => 6],
            [
                'variation_id' => $bedProduct->variations->first()?->id,
                'product_name' => 'Royal Heritage Sheesham Solid Wood Bed (King Size)',
                'unit_price' => 24000,
                'tax_rate' => 18,
                'tax_amount' => 25920,
                'total_price' => 144000,
                'received_quantity' => 6,
            ]
        );

        // Record stock movements for purchase
        StockMovement::firstOrCreate(
            ['reference_type' => 'Purchase', 'reference_id' => $purchase1->id, 'product_id' => $bedProduct->id],
            [
                'variation_id' => $bedProduct->variations->first()?->id,
                'type' => 'purchase_receive',
                'quantity' => 6,
                'stock_before' => 0,
                'stock_after' => 6,
                'unit_cost' => 24000,
                'notes' => 'Stock received against PUR-2026-0001',
                'user_id' => $admin->id,
            ]
        );

        // 9. Sales Orders, Items, Payments, Deliveries & Installations
        // Sale 1: Completed Sale
        $sale1 = Sale::firstOrCreate(
            ['invoice_number' => 'INV-2026-0001'],
            [
                'customer_id' => $customers[1]->id,
                'sale_date' => now()->subDays(3)->toDateString(),
                'subtotal' => $money(57000),
                'discount_amount' => $money(2000),
                'tax_rate' => $taxRate,
                'tax_amount' => round($money(55000) * ($taxRate / 100), 2),
                'delivery_charges' => $money(600),
                'additional_charges' => 0,
                'grand_total' => round($money(55000) * (1 + $taxRate / 100) + $money(600), 2),
                'paid_amount' => round($money(55000) * (1 + $taxRate / 100) + $money(600), 2),
                'due_amount' => 0,
                'payment_status' => 'paid',
                'payment_method' => 'bank_transfer',
                'delivery_status' => 'delivered',
                'installation_status' => 'completed',
                'notes' => 'Showroom walk-in customer. Paid in full.',
                'user_id' => $staff->id,
            ]
        );

        SaleItem::firstOrCreate(
            ['sale_id' => $sale1->id, 'product_id' => $sofaProduct->id],
            [
                'variation_id' => $sofaProduct->variations->first()?->id,
                'product_name' => 'Chesterfield Hand-Tufted Velvet Sofa (3-Seater)',
                'sku' => 'SOF-CHF-02-3S',
                'unit_price' => $money(28500),
                'mrp' => $money(38000),
                'quantity' => 2,
                'discount_amount' => $money(2000),
                'tax_rate' => $taxRate,
                'tax_amount' => round($money(55000) * ($taxRate / 100), 2),
                'subtotal' => $money(55000),
                'total' => round($money(55000) * (1 + $taxRate / 100), 2),
            ]
        );

        // Payment record for Sale 1
        Payment::firstOrCreate(
            ['payment_number' => 'PAY-2026-0001'],
            [
                'type' => 'customer_payment',
                'customer_id' => $customers[1]->id,
                'sale_id' => $sale1->id,
                'payment_date' => now()->subDays(3)->toDateString(),
                'amount' => $sale1->grand_total,
                'payment_method' => 'bank_transfer',
                'transaction_reference' => 'TXN-2026-40192',
                'notes' => 'Full payment received for invoice INV-2026-0001',
                'user_id' => $staff->id,
            ]
        );

        // Delivery for Sale 1
        $delivery1 = Delivery::firstOrCreate(
            ['delivery_number' => 'DEL-2026-0001'],
            [
                'sale_id' => $sale1->id,
                'customer_id' => $customers[1]->id,
                'delivery_address' => $custLoc1['full'],
                'customer_phone' => $customers[1]->mobile,
                'delivery_date' => now()->subDays(2)->toDateString(),
                'delivery_time_slot' => '2:00 PM - 5:00 PM',
                'delivery_charges' => $money(600),
                'delivery_person_name' => CountryProfile::samplePerson(8),
                'delivery_person_phone' => CountryProfile::samplePhone(2),
                'vehicle_details' => 'Delivery Van #101',
                'status' => 'delivered',
                'delivery_notes' => 'Safely placed in 5th floor living room via freight elevator.',
                'recipient_name' => $customers[1]->name,
                'delivered_at' => now()->subDays(2)->setTime(16, 30),
            ]
        );

        // Installation for Sale 1
        Installation::firstOrCreate(
            ['installation_number' => 'INS-2026-0001'],
            [
                'sale_id' => $sale1->id,
                'delivery_id' => $delivery1->id,
                'customer_id' => $customers[1]->id,
                'customer_address' => $custLoc1['full'],
                'customer_phone' => $customers[1]->mobile,
                'installation_date' => now()->subDays(2)->toDateString(),
                'technician_name' => CountryProfile::samplePerson(9),
                'technician_phone' => CountryProfile::samplePhone(3),
                'installation_charges' => 0,
                'status' => 'completed',
                'customer_confirmation_notes' => 'Customer verified brass studding and leg levelling.',
                'technician_notes' => 'Legs screwed and aligned with protective felt pads.',
                'completed_at' => now()->subDays(2)->setTime(17, 15),
            ]
        );

        // Sale 2: Outstanding Balance Sale (Dining set)
        $sale2Subtotal = $money(44900);
        $sale2Discount = $money(1900);
        $sale2Taxable = $sale2Subtotal - $sale2Discount;
        $sale2Tax = round($sale2Taxable * ($taxRate / 100), 2);
        $sale2Delivery = $money(500);
        $sale2Grand = round($sale2Taxable + $sale2Tax + $sale2Delivery, 2);
        $sale2Due = $money(4500);
        $sale2Paid = round(max(0, $sale2Grand - $sale2Due), 2);
        $sale2DueFormatted = CountryProfile::formatMoney($sale2Due, 2, $seedCountry);

        $sale2 = Sale::firstOrCreate(
            ['invoice_number' => 'INV-2026-0002'],
            [
                'customer_id' => $customers[0]->id,
                'sale_date' => now()->subDays(1)->toDateString(),
                'subtotal' => $sale2Subtotal,
                'discount_amount' => $sale2Discount,
                'tax_rate' => $taxRate,
                'tax_amount' => $sale2Tax,
                'delivery_charges' => $sale2Delivery,
                'additional_charges' => 0,
                'grand_total' => $sale2Grand,
                'paid_amount' => $sale2Paid,
                'due_amount' => $sale2Due,
                'payment_status' => 'partial',
                'payment_method' => 'card',
                'delivery_status' => 'scheduled',
                'installation_status' => 'pending',
                'notes' => "{$sale2DueFormatted} due upon delivery and assembly.",
                'user_id' => $admin->id,
            ]
        );

        SaleItem::firstOrCreate(
            ['sale_id' => $sale2->id, 'product_id' => $diningProduct->id],
            [
                'product_name' => $diningProduct->name,
                'sku' => $diningProduct->sku,
                'unit_price' => $sale2Subtotal,
                'mrp' => $money(58000),
                'quantity' => 1,
                'discount_amount' => $sale2Discount,
                'tax_rate' => $taxRate,
                'tax_amount' => $sale2Tax,
                'subtotal' => $sale2Taxable,
                'total' => round($sale2Taxable + $sale2Tax, 2),
            ]
        );

        // Payment record for Sale 2 advance
        Payment::firstOrCreate(
            ['payment_number' => 'PAY-2026-0002'],
            [
                'type' => 'customer_payment',
                'customer_id' => $customers[0]->id,
                'sale_id' => $sale2->id,
                'payment_date' => now()->subDays(1)->toDateString(),
                'amount' => $sale2Paid,
                'payment_method' => 'card',
                'transaction_reference' => 'CARD-POS-TXN-998124',
                'notes' => 'Advance paid via Credit Card swipe.',
                'user_id' => $admin->id,
            ]
        );

        // Scheduled delivery for Sale 2
        Delivery::firstOrCreate(
            ['delivery_number' => 'DEL-2026-0002'],
            [
                'sale_id' => $sale2->id,
                'customer_id' => $customers[0]->id,
                'delivery_address' => $custLoc0['full'],
                'customer_phone' => $customers[0]->mobile,
                'delivery_date' => now()->addDay()->toDateString(),
                'delivery_time_slot' => '10:00 AM - 1:00 PM',
                'delivery_charges' => $sale2Delivery,
                'delivery_person_name' => CountryProfile::samplePerson(10),
                'delivery_person_phone' => CountryProfile::samplePhone(4),
                'vehicle_details' => 'Box Truck #204',
                'status' => 'scheduled',
                'delivery_notes' => "Collect remaining balance {$sale2DueFormatted} at site.",
                'recipient_name' => null,
            ]
        );

        // 10. Quotations
        $quote1 = Quotation::firstOrCreate(
            ['quotation_number' => 'QT-2026-0001'],
            [
                'customer_id' => $customers[2]->id, // Apex Coworking
                'quotation_date' => now()->subDays(5)->toDateString(),
                'valid_until' => now()->addDays(20)->toDateString(),
                'subtotal' => 94000,
                'tax_amount' => 16920,
                'discount_amount' => 4000,
                'delivery_charges' => 1500,
                'grand_total' => 108420,
                'advance_paid' => 30000,
                'due_amount' => 78420,
                'status' => 'confirmed',
                'custom_notes' => 'Supply and installation of 10 ergonomic office chairs with custom armrests.',
                'terms' => 'Delivery within 7 business days from PO. 50% advance, balance on delivery.',
                'user_id' => $admin->id,
            ]
        );

        QuotationItem::firstOrCreate(
            ['quotation_id' => $quote1->id, 'product_id' => $chairProduct->id],
            [
                'item_name' => 'ProSpine Ergonomic High-Back Mesh Chair (Corporate Batch)',
                'description' => 'Black mesh back with lumbar support adjustment.',
                'dimensions' => 'Standard Executive',
                'finishing_requirements' => 'Chrome base and soft PU caster wheels',
                'quantity' => 10,
                'unit_price' => 9400,
                'tax_rate' => 18,
                'tax_amount' => 16920,
                'total' => 106920,
            ]
        );

        // 11. Custom Furniture Orders
        $customOrder1 = CustomOrder::firstOrCreate(
            ['order_number' => 'CUST-2026-0001'],
            [
                'customer_id' => $customers[0]->id, // Vikram Malhotra
                'product_name' => 'Customized 8-Foot Teak Wood Bar Cabinet with Glass Racks',
                'description' => 'Made-to-order bar unit with integrated stemware hanging racks, wine bottle honeycomb slots and antique brass handles.',
                'custom_dimensions' => '96" Length x 24" Depth x 84" Height',
                'material' => 'Seasoned CP Teak Wood & Tinted Toughened Glass',
                'colour' => 'Dark Walnut Matte Polish',
                'finish' => 'Polyurethane scratch-resistant clear coat',
                'design_image' => null,
                'agreed_price' => 68000,
                'advance_amount' => 25000,
                'balance_amount' => 43000,
                'expected_completion_date' => now()->addDays(14)->toDateString(),
                'status' => 'in_production',
                'progress_percentage' => 45,
                'production_notes' => 'Carpentry frame completed. Sanding and staining scheduled for Friday.',
                'user_id' => $admin->id,
            ]
        );

        CustomOrderProgressLog::firstOrCreate(
            ['custom_order_id' => $customOrder1->id, 'status' => 'design_approved'],
            [
                'progress_percentage' => 20,
                'notes' => 'Customer approved 3D CAD dimensions and timber wood sample.',
                'updated_by_user_id' => $admin->id,
            ]
        );

        CustomOrderProgressLog::firstOrCreate(
            ['custom_order_id' => $customOrder1->id, 'status' => 'in_production'],
            [
                'progress_percentage' => 45,
                'notes' => 'Main framework and internal bottle partitions assembled by senior master carpenter.',
                'updated_by_user_id' => $admin->id,
            ]
        );

        // 12. Damaged Goods Record
        DamagedItem::firstOrCreate(
            ['product_id' => $tvUnitProduct->id, 'reason' => 'transit damage'],
            [
                'variation_id' => null,
                'quantity' => 1,
                'loss_amount' => 7200,
                'reported_date' => now()->subDays(6)->toDateString(),
                'remarks' => 'Corner laminate cracked during showroom unloading.',
                'status' => 'reported',
                'user_id' => $admin->id,
            ]
        );

        // 13. Operational Expenses
        $expensesData = [
            [
                'expense_category_id' => $expenseCategories['Shop Rent']->id,
                'title' => 'Monthly Showroom Premise Rent',
                'amount' => $money(65000),
                'expense_date' => now()->startOfMonth()->toDateString(),
                'payment_method' => 'bank_transfer',
                'reference_number' => 'BANK-RENT-00912',
                'notes' => 'Monthly lease payment to property management.',
            ],
            [
                'expense_category_id' => $expenseCategories['Electricity']->id,
                'title' => 'Showroom Power & Electricity Bill',
                'amount' => $money(14850),
                'expense_date' => now()->subDays(10)->toDateString(),
                'payment_method' => 'bank_transfer',
                'reference_number' => 'UTIL-ELEC-44321',
                'notes' => 'Monthly AC and showroom lighting usage.',
            ],
            [
                'expense_category_id' => $expenseCategories['Transportation']->id,
                'title' => 'Delivery Fleet Fuel Allowance',
                'amount' => $money(3800),
                'expense_date' => now()->subDays(4)->toDateString(),
                'payment_method' => 'cash',
                'reference_number' => 'FUEL-SLIP-771',
                'notes' => 'Fuel filled for Delivery Van #101.',
            ],
            [
                'expense_category_id' => $expenseCategories['Packaging']->id,
                'title' => '5 Rolls Heavy Duty Bubble Wrap & Foam Corners',
                'amount' => $money(2400),
                'expense_date' => now()->subDays(8)->toDateString(),
                'payment_method' => 'cash',
                'reference_number' => 'PACK-BILL-990',
                'notes' => 'Purchased for delicate glass and velvet sofa wrapping.',
            ],
            [
                'expense_category_id' => $expenseCategories['Tea & Refreshments']->id,
                'title' => 'Weekly Tea, Coffee & Client Bottled Water',
                'amount' => $money(1150),
                'expense_date' => now()->subDays(2)->toDateString(),
                'payment_method' => 'cash',
                'reference_number' => 'PANTRY-PETTY-01',
                'notes' => 'Staff and customer showroom refreshments.',
            ],
        ];

        foreach ($expensesData as $exp) {
            Expense::firstOrCreate(
                ['title' => $exp['title'], 'expense_date' => $exp['expense_date']],
                array_merge($exp, ['user_id' => $admin->id])
            );
        }

        // 14. Audit Log
        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'system_setup',
            'model_type' => 'System',
            'model_id' => 1,
            'details' => ['message' => 'Initial database seeded with showroom products, settings, users and demo records.'],
            'ip_address' => '127.0.0.1',
        ]);
    }
}
