<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'generic_name',
        'dosage',
        'form',
        'description',
        'price',
        'stock_quantity',
        'manufacturer',
        'category',
        'requires_prescription',
        'is_available',
        'expiry_date',
        'barcode',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'requires_prescription' => 'boolean',
        'is_available' => 'boolean',
        'expiry_date' => 'date',
    ];

    public function pharmacyRequestMedications()
    {
        return $this->hasMany(PharmacyRequestMedication::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)->where('stock_quantity', '>', 0);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, ',', ' ') . ' FCFA';
    }

    public function isInStock($quantity = 1)
    {
        return $this->stock_quantity >= $quantity;
    }
}
