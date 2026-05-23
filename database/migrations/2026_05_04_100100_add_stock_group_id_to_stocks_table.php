<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add stock_group_id to stocks table — links each stock record to an optional parent group.
 * Nullable so existing records are unaffected.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->foreignId('stock_group_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('stock_groups')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->dropForeign(['stock_group_id']);
            $table->dropColumn('stock_group_id');
        });
    }
};
