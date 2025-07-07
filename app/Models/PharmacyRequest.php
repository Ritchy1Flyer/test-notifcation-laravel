<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PharmacyRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'request_number',
        'medications',
        'medical_reason',
        'estimated_amount',
        'doctor_name',
        'prescription_file',
        'status',
        'admin_comment',
        'validated_by',
        'validated_at'
    ];

    protected $casts = [
        'validated_at' => 'datetime',
        'estimated_amount' => 'decimal:2'
    ];

    // Générer automatiquement un numéro de demande
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->request_number = 'PH-' . date('Y') . '-' . str_pad(
                static::whereYear('created_at', date('Y'))->count() + 1,
                4,
                '0',
                STR_PAD_LEFT
            );
        });
    }

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    // Accesseurs
    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'pending' => '<span class="badge bg-warning">En attente</span>',
            'approved' => '<span class="badge bg-success">Approuvé</span>',
            'rejected' => '<span class="badge bg-danger">Rejeté</span>',
            default => '<span class="badge bg-secondary">Inconnu</span>',
        };
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
        };
    }
}
