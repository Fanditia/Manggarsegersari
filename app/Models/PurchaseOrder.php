<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $table = 'purchase_orders';

    protected $fillable = [
        'buyer_name',
        'contract_number',
        'category',
        'variant',
        'total_target_ton',
        'shipped_ton',
        'target_ship_date',
        'shipping_scheme',
        'notes',
        'address',
        'status',
        'user_id',
    ];

    protected $casts = [
        'target_ship_date' => 'date',
        'total_target_ton' => 'decimal:1',
        'shipped_ton' => 'decimal:1',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getProgressPercentageAttribute(): float
    {
        if ($this->total_target_ton == 0) return 0;
        return round(($this->shipped_ton / $this->total_target_ton) * 100, 0);
    }

    public function getProgressTextAttribute(): string
    {
        return number_format($this->shipped_ton, 0) . ' / ' . number_format($this->total_target_ton, 0) . ' Ton Terkirim (' . $this->progress_percentage . '%)';
    }
}
