<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PharmacyRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'request_number',
        'status',
        'medical_reason',
        'doctor_name',
        'prescription_file',
        'estimated_amount',
        'validated_by',
        'validated_at',
    ];

    protected $casts = [
        'estimated_amount' => 'decimal:2',
        'validated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function medications()
    {
        return $this->hasMany(PharmacyRequestMedication::class, 'pharmacy_request_id');
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'bg-warning',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            'partial' => 'bg-info',
        ];

        return $badges[$this->status] ?? 'bg-secondary';
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'En attente',
            'approved' => 'Approuvée',
            'rejected' => 'Rejetée',
            'partial' => 'Partielle',
        ];

        return $labels[$this->status] ?? 'Inconnu';
    }
}
