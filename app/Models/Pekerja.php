<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pekerja extends Model
{
    protected $table = "pekerja";
    protected $fillable = ['nama', 'divisi', 'tarif_upah', 'aktif'];
}
