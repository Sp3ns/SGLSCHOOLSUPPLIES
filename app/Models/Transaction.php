<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Transaction Model - Represents a completed POS sale.
 */
class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'employee_id',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'total',
        'amount_paid',
        'change',
        'payment_method',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'change' => 'decimal:2',
        ];
    }

    /**
     * Get the cashier who processed this transaction.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Alias: Get the cashier.
     */
    public function cashier()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Get all items in this transaction.
     */
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    /**
     * Generate a unique receipt number.
     * Format: RCP-YYYYMMDD-XXXX
     */
    public static function generateReceiptNumber(): string
    {
        $date = now()->format('Ymd');
        $prefix = "RCP-{$date}-";

        // Find the last receipt number for today
        $lastReceipt = static::where('receipt_number', 'like', $prefix . '%')
            ->orderBy('receipt_number', 'desc')
            ->first();

        if ($lastReceipt) {
            $lastNumber = (int) substr($lastReceipt->receipt_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . $newNumber;
    }
}
