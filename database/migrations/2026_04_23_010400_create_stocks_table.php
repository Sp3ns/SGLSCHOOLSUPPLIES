<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create stocks table for inventory movement logs.
 * Tracks all Stock In and Stock Out operations with full audit trail.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');       // Who performed the action
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete(); // Linked supplier (for stock-in)
            $table->enum('type', ['in', 'out']);      // Stock in or stock out
            $table->integer('quantity');                // Quantity added or removed
            $table->integer('stock_before');            // Stock level before this action
            $table->integer('stock_after');             // Stock level after this action
            $table->string('reference')->nullable();    // Reference number (e.g. transaction ID)
            $table->text('notes')->nullable();          // Optional notes
            $table->date('date');                       // Date of stock movement
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
