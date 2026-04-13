<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'member_id',
        'is_member',
        'total_price',
        'points_used',
        'final_price',
        'payment',
        'change',
        'user_id',
        'purchase_date',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'points_used' => 'decimal:2',
        'final_price' => 'decimal:2',
        'payment' => 'decimal:2',
        'change' => 'decimal:2',
        'purchase_date' => 'datetime',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function formatDate(): string
    {
        return $this->purchase_date?->format('d-m-Y H:i') ?? '-';
    }

    public function formatPrice($value = null): string
    {
        $amount = $value ?? $this->final_price ?? $this->total_price ?? 0;

        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    public function customerName(): string
    {
        return $this->member->name ?? 'NON-MEMBER';
    }

    public function memberStatus(): string
    {
        return $this->member ? 'MEMBER' : 'NON-MEMBER';
    }
}