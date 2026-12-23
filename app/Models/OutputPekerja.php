<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutputPekerja extends Model
{
    protected $table = 'output_pekerja';
    protected $fillable = ['tanggal', 'pekerja_id', 'hasil_kg', 'tarif_per_kg', 'catatan_batch', 'user_id'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'hasil_kg' => 'decimal:2', 'tarif_per_kg' => 'decimal:2'];
    }

    public function pekerja()
    {
        return $this->belongsTo(Pekerja::class);
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getTotalUpahAttribute(): float
    {
        return (float) $this->hasil_kg * (float) $this->tarif_per_kg;
    }
}
