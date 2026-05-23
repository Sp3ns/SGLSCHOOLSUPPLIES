<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Supplier Model - Tracks vendors who supply products to the store.
 */
class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
    ];

    /**
     * Get all stock-in records linked to this supplier.
     */
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}
