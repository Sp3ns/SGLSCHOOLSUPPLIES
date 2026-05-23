<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // View 1
        DB::statement("
            CREATE VIEW `vw_low_stock_products` AS
            SELECT
                p.id AS product_id,
                p.name AS product_name,
                p.stock AS stock,
                c.name AS category_name
            FROM products p
            JOIN categories c ON p.category_id = c.id
            WHERE p.stock <= 50
            ORDER BY p.stock ASC
        ");

        // View 2
        DB::statement("
            CREATE VIEW `vw_daily_sales` AS
            SELECT
                DATE(created_at) AS sale_date,
                COUNT(id) AS total_transactions,
                SUM(total) AS total_sales
            FROM transactions
            GROUP BY DATE(created_at)
            ORDER BY sale_date DESC
        ");

        // View 3
        DB::statement("
            CREATE VIEW `vw_best_selling_products` AS
            SELECT
                product_name,
                SUM(quantity) AS total_qty_sold,
                SUM(subtotal) AS total_revenue
            FROM transaction_items
            GROUP BY product_name
            ORDER BY total_qty_sold DESC
            LIMIT 10
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS `vw_low_stock_products`');
        DB::statement('DROP VIEW IF EXISTS `vw_daily_sales`');
        DB::statement('DROP VIEW IF EXISTS `vw_best_selling_products`');
    }
};