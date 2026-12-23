<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    protected $table = 'mitra'; 
    protected $fillable = ['nama_perusahaan', 'kontak', 'jenis', 'tipe', 'alamat', 'deskripsi'];

    public function getLabelJenisAttribute(): string
    {
        if ($this->jenis === 'buyer') {
            return $this->tipe === 'lokal' ? 'Buyer Lokal' : 'Buyer B2B / Ekspor';
        }
        return 'Pemasok / Mitra Tani';
    }
}
