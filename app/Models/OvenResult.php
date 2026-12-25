<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OvenResult extends Model
{
    protected $fillable = [
        'tanggal', 'waktu', 'varian', 'hasil_oven_ton',
        'operator', 'keterangan', 'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'hasil_oven_ton' => 'decimal:2',
    ];
}