<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Stock Model - Tracks inventory movement (Stock In / Stock Out).
 * Every stock change creates a log entry for full audit trail.
 */
class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_group_id',
        'product_id',
        'employee_id',
        'supplier_id',
        'type',
        'quantity',
        'stock_before',
        'stock_after',
        'reference',
        'reason',
        'notes',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    /**
     * Get the stock group this record belongs to (if any).
     */
    public function stockGroup()
    {
        return $this->belongsTo(StockGroup::class);
    }

    /**
     * Get the product this stock movement belongs to.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the user who performed this stock action.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Get the supplier (for stock-in records).
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Scope: Stock In records only
     */
    public function scopeStockIn($query)
    {
        return $query->where('type', 'in');
    }

    /**
     * Scope: Stock Out records only
     */
    public function scopeStockOut($query)
    {
        return $query->where('type', 'out');
    }
}
