<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionStock extends Model
{
    protected $fillable = [
        'tanggal', 'varian', 'bahan_baku_masuk_ton',
        'bahan_diproses_ton', 'sisa_bahan_baku_ton',
        'hasil_gula_ton', 'susut_ton', 'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'bahan_baku_masuk_ton' => 'decimal:2',
        'bahan_diproses_ton' => 'decimal:2',
        'sisa_bahan_baku_ton' => 'decimal:2',
        'hasil_gula_ton' => 'decimal:2',
        'susut_ton' => 'decimal:2',
    ];

    public function mutasi(): HasMany
    {
        return $this->hasMany(StockMutation::class);
    }
}