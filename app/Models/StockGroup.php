<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * StockGroup Model — Groups multiple stock records under a single transaction reference.
 * Allows one stock-in or stock-out operation to include many products.
 */
class StockGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'supplier_id',
        'type',
        'reference',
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
     * Get all individual stock line items in this group.
     */
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    /**
     * Get the employee who performed this stock action.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Get the supplier (for stock-in groups).
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Generate a unique reference number for a stock group.
     * Format: STK-IN-20260504-0001 or STK-OUT-20260504-0001
     */
    public static function generateReference(string $type): string
    {
        $prefix = $type === 'in' ? 'STK-IN' : 'STK-OUT';
        $date = now()->format('Ymd');

        // Find the last reference for today with this prefix
        $lastRef = static::where('reference', 'like', "{$prefix}-{$date}-%")
            ->orderByDesc('reference')
            ->value('reference');

        if ($lastRef) {
            $lastNumber = (int) substr($lastRef, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $date, $nextNumber);
    }

    /**
     * Get the total quantity of all items in this group.
     */
    public function getTotalQuantityAttribute(): int
    {
        return $this->stocks->sum('quantity');
    }

    /**
     * Get the count of distinct products in this group.
     */
    public function getItemCountAttribute(): int
    {
        return $this->stocks->count();
    }
}
