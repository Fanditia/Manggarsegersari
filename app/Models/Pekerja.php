<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pekerja extends Model
{
    protected $table = "pekerja";
    protected $fillable = ['nama', 'divisi', 'tarif_upah', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];

    public const DIVISI = ['Dapur', 'Oven', 'Mixing', 'Packing', 'Muat'];

    public function outputPekerja()
    {
        return $this->hasMany(OutputPekerja::class);
    }

    public function getDivisiLabelAttribute(): string
    {
        return match ($this->divisi) {
            'Dapur' => 'Dapur Pemasak',
            'Oven' => 'Operator Oven',
            default => $this->divisi,
        };
    }

}
