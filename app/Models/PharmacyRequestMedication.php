<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PharmacyRequestMedication extends Model
{
    use HasFactory;

    protected $fillable = [
        'pharmacy_request_id',
        'medication_id',
        'quantity_requested',
        'quantity_approved',
        'status',
        'notes',
        'validated_by',
        'validated_at',
    ];

    protected $casts = [
        'quantity_requested' => 'integer',
        'quantity_approved' => 'integer',
        'validated_at' => 'datetime',
    ];

    public function pharmacyRequest()
    {
        return $this->belongsTo(PharmacyRequest::class, 'pharmacy_request_id');
    }

    public function medication()
    {
        return $this->belongsTo(Medication::class, 'medication_id');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function getSubtotalAttribute()
    {
        $quantity = $this->quantity_approved ?? $this->quantity_requested;
        return $this->medication ? $this->medication->price * $quantity : 0;
    }
}
