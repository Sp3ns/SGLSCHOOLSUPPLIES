<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder - Seeds the database with sample data for
 * the SGL School Supplies POS system.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Create Admin and Cashier Employees ───────────────────────
        Employee::create([
            'FName'    => 'Admin',
            'LName'    => 'User',
            'email'    => 'admin@sgl.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        Employee::create([
            'FName'    => 'Maria',
            'LName'    => 'Santos',
            'email'    => 'maria@sgl.com',
            'password' => Hash::make('password'),
            'role'     => 'cashier',
        ]);

        Employee::create([
            'FName'    => 'Jose',
            'LName'    => 'Reyes',
            'email'    => 'jose@sgl.com',
            'password' => Hash::make('password'),
            'role'     => 'cashier',
        ]);

        // ── 2. Create Categories ────────────────────────────────────
        $categories = [
            ['name' => 'Notebooks',    'description' => 'Notebooks, pads, and composition books'],
            ['name' => 'Writing',      'description' => 'Pens, pencils, markers, and highlighters'],
            ['name' => 'Paper',        'description' => 'Bond paper, colored paper, and cardboard'],
            ['name' => 'Art Supplies', 'description' => 'Crayons, watercolors, and art materials'],
            ['name' => 'Bags & Cases', 'description' => 'Backpacks, pencil cases, and organizers'],
            ['name' => 'Tools',        'description' => 'Rulers, scissors, compasses, and cutters'],
            ['name' => 'Filing',       'description' => 'Folders, envelopes, and binders'],
            ['name' => 'Adhesives',    'description' => 'Glue, tape, and sticky notes'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // ── 3. Create Suppliers ─────────────────────────────────────
        $suppliers = [
            ['name' => 'National Bookstore Supply', 'contact_person' => 'Juan Dela Cruz', 'phone' => '09171234567', 'email' => 'supply@national.ph', 'address' => 'Manila, Philippines'],
            ['name' => 'SM Stationery Wholesale', 'contact_person' => 'John Doe', 'phone' => '09189876543', 'email' => 'wholesale@sm.ph', 'address' => 'Quezon City, Philippines'],
            ['name' => 'Pacific School Supply', 'contact_person' => 'Regine Velasquez', 'phone' => '09201112233', 'email' => 'info@pacific.ph', 'address' => 'Makati, Philippines'],
        ];

        foreach ($suppliers as $sup) {
            Supplier::create($sup);
        }

        // ── 4. Create Products ──────────────────────────────────────
        $products = [
            // Notebooks
            ['name' => 'Notebook (Intermediate)', 'category_id' => 1, 'price' => 25.00, 'cost_price' => 15.00, 'stock' => 150, 'low_stock_threshold' => 20],
            ['name' => 'Notebook (Crosswise)',    'category_id' => 1, 'price' => 28.00, 'cost_price' => 17.00, 'stock' => 120, 'low_stock_threshold' => 20],
            ['name' => 'Composition Notebook',    'category_id' => 1, 'price' => 20.00, 'cost_price' => 12.00, 'stock' => 100, 'low_stock_threshold' => 15],
            ['name' => 'Spiral Notebook (80 leaves)', 'category_id' => 1, 'price' => 45.00, 'cost_price' => 28.00, 'stock' => 80, 'low_stock_threshold' => 10],

            // Writing
            ['name' => 'Ballpen (Blue)',     'category_id' => 2, 'price' => 8.00,  'cost_price' => 4.00,  'stock' => 300, 'low_stock_threshold' => 50],
            ['name' => 'Ballpen (Black)',    'category_id' => 2, 'price' => 8.00,  'cost_price' => 4.00,  'stock' => 250, 'low_stock_threshold' => 50],
            ['name' => 'Ballpen (Red)',      'category_id' => 2, 'price' => 8.00,  'cost_price' => 4.00,  'stock' => 5,   'low_stock_threshold' => 50],
            ['name' => 'Pencil (#2)',        'category_id' => 2, 'price' => 5.00,  'cost_price' => 2.50,  'stock' => 200, 'low_stock_threshold' => 30],
            ['name' => 'Mechanical Pencil',  'category_id' => 2, 'price' => 25.00, 'cost_price' => 15.00, 'stock' => 60,  'low_stock_threshold' => 10],
            ['name' => 'Highlighter (Yellow)', 'category_id' => 2, 'price' => 18.00, 'cost_price' => 10.00, 'stock' => 3, 'low_stock_threshold' => 15],
            ['name' => 'Whiteboard Marker',  'category_id' => 2, 'price' => 35.00, 'cost_price' => 20.00, 'stock' => 40,  'low_stock_threshold' => 10],

            // Paper
            ['name' => 'Bond Paper (Short)',  'category_id' => 3, 'price' => 180.00, 'cost_price' => 120.00, 'stock' => 50,  'low_stock_threshold' => 10],
            ['name' => 'Bond Paper (Long)',   'category_id' => 3, 'price' => 220.00, 'cost_price' => 150.00, 'stock' => 40,  'low_stock_threshold' => 10],
            ['name' => 'Colored Paper (Pack)', 'category_id' => 3, 'price' => 45.00,  'cost_price' => 28.00,  'stock' => 35, 'low_stock_threshold' => 8],
            ['name' => 'Pad Paper (1/2 Crosswise)', 'category_id' => 3, 'price' => 15.00, 'cost_price' => 8.00, 'stock' => 90, 'low_stock_threshold' => 15],

            // Art Supplies
            ['name' => 'Crayons (16 colors)', 'category_id' => 4, 'price' => 35.00, 'cost_price' => 22.00, 'stock' => 70, 'low_stock_threshold' => 10],
            ['name' => 'Watercolor Set',      'category_id' => 4, 'price' => 55.00, 'cost_price' => 35.00, 'stock' => 45, 'low_stock_threshold' => 8],
            ['name' => 'Colored Pencils (12)', 'category_id' => 4, 'price' => 65.00, 'cost_price' => 40.00, 'stock' => 30, 'low_stock_threshold' => 8],

            // Bags & Cases
            ['name' => 'Pencil Case (Basic)',  'category_id' => 5, 'price' => 45.00,  'cost_price' => 28.00,  'stock' => 50, 'low_stock_threshold' => 8],
            ['name' => 'School Bag (Standard)', 'category_id' => 5, 'price' => 350.00, 'cost_price' => 220.00, 'stock' => 20, 'low_stock_threshold' => 5],

            // Tools
            ['name' => 'Ruler (30cm)',    'category_id' => 6, 'price' => 12.00, 'cost_price' => 6.00,  'stock' => 8,  'low_stock_threshold' => 15],
            ['name' => 'Scissors',        'category_id' => 6, 'price' => 30.00, 'cost_price' => 18.00, 'stock' => 40, 'low_stock_threshold' => 10],
            ['name' => 'Eraser (White)',   'category_id' => 6, 'price' => 5.00,  'cost_price' => 2.00,  'stock' => 0,  'low_stock_threshold' => 30],
            ['name' => 'Sharpener',       'category_id' => 6, 'price' => 8.00,  'cost_price' => 4.00,  'stock' => 100,'low_stock_threshold' => 15],

            // Filing
            ['name' => 'Folder (Plastic)', 'category_id' => 7, 'price' => 15.00, 'cost_price' => 8.00,  'stock' => 80, 'low_stock_threshold' => 15],
            ['name' => 'Clear Book (20 pages)', 'category_id' => 7, 'price' => 45.00, 'cost_price' => 28.00, 'stock' => 30, 'low_stock_threshold' => 5],
            ['name' => 'Envelope (Brown Long)', 'category_id' => 7, 'price' => 3.00,  'cost_price' => 1.50,  'stock' => 200, 'low_stock_threshold' => 30],

            // Adhesives
            ['name' => 'Glue Stick',      'category_id' => 8, 'price' => 18.00, 'cost_price' => 10.00, 'stock' => 60,  'low_stock_threshold' => 10],
            ['name' => 'Masking Tape',    'category_id' => 8, 'price' => 25.00, 'cost_price' => 15.00, 'stock' => 45,  'low_stock_threshold' => 8],
            ['name' => 'Sticky Notes (3x3)', 'category_id' => 8, 'price' => 22.00, 'cost_price' => 12.00, 'stock' => 55, 'low_stock_threshold' => 10],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // ── 5. Default Settings ─────────────────────────────────────
        Setting::setValue('store_name', 'SGL School Supplies');
        Setting::setValue('store_address', 'Barangay Gravahan, Davao City');
        Setting::setValue('store_phone', '(02) 1234-56789');
        Setting::setValue('tax_rate', '0');
        Setting::setValue('receipt_footer', 'Thank you for your purchase! Please come again.');
        Setting::setValue('low_stock_threshold', '10');
    }
}
